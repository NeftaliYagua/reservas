<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Filament\Widgets\ChartWidget;

class ReservationStatusChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected function getPollingInterval(): ?string
    {
        return '30s';
    }

    public function getHeading(): string
    {
        return __('filament.Reservations by Status');
    }

    public function getColor(): string
    {
        return 'info';
    }

    protected function getData(): array
    {
        $statuses = ReservationStatus::cases();
        $labels = [];
        $values = [];
        $colors = [];

        foreach ($statuses as $status) {
            $count = Reservation::where('status', $status)->count();
            if ($count > 0) {
                $labels[] = $status->getLabel();
                $values[] = $count;
                $colors[] = $status->getRgbColor();
            }
        }

        return [
            'datasets' => [
                [
                    'data' => $values,
                    'backgroundColor' => $colors,
                    'borderColor' => $colors,
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => true,
            'aspectRatio' => 2.5,
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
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
