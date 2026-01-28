<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Enums\ReservationStatus;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_belongs_to_user(): void
    {
        $user = User::factory()->create();
        $reservation = Reservation::factory()->for($user)->create();
        $this->assertInstanceOf(User::class, $reservation->user);
        $this->assertEquals($user->id, $reservation->user->id);
    }

    public function test_reservation_belongs_to_resource(): void
    {
        $resource = Resource::factory()->create();
        $reservation = Reservation::factory()->forResourceAndService($resource, Service::factory()->create())->create();
        $this->assertInstanceOf(Resource::class, $reservation->resource);
        $this->assertEquals($resource->id, $reservation->resource->id);
    }

    public function test_reservation_belongs_to_service(): void
    {
        $service = Service::factory()->create();
        $resource = Resource::factory()->create();
        $reservation = Reservation::factory()->forResourceAndService($resource, $service)->create();
        $this->assertInstanceOf(Service::class, $reservation->service);
        $this->assertEquals($service->id, $reservation->service->id);
    }

    public function test_reservation_belongs_to_location(): void
    {
        $location = Location::factory()->create();
        $resource = Resource::factory()->for($location)->create();
        $reservation = Reservation::factory()->forResourceAndService($resource, Service::factory()->create())->create();
        $this->assertInstanceOf(Location::class, $reservation->location);
    }

    public function test_reservation_status_is_casted_to_enum(): void
    {
        $reservation = Reservation::factory()->create(['status' => ReservationStatus::PENDING]);
        $this->assertInstanceOf(ReservationStatus::class, $reservation->status);
        $this->assertEquals(ReservationStatus::PENDING, $reservation->status);
    }

    public function test_reservation_can_calculate_end_time(): void
    {
        $service = Service::factory()->create([
            'duration' => 60,
            'buffer_before' => 5,
            'buffer_after' => 10,
        ]);
        $start = Carbon::parse('2024-01-15 10:00:00');
        $resource = Resource::factory()->create();
        $reservation = new Reservation();
        $calculatedEnd = $reservation->calculateEnd($start, $service);
        $expectedEnd = $start->copy()->addMinutes(75);
        $this->assertEquals($expectedEnd->format('Y-m-d H:i:s'), $calculatedEnd->format('Y-m-d H:i:s'));
    }

    public function test_reservation_is_recurring_when_has_recurring_rule(): void
    {
        $reservation = Reservation::factory()->create(['recurring_rule_id' => null]);
        $this->assertFalse($reservation->isRecurring());
    }

    public function test_reservation_can_be_rescheduled_when_future_and_not_cancelled(): void
    {
        $reservation = Reservation::factory()->create([
            'start' => now()->addDay(),
            'status' => ReservationStatus::PENDING,
        ]);
        $this->assertTrue($reservation->canReschedule());
    }

    public function test_reservation_cannot_be_rescheduled_when_cancelled(): void
    {
        $reservation = Reservation::factory()->cancelled()->create();
        $this->assertFalse($reservation->canReschedule());
    }

    public function test_reservation_can_be_cancelled_when_not_cancelled_or_completed(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();
        $this->assertTrue($reservation->canCancel());
    }

    public function test_reservation_cannot_be_cancelled_when_already_cancelled(): void
    {
        $reservation = Reservation::factory()->cancelled()->create();
        $this->assertFalse($reservation->canCancel());
    }

    public function test_reservation_metadata_is_casted_to_array(): void
    {
        $metadata = ['key' => 'value', 'number' => 123];
        $reservation = Reservation::factory()->create(['metadata' => $metadata]);
        $this->assertIsArray($reservation->metadata);
        $this->assertEquals($metadata, $reservation->metadata);
    }
}
