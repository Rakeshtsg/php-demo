<?php
// checkout.php
header('Content-Type: application/json');
include 'db.php';

// 1. Get the raw JSON sent by JavaScript
$json = file_get_contents('php://input');
$cartItems = json_decode($json, true);

if (empty($cartItems)) {
    echo json_encode(['status' => 'error', 'message' => 'Cart is empty']);
    exit;
}

try {
    // 2. Start a Transaction (All or Nothing)
    // If one item fails (out of stock), we cancel the WHOLE order.
    $pdo->beginTransaction();

    foreach ($cartItems as $item) {
        $id = $item['id'];
        $qtyRequest = $item['qty'];

        // A. Check current stock
        $stmt = $pdo->prepare("SELECT stock, name FROM components WHERE id = ? FOR UPDATE");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) {
            throw new Exception("Product ID $id not found.");
        }

        if ($product['stock'] < $qtyRequest) {
            throw new Exception("Sorry, '{$product['name']}' only has {$product['stock']} left.");
        }

        // B. Deduct Stock
        $update = $pdo->prepare("UPDATE components SET stock = stock - ? WHERE id = ?");
        $update->execute([$qtyRequest, $id]);
    }

    // 3. Commit the Transaction (Save changes)
    $pdo->commit();
    echo json_encode(['status' => 'success', 'message' => 'Order placed! Stock updated.']);

} catch (Exception $e) {
    // 4. Rollback (Undo everything if there was an error)
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>