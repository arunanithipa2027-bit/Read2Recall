<?php
/**
 * Read2Recall - MySQL Database Configuration (PDO)
 *
 * Reads database credentials from the project root `.env` file
 * and provides a shared PDO connection configured with UTF-8 (utf8mb4)
 * and exception error handling.
 */

declare(strict_types=1);

/**
 * Load key-value pairs from a `.env` file into an associative array.
 *
 * @param string $envPath Absolute path to the `.env` file.
 * @return array<string, string>
 * @throws RuntimeException If the `.env` file is missing or unreadable.
 */
function loadEnv(string $envPath): array
{
    if (!is_file($envPath) || !is_readable($envPath)) {
        throw new RuntimeException(
            'Configuration file (.env) not found. Copy .env.example to .env and configure your database settings.'
        );
    }

    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        throw new RuntimeException('Unable to read the .env configuration file.');
    }

    $vars = [];

    foreach ($lines as $line) {
        $trimmed = trim($line);

        // Skip empty lines and comments
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }

        // Only process lines containing KEY=VALUE
        $separatorPos = strpos($trimmed, '=');
        if ($separatorPos === false) {
            continue;
        }

        $key = trim(substr($trimmed, 0, $separatorPos));
        $value = trim(substr($trimmed, $separatorPos + 1));

        // Strip matching surrounding quotes if present
        if (
            strlen($value) >= 2 &&
            (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        if ($key !== '') {
            $vars[$key] = $value;
        }
    }

    return $vars;
}

/**
 * Create (or reuse) the PDO connection to the Read2Recall MySQL database.
 *
 * @return PDO
 * @throws RuntimeException If configuration is invalid or the connection fails.
 */
function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
    $env = loadEnv($envPath);

    $host = $env['DB_HOST'] ?? '';
    $port = $env['DB_PORT'] ?? '3306';
    $dbName = !empty($env['DB_NAME']) ? $env['DB_NAME'] : 'read2recall';
    $username = $env['DB_USER'] ?? '';

    if ($host === '' || $username === '' || !array_key_exists('DB_PASS', $env)) {
        throw new RuntimeException(
            'Incomplete database configuration in .env. Ensure DB_HOST, DB_NAME, DB_USER, and DB_PASS are defined.'
        );
    }

    $password = $env['DB_PASS'];

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $dbName
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
        return $pdo;
    } catch (PDOException $e) {
        // Log technical details server-side without exposing credentials to clients
        error_log('Read2Recall database connection error: ' . $e->getMessage());
        throw new RuntimeException(
            'Unable to connect to the database. Verify MySQL is running in XAMPP and check your .env settings.'
        );
    }
}
