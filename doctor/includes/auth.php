<?php
declare(strict_types=1);

/**
 * Session authentication and role verification for the doctor area.
 */

require_once __DIR__ . '/security.php';

secure_session_start();

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_doctor(): bool
{
    $user = current_user();

    return $user !== null && ($user['role'] ?? '') === 'doctor';
}

/** Redirect to the login page unless an authenticated doctor is present. */
function require_doctor(): array
{
    if (!is_doctor()) {
        header('Location: login.php');
        exit;
    }

    return current_user();
}

function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id'        => (int) $user['id'],
        'username'  => $user['username'],
        'full_name' => $user['full_name'],
        'role'      => $user['role'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
