-- Database: toko_online
-- Struktur tabel untuk toko elektronik online

-- Tabel products
CREATE TABLE IF NOT EXISTS `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel orders
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel order_items
CREATE TABLE IF NOT EXISTS `order_items` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data sample untuk produk
INSERT INTO `products` (`name`, `description`, `price`, `image`, `status`) VALUES
('iPhone 15 Pro 256GB', 'Smartphone flagship terbaru dengan chip A17 Pro yang super cepat dan kamera profesional', 19999000, 'https://via.placeholder.com/400x300/667eea/ffffff?text=iPhone+15+Pro', 'active'),
('Samsung Galaxy S24 Ultra', 'Smartphone Android premium dengan S Pen dan kamera 200MP', 17999000, 'https://via.placeholder.com/400x300/28a745/ffffff?text=Galaxy+S24', 'active'),
('MacBook Air M2 512GB', 'Laptop ringan dan powerful untuk produktivitas maksimal', 18999000, 'https://via.placeholder.com/400x300/dc3545/ffffff?text=MacBook+Air', 'active'),
('iPad Pro 12.9" M2', 'Tablet profesional dengan layar Liquid Retina XDR', 15999000, 'https://via.placeholder.com/400x300/ffc107/ffffff?text=iPad+Pro', 'active'),
('Sony WH-1000XM5', 'Headphone noise cancelling terbaik dengan kualitas suara premium', 4999000, 'https://via.placeholder.com/400x300/6f42c1/ffffff?text=Sony+WH-1000XM5', 'active'),
('AirPods Pro 2', 'Earbuds premium dengan noise cancelling adaptif', 3799000, 'https://via.placeholder.com/400x300/20c997/ffffff?text=AirPods+Pro', 'active'),
('Samsung 65" 4K Smart TV', 'TV 65 inch dengan teknologi QLED dan Smart Hub', 12999000, 'https://via.placeholder.com/400x300/17a2b8/ffffff?text=Samsung+TV', 'active'),
('PlayStation 5', 'Konsol gaming next-gen dengan performa luar biasa', 8999000, 'https://via.placeholder.com/400x300/ff6b6b/ffffff?text=PS5', 'active');



-- Query untuk melihat semua produk
SELECT * FROM products WHERE status = 'active' ORDER BY id DESC;

-- Query untuk melihat semua pesanan
SELECT * FROM orders ORDER BY id DESC;
