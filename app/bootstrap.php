<?php

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/business.php';

session_name((string) app_config('session_name', 'app_session'));
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$dbException = null;
try {
    db();
} catch (Throwable $exception) {
    $dbException = $exception;
}
