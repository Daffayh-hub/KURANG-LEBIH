<?php
// Script to create the orders table
require_once 'config.php';

try {
    $pdo = getConnection();
    
    // SQL to create orders table
    $sql = "CREATE TABLE IF NOT EXISTS `orders` (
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
    
} catch(PDOException $e) {
    echo "Error creating orders table: " . $e->getMessage() . "\n";
}
