<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ReminderType: string implements HasLabel, HasIcon, HasColor
{
    case EMAIL = 'email';
    case SMS = 'sms';
    case PUSH = 'push';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::EMAIL => 'Email',
            self::SMS => 'SMS',
            self::PUSH => 'Notificación Push',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::EMAIL => 'heroicon-m-envelope',
            self::SMS => 'heroicon-m-chat-bubble-left-right',
            self::PUSH => 'heroicon-m-bell',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::EMAIL => 'primary',
            self::SMS => 'info',
            self::PUSH => 'warning',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::EMAIL => '#3B82F6',
            self::SMS => '#06B6D4',
            self::PUSH => '#F59E0B',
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
