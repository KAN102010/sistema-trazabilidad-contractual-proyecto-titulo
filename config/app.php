<?php

declare(strict_types=1);

/*
 |--------------------------------------------------------------------------
 | Configuración del sistema
 |--------------------------------------------------------------------------
 | Esta versión académica no incluye credenciales reales del hosting.
 | Para ejecutar localmente con XAMPP/phpMyAdmin:
 | - Base de datos: trazabilidad_contractual
 | - Usuario: root
 | - Contraseña: vacía, salvo que se configure otra en MySQL.
 |
 | En producción, usar variables de entorno:
 | DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME y DB_PASSWORD.
 */

return [
    'app_name' => 'Sistema web de trazabilidad contractual y reposición inteligente',
    'base_path' => dirname(__DIR__),
    'db' => [
        'driver' => getenv('DB_DRIVER') ?: 'mysql',
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'database' => getenv('DB_DATABASE') ?: 'trazabilidad_contractual',
        'username' => getenv('DB_USERNAME') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
    'session_name' => 'trazabilidad_contractual_session',
];
