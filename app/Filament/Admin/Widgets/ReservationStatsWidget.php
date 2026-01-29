<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ReservationStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getPollingInterval(): ?string
    {
        return '30s';
    }

    protected function getStats(): array
    {
        $total = Reservation::count();
        $pending = Reservation::where('status', ReservationStatus::PENDING)->count();
        $confirmed = Reservation::where('status', ReservationStatus::CONFIRMED)->count();
        $cancelled = Reservation::where('status', ReservationStatus::CANCELLED)->count();
        $completed = Reservation::where('status', ReservationStatus::COMPLETED)->count();
        $today = Reservation::whereDate('start', today())->count();
        $upcoming = Reservation::where('start', '>=', now())
            ->where('status', '!=', ReservationStatus::CANCELLED)
            ->count();

        return [
            Stat::make(__('filament.Total Reservations'), $total)
                ->description(__('filament.All time'))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success')
                ->chart([7, 3, 4, 5, 6, 3, 5]),
            Stat::make(__('filament.Pending Reservations'), $pending)
                ->description(__('filament.Awaiting confirmation'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make(__('filament.Confirmed Reservations'), $confirmed)
                ->description(__('filament.Active bookings'))
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            Stat::make(__('filament.Today Reservations'), $today)
                ->description(__('filament.Scheduled for today'))
                ->descriptionIcon('heroicon-m-calendar')
                ->color('info'),
            Stat::make(__('filament.Upcoming Reservations'), $upcoming)
                ->description(__('filament.Future bookings'))
                ->descriptionIcon('heroicon-m-arrow-up-circle')
                ->color('primary'),
            Stat::make(__('filament.Completed Reservations'), $completed)
                ->description(__('filament.Finished'))
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
        ];
    }
}
