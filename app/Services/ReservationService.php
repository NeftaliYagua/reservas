<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\CancellationPolicy;
use App\Models\RecurringRule;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReservationService
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /**
     * Create a new reservation.
     *
     * @param  array  $data  Reservation data
     * @return Reservation The created reservation
     *
     * @throws \Exception If reservation cannot be created
     */
    public function createReservation(array $data): Reservation
    {
        $resource = Resource::findOrFail($data['resource_id']);
        $service = Service::findOrFail($data['service_id']);
        $user = User::findOrFail($data['user_id']);
        $start = Carbon::parse($data['start']);

        // Validate that the start time is in the future
        if ($start->lte(now())) {
            throw new \Exception('La fecha y hora de la reserva deben ser en el futuro.');
        }

        if (! $this->availabilityService->checkWithBuffers($resource, $service, $start)) {
            throw new \Exception('Resource is not available at the selected time');
        }

        $end = $this->calculateEnd($start, $service);

        return DB::transaction(function () use ($data, $resource, $service, $user, $start, $end) {
            return Reservation::create([
                'location_id' => $data['location_id'] ?? $resource->location_id,
                'user_id' => $user->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'status' => ReservationStatus::PENDING,
                'start' => $start,
                'end' => $end,
                'client_count' => $data['client_count'] ?? 1,
                'timezone' => $data['timezone'] ?? config('app.timezone'),
                'notes' => $data['notes'] ?? null,
                'internal_notes' => $data['internal_notes'] ?? null,
                'metadata' => $data['metadata'] ?? null,
            ]);
        });
    }

    /**
     * Create recurring reservations.
     *
     * @param  RecurringRule  $rule  The recurring rule
     * @param  array  $data  Reservation template data
     * @return Collection Created reservations
     */
    public function createRecurring(RecurringRule $rule, array $data): \Illuminate\Support\Collection
    {
        $start = Carbon::parse($data['start']);
        $occurrences = $rule->generateOccurrences($start);

        $reservations = collect();

        foreach ($occurrences as $occurrenceStart) {
            $data['start'] = $occurrenceStart->toDateTimeString();
            $reservations->push($this->createReservation($data));
        }

        return $reservations;
    }

    /**
     * Calculate end time based on start and service.
     *
     * @param  Carbon  $start  Start time
     * @param  Service  $service  The service
     * @return Carbon End time
     */
    public function calculateEnd(Carbon $start, Service $service): Carbon
    {
        return $start->copy()
            ->addMinutes($service->buffer_before)
            ->addMinutes($service->duration)
            ->addMinutes($service->buffer_after);
    }

    /**
     * Cancel a reservation.
     *
     * @param  Reservation  $reservation  The reservation to cancel
     * @param  string|null  $reason  Cancellation reason
     * @return Reservation The cancelled reservation
     */
    public function cancelReservation(Reservation $reservation, ?string $reason = null): Reservation
    {
        $policy = $this->getCancellationPolicy($reservation);

        if ($policy && ! $policy->canCancel($reservation)) {
            throw new \Exception('Reservation cannot be cancelled according to policy');
        }

        $reservation->update([
            'status' => ReservationStatus::CANCELLED,
            'notes' => $reservation->notes.($reason ? "\nCancelled: {$reason}" : ''),
        ]);

        return $reservation->fresh();
    }

    /**
     * Reschedule a reservation.
     *
     * @param  Reservation  $reservation  The reservation to reschedule
     * @param  Carbon  $newStart  New start time
     * @return Reservation The rescheduled reservation
     */
    public function rescheduleReservation(Reservation $reservation, Carbon $newStart): Reservation
    {
        if (! $reservation->canReschedule()) {
            throw new \Exception('Reservation cannot be rescheduled');
        }

        $service = $reservation->service;
        $resource = $reservation->resource;

        $newEnd = $this->calculateEnd($newStart, $service);
        $bufferStart = $newStart->copy()->subMinutes($service->buffer_before);
        $totalDuration = $service->getTotalDuration();

        $hasOverlap = \App\Models\Reservation::where('resource_id', $resource->id)
            ->where('id', '!=', $reservation->id)
            ->where('status', '!=', \App\Enums\ReservationStatus::CANCELLED)
            ->where(function ($query) use ($bufferStart, $newEnd) {
                $query->whereBetween('start', [$bufferStart, $newEnd])
                    ->orWhereBetween('end', [$bufferStart, $newEnd])
                    ->orWhere(function ($q) use ($bufferStart, $newEnd) {
                        $q->where('start', '<=', $bufferStart)
                            ->where('end', '>=', $newEnd);
                    });
            })
            ->exists();

        if ($hasOverlap) {
            throw new \Exception('Resource is not available at the new time');
        }

        $schedule = \App\Models\Schedule::where('resource_id', $resource->id)
            ->where('day_of_week', $newStart->dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (! $schedule) {
            throw new \Exception('Resource is not available at the new time');
        }

        $scheduleStart = $newStart->copy()->setTimeFromTimeString($schedule->start_time->format('H:i'));
        $scheduleEnd = $newStart->copy()->setTimeFromTimeString($schedule->end_time->format('H:i'));

        if ($bufferStart->lt($scheduleStart) || $newEnd->gt($scheduleEnd)) {
            throw new \Exception('Resource is not available at the new time');
        }

        $newEnd = $this->calculateEnd($newStart, $service);

        return DB::transaction(function () use ($reservation, $newStart, $newEnd) {
            $newReservation = Reservation::create([
                'location_id' => $reservation->location_id,
                'user_id' => $reservation->user_id,
                'resource_id' => $reservation->resource_id,
                'service_id' => $reservation->service_id,
                'status' => ReservationStatus::RESCHEDULED,
                'start' => $newStart,
                'end' => $newEnd,
                'client_count' => $reservation->client_count,
                'parent_reservation_id' => $reservation->id,
                'timezone' => $reservation->timezone,
                'notes' => $reservation->notes,
                'internal_notes' => $reservation->internal_notes,
                'metadata' => $reservation->metadata,
            ]);

            $reservation->update([
                'status' => ReservationStatus::CANCELLED,
            ]);

            return $newReservation;
        });
    }

    /**
     * Check cancellation policy for a reservation.
     *
     * @param  Reservation  $reservation  The reservation
     * @return CancellationPolicy|null The policy or null
     */
    public function checkCancellationPolicy(Reservation $reservation): ?CancellationPolicy
    {
        return CancellationPolicy::where('service_id', $reservation->service_id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get cancellation policy.
     *
     * @param  Reservation  $reservation  The reservation
     * @return CancellationPolicy|null The policy or null
     */
    protected function getCancellationPolicy(Reservation $reservation): ?CancellationPolicy
    {
        return $this->checkCancellationPolicy($reservation);
    }

    /**
     * Add to waitlist.
     *
     * @param  array  $data  Waitlist data
     * @return \App\Models\Waitlist The waitlist entry
     */
    public function addToWaitlist(array $data): \App\Models\Waitlist
    {
        return \App\Models\Waitlist::create([
            'resource_id' => $data['resource_id'],
            'service_id' => $data['service_id'],
            'user_id' => $data['user_id'],
            'preferred_start' => isset($data['preferred_start']) ? Carbon::parse($data['preferred_start']) : null,
            'preferred_end' => isset($data['preferred_end']) ? Carbon::parse($data['preferred_end']) : null,
            'notify_when_available' => $data['notify_when_available'] ?? true,
            'status' => \App\Enums\WaitlistStatus::PENDING,
        ]);
    }
}
