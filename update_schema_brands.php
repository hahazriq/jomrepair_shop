<?php
require 'conn/config.php';

try {
    echo "<h1>Creating Brands Table...</h1>";

    $sql = "CREATE TABLE IF NOT EXISTS brands (
        brand_id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        brand_name VARCHAR(50) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES device_categories(category_id) ON DELETE CASCADE
    ) ENGINE=InnoDB";

    $pdo->exec($sql);
    echo "<p style='color:green'>Success: Created 'brands' table.</p>";

    // Populate initial data (Smartphone only for now based on legacy array)
    // First value is category_id for 'Smartphone'. We need to find it.
    // Assuming 1 is Smartphone, 2 is Tablet etc. Or we insert blindly if we know IDs.
    // Let's fetch categories first to be safe.

    $stmt = $pdo->query("SELECT category_id, category_name FROM device_categories");
    $cats = $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // id => name

    // Reverse lookup name => id
    $catIds = array_flip($cats);

    $initialData = [
        'Smartphone' => ['Apple', 'Samsung', 'Xiaomi', 'Vivo', 'Oppo', 'Huawei', 'Honor', 'Sony', 'OnePlus', 'Realme'],
        'Tablet' => ['Apple', 'Samsung', 'Lenovo', 'Huawei', 'Microsoft'],
        'Laptop' => ['Apple', 'Dell', 'HP', 'Lenovo', 'Asus', 'Acer', 'Microsoft', 'MSI'],
        'Smartwatch' => ['Apple', 'Samsung', 'Garmin', 'Huawei', 'Xiaomi']
    ];

    $insertQuery = "INSERT INTO brands (category_id, brand_name) VALUES (:cid, :bname)";
    $stmt = $pdo->prepare($insertQuery);

    foreach ($initialData as $catName => $brands) {
        if (isset($catIds[$catName])) {
            $cid = $catIds[$catName];
            foreach ($brands as $brand) {
                // Check if exists
                $check = $pdo->prepare("SELECT COUNT(*) FROM brands WHERE category_id = ? AND brand_name = ?");
                $check->execute([$cid, $brand]);
                if ($check->fetchColumn() == 0) {
                    $stmt->execute([':cid' => $cid, ':bname' => $brand]);
                    echo "Added $brand to $catName<br>";
                }
            }
        } else {
            echo "<p style='color:orange'>Warning: Category '$catName' not found.</p>";
        }
    }

} catch (PDOException $e) {
    echo "<p style='color:red'>" . $e->getMessage() . "</p>";
}
?>