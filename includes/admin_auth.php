<?php
declare(strict_types=1);

const ADMIN_USERNAME = 'admin';
const ADMIN_PASSWORD = 'ChangeThis@123';

function admin_start_session(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

function admin_is_logged_in(): bool
{
    admin_start_session();
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function admin_login(string $username, string $password): bool
{
    admin_start_session();
    $valid = hash_equals(ADMIN_USERNAME, $username) && hash_equals(ADMIN_PASSWORD, $password);

    if ($valid) {
        $_SESSION['admin_logged_in'] = true;
        if (!isset($_SESSION['admin_csrf'])) {
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(16));
        }
        return true;
    }

    return false;
}

function admin_logout(): void
{
    admin_start_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}

function admin_require_login(): void
{
    if (!admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function admin_csrf_token(): string
{
    admin_start_session();
    if (!isset($_SESSION['admin_csrf'])) {
        $_SESSION['admin_csrf'] = bin2hex(random_bytes(16));
    }
    return (string) $_SESSION['admin_csrf'];
}

function admin_validate_csrf(string $token): bool
{
    admin_start_session();
    $sessionToken = $_SESSION['admin_csrf'] ?? '';
    return is_string($sessionToken) && $sessionToken !== '' && hash_equals($sessionToken, $token);
}
