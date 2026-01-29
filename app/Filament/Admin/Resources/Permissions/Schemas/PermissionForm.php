<?php

namespace App\Filament\Admin\Resources\Permissions\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Details'))
                    ->schema([
                        Select::make('user_id')
                            ->label(__('filament.operator'))
                            ->relationship('user', 'name', fn (Builder $query) => $query->where('role', UserRole::OPERATOR->value))
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('resource')
                            ->label(__('filament.resource'))
                            ->options([
                                'Reservaciones' => 'Reservaciones',
                                'Usuarios' => 'Usuarios',
                                'Recursos' => 'Recursos',
                                'Servicios' => 'Servicios',
                            ])
                            ->required()
                            ->searchable(),
                    ])
                    ->columns(2),
                Fieldset::make(__('filament.Actions'))
                    ->schema([
                        Toggle::make('lista')
                            ->label(__('filament.lista'))
                            ->default(false)
                            ->inline(false),
                        Toggle::make('masivo')
                            ->label(__('filament.masivo'))
                            ->default(false)
                            ->inline(false),
                        Toggle::make('crear')
                            ->label(__('filament.crear'))
                            ->default(false)
                            ->inline(false),
                        Toggle::make('leer')
                            ->label(__('filament.leer'))
                            ->default(false)
                            ->inline(false),
                        Toggle::make('editar')
                            ->label(__('filament.editar'))
                            ->default(false)
                            ->inline(false),
                        Toggle::make('eliminar')
                            ->label(__('filament.eliminar'))
                            ->default(false)
                            ->inline(false),
                    ])
                    ->columns(3),
            ]);
    }
}
