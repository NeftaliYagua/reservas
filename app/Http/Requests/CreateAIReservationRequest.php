<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateAIReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'location_id' => 'nullable|exists:locations,id',
            'user_id' => 'required|exists:users,id',
            'resource_id' => 'required|exists:resources,id',
            'service_id' => 'required|exists:services,id',
            'start' => 'required|date|after:now',
            'client_count' => 'nullable|integer|min:1',
            'timezone' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'metadata' => 'nullable|array',
        ];
    }
}
