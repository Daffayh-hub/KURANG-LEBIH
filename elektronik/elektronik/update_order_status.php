<?php
session_start();
require_once 'config.php';

error_log("Attempting to update order ID: $order_id to status: $status"); 
error_log("Order ID: $order_id, Status: $status"); // Log the values for debugging
// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    try {
        $pdo = getConnection();
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$status, $order_id]);
        header("Location: orders.php?success=updated");
        exit();
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
        // Optionally, you can handle the error here (e.g., log it or display a message)
    }
} else {
    header("Location: orders.php");
    exit();
}
?>
