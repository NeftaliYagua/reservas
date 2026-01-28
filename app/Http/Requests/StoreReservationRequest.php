<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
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

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'resource_id.required' => 'The resource is required.',
            'resource_id.exists' => 'The selected resource does not exist.',
            'service_id.required' => 'The service is required.',
            'service_id.exists' => 'The selected service does not exist.',
            'start.required' => 'The start time is required.',
            'start.after' => 'The start time must be in the future.',
        ];
    }
}
