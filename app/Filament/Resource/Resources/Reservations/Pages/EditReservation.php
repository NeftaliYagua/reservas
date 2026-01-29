<?php

namespace App\Filament\Resource\Resources\Reservations\Pages;

use App\Filament\Resource\Resources\Reservations\ReservationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Carbon;

class EditReservation extends EditRecord
{
    protected static string $resource = ReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Separate datetime fields for form display
        if (isset($data['start'])) {
            $start = Carbon::parse($data['start']);
            $data['reservation_date'] = $start->format('Y-m-d');
            $data['start_time'] = $start->format('H:i');
        }

        if (isset($data['end'])) {
            $end = Carbon::parse($data['end']);
            $data['end_time'] = $end->format('H:i');
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Filament EditRecord calls $record->update() directly, so we need to normalize here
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
