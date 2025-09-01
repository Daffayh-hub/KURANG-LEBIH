-- Tabel product_reviews yang kompatibel dengan phpMyAdmin
CREATE TABLE IF NOT EXISTS product_reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    customer_id INT NOT NULL,
    rating INT NOT NULL,
    review_text TEXT,
    review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Validasi rating dilakukan di aplikasi (1-5)
-- Index untuk performa
CREATE INDEX idx_product_id ON product_reviews(product_id);
CREATE INDEX idx_customer_id ON product_reviews(customer_id);
CREATE INDEX idx_review_date ON product_reviews(review_date);

-- Catatan: Pastikan tabel products dan customers sudah ada
-- Jika ingin menambahkan foreign key, lakukan setelah kedua tabel tersebut dibuat
