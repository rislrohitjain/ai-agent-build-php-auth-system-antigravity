<?php
require_once 'db.php';

try {
    // Drop it if it already exists for clean re-runs
    $pdo->exec("DROP PROCEDURE IF EXISTS GetUsersWithAvatar");
    
    // Create the Stored Procedure
    $sql = "
    CREATE PROCEDURE GetUsersWithAvatar()
    BEGIN
        SELECT 
            id, 
            username, 
            created_at,
            CASE 
                WHEN profile_pic IS NULL OR profile_pic = '' THEN 'uploads/default.svg'
                WHEN profile_pic = 'default.svg' THEN 'uploads/default.svg'
                ELSE CONCAT('uploads/', profile_pic)
            END AS avatar_url
        FROM users
        ORDER BY id ASC;
    END;
    ";
    
    $pdo->exec($sql);
    echo "Stored Procedure 'GetUsersWithAvatar' created successfully!\n";
    
    // Test the SP to ensure it works
    $stmt = $pdo->query("CALL GetUsersWithAvatar()");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "Total records fetched from SP: " . count($results) . "\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
