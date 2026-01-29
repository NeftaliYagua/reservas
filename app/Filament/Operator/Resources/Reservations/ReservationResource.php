<?php

namespace App\Filament\Operator\Resources\Reservations;

use App\Filament\Operator\Resources\Reservations\Pages\CreateReservation;
use App\Filament\Operator\Resources\Reservations\Pages\EditReservation;
use App\Filament\Operator\Resources\Reservations\Pages\ListReservations;
use App\Filament\Operator\Resources\Reservations\Schemas\ReservationForm;
use App\Filament\Operator\Resources\Reservations\Tables\ReservationsTable;
use App\Models\Reservation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    public static function getNavigationLabel(): string
    {
        return __('filament.Reservations');
    }

    public static function getLabel(): string
    {
        return __('filament.Reservation');
    }

    public static function getPluralLabel(): string
    {
        return __('filament.Reservations');
    }

    public static function form(Schema $schema): Schema
    {
        return ReservationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReservationsTable::configure($table);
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
            'index' => ListReservations::route('/'),
            'create' => CreateReservation::route('/create'),
            'edit' => EditReservation::route('/{record}/edit'),
        ];
    }
}
