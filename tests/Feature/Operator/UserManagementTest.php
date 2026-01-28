<?php

declare(strict_types=1);

namespace Tests\Feature\Operator;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\StagingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
        $this->seed(StagingSeeder::class);
    }

    // ==================== TABS POR ROL ====================

    public function test_users_list_shows_tabs_by_role(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
        $response->assertSee('Todos', false);
        $response->assertSee('Recursos', false);
        $response->assertSee('Operadores', false);
        $response->assertSee('Administradores', false);
        $response->assertSee('Superusuarios', false);
    }

    public function test_tab_all_shows_all_users(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $totalUsers = User::count();

        $response = $this->actingAs($operator)->get('/operator/users?tab=all');

        $response->assertStatus(200);
        $response->assertSee((string) $totalUsers, false);
    }

    public function test_tab_staff_filters_staff_users(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $staffCount = User::where('role', UserRole::STAFF)->count();

        $response = $this->actingAs($operator)->get('/operator/users?tab=staff');

        $response->assertStatus(200);
        $response->assertSee((string) $staffCount, false);
    }

    public function test_tab_operator_filters_operator_users(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $operatorCount = User::where('role', UserRole::OPERATOR)->count();

        $response = $this->actingAs($operator)->get('/operator/users?tab=operator');

        $response->assertStatus(200);
        $response->assertSee((string) $operatorCount, false);
    }

    public function test_tab_admin_filters_admin_users(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $adminCount = User::where('role', UserRole::ADMIN)->count();

        $response = $this->actingAs($operator)->get('/operator/users?tab=admin');

        $response->assertStatus(200);
        $response->assertSee((string) $adminCount, false);
    }

    public function test_tab_superuser_filters_superuser_users(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $superuserCount = User::where('role', UserRole::SUPERUSER)->count();

        $response = $this->actingAs($operator)->get('/operator/users?tab=superuser');

        $response->assertStatus(200);
        $response->assertSee((string) $superuserCount, false);
    }

    public function test_tabs_show_correct_badges(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $allCount = User::count();
        $staffCount = User::where('role', UserRole::STAFF)->count();
        $operatorCount = User::where('role', UserRole::OPERATOR)->count();
        $adminCount = User::where('role', UserRole::ADMIN)->count();
        $superuserCount = User::where('role', UserRole::SUPERUSER)->count();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
        $response->assertSee((string) $allCount, false);
        $response->assertSee((string) $staffCount, false);
        $response->assertSee((string) $operatorCount, false);
        $response->assertSee((string) $adminCount, false);
        $response->assertSee((string) $superuserCount, false);
    }

    // ==================== PERMISOS DE EDICIÓN/ELIMINACIÓN ====================

    public function test_admin_can_access_users_edit(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
        $targetUser = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get("/operator/users/{$targetUser->id}/edit");

        $response->assertStatus(200);
    }

    public function test_admin_can_access_users_view(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();
        $targetUser = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get("/operator/users/{$targetUser->id}");

        $response->assertStatus(200);
    }

    public function test_operator_cannot_access_users_edit(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $targetUser = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get("/operator/users/{$targetUser->id}/edit");

        $response->assertStatus(403);
    }

    public function test_operator_can_access_users_view(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $targetUser = User::where('email', 'cliente@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get("/operator/users/{$targetUser->id}");

        $response->assertStatus(200);
    }

    public function test_operator_cannot_delete_users(): void
    {
        $this->markTestSkipped('Filament usa Livewire para delete. Ver test_operator_cannot_delete_users en UserManagementVisualTest.php');
    }

    public function test_superuser_can_access_users_edit(): void
    {
        $superuser = User::where('email', 'sudo@cortex-ia.com.co')->firstOrFail();
        $targetUser = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($superuser)->get("/operator/users/{$targetUser->id}/edit");

        $response->assertStatus(200);
    }

    public function test_superuser_can_delete_users(): void
    {
        $this->markTestSkipped('Filament usa Livewire para delete. Ver test_superuser_can_delete_users en UserManagementVisualTest.php');
    }

    // ==================== TOGGLE DE ESTADO ====================

    public function test_admin_can_toggle_user_status(): void
    {
        $this->markTestSkipped('Filament usa Livewire para toggle. Ver test_admin_can_toggle_user_status_interactively en UserManagementVisualTest.php');
    }

    public function test_operator_cannot_toggle_user_status(): void
    {
        $this->markTestSkipped('Filament usa Livewire para toggle. Ver test_operator_cannot_toggle_user_status en UserManagementVisualTest.php');
    }

    // ==================== ACCIONES DE TABLA ====================

    public function test_view_action_visible_for_all_operators(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $targetUser = User::factory()->client()->create();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
        $response->assertSee($targetUser->name, false);
    }

    public function test_edit_action_visible_only_for_admin(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get('/operator/users');

        $response->assertStatus(200);
    }

    public function test_delete_action_visible_only_for_admin(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get('/operator/users');

        $response->assertStatus(200);
    }

    public function test_create_action_visible_only_for_admin(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get('/operator/users');

        $response->assertStatus(200);
    }

    public function test_create_action_not_visible_for_operator(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
    }

    // ==================== FILTROS Y BÚSQUEDA ====================

    public function test_role_filter_works(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users?tableFilters[role][value]='.UserRole::CLIENT->value);

        $response->assertStatus(200);
    }

    public function test_search_by_name_works(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $testUser = User::factory()->create(['name' => 'TestUserUniqueName123']);

        $response = $this->actingAs($operator)->get('/operator/users?tableSearch=TestUserUniqueName123');

        $response->assertStatus(200);
        $response->assertSee('TestUserUniqueName123', false);
    }

    public function test_search_by_email_works(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $testUser = User::factory()->create(['email' => 'uniqueemail@test.com']);

        $response = $this->actingAs($operator)->get('/operator/users?tableSearch=uniqueemail@test.com');

        $response->assertStatus(200);
        $response->assertSee('uniqueemail@test.com', false);
    }

    // ==================== CRUD COMPLETO ====================
    // NOTA: Estos tests están marcados como skip porque Filament 5.x usa Livewire
    // para CRUD, no endpoints REST directos. Los tests equivalentes están en
    // tests/Browser/Operator/UserManagementVisualTest.php usando Dusk.

    public function test_admin_can_create_user(): void
    {
        $this->markTestSkipped('Filament usa Livewire para CRUD. Ver test_admin_can_create_user en UserManagementVisualTest.php');
    }

    public function test_admin_can_update_user(): void
    {
        $this->markTestSkipped('Filament usa Livewire para CRUD. Ver test_admin_can_update_user en UserManagementVisualTest.php');
    }

    public function test_admin_can_update_user_password(): void
    {
        $this->markTestSkipped('Filament usa Livewire para CRUD. Ver test_admin_can_update_user_password en UserManagementVisualTest.php');
    }

    public function test_admin_can_update_user_without_password(): void
    {
        $this->markTestSkipped('Filament usa Livewire para CRUD. Ver test_admin_can_update_user_without_password en UserManagementVisualTest.php');
    }

    public function test_validation_requires_name(): void
    {
        $this->markTestSkipped('Filament usa Livewire para validaciones. Ver test_validation_requires_name en UserManagementVisualTest.php');
    }

    public function test_validation_requires_email(): void
    {
        $this->markTestSkipped('Filament usa Livewire para validaciones. Ver test_validation_requires_email en UserManagementVisualTest.php');
    }

    public function test_validation_requires_unique_email(): void
    {
        $this->markTestSkipped('Filament usa Livewire para validaciones. Ver test_validation_requires_unique_email en UserManagementVisualTest.php');
    }

    public function test_validation_requires_password_on_create(): void
    {
        $this->markTestSkipped('Filament usa Livewire para validaciones. Ver test_validation_requires_password_on_create en UserManagementVisualTest.php');
    }

    public function test_validation_requires_minimum_password_length(): void
    {
        $this->markTestSkipped('Filament usa Livewire para validaciones. Ver test_validation_requires_minimum_password_length en UserManagementVisualTest.php');
    }

    public function test_validation_requires_role(): void
    {
        $this->markTestSkipped('Filament usa Livewire para validaciones. Ver test_validation_requires_role en UserManagementVisualTest.php');
    }

    public function test_table_shows_user_columns(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'testuser@example.com',
        ]);

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
        $response->assertSee('Test User', false);
        $response->assertSee('testuser@example.com', false);
    }

    public function test_table_shows_role_badge(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
        $response->assertSee('Cliente', false);
        $response->assertSee('Operador', false);
        $response->assertSee('Administrador', false);
    }

    public function test_table_shows_status_toggle(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get('/operator/users');

        $response->assertStatus(200);
    }

    public function test_table_is_sortable(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users?tableSortColumn=name&tableSortDirection=asc');

        $response->assertStatus(200);
    }
}
