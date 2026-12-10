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

    public function test_apply_replaces_invalid_env_key_and_reuses_the_stored_key(): void
    {
        $directory = sys_get_temp_dir().'/app-key-'.bin2hex(random_bytes(4));
        mkdir($directory);
        $path = $directory.'/app-key.php';
        $previous = getenv('APP_KEY');
        $invalid = bin2hex(random_bytes(32));
        putenv('APP_KEY='.$invalid);
        $_ENV['APP_KEY'] = $invalid;
        $_SERVER['APP_KEY'] = $invalid;
        $first = EnsureAppKey::apply($path);
        $this->assertTrue(EnsureAppKey::isValid($first));
        $this->assertNotSame($invalid, $first);
        $this->assertSame($first, getenv('APP_KEY'));
        putenv('APP_KEY=not-a-laravel-key');
        $_ENV['APP_KEY'] = 'not-a-laravel-key';
        $_SERVER['APP_KEY'] = 'not-a-laravel-key';
        $second = EnsureAppKey::apply($path);
        $this->assertSame($first, $second);
        $this->assertSame($first, getenv('APP_KEY'));
        if ($previous === false) {
            putenv('APP_KEY');
            unset($_ENV['APP_KEY'], $_SERVER['APP_KEY']);
        } else {
            putenv('APP_KEY='.$previous);
            $_ENV['APP_KEY'] = $previous;
            $_SERVER['APP_KEY'] = $previous;
        }
        unlink($path);
        rmdir($directory);
    }

    public function test_apply_keeps_a_valid_env_key(): void
    {
        $directory = sys_get_temp_dir().'/app-key-'.bin2hex(random_bytes(4));
        mkdir($directory);
        $path = $directory.'/app-key.php';
        $previous = getenv('APP_KEY');
        $valid = EnsureAppKey::generate();
        putenv('APP_KEY='.$valid);
        $_ENV['APP_KEY'] = $valid;
        $_SERVER['APP_KEY'] = $valid;
        $this->assertSame($valid, EnsureAppKey::apply($path));
        $this->assertFileDoesNotExist($path);
        if ($previous === false) {
            putenv('APP_KEY');
            unset($_ENV['APP_KEY'], $_SERVER['APP_KEY']);
        } else {
            putenv('APP_KEY='.$previous);
            $_ENV['APP_KEY'] = $previous;
            $_SERVER['APP_KEY'] = $previous;
        }
        rmdir($directory);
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
