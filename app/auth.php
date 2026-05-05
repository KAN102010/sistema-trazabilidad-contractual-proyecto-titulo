<?php

declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'role_id' => (int) $user['role_id'],
        'role_slug' => (string) $user['role_slug'],
        'full_name' => (string) $user['full_name'],
        'email' => (string) $user['email'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'] ?? '', (bool) $params['secure'], (bool) $params['httponly']);
    }
    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login');
    }
}

function require_role(array|string $roles): void
{
    $roles = (array) $roles;
    $user = current_user();

    if (!$user || !in_array($user['role_slug'], $roles, true)) {
        http_response_code(403);
        exit('No tienes permisos para acceder a este módulo.');
    }
}

function attempt_login(string $email, string $password): bool
{
    $user = query_one(
        'SELECT u.*, r.slug AS role_slug FROM users u INNER JOIN roles r ON r.id = u.role_id WHERE u.email = :email AND u.is_active = 1 LIMIT 1',
        ['email' => $email]
    );

    if (!$user) {
        return false;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    login_user($user);
    return true;
}
