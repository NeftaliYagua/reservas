<?php

declare(strict_types=1);

namespace App\Filament\Operator\Widgets;

use App\Models\Reservation;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;

class ReservationsCalendar extends Widget
{
    protected string $view = 'filament.operator.widgets.reservations-calendar';

    protected int | string | array $columnSpan = 'full';

    public function getViewData(): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();
        $reservations = Reservation::whereBetween('start', [$start, $end])
            ->with(['resource', 'service', 'user'])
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
