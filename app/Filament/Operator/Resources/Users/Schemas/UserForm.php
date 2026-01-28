<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Split;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Split::make([
                    Section::make([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Correo')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(255),
                        TextInput::make('password')
                            ->label('Contraseña')
                            ->password()
                            ->autocomplete(false)
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(200),
                        ToggleButtons::make('role')
                            ->label('Rol')
                            ->options(UserRole::class)
                            ->grouped()
                            ->required()
                            ->helperText('Advertencia: Cambiar el rol afectará los permisos del usuario')
                            ->live(),
                    ]),
                    Section::make([
                        Toggle::make('status')
                            ->label('Estado')
                            ->default(true)
                            ->inline(false)
                            ->live(),
                    ])->grow(false),
                ])->columnSpanFull(),
            ]);
    }
}
