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
        $this->loadStagingData();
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
        $location = Location::first();
        if ($location) {
            $response = $this->getJson("/api/v1/services?location_id={$location->id}");

            $response->assertStatus(200);
            $data = $response->json();
            if (count($data) > 0) {
                $this->assertEquals($location->id, $data[0]['location_id']);
            }
        }
    }

    public function test_can_filter_services_by_resource_type(): void
    {
        $service = Service::first();
        if ($service && $service->resource_type_id) {
            $response = $this->getJson("/api/v1/services?resource_type_id={$service->resource_type_id}");

            $response->assertStatus(200);
            $data = $response->json();
            if (count($data) > 0) {
                $this->assertEquals($service->resource_type_id, $data[0]['resource_type_id']);
            }
        }
    }

    public function test_can_show_specific_service(): void
    {
        $service = Service::first();
        if ($service) {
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
