<?php
require 'conn/config.php';

try {
    echo "<h1>Applying Schema Updates...</h1>";

    // 1. Add checker_diagnosis
    // We utilize a try-catch or silence errors if column exists, but simple ADD COLUMN is fine for dev.
    // Better to check if exists first to avoid fatal error on re-run, but for this env simple ALTER is okay usually if I know state.
    // actually, let's just try ALTER IGNORE or similar logic by catching exception.

    $updates = [
        "ALTER TABLE jobs ADD COLUMN checker_diagnosis TEXT DEFAULT NULL",
        "ALTER TABLE jobs ADD COLUMN agreement_status ENUM('pending', 'agreed', 'cancelled') DEFAULT 'pending'",
        "ALTER TABLE jobs ADD COLUMN pickup_status ENUM('pending', 'confirmed', 'collected') DEFAULT 'pending'"
    ];

    foreach ($updates as $sql) {
        try {
            $pdo->exec($sql);
            echo "<p style='color:green'>Success: $sql</p>";
        } catch (PDOException $e) {
            // Error code 42S21 means Duplicate column name
            if ($e->getCode() == '42S21') {
                echo "<p style='color:orange'>Skipped (Column exists): $sql</p>";
            } else {
                echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
            }
        }
    }

    echo "<h3>Schema Update Complete.</h3>";

    // Verify
    $stmt = $pdo->query("DESCRIBE jobs");
    echo "<pre>" . print_r($stmt->fetchAll(PDO::FETCH_ASSOC), true) . "</pre>";

} catch (Exception $e) {
    echo $e->getMessage();
}
?>