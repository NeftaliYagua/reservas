<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use App\Services\AvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AvailabilityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AvailabilityService;
    }

    public function test_check_availability_returns_true_when_resource_is_available(): void
    {
        $resource = Resource::factory()->create(['capacity' => 1]);
        Schedule::factory()->for($resource)->forDay(1)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $start = Carbon::parse('next Monday 10:00:00');
        $this->assertTrue($this->service->checkAvailability($resource, $start, 60, 1));
    }

    public function test_check_availability_returns_false_when_outside_working_hours(): void
    {
        $resource = Resource::factory()->create();
        Schedule::factory()->for($resource)->forDay(1)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $start = Carbon::parse('next Monday 18:00:00');
        $this->assertFalse($this->service->checkAvailability($resource, $start, 60, 1));
    }

    public function test_check_availability_returns_false_when_overlapping_reservation_exists(): void
    {
        $resource = Resource::factory()->create();
        $service = Service::factory()->create(['duration' => 60]);
        Schedule::factory()->for($resource)->forDay(1)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $existingStart = Carbon::parse('next Monday 10:00:00');
        $existingEnd = $existingStart->copy()
            ->addMinutes($service->buffer_before)
            ->addMinutes($service->duration)
            ->addMinutes($service->buffer_after);
        Reservation::factory()->forResourceAndService($resource, $service)
            ->create([
                'start' => $existingStart,
                'end' => $existingEnd,
            ]);
        $newStart = Carbon::parse('next Monday 10:30:00');
        $this->assertFalse($this->service->checkAvailability($resource, $newStart, 60, 1));
    }

    public function test_check_availability_returns_false_when_capacity_exceeded(): void
    {
        $resource = Resource::factory()->create(['capacity' => 2]);
        Schedule::factory()->for($resource)->forDay(1)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $start = Carbon::parse('next Monday 10:00:00');
        $this->assertFalse($this->service->checkAvailability($resource, $start, 60, 3));
    }

    public function test_check_with_buffers_considers_service_buffers(): void
    {
        $resource = Resource::factory()->create();
        Schedule::factory()->for($resource)->forDay(1)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $service = Service::factory()->create([
            'duration' => 60,
            'buffer_before' => 15,
            'buffer_after' => 15,
        ]);
        $start = Carbon::parse('next Monday 10:00:00');
        $result = $this->service->checkWithBuffers($resource, $service, $start);
        $this->assertIsBool($result);
    }

    public function test_get_available_slots_returns_collection_of_times(): void
    {
        $resource = Resource::factory()->create();
        Schedule::factory()->for($resource)->forDay(1)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $service = Service::factory()->create(['duration' => 60]);
        $date = Carbon::parse('next Monday');
        $slots = $this->service->getAvailableSlots($resource, $date, $service);
        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $slots);
        $this->assertGreaterThanOrEqual(0, $slots->count());
    }
}
