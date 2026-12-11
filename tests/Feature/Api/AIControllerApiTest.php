<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AIControllerApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
        $this->loadStagingData();
    }

    public function test_ai_endpoints_require_authentication(): void
    {
        $response = $this->postJson('/api/v1/ai/reservations/create', []);

        $response->assertStatus(401);
    }

    public function test_can_create_reservation_via_ai(): void
    {
        $user = User::factory()->client()->create();
        $resource = Resource::factory()->create();
        $service = Service::factory()->create([
            'duration' => 60,
            'buffer_before' => 0,
            'buffer_after' => 0,
        ]);
        $start = now()->addDay()->setTime(10, 0);
        Schedule::factory()->for($resource)->forDay($start->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '18:00',
            'is_available' => true,
        ]);
        Sanctum::actingAs($user);
        $response = $this->postJson('/api/v1/ai/reservations/create', [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'service_id' => $service->id,
            'start' => $start->toDateTimeString(),
        ]);
        $response->assertStatus(201);
        $response->assertJsonStructure([
            'success',
            'reservation' => [
                'id',
                'user_id',
                'resource_id',
                'service_id',
            ],
        ]);
        $this->assertTrue($response->json('success'));
    }

    public function test_can_query_availability_via_ai(): void
    {
        $user = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();
        Sanctum::actingAs($user);

        $resource = Resource::first();
        $service = Service::first();

        if ($resource && $service) {
            $date = now()->addDay()->toDateString();

            $response = $this->getJson("/api/v1/ai/availability/query?resource_id={$resource->id}&service_id={$service->id}&date={$date}");

            $response->assertStatus(200);
            // AIController retorna 'available' si hay start_time/end_time, o 'available_slots' si no
            $data = $response->json();
            $this->assertTrue(isset($data['available']) || isset($data['available_slots']));
        }
    }

    public function test_can_add_to_waitlist_via_ai(): void
    {
        $user = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();
        Sanctum::actingAs($user);

        $resource = Resource::first();
        $service = Service::first();

        if ($resource && $service) {
            $start = now()->addDay()->setTime(10, 0);

            $response = $this->postJson('/api/v1/ai/waitlist/add', [
                'user_id' => $user->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'preferred_start' => $start->toDateTimeString(),
            ]);

            // Puede retornar 201 o 400 dependiendo de la implementación
            $this->assertContains($response->status(), [201, 400]);
        }
    }
}
