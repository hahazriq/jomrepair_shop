<?php
require 'conn/config.php';

try {
    echo "<h1>Applying Payment Schema Updates...</h1>";

    $updates = [
        "ALTER TABLE payments ADD COLUMN payment_method VARCHAR(50) DEFAULT 'card'"
    ];

    foreach ($updates as $sql) {
        try {
            $pdo->exec($sql);
            echo "<p style='color:green'>Success: $sql</p>";
        } catch (PDOException $e) {
            if ($e->getCode() == '42S21') {
                echo "<p style='color:orange'>Skipped (Column exists): $sql</p>";
            } else {
                echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
            }
        }
    }
    echo "<h3>Payment Schema Update Complete.</h3>";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>