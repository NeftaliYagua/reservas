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

/**
 * Análisis de la gestión de usuarios del proyecto legacy
 * para mejorar el panel de operador actual.
 */
class LegacyUserManagementAnalysis extends DuskTestCase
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

    /**
     * Analizar la interfaz de gestión de usuarios del proyecto legacy.
     * Este test captura screenshots para análisis visual.
     */
    public function test_analyze_legacy_user_management_interface(): void
    {
        $this->browse(function (Browser $browser) {
            // Navegar al proyecto legacy (puerto 8001)
            $browser->visit('http://localhost:8001/gestion/login')
                ->pause(2000)
                ->assertScreenshot('legacy-login-page');

            // Login como admin
            $browser->type('email', 'admin@cortex-ia.com.co')
                ->type('password', 'password')
                ->press('Iniciar sesión')
                ->pause(3000)
                ->assertScreenshot('legacy-dashboard-after-login');

            // Navegar a gestión de usuarios
            $browser->visit('http://localhost:8001/gestion/users')
                ->pause(2000)
                ->assertScreenshot('legacy-users-list');

            // Ver un usuario
            $browser->click('@view-action')
                ->pause(2000)
                ->assertScreenshot('legacy-user-view');

            // Editar un usuario
            $browser->visit('http://localhost:8001/gestion/users')
                ->pause(1000)
                ->click('@edit-action')
                ->pause(2000)
                ->assertScreenshot('legacy-user-edit-form');

            // Crear nuevo usuario
            $browser->visit('http://localhost:8001/gestion/users/create')
                ->pause(2000)
                ->assertScreenshot('legacy-user-create-form');
        });
    }

    /**
     * Comparar con nuestro panel de operador actual.
     */
    public function test_compare_with_current_operator_panel(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::factory()->create([
                'email' => 'admin@cortex-ia.com.co',
                'role' => UserRole::ADMIN,
                'password' => bcrypt('password'),
            ]);

            // Nuestro panel actual
            $browser->loginAs($admin)
                ->visit('/operator')
                ->pause(2000)
                ->assertScreenshot('current-operator-dashboard');

            // Si tenemos gestión de usuarios en nuestro panel
            // $browser->visit('/operator/users')
            //     ->pause(2000)
            //     ->assertScreenshot('current-users-management');
        });
    }
}
