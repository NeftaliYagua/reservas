<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Location;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'resource_type_id' => ResourceType::factory(),
            'name' => $this->faker->words(2, true),
            'description' => $this->faker->optional()->sentence(),
            'user_id' => null,
            'capacity' => 1,
            'is_active' => true,
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the resource is human (staff).
     */
    public function human(): static
    {
        return $this->state(function (array $attributes) {
            $resourceType = ResourceType::factory()->human()->create();
            $user = User::factory()->create(['role' => \App\Enums\UserRole::STAFF]);

            return [
                'resource_type_id' => $resourceType->id,
                'user_id' => $user->id,
                'name' => $user->name,
            ];
        });
    }

    /**
     * Indicate that the resource is physical.
     */
    public function physical(): static
    {
        return $this->state(function (array $attributes) {
            $resourceType = ResourceType::factory()->physical()->create();

            return [
                'resource_type_id' => $resourceType->id,
                'user_id' => null,
                'name' => $this->faker->randomElement(['Cancha 1', 'Cancha 2', 'Sala A', 'Consultorio 1']),
            ];
        });
    }

    /**
     * Indicate that the resource is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Set the capacity of the resource.
     */
    public function withCapacity(int $capacity): static
    {
        return $this->state(fn (array $attributes) => [
            'capacity' => $capacity,
        ]);
    }
}
