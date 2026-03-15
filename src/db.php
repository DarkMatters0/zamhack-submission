<?php
/**
 * db.php — Database connection helper
 * ZamHack Web Dev Sprint 2025 · Team ByteBuilders
 *
 * Update the constants below with your local credentials.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'zamhack_skills');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$dsn = sprintf(
    'mysql:host=%s;dbname=%s;charset=%s',
    DB_HOST,
    DB_NAME,
    DB_CHARSET
);

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    // In production, never expose the raw error message
    error_log($e->getMessage());
    die('<p style="font-family:sans-serif;color:#c0392b;padding:2rem;">
        Database connection failed. Please check your credentials in <code>src/db.php</code>.
    </p>');
}
