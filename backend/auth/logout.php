<?php
/**
 * Read2Recall - User Logout Endpoint (Module 1)
 *
 * Clears session data, expires the session cookie, destroys the session,
 * and redirects the user back to the login page.
 */

declare(strict_types=1);

require_once __DIR__ . '/session.php';

startSecureSession();

// Clear all session variables
$_SESSION = [];

// Delete the session cookie in the browser if cookies are used
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => (bool) $params['secure'],
            'httponly' => (bool) $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]
    );
}

// Destroy the session on the server
session_destroy();

header('Location: ../../frontend/login.html?logged_out=1');
exit;
