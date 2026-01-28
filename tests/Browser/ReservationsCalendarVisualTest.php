<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Schema;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ReservationsCalendarVisualTest extends DuskTestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
    }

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

    public function test_operator_panel_calendar_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::factory()->create([
                'email' => 'admin@cortex-ia.com.co',
                'role' => UserRole::ADMIN,
                'password' => bcrypt('password'),
            ]);

            $browser->loginAs($admin)
                ->visit('/operator')
                ->waitFor('.fi-main-content', 10)
                ->pause(1000) // Wait for calendar to load
                ->assertScreenshot('operator-calendar-january-2026');
        });
    }

    public function test_client_dashboard_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $client = User::factory()->create([
                'email' => 'cliente@cortex-ia.com.co',
                'role' => UserRole::CLIENT,
                'password' => bcrypt('password'),
            ]);

            $browser->loginAs($client)
                ->visit('/client/dashboard')
                ->waitFor('.fi-main-content', 10)
                ->pause(1000)
                ->assertScreenshot('client-dashboard');
        });
    }
}
