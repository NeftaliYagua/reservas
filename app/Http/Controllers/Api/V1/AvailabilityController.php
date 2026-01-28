<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckAvailabilityRequest;
use App\Models\Location;
use App\Models\Resource;
use App\Models\Service;
use App\Services\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AvailabilityController extends Controller
{
    public function __construct(
        protected AvailabilityService $availabilityService
    ) {
    }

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

    /**
     * Check availability by location.
     */
    public function checkLocation(CheckAvailabilityRequest $request, string $id): JsonResponse
    {
        $validated = $request->validated();
        $location = Location::findOrFail($id);
        $service = Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['date']);

        $resources = Resource::where('location_id', $location->id)
            ->where('is_active', true)
            ->with('resourceType')
            ->get();

        $availableResources = $resources->filter(function ($resource) use ($service, $date) {
            return $this->availabilityService->checkWithBuffers($resource, $service, $date->copy()->setTime(9, 0));
        });

        return response()->json([
            'location_id' => $location->id,
            'date' => $date->toDateString(),
            'service_id' => $service->id,
            'available_resources' => $availableResources->pluck('id'),
            'total_resources' => $resources->count(),
            'available_count' => $availableResources->count(),
        ]);
    }
}
