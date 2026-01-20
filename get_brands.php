<?php
require 'conn/config.php';
header('Content-Type: application/json');

$categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

if ($categoryId > 0) {
    $stmt = $pdo->prepare("SELECT brand_id, brand_name FROM brands WHERE category_id = ? ORDER BY brand_name");
    $stmt->execute([$categoryId]);
    $brands = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($brands);
} else {
    echo json_encode([]);
}
?>