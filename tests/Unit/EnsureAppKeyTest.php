<?php

namespace Tests\Unit;

use EnsureAppKey;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__, 2).'/scripts/EnsureAppKey.php';

class EnsureAppKeyTest extends TestCase
{
    public function test_rejects_empty_key(): void
    {
        $this->assertFalse(EnsureAppKey::isValid(null));
        $this->assertFalse(EnsureAppKey::isValid(''));
    }

    public function test_rejects_hex_secret_without_base64_prefix(): void
    {
        $hex = bin2hex(random_bytes(32));
        $this->assertFalse(EnsureAppKey::isValid($hex));
    }

    public function test_accepts_laravel_base64_key_of_32_bytes(): void
    {
        $key = 'base64:'.base64_encode(random_bytes(32));
        $this->assertTrue(EnsureAppKey::isValid($key));
    }

    public function test_rejects_base64_key_with_wrong_length(): void
    {
        $key = 'base64:'.base64_encode(random_bytes(16));
        $this->assertFalse(EnsureAppKey::isValid($key));
    }

    public function test_generate_returns_valid_key(): void
    {
        $this->assertTrue(EnsureAppKey::isValid(EnsureAppKey::generate()));
    }

    public function test_resolve_keeps_valid_key(): void
    {
        $key = EnsureAppKey::generate();
        $resolved = EnsureAppKey::resolve($key);
        $this->assertSame($key, $resolved['key']);
        $this->assertFalse($resolved['changed']);
    }

    public function test_resolve_replaces_invalid_key(): void
    {
        $resolved = EnsureAppKey::resolve(bin2hex(random_bytes(32)));
        $this->assertTrue($resolved['changed']);
        $this->assertTrue(EnsureAppKey::isValid($resolved['key']));
    }

    public function test_write_env_sets_or_replaces_app_key(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'env');
        $this->assertNotFalse($path);
        file_put_contents($path, "APP_NAME=Reservas\nAPP_KEY=old\n");
        $key = EnsureAppKey::generate();
        EnsureAppKey::writeEnv($path, $key);
        $contents = file_get_contents($path);
        $this->assertNotFalse($contents);
        $this->assertStringContainsString('APP_KEY='.$key, $contents);
        $this->assertStringContainsString('APP_NAME=Reservas', $contents);
        unlink($path);
    }
}
