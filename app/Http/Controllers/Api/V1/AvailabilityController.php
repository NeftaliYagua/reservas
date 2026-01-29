<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckAvailabilityRequest;
use App\Models\Resource;
use App\Models\Service;
use App\Services\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class AvailabilityController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {}

    /**
     * Check availability of a resource.
     */
    public function checkResource(CheckAvailabilityRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();

        $resource = Resource::findOrFail($id);
        $start = Carbon::parse($validated['start']);
        $duration = (int) $validated['duration'];
        $capacity = (int) ($validated['capacity'] ?? 1);

        $isAvailable = $this->availabilityService->checkAvailability($resource, $start, $duration, $capacity);

        return response()->json([
            'available' => $isAvailable,
            'resource_id' => $resource->id,
            'start' => $start->toIso8601String(),
            'duration' => $duration,
            'capacity' => $capacity,
        ]);
    }

    /**
     * Get available slots for a resource.
     */
    public function getSlots(CheckAvailabilityRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();
        $resource = Resource::findOrFail($id);
        $service = Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['date']);

        $slots = $this->availabilityService->getAvailableSlots($resource, $date, $service);

        return response()->json([
            'resource_id' => $resource->id,
            'service_id' => $service->id,
            'date' => $date->toDateString(),
            'slots' => $slots->map(fn ($slot) => $slot->toIso8601String()),
        ]);
    }
}
