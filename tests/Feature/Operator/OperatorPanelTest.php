<?php

declare(strict_types=1);

namespace Tests\Feature\Operator;

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\StagingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperatorPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->markSystemAsInstalled();
        $this->seed(StagingSeeder::class);
    }

    public function test_operator_can_access_dashboard(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator');

        $response->assertStatus(200);
    }

    public function test_operator_can_access_users_list(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
    }

    public function test_operator_can_access_locations_list(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/locations');

        $response->assertStatus(200);
    }

    public function test_operator_can_access_resources_list(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/resources');

        $response->assertStatus(200);
    }

    public function test_operator_can_access_services_list(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/services');

        $response->assertStatus(200);
    }

    public function test_operator_can_access_reservations_list(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/reservations');

        $response->assertStatus(200);
    }

    public function test_admin_can_access_users_create(): void
    {
        $admin = User::where('email', 'admin@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($admin)->get('/operator/users/create');

        $response->assertStatus(200);
    }

    public function test_operator_cannot_access_users_create(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();

        $response = $this->actingAs($operator)->get('/operator/users/create');

        $response->assertStatus(403);
    }

    public function test_users_list_shows_navigation_badge(): void
    {
        $operator = User::where('email', 'operador@cortex-ia.com.co')->firstOrFail();
        $userCount = User::count();

        $response = $this->actingAs($operator)->get('/operator/users');

        $response->assertStatus(200);
        $response->assertSee((string) $userCount, false);
    }
}
