<?php
/**
 * Read2Recall - User Login Endpoint (Module 1)
 *
 * Handles POST login requests, fetches the user via PDO prepared statement,
 * verifies the password with password_verify(), initializes a secure session,
 * regenerates the session ID, and returns a JSON response.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/session.php';

/**
 * Send a JSON response with an HTTP status code and exit.
 *
 * @param int $statusCode
 * @param array<string, mixed> $payload
 * @return never
 */
function sendJsonResponse(int $statusCode, array $payload): never
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Read request input from either JSON body or standard POST form data.
 *
 * @return array<string, mixed>
 */
function getRequestData(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (stripos($contentType, 'application/json') !== false) {
        $rawBody = file_get_contents('php://input');
        if ($rawBody === false || trim($rawBody) === '') {
            return [];
        }

        $decoded = json_decode($rawBody, true);
        return is_array($decoded) ? $decoded : [];
    }

    return $_POST;
}

// Allow POST requests only
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    sendJsonResponse(405, [
        'success' => false,
        'message' => 'Method not allowed. Please submit the login form via POST.',
    ]);
}

$input = getRequestData();

$email = strtolower(trim((string) ($input['email'] ?? '')));
$password = (string) ($input['password'] ?? '');

$errors = [];

// 1. Validate email
if ($email === '') {
    $errors['email'] = 'Email address is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

// 2. Validate password presence
if ($password === '') {
    $errors['password'] = 'Password is required.';
}

if (!empty($errors)) {
    sendJsonResponse(400, [
        'success' => false,
        'message' => 'Please enter both a valid email address and your password.',
        'errors' => $errors,
    ]);
}

try {
    $pdo = getDbConnection();

    // 3. Fetch user record by email using a prepared statement
    $stmt = $pdo->prepare(
        'SELECT user_id, full_name, email, password_hash FROM users WHERE email = :email LIMIT 1'
    );
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    // 4. Verify password against stored hash (generic message prevents account enumeration)
    if ($user === false || !password_verify($password, (string) $user['password_hash'])) {
        sendJsonResponse(401, [
            'success' => false,
            'message' => 'Invalid email or password.',
        ]);
    }

    // 5. Start secure session, regenerate ID to prevent session fixation, store user data
    startSecureSession();
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['full_name'] = (string) $user['full_name'];
    $_SESSION['email'] = (string) $user['email'];

    sendJsonResponse(200, [
        'success' => true,
        'message' => 'Login successful! Redirecting to your dashboard...',
        'redirect' => 'dashboard.php',
        'user' => [
            'user_id' => (int) $user['user_id'],
            'full_name' => (string) $user['full_name'],
        ],
    ]);
} catch (Throwable $e) {
    error_log('Read2Recall login error: ' . $e->getMessage());
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'Unable to process login right now. Please try again later.',
    ]);
}
