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
        'host' => 'sql312.infinityfree.com',
        'port' => 3306,
        'database' => 'if0_43051002_digital_guidance',
        'username' => 'if0_43051002',
        'password' => '6sIzjlgD5UDaeI',
        'charset' => 'utf8mb4',
    ];
}