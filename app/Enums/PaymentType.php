<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum PaymentType: string implements HasLabel, HasIcon, HasColor
{
    case CASH = 'cash';
    case CARD = 'card';
    case TRANSFER = 'transfer';
    case ONLINE = 'online';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::CASH => 'Efectivo',
            self::CARD => 'Tarjeta',
            self::TRANSFER => 'Transferencia',
            self::ONLINE => 'Pago en línea',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::CASH => 'heroicon-m-banknotes',
            self::CARD => 'heroicon-m-credit-card',
            self::TRANSFER => 'heroicon-m-arrow-right-circle',
            self::ONLINE => 'heroicon-m-globe-alt',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::CASH => 'success',
            self::CARD => 'primary',
            self::TRANSFER => 'info',
            self::ONLINE => 'warning',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::CASH => '#10B981',
            self::CARD => '#3B82F6',
            self::TRANSFER => '#06B6D4',
            self::ONLINE => '#F59E0B',
        };
    }

    public static function getRgbColors(): array
    {
        $colors = [];
        foreach (self::cases() as $type) {
            $colors[] = $type->getRgbColor();
        }
        return $colors;
    }

    public static function getLabels(): array
    {
        $labels = [];
        foreach (self::cases() as $type) {
            $labels[] = $type->getLabel();
        }
        return $labels;
    }

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
