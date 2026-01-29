<?php

namespace App\Filament\Operator\Resources\Reservations\Schemas;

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
                            ->required()
                            ->label(__('filament.User')),
                        Select::make('resource_id')
                            ->relationship('resource', 'name')
                            ->required()
                            ->label(__('filament.Resource')),
                        Select::make('service_id')
                            ->relationship('service', 'name')
                            ->required()
                            ->label(__('filament.Service')),
                        Select::make('status')
                            ->options(ReservationStatus::class)
                            ->enum(ReservationStatus::class)
                            ->required()
                            ->label(__('filament.Status')),
                        DateTimePicker::make('start')
                            ->required()
                            ->label(__('filament.Start'))
                            ->columnSpan(6),
                        DateTimePicker::make('end')
                            ->required()
                            ->label(__('filament.End'))
                            ->columnSpan(6),
                        TextInput::make('client_count')
                            ->required()
                            ->numeric()
                            ->default(1)
                            ->label(__('filament.Client count'))
                            ->columnSpan(2),
                        Select::make('recurring_rule_id')
                            ->relationship('recurringRule', 'id')
                            ->label(__('filament.Recurring rule')),
                        Textarea::make('notes')
                            ->columnSpanFull()
                            ->label(__('filament.notes')),
                    ])
                    ->columns(2),
            ]);
    }
}
