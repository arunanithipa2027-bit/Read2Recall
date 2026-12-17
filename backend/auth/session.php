<?php
/**
 * Read2Recall - Shared Session Management Helpers (Module 1)
 *
 * Configures secure session cookie parameters and provides helpers
 * for checking authentication and protecting restricted pages.
 */

declare(strict_types=1);

/**
 * Start a PHP session with secure cookie settings if one is not already active.
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => $isHttps,
    ]);

    session_start();
}

/**
 * Determine whether a user is currently authenticated.
 */
function isAuthenticated(): bool
{
    startSecureSession();

    return isset($_SESSION['user_id']) && is_int($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

/**
 * Require an authenticated session to access a page, otherwise redirect.
 *
 * @param string $loginPath Relative or absolute URL to redirect unauthenticated users to.
 */
function requireAuth(string $loginPath = 'login.html'): void
{
    if (!isAuthenticated()) {
        header('Location: ' . $loginPath);
        exit;
    }
}
