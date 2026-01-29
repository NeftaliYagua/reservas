<?php

namespace App\Filament\Resource\Resources\Reservations\Schemas;

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make(__('filament.Resource and Service'))
                    ->schema([
                        Select::make('resource_id')
                            ->label(__('filament.Resource'))
                            ->relationship('resource', 'name', fn (Builder $query) => $query->where('is_active', true)->where(function (Builder $q) {
                                $q->whereHas('user', fn (Builder $userQuery) => $userQuery->where('role', UserRole::STAFF->value))
                                    ->orWhereNull('user_id');
                            })->orderBy('name'))
                            ->required()
                            ->preload()
                            ->searchable()
                            ->placeholder(__('filament.Select Resource'))
                            ->helperText(__('filament.Select the resource for this reservation'))
                            ->disabled(fn () => auth()->user()?->resource?->id !== null)
                            ->dehydrated()
                            ->columnSpan(1),
                        Select::make('service_id')
                            ->label(__('filament.Service'))
                            ->relationship('service', 'name', fn (Builder $query) => $query->orderBy('name'))
                            ->required()
                            ->preload()
                            ->searchable()
                            ->placeholder(__('filament.Select Service'))
                            ->helperText(__('filament.Select the service for this reservation'))
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Fieldset::make(__('filament.Client'))
                    ->schema([
                        Select::make('user_id')
                            ->label(__('filament.Client'))
                            ->relationship('user', 'name', fn (Builder $query) => $query->where('role', UserRole::CLIENT->value)->orderBy('name'))
                            ->required()
                            ->preload()
                            ->searchable()
                            ->placeholder(__('filament.Select Client'))
                            ->helperText(__('filament.Select the client for this reservation'))
                            ->columnSpanFull(),
                    ]),

                Fieldset::make(__('filament.Timing'))
                    ->schema([
                        DateTimePicker::make('start')
                            ->label(__('filament.Start'))
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->seconds(false)
                            ->minutesStep(15)
                            ->helperText(__('filament.Select the start date and time'))
                            ->columnSpan(1),
                        DateTimePicker::make('end')
                            ->label(__('filament.End'))
                            ->required()
                            ->native(false)
                            ->displayFormat('d/m/Y H:i')
                            ->seconds(false)
                            ->minutesStep(15)
                            ->helperText(__('filament.Select the end date and time'))
                            ->afterStateUpdated(function ($state, callable $set, $get) {
                                $start = $get('start');
                                if ($start && ! $state) {
                                    $set('end', \Illuminate\Support\Carbon::parse($start)->addHour()->format('Y-m-d H:i:s'));
                                }
                            })
                            ->columnSpan(1),
                    ])
                    ->columns(2),

                Fieldset::make(__('filament.Status'))
                    ->schema([
                        ToggleButtons::make('status')
                            ->label(__('filament.Status'))
                            ->options(ReservationStatus::class)
                            ->enum(ReservationStatus::class)
                            ->required()
                            ->inline()
                            ->grouped()
                            ->columnSpanFull(),
                    ]),

                Fieldset::make(__('filament.Additional'))
                    ->schema([
                        Textarea::make('notes')
                            ->label(__('filament.notes'))
                            ->rows(4)
                            ->columnSpanFull()
                            ->placeholder(__('filament.Add any additional notes or comments'))
                            ->helperText(__('filament.Optional notes about this reservation')),
                    ]),
            ]);
    }
}
