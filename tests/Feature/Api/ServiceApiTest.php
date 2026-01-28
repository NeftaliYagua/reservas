<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Location;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
    }

    public function test_can_list_services(): void
    {
        $response = $this->getJson('/api/v1/services');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                'id',
                'name',
                'location_id',
                'is_active',
            ],
        ]);
    }

    public function test_can_filter_services_by_location(): void
    {
        $location = Location::factory()->create();
        // create services for this location and another one
        Service::factory()->for($location)->create();
        Service::factory()->create();

        $response = $this->getJson("/api/v1/services?location_id={$location->id}");

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEmpty($data);
        foreach ($data as $service) {
            $this->assertEquals($location->id, $service['location_id']);
        }
    }

    public function test_can_filter_services_by_resource_type(): void
    {
        $resourceType = \App\Models\ResourceType::factory()->create();
        Service::factory()->create(['resource_type_id' => $resourceType->id]);
        Service::factory()->create(['resource_type_id' => null]);

        $response = $this->getJson("/api/v1/services?resource_type_id={$resourceType->id}");

        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEmpty($data);
        foreach ($data as $service) {
            $this->assertEquals($resourceType->id, $service['resource_type_id']);
        }
    }

    public function test_can_show_specific_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->getJson("/api/v1/services/{$service->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'id' => $service->id,
        ]);
        $response->assertJsonStructure([
            'id',
            'name',
            'location_id',
            'is_active',
            'resource_type',
            'location',
        ]);
    }

    public function test_show_returns_404_for_nonexistent_service(): void
    {
        $response = $this->getJson('/api/v1/services/99999');

        $response->assertStatus(404);
    }

    public function test_list_only_shows_active_services(): void
    {
        $response = $this->getJson('/api/v1/services');

        $response->assertStatus(200);
        $data = $response->json();
        foreach ($data as $service) {
            $this->assertTrue($service['is_active']);
        }
    }
}
