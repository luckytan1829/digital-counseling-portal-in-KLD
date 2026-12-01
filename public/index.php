<?php
declare(strict_types=1);

// Front controller: all requests enter here.

require dirname(__DIR__) . '/app/Core/bootstrap.php';

use App\Core\App;

(new App())->run();
