<?php

declare(strict_types=1);

final class EnsureAppKey
{
    public static function isValid(?string $key): bool
    {
        if ($key === null || $key === '') {
            return false;
        }
        if (! str_starts_with($key, 'base64:')) {
            return false;
        }
        $decoded = base64_decode(substr($key, 7), true);
        return $decoded !== false && strlen($decoded) === 32;
    }

    public static function generate(): string
    {
        return 'base64:'.base64_encode(random_bytes(32));
    }

    public static function writeEnv(string $path, string $key): void
    {
        if (! is_file($path)) {
            file_put_contents($path, 'APP_KEY='.$key.PHP_EOL);
            return;
        }
        $contents = file_get_contents($path);
        if ($contents === false) {
            throw new RuntimeException('No se pudo leer '.$path);
        }
        if (preg_match('/^APP_KEY=.*$/m', $contents) === 1) {
            $contents = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY='.$key, $contents, 1);
        } else {
            $contents = rtrim($contents).PHP_EOL.'APP_KEY='.$key.PHP_EOL;
        }
        if (file_put_contents($path, $contents) === false) {
            throw new RuntimeException('No se pudo escribir '.$path);
        }
    }

    /**
     * @return array{key: string, changed: bool}
     */
    public static function resolve(?string $current): array
    {
        if (self::isValid($current)) {
            return ['key' => (string) $current, 'changed' => false];
        }
        return ['key' => self::generate(), 'changed' => true];
    }
}
