<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\ScheduleException;
use App\Models\Service;
use Illuminate\Support\Collection;

class AvailabilityService
{
    /**
     * Check if resource is available for a given time slot.
     *
     * @param  resource  $resource  The resource to check
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $start  Start time
     * @param  int  $duration  Duration in minutes
     * @param  int  $capacity  Required capacity
     * @return bool True if available
     */
    public function checkAvailability(
        Resource $resource,
        \Carbon\Carbon|\Illuminate\Support\Carbon $start,
        int $duration,
        int $capacity = 1
    ): bool {
        $end = $start->copy()->addMinutes($duration);

        if (! $this->isWithinWorkingHours($resource, $start, $end)) {
            return false;
        }

        if ($this->hasOverlappingReservations($resource, $start, $end)) {
            return false;
        }

        if ($capacity > $resource->capacity) {
            return false;
        }

        return true;
    }

    /**
     * Check availability considering service buffers.
     *
     * @param  resource  $resource  The resource
     * @param  Service  $service  The service
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $start  Start time
     * @return bool True if available
     */
    public function checkWithBuffers(
        Resource $resource,
        Service $service,
        \Carbon\Carbon|\Illuminate\Support\Carbon $start
    ): bool {
        $bufferStart = $start->copy()->subMinutes($service->buffer_before);
        $totalDuration = $service->getTotalDuration();

        return $this->checkAvailability(
            $resource,
            $bufferStart,
            $totalDuration,
            $service->capacity
        );
    }

    /**
     * Get available slots for a resource on a specific date.
     *
     * @param  resource  $resource  The resource
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $date  The date
     * @param  Service  $service  The service
     * @return Collection Available time slots
     */
    public function getAvailableSlots(
        Resource $resource,
        \Carbon\Carbon|\Illuminate\Support\Carbon $date,
        Service $service
    ): Collection {
        $slots = collect();
        $workingHours = $this->getWorkingHours($resource, $date);

        if (! $workingHours) {
            return $slots;
        }

        $current = $date->copy()->setTimeFromTimeString($workingHours['start']);
        $endTime = $date->copy()->setTimeFromTimeString($workingHours['end']);

        while ($current->copy()->addMinutes($service->getTotalDuration())->lte($endTime)) {
            if ($this->checkWithBuffers($resource, $service, $current)) {
                $slots->push($current->copy());
            }
            $current->addMinutes(15);
        }

        return $slots;
    }

    /**
     * Check if time is within working hours.
     *
     * @param  resource  $resource  The resource
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $start  Start time
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $end  End time
     * @return bool True if within working hours
     */
    protected function isWithinWorkingHours(
        Resource $resource,
        \Carbon\Carbon|\Illuminate\Support\Carbon $start,
        \Carbon\Carbon|\Illuminate\Support\Carbon $end
    ): bool {
        $schedule = $this->getScheduleForDate($resource, $start);

        if (! $schedule || ! $schedule->is_available) {
            return false;
        }

        $scheduleStart = $start->copy()->setTimeFromTimeString($schedule->start_time->format('H:i'));
        $scheduleEnd = $start->copy()->setTimeFromTimeString($schedule->end_time->format('H:i'));

        if ($start->lt($scheduleStart) || $end->gt($scheduleEnd)) {
            return false;
        }

        $exception = $this->getExceptionForDate($resource, $start);
        if ($exception && ! $exception->is_available) {
            return false;
        }

        return true;
    }

    /**
     * Check for overlapping reservations.
     *
     * Two time ranges overlap if and only if:
     * start_new < end_existing AND end_new > start_existing
     *
     * @param  resource  $resource  The resource
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $start  Start time
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $end  End time
     * @param  int|null  $excludeReservationId  Reservation ID to exclude from check (useful for updates)
     * @return bool True if there are overlaps
     */
    public function hasOverlappingReservations(
        Resource $resource,
        \Carbon\Carbon|\Illuminate\Support\Carbon $start,
        \Carbon\Carbon|\Illuminate\Support\Carbon $end,
        ?int $excludeReservationId = null
    ): bool {
        return Reservation::where('resource_id', $resource->id)
            ->where('status', '!=', ReservationStatus::CANCELLED)
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->where('start', '<', $end)
            ->where('end', '>', $start)
            ->exists();
    }

    /**
     * Check if user has overlapping reservations.
     *
     * Prevents a user from having multiple reservations at the same time.
     *
     * @param  \App\Models\User  $user  The user
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $start  Start time
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $end  End time
     * @param  int|null  $excludeReservationId  Reservation ID to exclude from check (useful for updates)
     * @return bool True if user has overlapping reservations
     */
    public function hasUserOverlappingReservations(
        \App\Models\User $user,
        \Carbon\Carbon|\Illuminate\Support\Carbon $start,
        \Carbon\Carbon|\Illuminate\Support\Carbon $end,
        ?int $excludeReservationId = null
    ): bool {
        return Reservation::where('user_id', $user->id)
            ->where('status', '!=', ReservationStatus::CANCELLED)
            ->when($excludeReservationId, fn ($q) => $q->where('id', '!=', $excludeReservationId))
            ->where('start', '<', $end)
            ->where('end', '>', $start)
            ->exists();
    }

    /**
     * Get schedule for a specific date.
     *
     * @param  resource  $resource  The resource
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $date  The date
     * @return Schedule|null The schedule or null
     */
    protected function getScheduleForDate(Resource $resource, \Carbon\Carbon|\Illuminate\Support\Carbon $date): ?Schedule
    {
        return Schedule::where('resource_id', $resource->id)
            ->where('day_of_week', $date->dayOfWeek)
            ->where('is_available', true)
            ->first();
    }

    /**
     * Get exception for a specific date.
     *
     * @param  resource  $resource  The resource
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $date  The date
     * @return ScheduleException|null The exception or null
     */
    protected function getExceptionForDate(Resource $resource, \Carbon\Carbon|\Illuminate\Support\Carbon $date): ?ScheduleException
    {
        return ScheduleException::where('resource_id', $resource->id)
            ->whereDate('date', $date->toDateString())
            ->first();
    }

    /**
     * Get working hours for a date.
     *
     * @param  resource  $resource  The resource
     * @param  \Carbon\Carbon|\Illuminate\Support\Carbon  $date  The date
     * @return array|null Array with 'start' and 'end' or null
     */
    protected function getWorkingHours(Resource $resource, \Carbon\Carbon|\Illuminate\Support\Carbon $date): ?array
    {
        $schedule = $this->getScheduleForDate($resource, $date);
        if (! $schedule) {
            return null;
        }

        $exception = $this->getExceptionForDate($resource, $date);
        if ($exception) {
            return [
                'start' => $exception->start_time->format('H:i'),
                'end' => $exception->end_time->format('H:i'),
            ];
        }

        return [
            'start' => $schedule->start_time->format('H:i'),
            'end' => $schedule->end_time->format('H:i'),
        ];
    }
}
