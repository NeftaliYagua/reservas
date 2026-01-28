<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateRecurringReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reservation_data' => 'required|array',
            'reservation_data.location_id' => 'nullable|exists:locations,id',
            'reservation_data.user_id' => 'required|exists:users,id',
            'reservation_data.resource_id' => 'required|exists:resources,id',
            'reservation_data.service_id' => 'required|exists:services,id',
            'reservation_data.start' => 'required|date|after:now',
            'frequency' => 'required|in:daily,weekly,monthly,yearly',
            'interval' => 'nullable|integer|min:1',
            'end_date' => 'nullable|date|after:start',
            'occurrences' => 'nullable|integer|min:1',
            'days_of_week' => 'nullable|array',
        ];
    }
}
