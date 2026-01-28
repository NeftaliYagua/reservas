<?php

declare(strict_types=1);

namespace App\Filament\Resource\Widgets;

use App\Models\Reservation;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ReservationsCalendar extends Widget
{
    protected string $view = 'filament.resource.widgets.reservations-calendar';

    protected int | string | array $columnSpan = 'full';

    public function getViewData(): array
    {
        $user = Auth::user();
        $resourceId = $user?->resource?->id;
        if (!$resourceId) {
            return ['calendar' => [], 'month' => now()->format('F Y')];
        }
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $reservations = Reservation::where('resource_id', $resourceId)
            ->whereBetween('start', [$start, $end])
            ->with(['service', 'user'])
            ->get()
            ->groupBy(fn ($reservation) => $reservation->start->format('Y-m-d'));
        $calendar = [];
        $current = $start->copy();
        while ($current->lte($end)) {
            $dateKey = $current->format('Y-m-d');
            $calendar[] = [
                'date' => $current->copy(),
                'day' => $current->day,
                'isToday' => $current->isToday(),
                'reservations' => $reservations->get($dateKey, collect()),
            ];
            $current->addDay();
        }
        return [
            'calendar' => $calendar,
            'month' => now()->format('F Y'),
        ];
    }
}
