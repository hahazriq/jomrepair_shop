<?php
require 'conn/config.php';

try {
    echo "<h1>Table Schema: payments</h1>";
    $stmt = $pdo->query("DESCRIBE payments");
    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";

    echo "<h1>Recent Payments</h1>";
    $stmt = $pdo->query("SELECT * FROM payments ORDER BY payment_id DESC LIMIT 5");
    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";

    echo "<h1>Recent Jobs</h1>";
    $stmt = $pdo->query("SELECT job_id, phase, created_at FROM jobs ORDER BY job_id DESC LIMIT 5");
    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>