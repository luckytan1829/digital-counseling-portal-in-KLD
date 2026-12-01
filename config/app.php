<?php
declare(strict_types=1);

// App config (keep it simple; can be extended later).

define('APP_ROOT', dirname(__DIR__));
define('PUBLIC_ROOT', APP_ROOT . DIRECTORY_SEPARATOR . 'public');

$scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if (str_ends_with($scriptName, '/public')) {
    $scriptName = substr($scriptName, 0, -7);
}
if ($scriptName === '/' || $scriptName === '\\') {
    $scriptName = '';
}
define('BASE_PATH', $scriptName);

