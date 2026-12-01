<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/../config/app.php';

// Start session for authentication
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Spl autoloader
spl_autoload_register(function ($class) {
    // e.g. App\Controller\HomeController => app/Controller/HomeController.php
    $classFile = str_replace('\\', DIRECTORY_SEPARATOR, $class) . '.php';
    $path = explode(DIRECTORY_SEPARATOR, $classFile);
    if ($path[0] === 'App') {
        $path[0] = 'app';
    }
    $file = APP_ROOT . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $path);
    if (file_exists($file)) {
        require_once $file;
    }
});
