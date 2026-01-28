<?php

namespace App\Filament\Operator\Resources\Reservations\Schemas;

use App\Enums\ReservationStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('location_id')
                    ->relationship('location', 'name'),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('resource_id')
                    ->relationship('resource', 'name')
                    ->required(),
                Select::make('service_id')
                    ->relationship('service', 'name')
                    ->required(),
                Select::make('status')
                    ->options(ReservationStatus::class)
                    ->enum(ReservationStatus::class)
                    ->required(),
                DateTimePicker::make('start')
                    ->required(),
                DateTimePicker::make('end')
                    ->required(),
                TextInput::make('client_count')
                    ->required()
                    ->numeric()
                    ->default(1),
                Select::make('recurring_rule_id')
                    ->relationship('recurringRule', 'id'),
                Select::make('parent_reservation_id')
                    ->relationship('parentReservation', 'id'),
                TextInput::make('timezone')
                    ->required()
                    ->default('UTC'),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Textarea::make('internal_notes')
                    ->columnSpanFull(),
                KeyValue::make('metadata')
                    ->label('Metadatos')
                    ->columnSpanFull(),
            ]);
    }
}
