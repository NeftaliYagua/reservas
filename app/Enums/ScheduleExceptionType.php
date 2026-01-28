<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ScheduleExceptionType: string implements HasLabel, HasIcon, HasColor
{
    case VACATION = 'vacation';
    case BREAK = 'break';
    case CLOSURE = 'closure';
    case CUSTOM = 'custom';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::VACATION => 'Vacaciones',
            self::BREAK => 'Descanso',
            self::CLOSURE => 'Cierre',
            self::CUSTOM => 'Personalizado',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::VACATION => 'heroicon-m-sun',
            self::BREAK => 'heroicon-m-coffee',
            self::CLOSURE => 'heroicon-m-lock-closed',
            self::CUSTOM => 'heroicon-m-cog-6-tooth',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::VACATION => 'success',
            self::BREAK => 'info',
            self::CLOSURE => 'danger',
            self::CUSTOM => 'gray',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::VACATION => '#10B981',
            self::BREAK => '#06B6D4',
            self::CLOSURE => '#EF4444',
            self::CUSTOM => '#6B7280',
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
