<?php

declare(strict_types=1);

namespace App\Filament\Resource\Widgets;

use App\Models\Reservation;
use Guava\Calendar\Filament\CalendarWidget;
use Guava\Calendar\ValueObjects\FetchInfo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ReservationsCalendar extends CalendarWidget
{
    protected int|string|array $columnSpan = 'full';

    protected function getEvents(FetchInfo $info): Collection | array | Builder
    {
        $user = Auth::user();
        $resourceId = $user?->resource?->id;

        if (! $resourceId) {
            return [];
        }

        return Reservation::query()
            ->where('resource_id', $resourceId)
            ->where('start', '>=', $info->start)
            ->where('end', '<=', $info->end)
            ->with(['service', 'user']);
    }
}
