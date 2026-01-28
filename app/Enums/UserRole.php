<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel, HasIcon, HasColor
{
    case CLIENT = 'client';
    case STAFF = 'staff';
    case OPERATOR = 'operator';
    case ADMIN = 'admin';
    case SUPERUSER = 'superuser';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::CLIENT => 'Cliente',
            self::STAFF => 'Recurso',
            self::OPERATOR => 'Operador',
            self::ADMIN => 'Administrador',
            self::SUPERUSER => 'Superusuario',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::CLIENT => 'heroicon-m-user',
            self::STAFF => 'heroicon-m-user-circle',
            self::OPERATOR => 'heroicon-m-cog-6-tooth',
            self::ADMIN => 'heroicon-m-shield-check',
            self::SUPERUSER => 'heroicon-m-key',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::CLIENT => 'gray',
            self::STAFF => 'info',
            self::OPERATOR => 'primary',
            self::ADMIN => 'warning',
            self::SUPERUSER => 'danger',
        };
    }

    public function getRgbColor(): string
    {
        return match ($this) {
            self::CLIENT => '#6B7280',
            self::STAFF => '#06B6D4',
            self::OPERATOR => '#3B82F6',
            self::ADMIN => '#F59E0B',
            self::SUPERUSER => '#EF4444',
        };
    }

    public static function getRgbColors(): array
    {
        $colors = [];
        foreach (self::cases() as $role) {
            $colors[] = $role->getRgbColor();
        }
        return $colors;
    }

    public static function getLabels(): array
    {
        $labels = [];
        foreach (self::cases() as $role) {
            $labels[] = $role->getLabel();
        }
        return $labels;
    }

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
