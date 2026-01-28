<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\LegalSetting;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Staging Seeder
 *
 * Seeds comprehensive test data for staging/development environment.
 * This seeder replicates the SetupWizard functionality to avoid manual registration
 * and creates a full dataset with multiple locations, resources, services, users,
 * schedules, and reservations for testing purposes.
 */
class StagingSeeder extends Seeder
{
    /**
     * Seed the application's database for staging.
     */
    public function run(): void
    {
        $this->command->info('Seeding staging database with test data...');
        $this->command->info('Replicating SetupWizard functionality...');

        // Step 1: Create superuser (same as SetupWizard)
        $superuser = User::firstOrCreate(
            ['email' => 'sudo@cortex-ia.com.co'],
            [
                'name' => 'Superusuario',
                'email' => 'sudo@cortex-ia.com.co',
                'password' => Hash::make('password'),
                'role' => UserRole::SUPERUSER,
            ]
        );

        if ($superuser->wasRecentlyCreated) {
            $this->command->info('✓ Created superuser: '.$superuser->email);
        } else {
            $this->command->info('✓ Superuser already exists: '.$superuser->email);
        }

        // Create one user per role level with @cortex-ia.com.co domain
        $roleUsers = [
            [
                'name' => 'Administrador',
                'email' => 'admin@cortex-ia.com.co',
                'role' => UserRole::ADMIN,
            ],
            [
                'name' => 'Operador',
                'email' => 'operador@cortex-ia.com.co',
                'role' => UserRole::OPERATOR,
            ],
            [
                'name' => 'Recurso Staff',
                'email' => 'recurso@cortex-ia.com.co',
                'role' => UserRole::STAFF,
            ],
            [
                'name' => 'Cliente',
                'email' => 'cliente@cortex-ia.com.co',
                'role' => UserRole::CLIENT,
            ],
        ];

        foreach ($roleUsers as $userData) {
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'email' => $userData['email'],
                    'password' => Hash::make('password'),
                    'role' => $userData['role'],
                ]
            );

