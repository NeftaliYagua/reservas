<?php

namespace App\Filament\Resource\Resources\Schedules;

use App\Filament\Resource\Resources\Schedules\Pages\CreateSchedule;
use App\Filament\Resource\Resources\Schedules\Pages\EditSchedule;
use App\Filament\Resource\Resources\Schedules\Pages\ListSchedules;
use App\Filament\Resource\Resources\Schedules\Schemas\ScheduleForm;
use App\Filament\Resource\Resources\Schedules\Tables\SchedulesTable;
use App\Models\Schedule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function getNavigationLabel(): string
    {
        return __('filament.Schedules');
    }

    public static function getLabel(): string
    {
        return __('filament.Schedule');
    }

    public static function getPluralLabel(): string
    {
        return __('filament.Schedules');
    }

    public static function form(Schema $schema): Schema
    {
        return ScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SchedulesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSchedules::route('/'),
            'create' => CreateSchedule::route('/create'),
            'edit' => EditSchedule::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Auth::user();
        if ($user && $user->resource) {
            $query->where('resource_id', $user->resource->id);
        }

        return $query;
    }
}
