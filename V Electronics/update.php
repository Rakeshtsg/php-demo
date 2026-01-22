<?php
include 'db.php';

// Check if we received the data
if(isset($_POST["id"])) {
    
    // Get data safely
    $id = $_POST["id"];
    $column_name = $_POST["column"];
    $value = $_POST["value"];

    // SECURITY: Whitelist allowed columns to prevent hackers from editing ID or restricted fields
    $allowed_columns = ['name', 'price', 'stock', 'sku'];
    
    if (in_array($column_name, $allowed_columns)) {
        
        // Prepare the SQL (The Secure Way)
        $sql = "UPDATE components SET $column_name = :value WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        if($stmt->execute(['value' => $value, 'id' => $id])) {
            echo "Updated successfully";
        } else {
            echo "Error updating";
        }
    } else {
        echo "Invalid Column";
    }
}
?>