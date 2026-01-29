<?php

namespace App\Filament\Operator\Resources\Services\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Details'))
                    ->schema([
                        TextInput::make('name')
                            ->label(__('filament.name'))
                            ->required(),
                        Textarea::make('description')
                            ->label(__('filament.description'))
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                Fieldset::make(__('filament.Timing'))
                    ->schema([
                        TextInput::make('duration')
                            ->label(__('filament.duration'))
                            ->required()
                            ->numeric(),
                        TextInput::make('price')
                            ->label(__('filament.price'))
                            ->required()
                            ->numeric()
                            ->prefix('$'),
                        TextInput::make('buffer_before')
                            ->label(__('filament.buffer_before'))
                            ->required()
                            ->numeric()
                            ->default(0),
                        TextInput::make('buffer_after')
                            ->label(__('filament.buffer_after'))
                            ->required()
                            ->numeric()
                            ->default(0),
                    ])
                    ->columns(2),

                Fieldset::make(__('filament.Booking'))
                    ->schema([
                        TextInput::make('capacity')
                            ->label(__('filament.capacity'))
                            ->required()
                            ->numeric()
                            ->default(1),
                        TextInput::make('max_advance_days')
                            ->label(__('filament.max_advance_days'))
                            ->numeric(),
                        TextInput::make('min_advance_hours')
                            ->label(__('filament.min_advance_hours'))
                            ->required()
                            ->numeric()
                            ->default(0),
                        Select::make('resource_type_id')
                            ->label(__('filament.Resource Type'))
                            ->relationship('resourceType', 'name'),
                        Toggle::make('is_active')
                            ->label(__('filament.is_active'))
                            ->required(),
                    ])
                    ->columns(2),

                Fieldset::make(__('filament.Metadata'))
                    ->schema([
                        KeyValue::make('metadata')
                            ->label(__('filament.metadata'))
                            ->columnSpanFull(),
                    ])
                    ->columns(1),
            ]);
    }
}
