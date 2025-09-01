-- Add authentication fields to customers table
ALTER TABLE customers 
ADD COLUMN IF NOT EXISTS password VARCHAR(255) NULL,
ADD COLUMN IF NOT EXISTS is_active BOOLEAN DEFAULT TRUE,
ADD COLUMN IF NOT EXISTS last_login TIMESTAMP NULL,
ADD COLUMN IF NOT EXISTS created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
ADD COLUMN IF NOT EXISTS updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;

-- Update existing customers with default password (they'll need to reset)
UPDATE customers SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE password IS NULL;

-- Add unique constraint on email for authentication
ALTER TABLE customers 
ADD UNIQUE INDEX idx_unique_email (email);

-- Verify the changes
DESCRIBE customers;
SELECT id, name, email, is_active FROM customers;
