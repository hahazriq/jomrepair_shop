<?php
require 'conn/config.php';

try {
    echo "<h1>Updating Payment Schema</h1>";

    // Change ENUM to VARCHAR
    $sql = "ALTER TABLE payments MODIFY COLUMN payment_status VARCHAR(50) DEFAULT 'Pending'";
    $pdo->exec($sql);
    echo "<p>Successfully changed payment_status to VARCHAR(50)</p>";

    // Fix existing broken records (empty status but has paid_at timestamp)
    $sqlFix = "UPDATE payments SET payment_status = 'Paid' WHERE (payment_status = '' OR payment_status IS NULL) AND paid_at IS NOT NULL";
    $count = $pdo->exec($sqlFix);
    echo "<p>Fixed $count records with empty status but existing paid_at date.</p>";

    echo "<h1>New Schema</h1>";
    $stmt = $pdo->query("DESCRIBE payments");
    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>