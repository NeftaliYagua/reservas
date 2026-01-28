<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Location;
use App\Models\Reservation;
use App\Models\Resource;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AgendaService
{
    /**
     * Get agenda for a resource in a date range.
     *
     * @param  resource  $resource  The resource
     * @param  Carbon  $startDate  Start date
     * @param  Carbon  $endDate  End date
     * @param  Location|null  $location  Optional location filter
     * @return Collection Agenda items with available and occupied slots
     */
    public function getAgenda(
        Resource $resource,
        Carbon $startDate,
        Carbon $endDate,
        ?Location $location = null
    ): Collection {
        $agenda = collect();
        $current = $startDate->copy();

        while ($current->lte($endDate)) {
            $dayAgenda = [
                'date' => $current->copy(),
                'reservations' => $this->getReservationsForDate($resource, $current, $location),
                'available_slots' => $this->getAvailableSlotsForDate($resource, $current),
            ];

            $agenda->push($dayAgenda);
            $current->addDay();
        }

        return $agenda;
    }

    /**
     * Get reservations for a specific date.
     *
     * @param  resource  $resource  The resource
     * @param  Carbon  $date  The date
     * @param  Location|null  $location  Optional location filter
     * @return Collection Reservations
     */
    protected function getReservationsForDate(
        Resource $resource,
        Carbon $date,
        ?Location $location = null
    ): Collection {
        $query = Reservation::where('resource_id', $resource->id)
            ->whereDate('start', $date->toDateString());

        if ($location) {
            $query->where('location_id', $location->id);
        }

        return $query->with(['user', 'service'])
            ->orderBy('start')
            ->get();
    }

    /**
     * Get available slots for a date.
     *
     * @param  resource  $resource  The resource
     * @param  Carbon  $date  The date
     * @return Collection Available time slots
     */
    protected function getAvailableSlotsForDate(Resource $resource, Carbon $date): Collection
    {
        $slots = collect();
        $schedule = $resource->schedules()
            ->where('day_of_week', $date->dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (! $schedule) {
            return $slots;
        }

        $start = $date->copy()->setTimeFromTimeString($schedule->start_time->format('H:i'));
        $end = $date->copy()->setTimeFromTimeString($schedule->end_time->format('H:i'));

        $reservations = Reservation::where('resource_id', $resource->id)
            ->whereDate('start', $date->toDateString())
            ->where('status', '!=', \App\Enums\ReservationStatus::CANCELLED)
            ->orderBy('start')
            ->get();

        $current = $start->copy();

        while ($current->lt($end)) {
            $slotEnd = $current->copy()->addMinutes(15);
            $isAvailable = true;

            foreach ($reservations as $reservation) {
                if ($current->lt($reservation->end) && $slotEnd->gt($reservation->start)) {
                    $isAvailable = false;
                    break;
                }
            }

            if ($isAvailable) {
                $slots->push($current->copy());
            }

            $current->addMinutes(15);
        }

        return $slots;
    }
}
