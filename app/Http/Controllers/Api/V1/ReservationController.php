<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Reservations', description: 'API endpoints for managing reservations')]
class ReservationController extends Controller
{
    public function __construct(
        protected ReservationService $reservationService
    ) {}

    #[OA\Get(
        path: '/api/v1/reservations',
        summary: 'List all reservations',
        tags: ['Reservations'],
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'resource_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'user_id', in: 'query', required: false, schema: new OA\Schema(type: 'integer')),
            new OA\Parameter(name: 'start_date', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
            new OA\Parameter(name: 'end_date', in: 'query', required: false, schema: new OA\Schema(type: 'string', format: 'date')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response'),
        ]
    )]
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Reservation::with(['user', 'resource', 'service', 'location']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('resource_id')) {
            $query->where('resource_id', $request->resource_id);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('start_date')) {
            $query->where('start', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('end', '<=', $request->end_date);
        }

        $reservations = $query->orderBy('start', 'desc')->paginate(15);

        return response()->json($reservations);
    }

    #[OA\Post(
        path: '/api/v1/reservations',
        summary: 'Create a new reservation',
        tags: ['Reservations'],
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
            new OA\Response(response: 400, description: 'Validation error or resource not available'),
        ]
    )]
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreReservationRequest $request): JsonResponse
    {
        try {
            $validated = $request->validated();
            $reservation = $this->reservationService->createReservation($validated);

            return response()->json($reservation->load(['user', 'resource', 'service', 'location']), 201);
        } catch (\Exception $e) {
            Log::error('Failed to create reservation', ['error' => $e->getMessage(), 'request' => $request->all()]);

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Get(
        path: '/api/v1/reservations/{id}',
        summary: 'Get a specific reservation',
        tags: ['Reservations'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Successful response'),
            new OA\Response(response: 404, description: 'Reservation not found'),
        ]
    )]
    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $reservation = Reservation::with(['user', 'resource', 'service', 'location'])->findOrFail($id);

        return response()->json($reservation);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateReservationRequest $request, string $id): JsonResponse
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $validated = $request->validated();
            $reservation->update($validated);

            return response()->json($reservation->fresh()->load(['user', 'resource', 'service', 'location']));
        } catch (\Exception $e) {
            Log::error('Failed to update reservation', ['error' => $e->getMessage(), 'id' => $id]);

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $this->reservationService->cancelReservation($reservation, 'Cancelled via API');

            return response()->json(['message' => 'Reservation cancelled successfully']);
        } catch (\Exception $e) {
            Log::error('Failed to cancel reservation', ['error' => $e->getMessage(), 'id' => $id]);

            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
