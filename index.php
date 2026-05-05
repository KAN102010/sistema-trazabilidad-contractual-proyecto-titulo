<?php

declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

$route = $_GET['route'] ?? null;
if ($route === null) {
    $route = is_logged_in() ? 'dashboard' : 'login';
}

$allowedRoutes = [
    'login',
    'dashboard',
    'companies',
    'contracts',
    'categories',
    'products',
    'suppliers',
    'lots',
    'users',
    'movements',
    'alerts',
    'requests',
    'traceability',
    'logout',
];

if (!in_array($route, $allowedRoutes, true)) {
    $route = is_logged_in() ? 'dashboard' : 'login';
}

require __DIR__ . '/pages/' . $route . '.php';
