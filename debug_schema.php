<?php
require 'conn/config.php';
try {
    $stmt = $pdo->query("DESCRIBE payments");
    echo "<pre>";
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
    echo "</pre>";
} catch (Exception $e) {
    echo $e->getMessage();
}
?>