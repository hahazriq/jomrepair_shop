<?php
require 'conn/config.php';
header('Content-Type: application/json');

$brandId = isset($_GET['brand_id']) ? (int) $_GET['brand_id'] : 0;

if ($brandId > 0) {
    $stmt = $pdo->prepare("SELECT model_id, model_name FROM device_models WHERE brand_id = ? ORDER BY model_name");
    $stmt->execute([$brandId]);
    $models = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($models);
} else {
    echo json_encode([]);
}
?>