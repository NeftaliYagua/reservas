<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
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

        $response = $this->actingAs($superuser)->get('/admin/setup');

        $response->assertStatus(200);
        $response->assertSee('Configuración Inicial del Sistema');
    }

    public function test_setup_wizard_denies_non_superuser_access_when_system_is_installed(): void
    {
        $this->markSystemAsInstalled();
        $operator = User::factory()->create(['role' => UserRole::OPERATOR]);

        $response = $this->actingAs($operator)->get('/admin/setup');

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

        $response = $this->actingAs($superuser)->get('/admin/setup');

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

        $response = $this->actingAs($superuser)->get('/admin/setup');

        $response->assertStatus(200);
        $response->assertSee('Original Business');
    }

    public function test_setup_wizard_has_rules_method(): void
    {
        $component = new \App\Livewire\SetupWizard;

        $this->assertTrue(
            method_exists($component, 'rules'),
            'SetupWizard debe tener el método rules() para la validación de Livewire'
        );

        $rules = $component->rules();
        $this->assertIsArray($rules, 'El método rules() debe devolver un array');
    }

    public function test_setup_wizard_validation_works_for_step_1(): void
    {
        $component = new \App\Livewire\SetupWizard;
        $component->currentStep = 1;
        $component->isEditMode = false;

        $rules = $component->rules();

        $this->assertArrayHasKey('name', $rules, 'Las reglas del paso 1 deben incluir "name"');
        $this->assertArrayHasKey('email', $rules, 'Las reglas del paso 1 deben incluir "email"');
        $this->assertArrayHasKey('password', $rules, 'Las reglas del paso 1 deben incluir "password"');
    }

    public function test_setup_wizard_validation_works_for_step_2(): void
    {
        $component = new \App\Livewire\SetupWizard;
        $component->currentStep = 2;

        $rules = $component->rules();

        $this->assertArrayHasKey('business_name', $rules, 'Las reglas del paso 2 deben incluir "business_name"');
        $this->assertArrayHasKey('legal_address', $rules, 'Las reglas del paso 2 deben incluir "legal_address"');
        $this->assertArrayHasKey('phone', $rules, 'Las reglas del paso 2 deben incluir "phone"');
        $this->assertArrayHasKey('contact_email', $rules, 'Las reglas del paso 2 deben incluir "contact_email"');
    }

    public function test_setup_wizard_can_be_rendered_without_errors_when_system_not_installed(): void
    {
        // Asegurar que el sistema NO está instalado - eliminar el registro si existe
        // Allow InstallationStatus to respect the actual is_installed flag in tests
        config(['testing.allow_uninstalled' => true]);

        $instance = \App\Models\InstallationStatus::getInstance();
        if ($instance) {
            $instance->update(['is_installed' => false]);
        }

        $response = $this->get('/setup');

        $response->assertStatus(200);
        $response->assertSee('Configuración Inicial del Sistema', false);
    }

    public function test_setup_wizard_rules_method_works_with_livewire_validation(): void
    {
        $component = new \App\Livewire\SetupWizard;
        $component->mount();

        // Simular lo que Livewire hace cuando valida
        $rules = $component->rules();

        $this->assertIsArray($rules, 'rules() debe devolver un array');
        $this->assertNotEmpty($rules, 'rules() no debe devolver un array vacío cuando currentStep=1 y isEditMode=false');

        // Verificar que Livewire puede acceder al método
        $reflection = new \ReflectionClass($component);
        $method = $reflection->getMethod('rules');
        $this->assertTrue($method->isPublic(), 'El método rules() debe ser público');
        $this->assertEquals('array', $method->getReturnType()->getName(), 'El método rules() debe devolver un array');
    }
}
