<?php
require_once __DIR__ . '/db.php';

try {
    // Add column if not exists
    $pdo->exec("ALTER TABLE users ADD COLUMN profile_pic VARCHAR(255) DEFAULT 'default.svg'");
    echo "Column profile_pic added successfully.\n";
} catch (PDOException $e) {
    // Column might already exist, which throws an error we can ignore, or it's a real error
    echo "Notice: " . $e->getMessage() . "\n";
}

// Generate default.svg as placeholder avatar
$svg = '<svg xmlns="http://www.w3.org/2000/svg" width="150" height="150" viewBox="0 0 150 150">
    <rect width="150" height="150" fill="#e9ecef" />
    <circle cx="75" cy="60" r="30" fill="#adb5bd" />
    <path d="M 25 150 Q 75 90 125 150 Z" fill="#adb5bd" />
</svg>';

if (!is_dir(__DIR__ . '/uploads')) {
    mkdir(__DIR__ . '/uploads', 0755, true);
}

file_put_contents(__DIR__ . '/uploads/default.svg', $svg);
echo "Created uploads/default.svg placeholder.\n";
