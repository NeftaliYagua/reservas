<?php

namespace App\Filament\Resource\Resources\Reservations\Schemas;

use App\Enums\ReservationStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.General'))
                    ->schema([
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
                            ->enum(ReservationStatus::class)
                            ->options(ReservationStatus::class)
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
                        Textarea::make('notes')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
