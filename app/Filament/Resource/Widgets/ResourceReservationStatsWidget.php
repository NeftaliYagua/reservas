<?php

declare(strict_types=1);

namespace App\Filament\Resource\Widgets;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class ResourceReservationStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getPollingInterval(): ?string
    {
        return '30s';
    }

    protected function getStats(): array
    {
        $user = Auth::user();
        $resourceId = $user?->resource?->id;

        if (! $resourceId) {
            return [];
        }

        $query = Reservation::where('resource_id', $resourceId);

        $total = $query->count();
        $pending = (clone $query)->where('status', ReservationStatus::PENDING)->count();
        $confirmed = (clone $query)->where('status', ReservationStatus::CONFIRMED)->count();
        $today = (clone $query)->whereDate('start', today())->count();
        $upcoming = (clone $query)->where('start', '>=', now())
            ->where('status', '!=', ReservationStatus::CANCELLED)
            ->count();
        $completed = (clone $query)->where('status', ReservationStatus::COMPLETED)->count();

        return [
            Stat::make(__('filament.Total Reservations'), $total)
                ->description(__('filament.My resource'))
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('success'),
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
        ];
    }
}
