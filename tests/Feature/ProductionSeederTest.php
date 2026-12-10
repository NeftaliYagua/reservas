<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductionSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Start from the migration row: a fresh install is not installed.
     */
    protected function setUp(): void
    {
        parent::setUp();
        config(['testing.allow_uninstalled' => true]);
        $status = InstallationStatus::query()->first();
        if ($status !== null) {
            $status->update([
                'is_installed' => false,
                'installed_at' => null,
                'installed_by' => null,
            ]);
        }
    }

    /**
     * A production install must not insert demo catalog or accounts.
     */
    public function test_production_seeder_does_not_create_demo_records(): void
    {
        $this->seed(ProductionSeeder::class);
        $this->assertSame(0, User::query()->count());
        $this->assertSame(0, ResourceType::query()->count());
        $this->assertSame(0, Resource::query()->count());
        $this->assertSame(0, Service::query()->count());
    }

    /**
     * Fresh production stays uninstalled so /setup can create the real account.
     */
    public function test_production_seeder_keeps_setup_wizard_available_on_fresh_install(): void
    {
        $this->seed(ProductionSeeder::class);
        $status = InstallationStatus::query()->first();
        $this->assertNotNull($status);
        $this->assertFalse($status->is_installed);
        $this->withoutVite();
        $this->get('/setup')->assertOk();
    }

    /**
     * Redeploying must not wipe an installation the setup wizard already finished.
     */
    public function test_production_seeder_preserves_existing_installation(): void
    {
        $user = User::factory()->create([
            'role' => UserRole::SUPERUSER,
        ]);
        InstallationStatus::getInstance()->markAsInstalled($user);
        $this->seed(ProductionSeeder::class);
        $status = InstallationStatus::query()->first();
        $this->assertNotNull($status);
        $this->assertTrue($status->is_installed);
        $this->assertSame(1, User::query()->count());
        $this->assertSame(0, ResourceType::query()->count());
    }
}
