<?php
// fix_tablespace.php - Script to fix tablespace issues with orders table
require_once 'config.php';

try {
    $pdo = getConnection();
    
    echo "Attempting to fix tablespace issues...\n";
    
    // First try to discard the tablespace if it exists
    try {
        $pdo->exec("ALTER TABLE orders DISCARD TABLESPACE");
        echo "Tablespace discarded successfully.\n";
    } catch(PDOException $e) {
        echo "Could not discard tablespace (table may not exist): " . $e->getMessage() . "\n";
    }
    
    // Now try to drop the table if it exists
    try {
        $pdo->exec("DROP TABLE IF EXISTS orders");
        echo "Orders table dropped (if it existed).\n";
    } catch(PDOException $e) {
        echo "Could not drop orders table: " . $e->getMessage() . "\n";
    }
    
    // Now create the orders table fresh
    $sql = "CREATE TABLE `orders` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `customer_name` varchar(255) NOT NULL,
        `customer_email` varchar(255) NOT NULL,
        `customer_address` text NOT NULL,
        `total_amount` decimal(10,2) NOT NULL,
        `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
        `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $pdo->exec($sql);
    echo "Orders table created successfully!\n";
    
    // Check if order_items table exists and drop it if needed
    try {
        $pdo->exec("DROP TABLE IF EXISTS order_items");
        echo "Order_items table dropped (if it existed).\n";
    } catch(PDOException $e) {
        echo "Could not drop order_items table: " . $e->getMessage() . "\n";
    }
    
    // Create order_items table
    $sql = "CREATE TABLE `order_items` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `order_id` int(11) NOT NULL,
        `product_id` int(11) NOT NULL,
        `quantity` int(11) NOT NULL,
        `price` decimal(10,2) NOT NULL,
        PRIMARY KEY (`id`),
        KEY `order_id` (`order_id`),
        KEY `product_id` (`product_id`),
        CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
        CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    
    $pdo->exec($sql);
    echo "Order_items table created successfully!\n";
    
    echo "All tables created successfully. You can now access the admin dashboard.\n";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "You may need to manually fix the tablespace issue in MySQL.\n";
}
?>
