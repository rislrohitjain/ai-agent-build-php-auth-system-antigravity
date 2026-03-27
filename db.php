<?php
// db.php - Database connection setup (@dev)
$host = "localhost";
$user = "Admin";
$pass = "Admin@123";
$dbname = "ai-agent-build-php-auth-system-antigravity";

// Configure error logging for @monitoring
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/errors.log');

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // strict exceptions
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Log connection error
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Check errors.log for details.");
}
?>
