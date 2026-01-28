<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ReservationStatus;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('+1 day', '+30 days');
        $service = Service::factory()->create();
        $end = Carbon::parse($start)
            ->addMinutes($service->buffer_before)
            ->addMinutes($service->duration)
            ->addMinutes($service->buffer_after);

        return [
            'location_id' => Location::factory(),
            'user_id' => User::factory(),
            'resource_id' => Resource::factory(),
            'service_id' => $service->id,
            'status' => ReservationStatus::PENDING,
            'start' => $start,
            'end' => $end,
            'client_count' => 1,
            'recurring_rule_id' => null,
            'parent_reservation_id' => null,
            'timezone' => 'UTC',
            'notes' => $this->faker->optional()->sentence(),
            'internal_notes' => null,
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the reservation is confirmed.
     */
    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReservationStatus::CONFIRMED,
        ]);
    }

    /**
     * Indicate that the reservation is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReservationStatus::CANCELLED,
        ]);
    }

    /**
     * Indicate that the reservation is completed.
     */
    public function completed(): static
    {
        return $this->state(function (array $attributes) {
            $start = $this->faker->dateTimeBetween('-30 days', '-1 day');
            $service = Service::find($attributes['service_id'] ?? null) ?? Service::factory()->create();
            $end = Carbon::parse($start)
                ->addMinutes($service->buffer_before)
                ->addMinutes($service->duration)
                ->addMinutes($service->buffer_after);

            return [
                'status' => ReservationStatus::COMPLETED,
                'start' => $start,
                'end' => $end,
            ];
        });
    }

    /**
     * Set the reservation for a specific resource and service.
     */
    public function forResourceAndService(Resource $resource, Service $service): static
    {
        return $this->state(function (array $attributes) use ($resource, $service) {
            $start = $this->faker->dateTimeBetween('+1 day', '+30 days');
            $end = Carbon::parse($start)
                ->addMinutes($service->buffer_before)
                ->addMinutes($service->duration)
                ->addMinutes($service->buffer_after);

            return [
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'location_id' => $resource->location_id,
                'start' => $start,
                'end' => $end,
            ];
        });
    }
}
