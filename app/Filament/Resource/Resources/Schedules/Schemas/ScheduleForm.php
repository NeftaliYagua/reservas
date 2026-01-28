<?php

namespace App\Filament\Resource\Resources\Schedules\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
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
                Select::make('resource_id')
                    ->options($resourceOptions)
                    ->required()
                    ->disabled(fn () => $user && $user->resource)
                    ->default(fn () => $user?->resource?->id),
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->default(fn () => $user?->id)
                    ->disabled(fn () => $user !== null),
                Select::make('day_of_week')
                    ->options([
                        0 => 'Sunday',
                        1 => 'Monday',
                        2 => 'Tuesday',
                        3 => 'Wednesday',
                        4 => 'Thursday',
                        5 => 'Friday',
                        6 => 'Saturday',
                    ])
                    ->required(),
                TimePicker::make('start_time')
                    ->required(),
                TimePicker::make('end_time')
                    ->required(),
                Toggle::make('is_available')
                    ->required()
                    ->default(true),
            ]);
    }
}
