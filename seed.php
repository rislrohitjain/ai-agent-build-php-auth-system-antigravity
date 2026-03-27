<?php
require_once __DIR__ . '/db.php';

// Known hash for 'password'
$hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

$inserted = 0;
for ($i = 1; $i <= 10; $i++) {
    $username = 'tester' . $i;
    try {
        $stmt = $pdo->prepare('INSERT IGNORE INTO users (username, password_hash) VALUES (?, ?)');
        $stmt->execute([$username, $hash]);
        if ($stmt->rowCount() > 0) {
            $inserted++;
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
}
echo "Successfully seeded $inserted sample user(s) with password 'password'.\n";
