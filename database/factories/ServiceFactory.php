<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Location;
use App\Models\ResourceType;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'location_id' => Location::factory(),
            'name' => fake()->randomElement([
                'Usar Cancha',
                'Clase de Entrenamiento Personal',
                'Clase Grupal de Yoga',
                'Corte de Cabello',
                'Consulta Médica',
                'Consulta Dental',
            ]),
            'description' => fake()->optional()->sentence(),
            'duration' => fake()->randomElement([30, 45, 60, 90, 120]),
            'price' => fake()->randomFloat(2, 20000, 200000),
            'buffer_before' => fake()->randomElement([0, 5, 10]),
            'buffer_after' => fake()->randomElement([0, 5, 10]),
            'capacity' => 1,
            'max_advance_days' => fake()->optional()->randomElement([7, 14, 30, 60, 90]),
            'min_advance_hours' => fake()->randomElement([0, 1, 2, 4, 24]),
            'resource_type_id' => null,
            'is_active' => true,
            'metadata' => null,
        ];
    }

    /**
     * Indicate that the service is for group bookings.
     */
    public function group(): static
    {
        return $this->state(fn (array $attributes) => [
            'capacity' => fake()->numberBetween(5, 20),
            'name' => fake()->randomElement([
                'Clase Grupal de Yoga',
                'Clase Grupal de Fitness',
                'Taller Grupal',
            ]),
        ]);
    }

    /**
     * Indicate that the service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
