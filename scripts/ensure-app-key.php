<?php

declare(strict_types=1);

require_once __DIR__.'/EnsureAppKey.php';

$export = in_array('--export', $argv, true);
$root = dirname(__DIR__);
$envPath = $root.'/.env';
$current = getenv('APP_KEY');
$current = $current === false ? '' : $current;
$key = EnsureAppKey::apply($root.'/bootstrap/cache/app-key.php');

if ($key !== $current) {
    if (! is_file($envPath) && is_file($root.'/.env.example')) {
        copy($root.'/.env.example', $envPath);
    }
    EnsureAppKey::writeEnv($envPath, $key);
    fwrite(STDERR, 'APP_KEY regenerada (base64 de 32 bytes).'.PHP_EOL);
}

if ($export) {
    echo 'export APP_KEY='.escapeshellarg($key).PHP_EOL;
}

exit(0);
