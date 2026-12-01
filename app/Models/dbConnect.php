<?php
declare(strict_types=1);

// Backwards-compatible entrypoint for legacy includes.
// Prefer using App\Core\Database::pdo() inside models.

require __DIR__ . '/app/Core/bootstrap.php';

return \App\Core\Database::pdo();

