<?php
declare(strict_types=1);


$isLocal = PHP_SAPI === 'cli'
    || in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true)
    || str_ends_with($_SERVER['HTTP_HOST'] ?? '', '.localhost');

if ($isLocal) {
    // ── Local XAMPP development ──────────────────────────────────────────
    return [
        'driver' => 'mysql',
        'host' => '127.0.0.1',
        'port' => 3306,
        'database' => 'digital_guidance',
        'username' => 'root',
        'password' => '',
        'charset' => 'utf8mb4',
    ];
} else {
    // ── InfinityFree production (kld-gcscau.great-site.net) ──────────────
    return [
        'driver' => 'mysql',
        'host' => 'YOUR_DB_HOST',
        'port' => 3306,
        'database' => 'YOUR_DB_NAME',
        'username' => 'YOUR_DB_USER',
        'password' => 'YOUR_DB_PASSWORD',
        'charset' => 'utf8mb4',
    ];
}
