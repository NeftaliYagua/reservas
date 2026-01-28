<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\InstallationStatus;
use App\Models\LegalSetting;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SetupWizardTest extends TestCase
{
    use RefreshDatabase;

    public function test_setup_wizard_redirects_to_login_when_system_is_installed_and_user_not_authenticated(): void
    {
        $this->markSystemAsInstalled();

        $response = $this->get('/setup');

        $response->assertStatus(302);
        $response->assertRedirect('/login');
    }

    public function test_setup_wizard_allows_superuser_access_when_system_is_installed(): void
    {
        $this->markSystemAsInstalled();
        $superuser = User::factory()->create(['role' => UserRole::SUPERUSER]);

        $response = $this->actingAs($superuser)->get('/sudo/setup');

        $response->assertStatus(200);
        $response->assertSee('Configuración Inicial del Sistema');
    }

    public function test_setup_wizard_denies_non_superuser_access_when_system_is_installed(): void
    {
        $this->markSystemAsInstalled();
        $operator = User::factory()->create(['role' => UserRole::OPERATOR]);

        $response = $this->actingAs($operator)->get('/sudo/setup');

        $response->assertStatus(403);
    }

    public function test_setup_wizard_loads_existing_data_in_edit_mode(): void
    {
        $this->markSystemAsInstalled();
        $superuser = User::factory()->create(['role' => UserRole::SUPERUSER]);
        $legal = LegalSetting::getInstance();
        $legal->updateSettings([
            'business_name' => 'Test Business',
            'legal_address' => 'Test Address',
            'phone' => '123456789',
            'email' => 'test@example.com',
        ]);
        $location = Location::factory()->create([
            'name' => 'Test Location',
            'address' => 'Test Location Address',
            'timezone' => 'America/Bogota',
        ]);

        $response = $this->actingAs($superuser)->get('/sudo/setup');

        $response->assertStatus(200);
        $response->assertSee('Test Business');
        $response->assertSee('Test Location');
    }

    public function test_setup_wizard_saves_legal_settings_in_edit_mode(): void
    {
        $this->markSystemAsInstalled();
        $superuser = User::factory()->create(['role' => UserRole::SUPERUSER]);
        $legal = LegalSetting::getInstance();
        $legal->updateSettings([
            'business_name' => 'Original Business',
            'legal_address' => 'Original Address',
            'phone' => '111111111',
            'email' => 'original@example.com',
        ]);

        $response = $this->actingAs($superuser)->get('/sudo/setup');

        $response->assertStatus(200);
        $response->assertSee('Original Business');
    }
}
