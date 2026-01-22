<?php
// 1. Connect
header('Content-Type: application/json'); // Tell browser this is data, not a website
include 'db.php';

// 2. Fetch Data
try {
    // Only fetch 'Active' items (we don't show hidden stock to customers)
    $stmt = $pdo->query("SELECT * FROM components WHERE stock > 0");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Output JSON
    echo json_encode($products);
} catch(PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>