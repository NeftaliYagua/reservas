<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ScheduleExceptionType;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\ScheduleException;
use Illuminate\Support\Carbon;

class ScheduleService
{
    /**
     * Get working hours for a resource on a specific date.
     *
     * @param  resource  $resource  The resource
     * @param  Carbon  $date  The date
     * @return array|null Array with 'start' and 'end' times or null
     */
    public function getWorkingHours(Resource $resource, Carbon $date): ?array
    {
        $schedule = Schedule::where('resource_id', $resource->id)
            ->where('day_of_week', $date->dayOfWeek)
            ->where('is_available', true)
            ->first();

        if (! $schedule) {
            return null;
        }

        $exception = ScheduleException::where('resource_id', $resource->id)
            ->whereDate('date', $date->toDateString())
            ->first();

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

    /**
     * Add exception to schedule.
     *
     * @param  resource  $resource  The resource
     * @param  Carbon  $date  The date
     * @param  ScheduleExceptionType  $type  The exception type
     * @param  string|null  $reason  Optional reason
     * @return ScheduleException The created exception
     */
    public function addException(
        Resource $resource,
        Carbon $date,
        ScheduleExceptionType $type,
        ?string $reason = null
    ): ScheduleException {
        $schedule = $this->getWorkingHours($resource, $date);

        return ScheduleException::create([
            'resource_id' => $resource->id,
            'user_id' => $resource->user_id,
            'date' => $date->toDateString(),
            'start_time' => $schedule['start'] ?? '00:00',
            'end_time' => $schedule['end'] ?? '23:59',
            'type' => $type,
            'reason' => $reason,
        ]);
    }

    /**
     * Check if resource is available at a specific datetime.
     *
     * @param  resource  $resource  The resource
     * @param  Carbon  $datetime  The datetime
     * @return bool True if available
     */
    public function isAvailable(Resource $resource, Carbon $datetime): bool
    {
        $workingHours = $this->getWorkingHours($resource, $datetime);

        if (! $workingHours) {
            return false;
        }

        $time = $datetime->format('H:i');

        return $time >= $workingHours['start'] && $time <= $workingHours['end'];
    }
}
