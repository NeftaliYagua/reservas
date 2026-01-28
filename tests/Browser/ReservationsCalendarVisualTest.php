<?php

declare(strict_types=1);

namespace Tests\Browser;

use App\Enums\ReservationStatus;
use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\Location;
use App\Models\Reservation;
use App\Models\Resource;
use App\Models\Schedule;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Carbon;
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
        $this->loadStagingData();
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

    /**
     * Load staging data for realistic test scenarios.
     */
    protected function loadStagingData(): void
    {
        $this->seed(\Database\Seeders\StagingSeeder::class);
    }

    /**
     * Create test reservations that will be visible in the calendar.
     */
    protected function createTestReservations(): void
    {
        $location = Location::first();
        $resource = Resource::first();
        $service = Service::first();
        $user = User::where('role', UserRole::CLIENT)->first();

        if (! $location || ! $resource || ! $service || ! $user) {
            return;
        }

        // Create reservations for the current month
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();
        $daysInMonth = (int) $endOfMonth->diffInDays($startOfMonth);

        // Create a few reservations spread across the month
        for ($i = 0; $i < 5; $i++) {
            $daysToAdd = rand(1, min(20, max(1, $daysInMonth)));
            $date = $startOfMonth->copy()->addDays($daysToAdd);
            $start = $date->copy()->setTime(10 + $i, 0);
            $end = $start->copy()->addHours(1);

            Reservation::create([
                'location_id' => $location->id,
                'user_id' => $user->id,
                'resource_id' => $resource->id,
                'service_id' => $service->id,
                'status' => ReservationStatus::CONFIRMED,
                'start' => $start,
                'end' => $end,
                'client_count' => 1,
            ]);
        }
    }

    public function test_operator_panel_calendar_visual(): void
    {
        $this->createTestReservations();

        $this->browse(function (Browser $browser) {
            $admin = User::where('role', UserRole::ADMIN)->first()
                ?? User::factory()->create([
                    'email' => 'admin@cortex-ia.com.co',
                    'role' => UserRole::ADMIN,
                    'password' => bcrypt('password'),
                ]);

            $browser->loginAs($admin)
                ->visit('/operator')
                ->waitFor('.fi-main-content', 10)
                // Wait for Guava Calendar to load (FullCalendar uses .fc class)
                ->waitFor('.fc', 15)
                ->pause(2000) // Wait for calendar events to load
                // Verify calendar is rendered
                ->assertPresent('.fc-calendar')
                ->assertScreenshot('operator-calendar-january-2026');
        });
    }

    public function test_operator_panel_calendar_displays_reservations(): void
    {
        $this->createTestReservations();

        $this->browse(function (Browser $browser) {
            $admin = User::where('role', UserRole::ADMIN)->first()
                ?? User::factory()->create([
                    'email' => 'admin@cortex-ia.com.co',
                    'role' => UserRole::ADMIN,
                    'password' => bcrypt('password'),
                ]);

            $browser->loginAs($admin)
                ->visit('/operator')
                ->waitFor('.fi-main-content', 10)
                ->waitFor('.fc', 15)
                ->pause(2000)
                // Verify calendar events are present (FullCalendar event elements)
                ->assertPresent('.fc-event')
                // Verify at least one event is visible
                ->assertVisible('.fc-event');
        });
    }

    public function test_resource_panel_calendar_displays_reservations(): void
    {
        $this->createTestReservations();

        $this->browse(function (Browser $browser) {
            // Get or create a resource user (STAFF role with resource_id)
            $resource = Resource::first();
            if (! $resource) {
                $this->markTestSkipped('No resource available for testing');
            }

            $resourceUser = User::where('role', UserRole::STAFF)
                ->whereNotNull('resource_id')
                ->first();

            if (! $resourceUser) {
                $resourceUser = User::factory()->create([
                    'email' => 'resource@cortex-ia.com.co',
                    'role' => UserRole::STAFF,
                    'password' => bcrypt('password'),
                    'resource_id' => $resource->id,
                ]);
            }

            $browser->loginAs($resourceUser)
                ->visit('/resource')
                ->waitFor('.fi-main-content', 10)
                ->waitFor('.fc', 15)
                ->pause(2000)
                // Verify calendar is rendered
                ->assertPresent('.fc-calendar')
                // Verify calendar events are present
                ->assertPresent('.fc-event');
        });
    }

    public function test_client_dashboard_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $client = User::where('role', UserRole::CLIENT)->first()
                ?? User::factory()->create([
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
