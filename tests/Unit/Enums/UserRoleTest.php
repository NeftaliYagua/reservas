<?php

declare(strict_types=1);

namespace Tests\Unit\Enums;

use App\Enums\UserRole;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    public function test_user_role_has_all_cases(): void
    {
        $cases = UserRole::cases();

        $this->assertCount(5, $cases);
        $this->assertContains(UserRole::CLIENT, $cases);
        $this->assertContains(UserRole::STAFF, $cases);
        $this->assertContains(UserRole::OPERATOR, $cases);
        $this->assertContains(UserRole::ADMIN, $cases);
        $this->assertContains(UserRole::SUPERUSER, $cases);
    }

    public function test_user_role_values(): void
    {
        $this->assertEquals('client', UserRole::CLIENT->value);
        $this->assertEquals('staff', UserRole::STAFF->value);
        $this->assertEquals('operator', UserRole::OPERATOR->value);
        $this->assertEquals('admin', UserRole::ADMIN->value);
        $this->assertEquals('superuser', UserRole::SUPERUSER->value);
    }

    public function test_user_role_get_label(): void
    {
        $this->assertEquals('Cliente', UserRole::CLIENT->getLabel());
        $this->assertEquals('Recurso', UserRole::STAFF->getLabel());
        $this->assertEquals('Operador', UserRole::OPERATOR->getLabel());
        $this->assertEquals('Administrador', UserRole::ADMIN->getLabel());
        $this->assertEquals('Superusuario', UserRole::SUPERUSER->getLabel());
    }

    public function test_user_role_get_icon(): void
    {
        $this->assertEquals('heroicon-m-user', UserRole::CLIENT->getIcon());
        $this->assertEquals('heroicon-m-user-circle', UserRole::STAFF->getIcon());
        $this->assertEquals('heroicon-m-cog-6-tooth', UserRole::OPERATOR->getIcon());
        $this->assertEquals('heroicon-m-shield-check', UserRole::ADMIN->getIcon());
        $this->assertEquals('heroicon-m-key', UserRole::SUPERUSER->getIcon());
    }

    public function test_user_role_get_color(): void
    {
        $this->assertEquals('gray', UserRole::CLIENT->getColor());
        $this->assertEquals('info', UserRole::STAFF->getColor());
        $this->assertEquals('primary', UserRole::OPERATOR->getColor());
        $this->assertEquals('warning', UserRole::ADMIN->getColor());
        $this->assertEquals('danger', UserRole::SUPERUSER->getColor());
    }

    public function test_user_role_get_rgb_color(): void
    {
        $this->assertEquals('#6B7280', UserRole::CLIENT->getRgbColor());
        $this->assertEquals('#06B6D4', UserRole::STAFF->getRgbColor());
        $this->assertEquals('#3B82F6', UserRole::OPERATOR->getRgbColor());
        $this->assertEquals('#F59E0B', UserRole::ADMIN->getRgbColor());
        $this->assertEquals('#EF4444', UserRole::SUPERUSER->getRgbColor());
    }

    public function test_user_role_get_rgb_colors(): void
    {
        $colors = UserRole::getRgbColors();

        $this->assertIsArray($colors);
        $this->assertCount(5, $colors);
        $this->assertContains('#6B7280', $colors);
        $this->assertContains('#06B6D4', $colors);
        $this->assertContains('#3B82F6', $colors);
        $this->assertContains('#F59E0B', $colors);
        $this->assertContains('#EF4444', $colors);
    }

    public function test_user_role_get_labels(): void
    {
        $labels = UserRole::getLabels();

        $this->assertIsArray($labels);
        $this->assertCount(5, $labels);
        $this->assertContains('Cliente', $labels);
        $this->assertContains('Recurso', $labels);
        $this->assertContains('Operador', $labels);
        $this->assertContains('Administrador', $labels);
        $this->assertContains('Superusuario', $labels);
    }

    public function test_user_role_to_array(): void
    {
        $array = UserRole::toArray();

        $this->assertIsArray($array);
        $this->assertCount(5, $array);
        $this->assertContains('client', $array);
        $this->assertContains('staff', $array);
        $this->assertContains('operator', $array);
        $this->assertContains('admin', $array);
        $this->assertContains('superuser', $array);
    }
}
