<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Models\Reservation;
use Filament\Widgets\ChartWidget;

class ReservationMonthlyChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected function getPollingInterval(): ?string
    {
        return '30s';
    }

    public function getHeading(): string
    {
        return __('filament.Reservations by Month');
    }

    public function getColor(): string
    {
        return 'primary';
    }

    protected function getData(): array
    {
        $months = [];
        $values = [];
        $startDate = now()->subMonths(11)->startOfMonth();

        for ($i = 0; $i < 12; $i++) {
            $month = $startDate->copy()->addMonths($i);
            $months[] = $month->translatedFormat('M Y');

            $count = Reservation::whereYear('start', $month->year)
                ->whereMonth('start', $month->month)
                ->count();

            $values[] = $count;
        }

        return [
            'datasets' => [
                [
                    'label' => __('filament.Reservations'),
                    'data' => $values,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.5)',
                    'borderColor' => 'rgb(59, 130, 246)',
                    'borderWidth' => 2,
                    'fill' => true,
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => true,
            'aspectRatio' => 3,
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => [
                        'stepSize' => 1,
                        'font' => [
                            'size' => 10,
                        ],
                    ],
                ],
                'x' => [
                    'ticks' => [
                        'font' => [
                            'size' => 10,
                        ],
                    ],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'labels' => [
                        'boxWidth' => 12,
                        'padding' => 6,
                        'font' => [
                            'size' => 10,
                        ],
                    ],
                ],
            ],
        ];
    }
}
