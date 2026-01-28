<?php

namespace App\Filament\Operator\Resources\Services\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('location_id')
                    ->relationship('location', 'name'),
                TextInput::make('name')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('duration')
                    ->required()
                    ->numeric(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('buffer_before')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('buffer_after')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('capacity')
                    ->required()
                    ->numeric()
                    ->default(1),
                TextInput::make('max_advance_days')
                    ->numeric(),
                TextInput::make('min_advance_hours')
                    ->required()
                    ->numeric()
                    ->default(0),
                Select::make('resource_type_id')
                    ->relationship('resourceType', 'name'),
                Toggle::make('is_active')
                    ->required(),
                KeyValue::make('metadata')
                    ->label('Metadatos')
                    ->columnSpanFull(),
            ]);
    }
}
