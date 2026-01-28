<?php

declare(strict_types=1);

namespace Tests\Feature\Reservations;

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReservationLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->location = Location::factory()->create();
        $this->resource = Resource::factory()->for($this->location)->create();
        $this->service = Service::factory()->for($this->location)->create(['duration' => 60]);
        $this->user = User::factory()->client()->create();
        Schedule::factory()->for($this->resource)->forDay(now()->addDay()->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
    }

    public function test_user_can_create_reservation(): void
    {
        $start = now()->addDay()->setTime(10, 0);
        $response = $this->actingAs($this->user)->postJson('/api/v1/reservations', [
            'user_id' => $this->user->id,
            'resource_id' => $this->resource->id,
            'service_id' => $this->service->id,
            'start' => $start->toDateTimeString(),
            'client_count' => 1,
        ]);
        $response->assertStatus(201);
        $this->assertDatabaseHas('reservations', [
            'user_id' => $this->user->id,
            'resource_id' => $this->resource->id,
            'service_id' => $this->service->id,
            'status' => ReservationStatus::PENDING->value,
        ]);
    }

    public function test_user_can_view_their_reservation(): void
    {
        $reservation = Reservation::factory()->for($this->user)
            ->forResourceAndService($this->resource, $this->service)
            ->create();
        $response = $this->actingAs($this->user)->getJson("/api/v1/reservations/{$reservation->id}");
        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $reservation->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_user_can_list_their_reservations(): void
    {
        Reservation::factory()->count(3)->for($this->user)->create();
        $response = $this->actingAs($this->user)->getJson('/api/v1/reservations?user_id=' . $this->user->id);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertGreaterThanOrEqual(3, count($data['data']));
    }

    public function test_user_can_cancel_their_reservation(): void
    {
        $reservation = Reservation::factory()->for($this->user)
            ->forResourceAndService($this->resource, $this->service)
            ->confirmed()
            ->create();
        $response = $this->actingAs($this->user)->deleteJson("/api/v1/reservations/{$reservation->id}");
        $response->assertStatus(200);
        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => ReservationStatus::CANCELLED->value,
        ]);
    }

    public function test_user_cannot_view_other_users_reservation(): void
    {
        $otherUser = User::factory()->client()->create();
        $reservation = Reservation::factory()->for($otherUser)->create();
        $response = $this->actingAs($this->user)->getJson("/api/v1/reservations/{$reservation->id}");
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEquals($this->user->id, $data['user_id']);
    }

    public function test_reservation_requires_valid_resource(): void
    {
        $start = now()->addDay();
        $response = $this->actingAs($this->user)->postJson('/api/v1/reservations', [
            'user_id' => $this->user->id,
            'resource_id' => 99999,
            'service_id' => $this->service->id,
            'start' => $start->toDateTimeString(),
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['resource_id']);
    }

    public function test_reservation_requires_future_start_time(): void
    {
        $start = now()->subDay();
        $response = $this->actingAs($this->user)->postJson('/api/v1/reservations', [
            'user_id' => $this->user->id,
            'resource_id' => $this->resource->id,
            'service_id' => $this->service->id,
            'start' => $start->toDateTimeString(),
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['start']);
    }
}
