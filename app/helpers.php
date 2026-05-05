<?php

declare(strict_types=1);

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;

    if ($config === null) {
        $config = require __DIR__ . '/../config/app.php';
    }

    if ($key === null) {
        return $config;
    }

    $segments = explode('.', $key);
    $value = $config;

    foreach ($segments as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $route): never
{
    header('Location: index.php?route=' . urlencode($route));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = compact('type', 'message');
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf_token'];
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['_csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Token CSRF inválido. Vuelve a intentarlo.');
    }
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function old(string $key, mixed $default = ''): mixed
{
    return $_POST[$key] ?? $default;
}

function format_datetime(?string $value): string
{
    if (!$value) {
        return '—';
    }

    try {
        return (new DateTime($value))->format('d-m-Y H:i');
    } catch (Throwable) {
        return $value;
    }
}

function format_date(?string $value): string
{
    if (!$value) {
        return '—';
    }

    try {
        return (new DateTime($value))->format('d-m-Y');
    } catch (Throwable) {
        return $value;
    }
}

function now(): string
{
    return (new DateTime())->format('Y-m-d H:i:s');
}

function today(): string
{
    return (new DateTime())->format('Y-m-d');
}

function badge_class_for_priority(?string $priority): string
{
    return match ($priority) {
        'Alta' => 'badge badge-danger',
        'Media' => 'badge badge-warning',
        'Baja' => 'badge badge-success',
        default => 'badge badge-neutral',
    };
}

function badge_class_for_status(?string $status): string
{
    return match ($status) {
        'Abierta', 'Pendiente' => 'badge badge-warning',
        'Aprobada', 'Resuelta', 'Activa' => 'badge badge-success',
        'Rechazada', 'Cerrada', 'Inactiva' => 'badge badge-neutral',
        default => 'badge badge-neutral',
    };
}

function normalize_text(string $value): string
{
    return trim($value);
}
