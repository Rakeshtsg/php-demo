<?php
include 'db.php';

if (isset($_POST['sku']) && isset($_POST['name'])) {
    
    // 1. Capture Data
    $sku = $_POST['sku'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // 2. Insert Query (Secure)
    $sql = "INSERT INTO components (sku, name, category, price, stock) VALUES (:sku, :name, :cat, :price, :stock)";
    $stmt = $pdo->prepare($sql);
    
    $result = $stmt->execute([
        'sku' => $sku,
        'name' => $name,
        'cat' => $category,
        'price' => $price,
        'stock' => $stock
    ]);

    if ($result) {
        // Return the ID of the new row so JS can make it editable immediately
        echo $pdo->lastInsertId();
    } else {
        echo "Error";
    }
}
?>