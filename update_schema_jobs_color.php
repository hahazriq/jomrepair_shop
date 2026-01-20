<?php
require 'conn/config.php';

try {
    echo "<h1>Updating Jobs Schema</h1>";

    // Add phone_color column if it doesn't exist
    // MySQL 8.0+ supports IF NOT EXISTS in ALTER TABLE, but for broader compatibility typically we check schema or just ignore error
    // Simple way: check if column exists
    $check = $pdo->query("SHOW COLUMNS FROM jobs LIKE 'phone_color'");
    if ($check->rowCount() == 0) {
        $sql = "ALTER TABLE jobs ADD COLUMN phone_color VARCHAR(50) AFTER model";
        $pdo->exec($sql);
        echo "<p>Column 'phone_color' added to 'jobs' table.</p>";
    } else {
        echo "<p>Column 'phone_color' already exists.</p>";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>