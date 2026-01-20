<?php
require 'conn/config.php';
try {
    // Check for any image related columns
    $stmt = $pdo->query("SELECT TABLE_NAME, COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'jomrepair_shop' AND (COLUMN_NAME LIKE '%img%' OR COLUMN_NAME LIKE '%image%' OR COLUMN_NAME LIKE '%photo%' OR COLUMN_NAME LIKE '%file%')");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));

    // Also get all columns of JOBS table to be sure
    echo "\n\nJOBS TABLE COLUMNS:\n";
    $stmt2 = $pdo->query("DESCRIBE jobs");
    print_r($stmt2->fetchAll(PDO::FETCH_ASSOC));

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
