<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\FileUpload;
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
                        FileUpload::make('avatar')
                            ->label(__('filament.avatar'))
                            ->image()
                            ->avatar()
                            ->directory('avatars')
                            ->disk('public')
                            ->maxSize(2048)
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                null,
                                '1:1',
                            ])
                            ->columnSpanFull()
                            ->alignCenter(),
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
                            ->options(function ($record) {
                                $allowedRoles = collect(UserRole::cases())
                                    ->filter(fn (UserRole $role) => $role !== UserRole::SUPERUSER)
                                    ->mapWithKeys(fn (UserRole $role) => [$role->value => $role->getLabel()])
                                    ->toArray();

                                if ($record && $record->role === UserRole::SUPERUSER) {
                                    $allowedRoles[UserRole::SUPERUSER->value] = UserRole::SUPERUSER->getLabel();
                                }

                                return $allowedRoles;
                            })
                            ->enum(UserRole::class)
                            ->grouped()
                            ->required()
                            ->disabled(fn ($value, $record) => $value === UserRole::SUPERUSER->value || ($record && $record->role === UserRole::SUPERUSER))
                            ->helperText(fn ($record) => $record && $record->role === UserRole::SUPERUSER
                                ? __('filament.superuser_role_cannot_be_changed')
                                : __('filament.role_change_warning'))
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

    public static function clientForm(): array
    {
        return [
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
                        ->required()
                        ->minLength(8)
                        ->maxLength(200),
                    Toggle::make('status')
                        ->label(__('filament.status'))
                        ->default(true)
                        ->inline(false)
                        ->live(),
                ])
                ->columns(1),
        ];
    }
}
