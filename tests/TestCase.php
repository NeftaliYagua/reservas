<?php

namespace Tests;

use App\Models\InstallationStatus;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    /**
     * Set up the test environment.
     */
    protected function setUp(): void
    {
        parent::setUp();

        // RefreshDatabase runs migrations after setUp() completes,
        // so we need to mark system as installed in a way that works
        // with the migration lifecycle. We'll do it lazily when needed.
    }

    /**
     * Mark the system as installed for testing purposes.
     * Call this method in tests that need the system to be marked as installed.
     */
    protected function markSystemAsInstalled(): void
    {
        if (Schema::hasTable('installation_status')) {
            $status = InstallationStatus::first();
            if (! $status) {
                InstallationStatus::create([
                    'is_installed' => true,
                    'installed_at' => now(),
                ]);
            } else {
                $status->update([
                    'is_installed' => true,
                    'installed_at' => $status->installed_at ?? now(),
                ]);
            }
        }
    }

    /**
     * Load staging data for functional tests.
     * This ensures tests have realistic data to work with.
     */
    protected function loadStagingData(): void
    {
        $this->seed(\Database\Seeders\StagingSeeder::class);
    }
}
