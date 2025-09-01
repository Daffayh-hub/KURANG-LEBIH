-- Update database structure to fix all missing columns
-- This script adds missing columns to existing tables

-- Add missing columns to products table
ALTER TABLE products 
ADD COLUMN IF NOT EXISTS stock INT DEFAULT 100,
ADD COLUMN IF NOT EXISTS weight INT DEFAULT 0,
ADD COLUMN IF NOT EXISTS category VARCHAR(100) DEFAULT 'General';

-- Create customers table if not exists
CREATE TABLE IF NOT EXISTS customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Create product_reviews table if not exists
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

-- Update existing products with proper data
UPDATE products SET stock = 50, weight = 187, category = 'Smartphone' WHERE name LIKE '%iPhone%';
UPDATE products SET stock = 30, weight = 232, category = 'Smartphone' WHERE name LIKE '%Galaxy%';
UPDATE products SET stock = 25, weight = 1240, category = 'Laptop' WHERE name LIKE '%MacBook%';
UPDATE products SET stock = 40, weight = 682, category = 'Tablet' WHERE name LIKE '%iPad%';
UPDATE products SET stock = 100, weight = 250, category = 'Audio' WHERE name LIKE '%Sony%';
UPDATE products SET stock = 200, weight = 50, category = 'Audio' WHERE name LIKE '%AirPods%';
UPDATE products SET stock = 15, weight = 25000, category = 'TV' WHERE name LIKE '%TV%';
UPDATE products SET stock = 20, weight = 4500, category = 'Gaming' WHERE name LIKE '%PlayStation%';

-- Insert sample customers
INSERT IGNORE INTO customers (name, email, phone, address) VALUES
('Budi Santoso', 'budi@example.com', '081234567890', 'Jl. Merdeka No. 123, Jakarta'),
('Siti Nurhaliza', 'siti@example.com', '082345678901', 'Jl. Sudirman No. 45, Bandung'),
('Andi Wijaya', 'andi@example.com', '083456789012', 'Jl. Gatot Subroto No. 78, Surabaya');

-- Insert sample reviews
INSERT IGNORE INTO product_reviews (product_id, customer_id, rating, review_text) VALUES
(1, 1, 5, 'Produk sangat bagus dan sesuai dengan deskripsi. Pengiriman cepat!'),
(1, 2, 4, 'Kualitas produk baik, harga sesuai. Recommended.'),
(2, 3, 5, 'Sangat puas dengan pembelian ini. Mantap!'),
(3, 1, 4, 'Produk original dan berkualitas tinggi.'),
(4, 2, 5, 'Luar biasa! Kualitas premium dengan harga terjangkau.');

-- Verify the updates
SELECT 'products updated' as status, COUNT(*) as count FROM products WHERE stock IS NOT NULL
UNION ALL
SELECT 'customers created' as status, COUNT(*) as count FROM customers
UNION ALL
SELECT 'reviews created' as status, COUNT(*) as count FROM product_reviews;
