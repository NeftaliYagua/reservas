<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckAvailabilityRequest extends FormRequest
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
        $route = $this->route()?->getName();
        
        // Rules for checkResource endpoint
        if ($route && str_contains($route, 'checkResource')) {
            return [
                'start' => 'required|date',
                'duration' => 'required|integer|min:1',
                'capacity' => 'nullable|integer|min:1',
            ];
        }
        
        // Rules for getSlots endpoint
        if ($route && str_contains($route, 'getSlots')) {
            return [
                'service_id' => 'required|exists:services,id',
                'date' => 'required|date',
            ];
        }
        
        // Rules for checkLocation endpoint
        if ($route && str_contains($route, 'checkLocation')) {
            return [
                'service_id' => 'required|exists:services,id',
                'date' => 'required|date',
            ];
        }
        
        // Default rules (all fields optional for flexibility)
        return [
            'start' => 'nullable|date',
            'duration' => 'nullable|integer|min:1',
            'capacity' => 'nullable|integer|min:1',
            'resource_id' => 'nullable|exists:resources,id',
            'service_id' => 'nullable|exists:services,id',
            'date' => 'nullable|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
        ];
    }
}
