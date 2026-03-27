<?php
// Setup script to initialize DB using pure PDO
$host = "localhost";
$user = "Admin";
$pass = "Admin@123";

try {
    // Connect without dbname first
    $pdo = new PDO("mysql:host=$host", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute schema
    $sql = file_get_contents(__DIR__ . '/database/schema.sql');
    $pdo->exec($sql);
    
    echo "Database setup extremely successful.\n";
} catch (PDOException $e) {
    echo "Setup failed: " . $e->getMessage() . "\n";
    exit(1);
}
