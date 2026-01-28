<?php

declare(strict_types=1);

namespace App\Filament\Operator\Widgets;

use App\Models\Reservation;
use Guava\Calendar\Filament\CalendarWidget;
use Guava\Calendar\ValueObjects\FetchInfo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReservationsCalendar extends CalendarWidget
{
    protected int | string | array $columnSpan = 'full';

    protected function getEvents(FetchInfo $info): Collection | array | Builder
    {
        return Reservation::query()
            ->where('start', '>=', $info->start)
            ->where('end', '<=', $info->end)
            ->with(['user', 'resource', 'service', 'location']);
    }
}
