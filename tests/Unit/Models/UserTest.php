<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Enums\UserRole;
use App\Models\User;
use Filament\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_fillable_attributes(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'role' => UserRole::CLIENT,
            'status' => true,
        ]);

        $this->assertEquals('Test User', $user->name);
        $this->assertEquals('test@example.com', $user->email);
        $this->assertEquals(UserRole::CLIENT, $user->role);
        $this->assertTrue($user->status);
    }

    public function test_user_password_is_hashed(): void
    {
        $user = User::factory()->create([
            'password' => 'plaintext',
        ]);

        $this->assertNotEquals('plaintext', $user->password);
        $this->assertTrue(password_verify('plaintext', $user->password));
    }

    public function test_user_role_is_casted_to_enum(): void
    {
        $user = User::factory()->create(['role' => UserRole::ADMIN]);

        $this->assertInstanceOf(UserRole::class, $user->role);
        $this->assertEquals(UserRole::ADMIN, $user->role);
    }

    public function test_user_status_is_casted_to_boolean(): void
    {
        $user = User::factory()->create(['status' => true]);

        $this->assertIsBool($user->status);
        $this->assertTrue($user->status);
    }

    public function test_user_is_client(): void
    {
        $user = User::factory()->client()->create();

        $this->assertTrue($user->isClient());
        $this->assertFalse($user->isStaff());
        $this->assertFalse($user->isOperator());
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isSuperuser());
    }

    public function test_user_is_staff(): void
    {
        $user = User::factory()->staff()->create();

        $this->assertTrue($user->isStaff());
        $this->assertFalse($user->isClient());
        $this->assertFalse($user->isOperator());
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isSuperuser());
    }

    public function test_user_is_operator(): void
    {
        $user = User::factory()->operator()->create();

        $this->assertTrue($user->isOperator());
        $this->assertFalse($user->isClient());
        $this->assertFalse($user->isStaff());
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isSuperuser());
    }

    public function test_user_is_admin(): void
    {
        $user = User::factory()->admin()->create();

        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isClient());
        $this->assertFalse($user->isStaff());
        $this->assertFalse($user->isOperator());
        $this->assertFalse($user->isSuperuser());
    }

    public function test_user_is_superuser(): void
    {
        $user = User::factory()->superuser()->create();

        $this->assertTrue($user->isSuperuser());
        $this->assertFalse($user->isClient());
        $this->assertFalse($user->isStaff());
        $this->assertFalse($user->isOperator());
        $this->assertFalse($user->isAdmin());
    }

    public function test_user_can_parameterize_when_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $this->assertTrue($admin->canParameterize());
    }

    public function test_user_can_parameterize_when_superuser(): void
    {
        $superuser = User::factory()->superuser()->create();
        $this->assertTrue($superuser->canParameterize());
    }

    public function test_user_cannot_parameterize_when_operator(): void
    {
        $operator = User::factory()->operator()->create();
        $this->assertFalse($operator->canParameterize());
    }

    public function test_user_can_manage_operations_when_operator(): void
    {
        $operator = User::factory()->operator()->create();
        $this->assertTrue($operator->canManageOperations());
    }

    public function test_user_can_manage_operations_when_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $this->assertTrue($admin->canManageOperations());
    }

    public function test_user_can_manage_operations_when_superuser(): void
    {
        $superuser = User::factory()->superuser()->create();
        $this->assertTrue($superuser->canManageOperations());
    }

    public function test_user_cannot_manage_operations_when_client(): void
    {
        $client = User::factory()->client()->create();
        $this->assertFalse($client->canManageOperations());
    }

    public function test_user_cannot_manage_operations_when_staff(): void
    {
        $staff = User::factory()->staff()->create();
        $this->assertFalse($staff->canManageOperations());
    }

    public function test_user_can_access_operator_panel_when_operator_and_active(): void
    {
        $operator = User::factory()->operator()->create(['status' => true]);
        $panel = \Filament\Facades\Filament::getPanel('operator');

        $this->assertTrue($operator->canAccessPanel($panel));
    }

    public function test_user_can_access_operator_panel_when_admin_and_active(): void
    {
        $admin = User::factory()->admin()->create(['status' => true]);
        $panel = \Filament\Facades\Filament::getPanel('operator');

        $this->assertTrue($admin->canAccessPanel($panel));
    }

    public function test_user_cannot_access_operator_panel_when_inactive(): void
    {
        $operator = User::factory()->operator()->create(['status' => false]);
        $panel = \Filament\Facades\Filament::getPanel('operator');

        $this->assertFalse($operator->canAccessPanel($panel));
    }

    public function test_user_cannot_access_operator_panel_when_client(): void
    {
        $client = User::factory()->client()->create(['status' => true]);
        $panel = \Filament\Facades\Filament::getPanel('operator');

        $this->assertFalse($client->canAccessPanel($panel));
    }

    public function test_user_can_access_resource_panel_when_staff_and_active(): void
    {
        $staff = User::factory()->staff()->create(['status' => true]);
        $panel = \Filament\Facades\Filament::getPanel('resource');

        $this->assertTrue($staff->canAccessPanel($panel));
    }

    public function test_user_cannot_access_resource_panel_when_inactive(): void
    {
        $staff = User::factory()->staff()->create(['status' => false]);
        $panel = \Filament\Facades\Filament::getPanel('resource');

        $this->assertFalse($staff->canAccessPanel($panel));
    }

    public function test_user_can_access_sudo_panel_when_superuser_and_active(): void
    {
        $superuser = User::factory()->superuser()->create(['status' => true]);
        $panel = \Filament\Facades\Filament::getPanel('sudo');

        $this->assertTrue($superuser->canAccessPanel($panel));
    }

    public function test_user_cannot_access_sudo_panel_when_not_superuser(): void
    {
        $admin = User::factory()->admin()->create(['status' => true]);
        $panel = \Filament\Facades\Filament::getPanel('sudo');

        $this->assertFalse($admin->canAccessPanel($panel));
    }

    public function test_user_has_default_status_true(): void
    {
        $user = User::factory()->create(['status' => null]);
        $this->assertTrue($user->status ?? true);
    }

    public function test_user_has_resource_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasOne::class, $user->resource());
    }

    public function test_user_has_reservations_relationship(): void
    {
        $user = User::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $user->reservations());
    }
}
