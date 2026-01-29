<?php

declare(strict_types=1);

namespace App\Filament\Operator\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Account'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('filament.name'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label(__('filament.email_address'))
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(255),
                        TextInput::make('password')
                            ->label(__('filament.password'))
                            ->password()
                            ->autocomplete(false)
                            ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->minLength(8)
                            ->maxLength(200),
                        ToggleButtons::make('role')
                            ->label(__('filament.role'))
                            ->options(UserRole::class)
                            ->grouped()
                            ->required()
                            ->helperText(__('filament.role_change_warning'))
                            ->live(),
                        Toggle::make('status')
                            ->label(__('filament.status'))
                            ->default(true)
                            ->inline(false)
                            ->live(),
                    ])
                    ->columns(1),
            ]);
    }
}
