<?php

declare(strict_types=1);

require_once __DIR__.'/EnsureAppKey.php';

$export = in_array('--export', $argv, true);
$root = dirname(__DIR__);
$envPath = $root.'/.env';
$current = getenv('APP_KEY') ?: '';
$resolved = EnsureAppKey::resolve($current === false ? null : $current);

if ($resolved['changed']) {
    if (! is_file($envPath) && is_file($root.'/.env.example')) {
        copy($root.'/.env.example', $envPath);
    }
    EnsureAppKey::writeEnv($envPath, $resolved['key']);
    putenv('APP_KEY='.$resolved['key']);
    $_ENV['APP_KEY'] = $resolved['key'];
    $_SERVER['APP_KEY'] = $resolved['key'];
    fwrite(STDERR, 'APP_KEY regenerada (base64 de 32 bytes).'.PHP_EOL);
}

if ($export) {
    echo 'export APP_KEY='.escapeshellarg($resolved['key']).PHP_EOL;
}

exit(0);
