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

    public static function apply(string $cachePath): string
    {
        $raw = getenv('APP_KEY');
        $current = $raw === false ? null : $raw;
        if (self::isValid($current)) {
            return $current;
        }
        $stored = null;
        if (is_file($cachePath)) {
            $loaded = include $cachePath;
            if (is_string($loaded) && self::isValid($loaded)) {
                $stored = $loaded;
            }
        }
        if ($stored === null) {
            $stored = self::generate();
            $directory = dirname($cachePath);
            if (! is_dir($directory) && ! mkdir($directory, 0755, true) && ! is_dir($directory)) {
                throw new RuntimeException('No se pudo crear '.$directory);
            }
            if (file_put_contents($cachePath, '<?php return '.var_export($stored, true).';'.PHP_EOL) === false) {
                throw new RuntimeException('No se pudo escribir '.$cachePath);
            }
        }
        putenv('APP_KEY='.$stored);
        $_ENV['APP_KEY'] = $stored;
        $_SERVER['APP_KEY'] = $stored;

        return $stored;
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
