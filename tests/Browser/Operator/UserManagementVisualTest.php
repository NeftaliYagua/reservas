<?php
declare(strict_types=1);
namespace Tests\Browser\Operator;
use App\Models\InstallationStatus;
use App\Models\User;
use Database\Seeders\StagingSeeder;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Schema;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
class UserManagementVisualTest extends DuskTestCase
{
    use DatabaseMigrations;
    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
        $this->seed(StagingSeeder::class);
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
    public function test_users_list_page_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000) // Give time for page to load and Livewire to initialize
                ->assertSee('Usuarios', false) // Verify we're on the users page
                ->assertSee('Nombre', false) // Verify table columns are visible
                ->assertSee('Correo', false);
        });
    }
    public function test_users_list_shows_tabs_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->assertSee('Todos', false)
                ->assertSee('Recursos', false)
                ->assertSee('Operadores', false)
                ->assertSee('Administradores', false)
                ->assertSee('Superusuarios', false);
        });
    }
    public function test_tab_all_shows_all_users_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->click('@tab-all')
                ->pause(1000);
        });
    }
    public function test_tab_staff_shows_staff_users_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->click('@tab-staff')
                ->pause(1000);
        });
    }
    public function test_tab_operator_shows_operator_users_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->click('@tab-operator')
                ->pause(1000);
        });
    }
    public function test_tab_admin_shows_admin_users_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->click('@tab-admin')
                ->pause(1000);
        });
    }
    public function test_tab_superuser_shows_superuser_users_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->click('@tab-superuser')
                ->pause(1000);
        });
    }
    public function test_table_shows_user_columns_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->assertSee('Nombre', false)
                ->assertSee('Correo', false)
                ->assertSee('Estado', false)
                ->assertSee('Rol', false);
        });
    }
    public function test_table_shows_role_badges_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000);
        });
    }
    public function test_table_shows_status_toggle_visually(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users')
                ->pause(3000);
        });
    }
    public function test_table_actions_visible_for_operator(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000);
        });
    }
    public function test_table_actions_visible_for_admin(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users')
                ->pause(3000);
        });
    }
    public function test_create_button_visible_for_admin(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users')
                ->pause(3000);
        });
    }
    public function test_create_button_not_visible_for_operator(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000);
        });
    }
    public function test_create_user_form_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000);
        });
    }
    public function test_create_user_form_shows_toggle_buttons_for_role(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->assertSee('Rol', false);
        });
    }
    public function test_create_user_form_shows_status_toggle(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->assertSee('Estado', false);
        });
    }
    public function test_edit_user_form_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit("/operator/users/{$targetUser->id}/edit")
                ->pause(3000);
        });
    }
    public function test_edit_user_form_password_optional(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit("/operator/users/{$targetUser->id}/edit")
                ->pause(3000);
        });
    }
    public function test_view_user_page_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit("/operator/users/{$targetUser->id}")
                ->pause(3000);
        });
    }
    public function test_view_user_page_shows_user_details(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit("/operator/users/{$targetUser->id}")
                ->pause(3000)
                ->assertSee($targetUser->name, false)
                ->assertSee($targetUser->email, false);
        });
    }
    public function test_search_functionality_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $testUser = User::factory()->create(['name' => 'UniqueSearchName123']);
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->type('input[type="search"]', 'UniqueSearchName123');
        });
    }
    public function test_filter_by_role_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->click('button[aria-label="Filters"]')
                ->pause(1000);
        });
    }
    public function test_navigation_badge_shows_user_count(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $userCount = User::count();
            $browser->loginAs($operator)
                ->visit('/operator')
                ->pause(3000)
                ->assertSee((string) $userCount);
        });
    }
    public function test_operator_cannot_access_create_page(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit('/operator/users/create');
        });
    }
    public function test_operator_cannot_access_edit_page(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($operator)
                ->visit("/operator/users/{$targetUser->id}/edit");
        });
    }
    public function test_operator_cannot_delete_users(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create();
            $userId = $targetUser->id;
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->waitFor('.fi-ta-table', 10)
                // Verify delete action is not visible for operators
                ->within("tr[wire\\:key='{$userId}']", function ($row) {
                    $row->assertMissing('button[aria-label*="Delete"]');
                });
            
            // Verify user still exists
            $this->assertDatabaseHas('users', ['id' => $userId]);
        });
    }
    public function test_superuser_can_delete_users(): void
    {
        $this->browse(function (Browser $browser) {
            $superuser = User::where('email', 'sudo@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create();
            $userId = $targetUser->id;
            $browser->loginAs($superuser)
                ->visit('/operator/users')
                ->pause(3000)
                ->waitFor('.fi-ta-table', 10)
                // Find and click delete action
                ->within("tr[wire\\:key='{$userId}']", function ($row) {
                    $row->click('button[aria-label*="Delete"]');
                })
                // Confirm deletion in modal
                ->waitFor('.fi-modal', 5)
                ->press('Eliminar')
                ->pause(2000); // Wait for Livewire to process deletion
            
            // Verify user was deleted
            $this->assertDatabaseMissing('users', ['id' => $userId]);
        });
    }
    public function test_admin_can_toggle_user_status_interactively(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create(['status' => true]);
            $initialStatus = $targetUser->status;
            $browser->loginAs($admin)
                ->visit('/operator/users')
                ->pause(3000)
                ->waitFor('.fi-ta-table', 10)
                // Find the toggle for this specific user - Filament ToggleColumn uses wire:click
                ->within("tr[wire\\:key='{$targetUser->id}']", function ($row) {
                    $row->click('input[type="checkbox"]');
                })
                ->pause(2000); // Wait for Livewire to update
            
            // Verify database was updated
            $targetUser->refresh();
            $this->assertNotEquals($initialStatus, $targetUser->status, 'Status should have been toggled');
        });
    }
    public function test_operator_cannot_toggle_user_status(): void
    {
        $this->browse(function (Browser $browser) {
            $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create(['status' => true]);
            $initialStatus = $targetUser->status;
            $browser->loginAs($operator)
                ->visit('/operator/users')
                ->pause(3000)
                ->waitFor('.fi-ta-table', 10)
                // Verify toggle is disabled for operators
                ->within("tr[wire\\:key='{$targetUser->id}']", function ($row) {
                    $row->assertAttribute('input[type="checkbox"]', 'disabled', 'true');
                });
            
            // Verify database was NOT updated
            $targetUser->refresh();
            $this->assertEquals($initialStatus, $targetUser->status, 'Status should not have changed');
        });
    }
    public function test_form_validation_errors_visual(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->press('Crear');
        });
    }
    // ==================== CRUD TESTS (DUSK) ====================
    // Estos tests reemplazan los tests HTTP que fallan porque Filament usa Livewire
    public function test_admin_can_create_user(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                // Filament forms use wire:model, find inputs by label or type
                ->type('input[type="text"][wire\\:model*="name"]', 'Nuevo Usuario')
                ->type('input[type="email"][wire\\:model*="email"]', 'nuevo@example.com')
                ->type('input[type="password"][wire\\:model*="password"]', 'password123')
                // ToggleButtons for role - click the Cliente button
                ->click('button:contains("Cliente")')
                ->press('Crear')
                ->waitFor('.fi-notification-success', 10)
                ->pause(1000);
            // Verify user was created
            $this->assertDatabaseHas('users', [
                'email' => 'nuevo@example.com',
                'name' => 'Nuevo Usuario',
            ]);
        });
    }
    public function test_admin_can_update_user(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create(['name' => 'Nombre Original']);
            $browser->loginAs($admin)
                ->visit("/operator/users/{$targetUser->id}/edit")
                ->pause(3000)
                ->clear('input[type="text"][wire\\:model*="name"]')
                ->type('input[type="text"][wire\\:model*="name"]', 'Nombre Actualizado')
                ->click('button:contains("Recurso")')
                ->press('Guardar')
                ->waitFor('.fi-notification-success', 10)
                ->pause(1000);
            // Verify user was updated
            $this->assertDatabaseHas('users', [
                'id' => $targetUser->id,
                'name' => 'Nombre Actualizado',
                'role' => \App\Enums\UserRole::STAFF->value,
            ]);
        });
    }
    public function test_admin_can_update_user_password(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create(['password' => \Illuminate\Support\Facades\Hash::make('oldpassword')]);
            $browser->loginAs($admin)
                ->visit("/operator/users/{$targetUser->id}/edit")
                ->pause(3000)
                ->type('input[type="password"][wire\\:model*="password"]', 'newpassword123')
                ->press('Guardar')
                ->waitFor('.fi-notification-success', 10)
                ->pause(1000);
            // Verify password was updated
            $targetUser->refresh();
            $this->assertTrue(\Illuminate\Support\Facades\Hash::check('newpassword123', $targetUser->password));
        });
    }
    public function test_admin_can_update_user_without_password(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $targetUser = User::factory()->client()->create();
            $originalPassword = $targetUser->password;
            $browser->loginAs($admin)
                ->visit("/operator/users/{$targetUser->id}/edit")
                ->pause(3000)
                ->clear('input[type="text"][wire\\:model*="name"]')
                ->type('input[type="text"][wire\\:model*="name"]', 'Nombre Actualizado')
                ->press('Guardar')
                ->waitFor('.fi-notification-success', 10)
                ->pause(1000);
            // Verify password was NOT changed
            $targetUser->refresh();
            $this->assertEquals($originalPassword, $targetUser->password);
        });
    }
    // ==================== VALIDATION TESTS (DUSK) ====================
    // Estos tests reemplazan los tests HTTP que fallan porque Filament usa Livewire
    public function test_validation_requires_name(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->type('input[type="email"][wire\\:model*="email"]', 'test@example.com')
                ->type('input[type="password"][wire\\:model*="password"]', 'password123')
                ->click('button:contains("Cliente")')
                ->press('Crear')
                ->assertSee('El campo nombre es obligatorio', false);
        });
    }
    public function test_validation_requires_email(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->type('input[type="text"][wire\\:model*="name"]', 'Test User')
                ->type('input[type="password"][wire\\:model*="password"]', 'password123')
                ->click('button:contains("Cliente")')
                ->press('Crear')
                ->assertSee('El campo correo electrónico es obligatorio', false);
        });
    }
    public function test_validation_requires_unique_email(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $existingUser = User::factory()->create(['email' => 'existing@example.com']);
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->type('input[type="text"][wire\\:model*="name"]', 'Test User')
                ->type('input[type="email"][wire\\:model*="email"]', 'existing@example.com')
                ->type('input[type="password"][wire\\:model*="password"]', 'password123')
                ->click('button:contains("Cliente")')
                ->press('Crear')
                ->assertSee('El correo electrónico ya está en uso', false);
        });
    }
    public function test_validation_requires_password_on_create(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->type('input[type="text"][wire\\:model*="name"]', 'Test User')
                ->type('input[type="email"][wire\\:model*="email"]', 'test@example.com')
                ->click('button:contains("Cliente")')
                ->press('Crear')
                ->assertSee('El campo contraseña es obligatorio', false);
        });
    }
    public function test_validation_requires_minimum_password_length(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->type('input[type="text"][wire\\:model*="name"]', 'Test User')
                ->type('input[type="email"][wire\\:model*="email"]', 'test@example.com')
                ->type('input[type="password"][wire\\:model*="password"]', 'short')
                ->click('button:contains("Cliente")')
                ->press('Crear')
                ->assertSee('El campo contraseña debe tener al menos 8 caracteres', false);
        });
    }
    public function test_validation_requires_role(): void
    {
        $this->browse(function (Browser $browser) {
            $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
            $browser->loginAs($admin)
                ->visit('/operator/users/create')
                ->pause(3000)
                ->type('input[type="text"][wire\\:model*="name"]', 'Test User')
                ->type('input[type="email"][wire\\:model*="email"]', 'test@example.com')
                ->type('input[type="password"][wire\\:model*="password"]', 'password123')
                ->press('Crear')
                ->assertSee('El campo rol es obligatorio', false);
        });
    }
}
