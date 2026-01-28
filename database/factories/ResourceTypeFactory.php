<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\ResourceType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ResourceType>
 */
class ResourceTypeFactory extends Factory
{
    protected $model = ResourceType::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Cancha de Fútbol',
                'Cancha de Tenis',
                'Cancha de Baloncesto',
                'Entrenador Personal',
                'Instructor de Yoga',
                'Peluquero',
                'Consultorio Médico',
                'Consultorio Dental',
            ]),
            'description' => $this->faker->optional()->sentence(),
            'is_human' => false,
        ];
    }

    /**
     * Indicate that the resource type is human.
     */
    public function human(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_human' => true,
            'name' => $this->faker->randomElement([
                'Entrenador Personal',
                'Instructor de Yoga',
                'Peluquero',
                'Médico',
                'Dentista',
                'Veterinario',
            ]),
        ]);
    }

    /**
     * Indicate that the resource type is physical.
     */
    public function physical(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_human' => false,
            'name' => $this->faker->randomElement([
                'Cancha de Fútbol',
                'Cancha de Tenis',
                'Cancha de Baloncesto',
                'Sala de Eventos',
                'Consultorio',
            ]),
        ]);
    }
}
