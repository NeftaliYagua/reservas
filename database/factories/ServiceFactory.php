<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Location;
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
            'name' => $this->faker->randomElement([
                'Usar Cancha',
                'Clase de Entrenamiento Personal',
                'Clase Grupal de Yoga',
                'Corte de Cabello',
                'Consulta Médica',
                'Consulta Dental',
            ]),
            'description' => $this->faker->optional()->sentence(),
            'duration' => $this->faker->randomElement([30, 45, 60, 90, 120]),
            'price' => $this->faker->randomFloat(2, 20000, 200000),
            'buffer_before' => $this->faker->randomElement([0, 5, 10]),
            'buffer_after' => $this->faker->randomElement([0, 5, 10]),
            'capacity' => 1,
            'max_advance_days' => $this->faker->optional()->randomElement([7, 14, 30, 60, 90]),
            'min_advance_hours' => $this->faker->randomElement([0, 1, 2, 4, 24]),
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
            'capacity' => $this->faker->numberBetween(5, 20),
            'name' => $this->faker->randomElement([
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
