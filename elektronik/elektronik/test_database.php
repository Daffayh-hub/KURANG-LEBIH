<?php
// test_database.php - Script to test database connection and table existence
require_once 'config.php';

try {
    $pdo = getConnection();
    echo "Database connection successful!\n";
    
    // Check if orders table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'orders'");
    $ordersTableExists = $stmt->fetch();
    
    // Check if products table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'products'");
    $productsTableExists = $stmt->fetch();
    
    echo "Orders table exists: " . ($ordersTableExists ? "Yes" : "No") . "\n";
    echo "Products table exists: " . ($productsTableExists ? "Yes" : "No") . "\n";
    
    if ($ordersTableExists) {
        // Count orders
        $ordersCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        echo "Total orders: " . $ordersCount . "\n";
    }
    
    if ($productsTableExists) {
        // Count products
        $productsCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        echo "Total products: " . $productsCount . "\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
