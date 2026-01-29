<?php

namespace App\Filament\Resource\Resources\Reservations\Pages;

use App\Filament\Resource\Resources\Reservations\ReservationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    public function getHeading(): string
    {
        return __('filament.Create Reservation');
    }
}
