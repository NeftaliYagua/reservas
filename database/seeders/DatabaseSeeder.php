<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Database Seeder
 *
 * Main seeder that delegates to environment-specific seeders.
 * Automatically detects the environment and uses the appropriate seeder:
 * - Production: ProductionSeeder (no demo data; setup wizard finishes install)
 * - Staging/Local/Development/Testing: StagingSeeder (comprehensive test data)
 *
 * Note: StagingSeeder is used for both staging and testing environments
 * to provide comprehensive data for QA and automated testing.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $environment = config('app.env', 'production');

        if ($environment === 'production') {
            $this->call(ProductionSeeder::class);
        } else {
            // staging, local, development, testing
            // StagingSeeder proporciona datos completos para QA y testing
            $this->call(StagingSeeder::class);
        }
    }
}
