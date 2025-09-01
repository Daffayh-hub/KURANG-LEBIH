-- Script untuk menambahkan kolom customer_phone ke tabel orders
-- Jalankan script ini untuk memperbaiki error "Unknown column 'customer_phone'"

USE toko_online;

-- Tambahkan kolom customer_phone ke tabel orders jika belum ada
ALTER TABLE orders ADD COLUMN IF NOT EXISTS customer_phone VARCHAR(20) NOT NULL AFTER customer_email;

-- Update struktur tabel orders agar sesuai dengan kebutuhan checkout
-- Pastikan semua kolom yang dibutuhkan oleh checkout.php ada
ALTER TABLE orders 
ADD COLUMN IF NOT EXISTS order_number VARCHAR(50) UNIQUE AFTER id,
ADD COLUMN IF NOT EXISTS shipping_method VARCHAR(20) NOT NULL AFTER customer_address,
ADD COLUMN IF NOT EXISTS payment_method VARCHAR(20) NOT NULL AFTER shipping_method,
ADD COLUMN IF NOT EXISTS subtotal DECIMAL(10,2) NOT NULL AFTER payment_method,
ADD COLUMN IF NOT EXISTS shipping_cost DECIMAL(10,2) NOT NULL AFTER subtotal,
MODIFY COLUMN status ENUM('pending','processing','shipped','in_transit','delivered','cancelled') DEFAULT 'pending';

-- Tambahkan index untuk performa query yang lebih baik
CREATE INDEX IF NOT EXISTS idx_order_number ON orders(order_number);
CREATE INDEX IF NOT EXISTS idx_order_status ON orders(status);
CREATE INDEX IF NOT EXISTS idx_order_date ON orders(order_date);

-- Cek struktur tabel setelah update
DESCRIBE orders;

-- Query untuk verifikasi
SELECT 'Kolom customer_phone berhasil ditambahkan!' AS status;
