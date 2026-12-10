<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Production Seeder
 *
 * A production install starts empty. The setup wizard creates the real
 * account and marks the system as installed. This seeder must not insert
 * demo catalog, demo users, or filler generated with Faker.
 */
class ProductionSeeder extends Seeder
{
    /**
     * Skip demo data so a fresh production install can use /setup.
     */
    public function run(): void
    {
        if ($this->command !== null) {
            $this->command->info('Production seed does not load demo data. Finish installation at /setup.');
        }
    }
}
