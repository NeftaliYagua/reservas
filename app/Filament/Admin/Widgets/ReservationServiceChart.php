<?php

declare(strict_types=1);

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class ReservationServiceChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected function getPollingInterval(): ?string
    {
        return '30s';
    }

    public function getHeading(): string
    {
        return __('filament.Reservations by Service');
    }

    public function getColor(): string
    {
        return 'success';
    }

    protected function getData(): array
    {
        $services = DB::table('reservations')
            ->join('services', 'reservations.service_id', '=', 'services.id')
            ->select('services.name', DB::raw('count(*) as total'))
            ->groupBy('services.id', 'services.name')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        $labels = [];
        $values = [];
        $colors = [
            '#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6',
            '#EC4899', '#06B6D4', '#84CC16', '#F97316', '#6366F1',
        ];

        foreach ($services as $index => $service) {
            $labels[] = $service->name;
            $values[] = $service->total;
        }

        return [
            'datasets' => [
                [
                    'data' => $values,
                    'backgroundColor' => array_slice($colors, 0, count($values)),
                    'borderColor' => array_slice($colors, 0, count($values)),
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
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
