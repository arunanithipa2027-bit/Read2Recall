<?php
/**
 * Read2Recall - User Registration Endpoint (Module 1)
 *
 * Handles POST requests to register a new user into the `users` table.
 * Validates all inputs, checks duplicate email, hashes password with
 * password_hash(), and inserts via PDO prepared statements.
 */

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../config/database.php';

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
        'message' => 'Method not allowed. Please submit the registration form via POST.',
    ]);
}

$input = getRequestData();

$fullName = trim((string) ($input['full_name'] ?? ''));
$email = strtolower(trim((string) ($input['email'] ?? '')));
$password = (string) ($input['password'] ?? '');
$confirmPassword = (string) ($input['confirm_password'] ?? '');

$errors = [];

// 1. Validate full name (matches users.full_name VARCHAR(100))
if ($fullName === '') {
    $errors['full_name'] = 'Full name is required.';
} elseif (mb_strlen($fullName) < 2) {
    $errors['full_name'] = 'Full name must be at least 2 characters long.';
} elseif (mb_strlen($fullName) > 100) {
    $errors['full_name'] = 'Full name must not exceed 100 characters.';
}

// 2. Validate email format and length (matches users.email VARCHAR(255))
if ($email === '') {
    $errors['email'] = 'Email address is required.';
} elseif (strlen($email) > 255) {
    $errors['email'] = 'Email address must not exceed 255 characters.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

// 3. Validate password
if ($password === '') {
    $errors['password'] = 'Password is required.';
} elseif (strlen($password) < 8) {
    $errors['password'] = 'Password must be at least 8 characters long.';
} elseif (strlen($password) > 72) {
    $errors['password'] = 'Password must not exceed 72 characters.';
}

// 4. Validate confirm password
if ($confirmPassword === '') {
    $errors['confirm_password'] = 'Please confirm your password.';
} elseif ($password !== $confirmPassword) {
    $errors['confirm_password'] = 'Passwords do not match.';
}

if (!empty($errors)) {
    sendJsonResponse(400, [
        'success' => false,
        'message' => 'Please fix the highlighted errors and try again.',
        'errors' => $errors,
    ]);
}

try {
    $pdo = getDbConnection();

    // 5. Check whether the email already exists
    $checkStmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
    $checkStmt->execute([':email' => $email]);

    if ($checkStmt->fetch() !== false) {
        sendJsonResponse(409, [
            'success' => false,
            'message' => 'An account with this email address already exists.',
            'errors' => [
                'email' => 'This email address is already registered.',
            ],
        ]);
    }

    // 6. Hash the password securely (never store plain-text passwords)
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // 7. Insert the new user into the existing `users` table
    $insertStmt = $pdo->prepare(
        'INSERT INTO users (full_name, email, password_hash) VALUES (:full_name, :email, :password_hash)'
    );
    $insertStmt->execute([
        ':full_name' => $fullName,
        ':email' => $email,
        ':password_hash' => $passwordHash,
    ]);

    $newUserId = (int) $pdo->lastInsertId();

    sendJsonResponse(201, [
        'success' => true,
        'message' => 'Account created successfully! Welcome to Read2Recall.',
        'user' => [
            'user_id' => $newUserId,
            'full_name' => $fullName,
            'email' => $email,
        ],
    ]);
} catch (PDOException $e) {
    // Handle race-condition duplicate email (SQLSTATE 23000)
    if ($e->getCode() === '23000') {
        sendJsonResponse(409, [
            'success' => false,
            'message' => 'An account with this email address already exists.',
            'errors' => [
                'email' => 'This email address is already registered.',
            ],
        ]);
    }

    error_log('Read2Recall registration PDO error: ' . $e->getMessage());
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'A server error occurred while creating your account. Please try again later.',
    ]);
} catch (Throwable $e) {
    error_log('Read2Recall registration error: ' . $e->getMessage());
    sendJsonResponse(500, [
        'success' => false,
        'message' => 'Unable to process registration right now. Please check the server configuration.',
    ]);
}
