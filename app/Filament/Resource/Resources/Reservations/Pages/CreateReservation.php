<?php

namespace App\Filament\Resource\Resources\Reservations\Pages;

use App\Filament\Resource\Resources\Reservations\ReservationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Carbon;

class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    public function getHeading(): string
    {
        return __('filament.Create Reservation');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Filament CreateRecord calls Reservation::create() directly, so we need to normalize here
        if (isset($data['reservation_date']) && isset($data['start_time'])) {
            $data['start'] = Carbon::parse($data['reservation_date'].' '.$data['start_time'])->format('Y-m-d H:i:s');
        }

        if (isset($data['reservation_date']) && isset($data['end_time'])) {
            $data['end'] = Carbon::parse($data['reservation_date'].' '.$data['end_time'])->format('Y-m-d H:i:s');
        }

        unset($data['reservation_date'], $data['start_time'], $data['end_time']);

        return $data;
    }
}
