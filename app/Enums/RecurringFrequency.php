<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum RecurringFrequency: string implements HasLabel, HasIcon, HasColor
{
    case DAILY = 'daily';
    case WEEKLY = 'weekly';
    case MONTHLY = 'monthly';
    case YEARLY = 'yearly';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::DAILY => 'Diario',
            self::WEEKLY => 'Semanal',
            self::MONTHLY => 'Mensual',
            self::YEARLY => 'Anual',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::DAILY => 'heroicon-m-calendar-days',
            self::WEEKLY => 'heroicon-m-calendar',
            self::MONTHLY => 'carbon-calendar',
            self::YEARLY => 'carbon-calendar-heat-map',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::DAILY => 'primary',
            self::WEEKLY => 'info',
            self::MONTHLY => 'success',
            self::YEARLY => 'warning',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::DAILY => '#3B82F6',
            self::WEEKLY => '#06B6D4',
            self::MONTHLY => '#10B981',
            self::YEARLY => '#F59E0B',
        };
    }

    public static function getRgbColors(): array
    {
        $colors = [];
        foreach (self::cases() as $frequency) {
            $colors[] = $frequency->getRgbColor();
        }
        return $colors;
    }

    public static function getLabels(): array
    {
        $labels = [];
        foreach (self::cases() as $frequency) {
            $labels[] = $frequency->getLabel();
        }
        return $labels;
    }

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
