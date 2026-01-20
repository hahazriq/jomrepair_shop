<?php
require 'conn/config.php';

try {
    echo "<h1>Updating Colors Schema</h1>";

    // Create table
    $sql = "CREATE TABLE IF NOT EXISTS colors (
        color_id INT AUTO_INCREMENT PRIMARY KEY,
        color_name VARCHAR(50) NOT NULL UNIQUE
    )";
    $pdo->exec($sql);
    echo "<p>Table 'colors' created or already exists.</p>";

    // Insert default colors
    $defaults = [
        'Black',
        'White',
        'Silver',
        'Gold',
        'Space Gray',
        'Midnight Green',
        'Pacific Blue',
        'Sierra Blue',
        'Deep Purple',
        'Titanium',
        'Red',
        'Blue',
        'Green',
        'Yellow',
        'Pink',
        'Purple'
    ];

    $stmt = $pdo->prepare("INSERT IGNORE INTO colors (color_name) VALUES (?)");
    $count = 0;
    foreach ($defaults as $color) {
        if ($stmt->execute([$color])) {
            if ($stmt->rowCount() > 0)
                $count++;
        }
    }
    echo "<p>inserted $count new default colors.</p>";

    echo "<h1>Current Colors</h1>";
    $stmt = $pdo->query("SELECT * FROM colors ORDER BY color_name");
    echo "<ul>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<li>{$row['color_id']}: {$row['color_name']}</li>";
    }
    echo "</ul>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>