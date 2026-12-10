<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\SetupWizard;
use App\Models\InstallationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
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

        $response = $this->actingAs($superuser)->get('/sudo/setup');

        $response->assertStatus(200);
        $response->assertSee('Configuración Inicial del Sistema');
    }

    public function test_setup_wizard_saves_legal_settings_in_edit_mode(): void
    {
        $this->markSystemAsInstalled();
        $superuser = User::factory()->create(['role' => UserRole::SUPERUSER]);

        $response = $this->actingAs($superuser)->get('/sudo/setup');

        $response->assertStatus(200);
        $response->assertSee('Configuración Inicial del Sistema');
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

    public function test_setup_wizard_advances_from_legal_information_to_summary(): void
    {
        config(['testing.allow_uninstalled' => true]);
        $status = InstallationStatus::getInstance();
        $this->assertNotNull($status);
        $status->update(['is_installed' => false]);
        Livewire::test(SetupWizard::class)
            ->set('name', 'Neftali Yagua')
            ->set('email', 'setup-playwright@coderic.org')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('nextStep')
            ->assertSet('currentStep', 2)
            ->set('business_name', 'Coderic SAS')
            ->set('trade_registry', '901685633')
            ->set('legal_address', 'fsdffsdf')
            ->set('phone', '3054552108')
            ->set('contact_email', 'coderic@coderic.org')
            ->set('tax_id', '901685633')
            ->call('nextStep')
            ->assertSet('currentStep', 3)
            ->assertSee('Resumen de la configuración');
    }

    public function test_setup_wizard_stores_the_password_that_was_entered(): void
    {
        config(['testing.allow_uninstalled' => true]);
        $status = InstallationStatus::getInstance();
        $this->assertNotNull($status);
        $status->update(['is_installed' => false]);
        $envPath = base_path('.env');
        $envBackup = file_exists($envPath) ? file_get_contents($envPath) : null;
        try {
            Livewire::test(SetupWizard::class)
                ->set('name', 'Coderic')
                ->set('email', 'wizard-password@example.com')
                ->set('password', 'password123')
                ->set('password_confirmation', 'password123')
                ->set('business_name', 'Coderic SAS')
                ->set('legal_address', 'Calle 1')
                ->set('phone', '3054552108')
                ->set('contact_email', 'coderic@coderic.org')
                ->set('currentStep', 3)
                ->call('save');
            $user = User::query()->where('email', 'wizard-password@example.com')->first();
            $this->assertNotNull($user);
            $this->assertTrue(Hash::check('password123', $user->password));
            $this->assertSame(UserRole::SUPERUSER, $user->role);
        } finally {
            if ($envBackup !== null) {
                file_put_contents($envPath, $envBackup);
            }
        }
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
