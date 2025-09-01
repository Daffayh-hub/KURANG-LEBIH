-- Create missing tables for the e-commerce system
-- This script creates customers and product_reviews tables that are referenced in product_detail.php

-- Create customers table
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create product_reviews table
CREATE TABLE IF NOT EXISTS product_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    customer_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    review_text TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    INDEX idx_product_id (product_id),
    INDEX idx_customer_id (customer_id),
    INDEX idx_created_at (created_at)
);

-- Insert sample customers for testing
INSERT IGNORE INTO customers (name, email, phone, address) VALUES
('Budi Santoso', 'budi@example.com', '081234567890', 'Jl. Merdeka No. 123, Jakarta'),
('Siti Nurhaliza', 'siti@example.com', '082345678901', 'Jl. Sudirman No. 45, Bandung'),
('Andi Wijaya', 'andi@example.com', '083456789012', 'Jl. Gatot Subroto No. 78, Surabaya');

-- Insert sample reviews for testing
INSERT IGNORE INTO product_reviews (product_id, customer_id, rating, review_text) VALUES
(1, 1, 5, 'Produk sangat bagus dan sesuai dengan deskripsi. Pengiriman cepat!'),
(1, 2, 4, 'Kualitas produk baik, harga sesuai. Recommended.'),
(2, 3, 5, 'Sangat puas dengan pembelian ini. Mantap!'),
(3, 1, 4, 'Produk original dan berkualitas tinggi.'),
(4, 2, 5, 'Luar biasa! Kualitas premium dengan harga terjangkau.');

-- Verify tables were created
SELECT 'customers' as table_name, COUNT(*) as record_count FROM customers
UNION ALL
SELECT 'product_reviews' as table_name, COUNT(*) as record_count FROM product_reviews;
