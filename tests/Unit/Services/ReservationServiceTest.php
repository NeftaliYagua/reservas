<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\ReservationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ReservationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $availabilityService = new AvailabilityService;
        $this->service = new ReservationService($availabilityService);
    }

    public function test_create_reservation_successfully(): void
    {
        $resource = Resource::factory()->create();
        $service = Service::factory()->create(['duration' => 60]);
        $user = User::factory()->create();
        Schedule::factory()->for($resource)->forDay(now()->addDay()->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $start = now()->addDay()->setTime(10, 0);
        $data = [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'service_id' => $service->id,
            'start' => $start->toDateTimeString(),
        ];
        $reservation = $this->service->createReservation($data);
        $this->assertInstanceOf(Reservation::class, $reservation);
        $this->assertEquals($user->id, $reservation->user_id);
        $this->assertEquals($resource->id, $reservation->resource_id);
        $this->assertEquals($service->id, $reservation->service_id);
        $this->assertEquals(ReservationStatus::PENDING, $reservation->status);
    }

    public function test_create_reservation_throws_exception_when_not_available(): void
    {
        $resource = Resource::factory()->create();
        $service = Service::factory()->create();
        $user = User::factory()->create();
        $start = now()->addDay();
        $data = [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'service_id' => $service->id,
            'start' => $start->toDateTimeString(),
        ];
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Resource is not available at the selected time');
        $this->service->createReservation($data);
    }

    public function test_create_reservation_accepts_separated_date_time_fields(): void
    {
        $resource = Resource::factory()->create();
        $service = Service::factory()->create(['duration' => 60]);
        $user = User::factory()->create();
        Schedule::factory()->for($resource)->forDay(now()->addDay()->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $date = now()->addDay();
        $data = [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'service_id' => $service->id,
            'reservation_date' => $date->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
        ];
        $reservation = $this->service->createReservation($data);
        $this->assertInstanceOf(Reservation::class, $reservation);
        $this->assertEquals($user->id, $reservation->user_id);
        $this->assertEquals($resource->id, $reservation->resource_id);
        $this->assertEquals($service->id, $reservation->service_id);
        $this->assertEquals(ReservationStatus::PENDING, $reservation->status);
        $this->assertEquals($date->format('Y-m-d'), $reservation->start->format('Y-m-d'));
        $this->assertEquals('10:00', $reservation->start->format('H:i'));
    }

    public function test_cancel_reservation_successfully(): void
    {
        $reservation = Reservation::factory()->confirmed()->create();
        $cancelled = $this->service->cancelReservation($reservation, 'Test cancellation');
        $this->assertEquals(ReservationStatus::CANCELLED, $cancelled->status);
        $this->assertStringContainsString('Test cancellation', $cancelled->notes);
    }

    public function test_reschedule_reservation_successfully(): void
    {
        $resource = Resource::factory()->create();
        $service = Service::factory()->create([
            'duration' => 60,
            'buffer_before' => 0,
            'buffer_after' => 0,
        ]);
        $originalStart = now()->addDay()->setTime(10, 0);
        Schedule::factory()->for($resource)->forDay($originalStart->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $existingEnd = $originalStart->copy()
            ->addMinutes($service->buffer_before)
            ->addMinutes($service->duration)
            ->addMinutes($service->buffer_after);
        $reservation = Reservation::factory()->forResourceAndService($resource, $service)
            ->create([
                'start' => $originalStart,
                'end' => $existingEnd,
                'status' => ReservationStatus::CONFIRMED,
            ]);
        $newStart = now()->addDays(2)->setTime(14, 0);
        Schedule::factory()->for($resource)->forDay($newStart->dayOfWeek)->create([
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_available' => true,
        ]);
        $rescheduled = $this->service->rescheduleReservation($reservation, $newStart);
        $this->assertInstanceOf(Reservation::class, $rescheduled);
        $this->assertEquals(ReservationStatus::RESCHEDULED, $rescheduled->status);
        $this->assertEquals($newStart->format('Y-m-d H:i'), $rescheduled->start->format('Y-m-d H:i'));
        $this->assertEquals(ReservationStatus::CANCELLED, $reservation->fresh()->status);
    }
}
