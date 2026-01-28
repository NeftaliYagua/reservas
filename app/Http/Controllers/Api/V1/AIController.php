<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddToWaitlistRequest;
use App\Http\Requests\CreateAIReservationRequest;
use App\Http\Requests\CreateRecurringReservationRequest;
use App\Http\Requests\QueryAvailabilityRequest;
use App\Models\RecurringRule;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'AI Assistant', description: 'API endpoints for AI assistant integration')]
class AIController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService,
        protected AvailabilityService $availabilityService
    ) {
    }

    #[OA\Post(
        path: '/api/v1/ai/reservations/create',
        summary: 'Create reservation via AI assistant',
        tags: ['AI Assistant'],
        security: [['sanctum' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['user_id', 'resource_id', 'service_id', 'start'],
                properties: [
                    new OA\Property(property: 'location_id', type: 'integer', nullable: true),
                    new OA\Property(property: 'user_id', type: 'integer'),
                    new OA\Property(property: 'resource_id', type: 'integer'),
                    new OA\Property(property: 'service_id', type: 'integer'),
                    new OA\Property(property: 'start', type: 'string', format: 'date-time'),
                    new OA\Property(property: 'client_count', type: 'integer', nullable: true),
                    new OA\Property(property: 'timezone', type: 'string', nullable: true),
                    new OA\Property(property: 'notes', type: 'string', nullable: true),
                    new OA\Property(property: 'metadata', type: 'object', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Reservation created successfully'),
            new OA\Response(response: 400, description: 'Error creating reservation'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    /**
     * Create reservation optimized for IA.
     */
    public function createReservation(CreateAIReservationRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $reservation = $this->reservationService->createReservation($validated);

            return response()->json([
                'success' => true,
                'reservation' => $reservation->load(['user', 'resource', 'service', 'location']),
            ], 201);
        } catch (\Exception $e) {
            Log::error('IA reservation creation failed', ['error' => $e->getMessage(), 'request' => $request->all()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Query availability for IA.
     */
    public function queryAvailability(QueryAvailabilityRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $resource = \App\Models\Resource::findOrFail($validated['resource_id']);
        $service = \App\Models\Service::findOrFail($validated['service_id']);
        $date = Carbon::parse($validated['date']);

        if (isset($validated['start_time']) && isset($validated['end_time'])) {
            $start = $date->copy()->setTimeFromTimeString($validated['start_time']);
            $isAvailable = $this->availabilityService->checkWithBuffers($resource, $service, $start);

            return response()->json([
                'available' => $isAvailable,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'datetime' => $start->toIso8601String(),
            ]);
        }

        $slots = $this->availabilityService->getAvailableSlots($resource, $date, $service);

        return response()->json([
            'resource_id' => $resource->id,
            'service_id' => $service->id,
            'date' => $date->toDateString(),
            'available_slots' => $slots->map(fn ($slot) => $slot->toIso8601String()),
            'count' => $slots->count(),
        ]);
    }

    /**
     * Create recurring reservations for IA.
     */
    public function createRecurring(CreateRecurringReservationRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();

            $rule = \App\Models\RecurringRule::create([
                'frequency' => $validated['frequency'],
                'interval' => $validated['interval'] ?? 1,
                'end_date' => isset($validated['end_date']) ? Carbon::parse($validated['end_date']) : null,
                'occurrences' => $validated['occurrences'] ?? null,
                'days_of_week' => $validated['days_of_week'] ?? null,
            ]);

            $reservations = $this->reservationService->createRecurring($rule, $validated['reservation_data']);

            return response()->json([
                'success' => true,
                'recurring_rule_id' => $rule->id,
                'reservations_created' => $reservations->count(),
                'reservations' => $reservations->load(['user', 'resource', 'service', 'location']),
            ], 201);
        } catch (\Exception $e) {
            Log::error('IA recurring reservation creation failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Add to waitlist for IA.
     */
    public function addToWaitlist(AddToWaitlistRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();

            $waitlist = $this->reservationService->addToWaitlist($validated);

            return response()->json([
                'success' => true,
                'waitlist' => $waitlist->load(['user', 'resource', 'service']),
            ], 201);
        } catch (\Exception $e) {
            Log::error('IA waitlist addition failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 400);
        }
    }
}
