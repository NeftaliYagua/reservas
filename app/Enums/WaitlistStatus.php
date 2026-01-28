<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum WaitlistStatus: string implements HasLabel, HasIcon, HasColor
{
    case PENDING = 'pending';
    case NOTIFIED = 'notified';
    case BOOKED = 'booked';
    case CANCELLED = 'cancelled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => 'Pendiente',
            self::NOTIFIED => 'Notificado',
            self::BOOKED => 'Reservado',
            self::CANCELLED => 'Cancelado',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PENDING => 'heroicon-m-clock',
            self::NOTIFIED => 'heroicon-m-bell',
            self::BOOKED => 'heroicon-m-check-circle',
            self::CANCELLED => 'heroicon-m-x-circle',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::PENDING => 'gray',
            self::NOTIFIED => 'info',
            self::BOOKED => 'success',
            self::CANCELLED => 'danger',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::PENDING => '#6B7280',
            self::NOTIFIED => '#06B6D4',
            self::BOOKED => '#10B981',
            self::CANCELLED => '#EF4444',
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
