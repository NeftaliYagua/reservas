<?php

namespace App\Filament\Resource\Resources\Schedules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class ScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = Auth::user();
        $resourceOptions = [];
        if ($user && $user->resource) {
            $resourceOptions = [$user->resource->id => $user->resource->name];
        }

        return $schema
            ->components([
                Fieldset::make(__('filament.Details'))
                    ->schema([
                        Select::make('resource_id')
                            ->label(__('filament.Resource'))
                            ->options($resourceOptions)
                            ->required()
                            ->disabled(fn () => $user && $user->resource)
                            ->default(fn () => $user?->resource?->id)
                            ->hidden(fn () => $user && $user->resource),
                        Select::make('user_id')
                            ->label(__('filament.User'))
                            ->relationship('user', 'name')
                            ->default(fn () => $user?->id)
                            ->disabled(fn () => $user !== null)
                            ->hidden(fn () => $user && $user->resource),
                        Select::make('day_of_week')
                            ->label(__('filament.day_of_week'))
                            ->options([
                                0 => __('filament.Sunday'),
                                1 => __('filament.Monday'),
                                2 => __('filament.Tuesday'),
                                3 => __('filament.Wednesday'),
                                4 => __('filament.Thursday'),
                                5 => __('filament.Friday'),
                                6 => __('filament.Saturday'),
                            ])
                            ->required(),
                    ])
                    ->columns(1),

                Fieldset::make(__('filament.Timing'))
                    ->schema([
                        TimePicker::make('start_time')
                            ->label(__('filament.start_time'))
                            ->required(),
                        TimePicker::make('end_time')
                            ->label(__('filament.end_time'))
                            ->required(),
                    ])
                    ->columns(2),

                Fieldset::make(__('filament.Availability'))
                    ->schema([
                        Toggle::make('is_available')
                            ->label(__('filament.is_available'))
                            ->required()
                            ->default(true),
                    ])
                    ->columns(1),
            ]);
    }
}
