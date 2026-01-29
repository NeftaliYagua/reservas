<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->resource = Resource::factory()->create();
        $this->service = Service::factory()->create(['duration' => 60]);
        Schedule::factory()->for($this->resource)->forDay(now()->addDay()->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
    }

    public function test_can_check_resource_availability(): void
    {
        $start = now()->addDay()->setTime(10, 0);
        $response = $this->getJson("/api/v1/availability/resource/{$this->resource->id}?start=".urlencode($start->toDateTimeString()).'&duration=60&capacity=1');
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertArrayHasKey('available', $data);
        $this->assertIsBool($data['available']);
    }

    public function test_can_get_available_slots_for_resource(): void
    {
        $date = now()->addDay();
        $response = $this->getJson("/api/v1/availability/resource/{$this->resource->id}/slots?date=".urlencode($date->toDateString())."&service_id={$this->service->id}");
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertArrayHasKey('slots', $data);
        $this->assertIsArray($data['slots']);
    }

    public function test_availability_check_requires_valid_resource(): void
    {
        $start = now()->addDay();
        $response = $this->getJson('/api/v1/availability/resource/99999?start='.urlencode($start->toDateTimeString()).'&duration=60');
        $response->assertStatus(404);
    }
}
