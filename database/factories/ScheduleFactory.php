<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Resource;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Schedule>
 */
class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'resource_id' => Resource::factory(),
            'user_id' => null,
            'day_of_week' => $this->faker->numberBetween(0, 6),
            'start_time' => $this->faker->time('08:00', '10:00'),
            'end_time' => $this->faker->time('17:00', '20:00'),
            'is_available' => true,
        ];
    }

    /**
     * Indicate that the schedule is for a specific day.
     */
    public function forDay(int $dayOfWeek): static
    {
        return $this->state(fn (array $attributes) => [
            'day_of_week' => $dayOfWeek,
        ]);
    }

    /**
     * Indicate that the schedule is unavailable.
     */
    public function unavailable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_available' => false,
        ]);
    }

    /**
     * Set schedule for a human resource (user).
     */
    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
            'resource_id' => $user->resource?->id ?? Resource::factory()->human()->create(['user_id' => $user->id])->id,
        ]);
    }
}