            if ($user->wasRecentlyCreated) {
                $this->command->info('✓ Created '.strtolower($userData['role']->value).': '.$user->email);
            }
        }

        // Mark system as installed (same as SetupWizard)
        InstallationStatus::getInstance()->markAsInstalled($superuser);
        $this->command->info('✓ System marked as installed');

        // Step 2: Configure legal settings (same as SetupWizard)
        LegalSetting::getInstance()->updateSettings([
            'business_name' => 'Cortex IA - Staging',
            'trade_registry' => 'STAGING-123456',
            'legal_address' => 'Calle Principal 123, Bogotá, Colombia',
            'phone' => '+57 1 234 5678',
            'email' => 'contacto@cortex-ia.com.co',
            'tax_id' => '900123456-7',
        ]);
        $this->command->info('✓ Legal settings configured');

        // Step 3: Create only 2 locations (same as SetupWizard)
        // Delete all existing locations first
        Location::query()->delete();

        $locations = [
            Location::create([
                'name' => 'Sede Principal',
                'address' => 'Calle Principal 123, Bogotá',
                'timezone' => 'America/Bogota',
                'is_active' => true,
            ]),
            Location::create([
                'name' => 'Sede Norte',
                'address' => 'Avenida Norte 456, Medellín',
                'timezone' => 'America/Bogota',
                'is_active' => true,
            ]),
        ];

        $this->command->info('✓ Created '.count($locations).' locations');

        // Create diverse resource types
        $resourceTypes = [
            ResourceType::factory()->physical()->create([
                'name' => 'Cancha de Fútbol',
                'description' => 'Cancha de fútbol 11',
            ]),
            ResourceType::factory()->physical()->create([
                'name' => 'Cancha de Tenis',
                'description' => 'Cancha de tenis individual',
            ]),
            ResourceType::factory()->physical()->create([
                'name' => 'Piscina',
                'description' => 'Piscina olímpica',
            ]),
            ResourceType::factory()->human()->create([
                'name' => 'Entrenador Personal',
                'description' => 'Entrenador personal certificado',
            ]),
            ResourceType::factory()->human()->create([
                'name' => 'Instructor de Yoga',
                'description' => 'Instructor certificado de yoga',
            ]),
            ResourceType::factory()->human()->create([
                'name' => 'Fisioterapeuta',
                'description' => 'Fisioterapeuta profesional',
            ]),
        ];

        $this->command->info('✓ Created '.count($resourceTypes).' resource types');

        // Create resources for each location and type
        $resources = [];
        foreach ($locations as $location) {
            foreach ($resourceTypes as $type) {
                $count = $type->is_human ? 2 : 3;
                for ($i = 0; $i < $count; $i++) {
                    $resource = Resource::factory()
                        ->for($location)
                        ->for($type)
                        ->create([
                            'name' => $type->is_human
                                ? fake()->name()
                                : $type->name.' '.($i + 1),
                        ]);

                    if ($type->is_human) {
                        $user = User::factory()->staff()->create([
                            'name' => $resource->name,
                            'email' => strtolower(str_replace(' ', '.', $resource->name)).'@example.com',
                        ]);
                        $resource->update(['user_id' => $user->id]);
                    }

                    $resources[] = $resource;

                    // Create schedules for each resource (Monday to Friday, 9 AM to 6 PM)
                    for ($day = 1; $day <= 5; $day++) {
                        Schedule::factory()
                            ->for($resource)
                            ->forDay($day)
                            ->create([
                                'start_time' => '09:00',
                                'end_time' => '18:00',
                                'is_available' => true,
                            ]);
                    }
                }
            }
        }

        $this->command->info('✓ Created '.count($resources).' resources with schedules');

        // Create diverse services
        $services = [];
        foreach ($locations as $location) {
            $locationServices = [
                Service::factory()->for($location)->create([
                    'name' => 'Usar Cancha',
                    'description' => 'Reserva estándar para usar la cancha',
                    'duration' => 60,
                    'price' => 50000,
                    'buffer_before' => 0,
                    'buffer_after' => 10,
                ]),
                Service::factory()->for($location)->create([
                    'name' => 'Clase de Entrenamiento Personal',
                    'description' => 'Clase personalizada con entrenador',
                    'duration' => 45,
                    'price' => 80000,
                    'buffer_before' => 5,
                    'buffer_after' => 5,
                ]),
                Service::factory()->for($location)->group()->create([
                    'name' => 'Clase Grupal de Yoga',
                    'description' => 'Clase grupal de yoga',
                    'duration' => 60,
                    'price' => 30000,
                    'capacity' => 15,
                ]),
                Service::factory()->for($location)->create([
                    'name' => 'Sesión de Fisioterapia',
                    'description' => 'Sesión individual de fisioterapia',
                    'duration' => 30,
                    'price' => 60000,
                    'buffer_before' => 10,
                    'buffer_after' => 10,
                ]),
            ];
            $services = array_merge($services, $locationServices);
        }

        $this->command->info('✓ Created '.count($services).' services');

        // Create users
        $clients = User::factory(20)->client()->create();
        $operators = User::factory(3)->operator()->create();
        $admins = User::factory(2)->admin()->create();

        $this->command->info('✓ Created users: 20 clients, 3 operators, 2 admins');

        // Create reservations (past, present, and future)
        $reservationCount = 0;

        // Past reservations (completed)
        for ($i = 0; $i < 15; $i++) {
            $resource = fake()->randomElement($resources);
            $service = fake()->randomElement($services);
            $client = fake()->randomElement($clients);

            $start = now()->subDays(fake()->numberBetween(1, 30))->setTime(
                fake()->numberBetween(9, 17),
                fake()->randomElement([0, 15, 30, 45])
            );

            $end = $start->copy()
                ->addMinutes($service->buffer_before)
                ->addMinutes($service->duration)
                ->addMinutes($service->buffer_after);

            Reservation::create([
                'user_id' => $client->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'location_id' => $resource->location_id,
                'status' => ReservationStatus::COMPLETED,
                'start' => $start,
                'end' => $end,
                'client_count' => 1,
            ]);
            $reservationCount++;
        }

        // Current/upcoming reservations (confirmed)
        for ($i = 0; $i < 25; $i++) {
            $resource = fake()->randomElement($resources);
            $service = fake()->randomElement($services);
            $client = fake()->randomElement($clients);

            $start = now()->addDays(fake()->numberBetween(1, 30))->setTime(
                fake()->numberBetween(9, 17),
                fake()->randomElement([0, 15, 30, 45])
            );

            $end = $start->copy()
                ->addMinutes($service->buffer_before)
                ->addMinutes($service->duration)
                ->addMinutes($service->buffer_after);

            Reservation::create([
                'user_id' => $client->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'location_id' => $resource->location_id,
                'status' => ReservationStatus::CONFIRMED,
                'start' => $start,
                'end' => $end,
                'client_count' => 1,
            ]);
            $reservationCount++;
        }

        // Pending reservations
        for ($i = 0; $i < 10; $i++) {
            $resource = fake()->randomElement($resources);
            $service = fake()->randomElement($services);
            $client = fake()->randomElement($clients);

            $start = now()->addDays(fake()->numberBetween(1, 14))->setTime(
                fake()->numberBetween(9, 17),
                fake()->randomElement([0, 15, 30, 45])
            );

            $end = $start->copy()
                ->addMinutes($service->buffer_before)
                ->addMinutes($service->duration)
                ->addMinutes($service->buffer_after);

            Reservation::create([
                'user_id' => $client->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'location_id' => $resource->location_id,
                'status' => ReservationStatus::PENDING,
                'start' => $start,
                'end' => $end,
                'client_count' => 1,
            ]);
            $reservationCount++;
        }

        $this->command->info('✓ Created '.$reservationCount.' reservations (past, current, and pending)');
        $this->command->info('Staging seeding completed successfully!');
    }
}
