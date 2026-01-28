<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToWaitlistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'resource_id' => 'required|exists:resources,id',
            'service_id' => 'required|exists:services,id',
            'user_id' => 'required|exists:users,id',
            'preferred_start' => 'nullable|date',
            'preferred_end' => 'nullable|date|after:preferred_start',
            'notify_when_available' => 'nullable|boolean',
        ];
    }
}
