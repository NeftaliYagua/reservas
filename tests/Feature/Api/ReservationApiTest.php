<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
        $this->loadStagingData();
    }

    public function test_can_list_reservations(): void
    {
        $response = $this->getJson('/api/v1/reservations');

        $response->assertStatus(200);
        // ReservationController retorna paginación, verificar estructura de paginación
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'user_id',
                    'resource_id',
                    'service_id',
                    'status',
                    'start',
                    'end',
                ],
            ],
            'current_page',
            'per_page',
            'total',
        ]);
    }

    public function test_can_filter_reservations_by_status(): void
    {
        $response = $this->getJson('/api/v1/reservations?status='.ReservationStatus::CONFIRMED->value);

        $response->assertStatus(200);
        $data = $response->json();
        // ReservationController retorna paginación, acceder a 'data'
        if (isset($data['data']) && count($data['data']) > 0) {
            $this->assertEquals(ReservationStatus::CONFIRMED->value, $data['data'][0]['status']);
        }
    }

    public function test_can_filter_reservations_by_resource_id(): void
    {
        $resource = Resource::first();
        if ($resource) {
            $response = $this->getJson("/api/v1/reservations?resource_id={$resource->id}");

            $response->assertStatus(200);
            $data = $response->json();
            // ReservationController retorna paginación, acceder a 'data'
            if (isset($data['data']) && count($data['data']) > 0) {
                $this->assertEquals($resource->id, $data['data'][0]['resource_id']);
            }
        }
    }

    public function test_can_show_specific_reservation(): void
    {
        $reservation = Reservation::first();
        if ($reservation) {
            $response = $this->getJson("/api/v1/reservations/{$reservation->id}");

            $response->assertStatus(200);
            $response->assertJson([
                'id' => $reservation->id,
            ]);
            $response->assertJsonStructure([
                'id',
                'user_id',
                'resource_id',
                'service_id',
                'status',
                'start',
                'end',
                'user',
                'resource',
                'service',
                'location',
            ]);
        }
    }

    public function test_show_returns_404_for_nonexistent_reservation(): void
    {
        $response = $this->getJson('/api/v1/reservations/99999');

        $response->assertStatus(404);
    }

    public function test_can_create_reservation(): void
    {
        $user = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();
        $resource = Resource::first();
        $service = Service::first();

        if ($resource && $service) {
            $start = now()->addDay()->setTime(10, 0);

            $response = $this->postJson('/api/v1/reservations', [
                'user_id' => $user->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'start' => $start->toDateTimeString(),
                'client_count' => 1,
            ]);

            $response->assertStatus(201);
            $response->assertJsonStructure([
                'id',
                'user_id',
                'resource_id',
                'service_id',
                'status',
                'start',
                'end',
            ]);
            $this->assertDatabaseHas('reservations', [
                'user_id' => $user->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
            ]);
        }
    }

    public function test_can_update_reservation(): void
    {
        $reservation = Reservation::first();
        if ($reservation) {
            $response = $this->putJson("/api/v1/reservations/{$reservation->id}", [
                'status' => ReservationStatus::CANCELLED->value,
            ]);

            $response->assertStatus(200);
            $this->assertDatabaseHas('reservations', [
                'id' => $reservation->id,
                'status' => ReservationStatus::CANCELLED->value,
            ]);
        }
    }

    public function test_can_delete_reservation(): void
    {
        $reservation = Reservation::first();
        if ($reservation) {
            $reservationId = $reservation->id;

            $response = $this->deleteJson("/api/v1/reservations/{$reservationId}");

            $response->assertStatus(200);
            // ReservationController::destroy() usa cancelReservation(), no elimina el registro
            // Verificar que el status cambió a CANCELLED
            $this->assertDatabaseHas('reservations', [
                'id' => $reservationId,
                'status' => ReservationStatus::CANCELLED->value,
            ]);
        }
    }

    public function test_create_reservation_requires_valid_data(): void
    {
        $response = $this->postJson('/api/v1/reservations', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['user_id', 'resource_id', 'service_id', 'start']);
    }
}
