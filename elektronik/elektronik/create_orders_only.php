<?php
// create_orders_only.php - Script to create only the orders table
require_once 'config.php';

try {
    $pdo = getConnection();
    
    // First, check if orders table exists and drop it if it does (to avoid tablespace issues)
    $stmt = $pdo->query("SHOW TABLES LIKE 'orders'");
    if ($stmt->fetch()) {
        echo "Orders table exists, dropping it first...\n";
        $pdo->exec("DROP TABLE orders");
        echo "Orders table dropped.\n";
    }
    
    // Create the orders table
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
    
    // Also create order_items table if it doesn't exist
    $stmt = $pdo->query("SHOW TABLES LIKE 'order_items'");
    if (!$stmt->fetch()) {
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
    } else {
        echo "Order_items table already exists.\n";
    }
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
