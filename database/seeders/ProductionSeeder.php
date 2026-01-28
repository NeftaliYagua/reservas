<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Production Seeder
 *
 * Seeds minimal data required for production environment.
 * This seeder creates only essential data without test/demo content.
 */
class ProductionSeeder extends Seeder
{
    /**
     * Seed the application's database for production.
     */
    public function run(): void
    {
        $this->command->info('Seeding production database...');

        // Mark system as installed (required for middleware)
        $installationStatus = \App\Models\InstallationStatus::first();
        if ($installationStatus) {
            $installationStatus->update([
                'is_installed' => true,
                'installed_at' => $installationStatus->installed_at ?? now(),
            ]);
        } else {
            \App\Models\InstallationStatus::create([
                'is_installed' => true,
                'installed_at' => now(),
            ]);
        }

        $this->command->info('✓ Marked system as installed');

        // Create a default location
        $location = Location::factory()->create([
            'name' => 'Sede Principal',
            'address' => null,
            'timezone' => config('app.timezone', 'UTC'),
            'is_active' => true,
        ]);

        $this->command->info('✓ Created default location');

        // Create basic resource types
        $resourceTypes = [
            ResourceType::factory()->physical()->create([
                'name' => 'Recurso Físico',
                'description' => 'Recurso físico estándar',
            ]),
            ResourceType::factory()->human()->create([
                'name' => 'Recurso Humano',
                'description' => 'Recurso humano estándar',
            ]),
        ];

        $this->command->info('✓ Created resource types');

        // Create one example resource of each type
        foreach ($resourceTypes as $type) {
            $resource = Resource::factory()
                ->for($location)
                ->for($type)
                ->create([
                    'name' => $type->is_human ? 'Ejemplo Recurso Humano' : 'Ejemplo Recurso Físico',
                ]);

            if ($type->is_human) {
                $user = User::factory()->staff()->create([
                    'name' => $resource->name,
                    'email' => 'staff@example.com',
                ]);
                $resource->update(['user_id' => $user->id]);
            }
        }

        $this->command->info('✓ Created example resources');

        // Create one example service
        Service::factory()->for($location)->create([
            'name' => 'Servicio Ejemplo',
            'description' => 'Servicio de ejemplo para producción',
            'duration' => 60,
            'price' => 0,
            'buffer_before' => 0,
            'buffer_after' => 0,
        ]);

        $this->command->info('✓ Created example service');
        $this->command->info('Production seeding completed successfully!');
    }
}
