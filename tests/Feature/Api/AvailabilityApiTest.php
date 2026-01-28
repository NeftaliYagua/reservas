<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Location;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AvailabilityApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->location = Location::factory()->create();
        $this->resource = Resource::factory()->for($this->location)->create();
        $this->service = Service::factory()->for($this->location)->create(['duration' => 60]);
        Schedule::factory()->for($this->resource)->forDay(now()->addDay()->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
    }

    public function test_can_check_resource_availability(): void
    {
        $start = now()->addDay()->setTime(10, 0);
        $response = $this->get("/api/v1/availability/resource/{$this->resource->id}", [
            'start' => $start->toDateTimeString(),
            'duration' => 60,
            'capacity' => 1,
        ]);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertArrayHasKey('available', $data);
        $this->assertIsBool($data['available']);
    }

    public function test_can_get_available_slots_for_resource(): void
    {
        $date = now()->addDay();
        $response = $this->get("/api/v1/availability/resource/{$this->resource->id}/slots", [
            'date' => $date->toDateString(),
            'service_id' => $this->service->id,
        ]);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertArrayHasKey('slots', $data);
        $this->assertIsArray($data['slots']);
    }

    public function test_can_check_location_availability(): void
    {
        $date = now()->addDay();
        $response = $this->get("/api/v1/availability/location/{$this->location->id}", [
            'date' => $date->toDateString(),
            'service_id' => $this->service->id,
        ]);
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertArrayHasKey('available_resources', $data);
        $this->assertArrayHasKey('total_resources', $data);
        $this->assertArrayHasKey('available_count', $data);
    }

    public function test_availability_check_requires_valid_resource(): void
    {
        $start = now()->addDay();
        $response = $this->get('/api/v1/availability/resource/99999', [
            'start' => $start->toDateTimeString(),
            'duration' => 60,
        ]);
        $response->assertStatus(404);
    }
}
