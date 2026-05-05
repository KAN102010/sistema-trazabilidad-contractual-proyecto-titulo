<?php

declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = app_config('db.driver', 'mysql');

    if ($driver !== 'mysql') {
        throw new RuntimeException('Este proyecto quedó configurado para MySQL/MariaDB. Ajusta DB_DRIVER si implementas otro motor.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        app_config('db.host'),
        app_config('db.port'),
        app_config('db.database'),
        app_config('db.charset', 'utf8mb4')
    );

    $pdo = new PDO($dsn, (string) app_config('db.username'), (string) app_config('db.password'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function db_error_message(Throwable $exception): string
{
    return 'No se pudo conectar a la base de datos. Revisa config/app.php, importa database/schema_mysql.sql y database/seed_mysql.sql en XAMPP o Laragon.';
}

function query_all(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function query_one(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function execute_sql(string $sql, array $params = []): bool
{
    $stmt = db()->prepare($sql);
    return $stmt->execute($params);
}

function last_insert_id(): int
{
    return (int) db()->lastInsertId();
}
