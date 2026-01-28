<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Location;
use App\Models\Resource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
        $this->loadStagingData();
    }

    public function test_can_list_resources(): void
    {
        $response = $this->getJson('/api/v1/resources');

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

    public function test_can_filter_resources_by_location(): void
    {
        $location = Location::first();
        if ($location) {
            $response = $this->getJson("/api/v1/resources?location_id={$location->id}");

            $response->assertStatus(200);
            $data = $response->json();
            if (count($data) > 0) {
                $this->assertEquals($location->id, $data[0]['location_id']);
            }
        }
    }

    public function test_can_filter_resources_by_resource_type(): void
    {
        $resource = Resource::first();
        if ($resource && $resource->resource_type_id) {
            $response = $this->getJson("/api/v1/resources?resource_type_id={$resource->resource_type_id}");

            $response->assertStatus(200);
            $data = $response->json();
            if (count($data) > 0) {
                $this->assertEquals($resource->resource_type_id, $data[0]['resource_type_id']);
            }
        }
    }

    public function test_can_show_specific_resource(): void
    {
        $resource = Resource::first();
        if ($resource) {
            $response = $this->getJson("/api/v1/resources/{$resource->id}");

            $response->assertStatus(200);
            $response->assertJson([
                'id' => $resource->id,
            ]);
            $response->assertJsonStructure([
                'id',
                'name',
                'location_id',
                'is_active',
                'resource_type',
                'location',
                'user',
                'schedules',
            ]);
        }
    }

    public function test_show_returns_404_for_nonexistent_resource(): void
    {
        $response = $this->getJson('/api/v1/resources/99999');

        $response->assertStatus(404);
    }

    public function test_list_only_shows_active_resources(): void
    {
        $response = $this->getJson('/api/v1/resources');

        $response->assertStatus(200);
        $data = $response->json();
        foreach ($data as $resource) {
            $this->assertTrue($resource['is_active']);
        }
    }
}
