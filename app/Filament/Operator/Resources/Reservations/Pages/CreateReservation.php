<?php

namespace App\Filament\Operator\Resources\Reservations\Pages;

use App\Filament\Operator\Resources\Reservations\ReservationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;
}
