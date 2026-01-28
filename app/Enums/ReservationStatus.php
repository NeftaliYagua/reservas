<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ReservationStatus: string implements HasLabel, HasIcon, HasColor
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case CANCELLED = 'cancelled';
    case COMPLETED = 'completed';
    case NO_SHOW = 'no_show';
    case RESCHEDULED = 'rescheduled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => 'Pendiente',
            self::CONFIRMED => 'Confirmada',
            self::CANCELLED => 'Cancelada',
            self::COMPLETED => 'Completada',
            self::NO_SHOW => 'No se presentó',
            self::RESCHEDULED => 'Reprogramada',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PENDING => 'carbon-intent-request-create',
            self::CONFIRMED => 'heroicon-m-check-circle',
            self::CANCELLED => 'heroicon-m-x-circle',
            self::COMPLETED => 'heroicon-m-check-badge',
            self::NO_SHOW => 'heroicon-m-hand-thumb-down',
            self::RESCHEDULED => 'heroicon-s-clock',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::CONFIRMED => 'primary',
            self::CANCELLED => 'danger',
            self::COMPLETED => 'success',
            self::NO_SHOW => 'warning',
            self::RESCHEDULED => 'info',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::PENDING => '#6B7280',
            self::CONFIRMED => '#3B82F6',
            self::CANCELLED => '#EF4444',
            self::COMPLETED => '#10B981',
            self::NO_SHOW => '#F59E0B',
            self::RESCHEDULED => '#06B6D4',
        };
    }

    public static function getRgbColors(): array
    {
        $colors = [];
        foreach (self::cases() as $status) {
            $colors[] = $status->getRgbColor();
        }
        return $colors;
    }

    public static function getLabels(): array
    {
        $labels = [];
        foreach (self::cases() as $status) {
            $labels[] = $status->getLabel();
        }
        return $labels;
    }

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
