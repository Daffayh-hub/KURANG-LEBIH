<?php
// checkout.php - Halaman checkout lengkap
session_start();
require_once 'config.php';

// Redirect jika keranjang kosong
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$pdo = getConnection();

// Fungsi untuk mendapatkan detail produk
function getProductById($pdo, $product_id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    return $stmt->fetch();
}

// Hitung total keranjang
function calculateCartTotal($pdo) {
    $total = 0;
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($pdo, $product_id);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    return $total;
}

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    try {
        $pdo->beginTransaction();
        
        // Validasi input
        $customer_name = trim($_POST['customer_name']);
        $customer_email = trim($_POST['customer_email']);
        $customer_phone = trim($_POST['customer_phone']);
        $customer_address = trim($_POST['customer_address']);
        $shipping_method = $_POST['shipping_method'];
        $payment_method = $_POST['payment_method'];
        
        if (empty($customer_name) || empty($customer_email) || empty($customer_address)) {
            throw new Exception("Semua field wajib diisi!");
        }
        
        if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format email tidak valid!");
        }
        
        // Hitung total
        $subtotal = calculateCartTotal($pdo);
        $shipping_cost = ($shipping_method === 'express') ? 25000 : 15000;
        $total_amount = $subtotal + $shipping_cost;
        
        // Generate order number
        $order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 6));
        
        // Simpan order
        $stmt = $pdo->prepare("
            INSERT INTO orders (
                order_number, customer_name, customer_email, customer_phone, 
                customer_address, shipping_method, payment_method, 
                subtotal, shipping_cost, total_amount, order_date, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending')
        ");
        
        $stmt->execute([
            $order_number, $customer_name, $customer_email, $customer_phone,
            $customer_address, $shipping_method, $payment_method,
            $subtotal, $shipping_cost, $total_amount
        ]);
        
        $order_id = $pdo->lastInsertId();
        
        // Simpan detail order
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($pdo, $product_id);
            if ($product) {
                $stmt = $pdo->prepare("
                    INSERT INTO order_items (order_id, product_id, product_name, quantity, price, subtotal)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $order_id, $product_id, $product['name'], 
                    $quantity, $product['price'], $product['price'] * $quantity
                ]);
                
                // Kurangi stok produk
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$quantity, $product_id]);
            }
        }
        
        $pdo->commit();
        
        // Kosongkan keranjang
        $_SESSION['cart'] = array();
        
        // Redirect ke halaman konfirmasi
        header("Location: order_confirmation.php?order_id=" . $order_id);
        exit();
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

$cart_total = calculateCartTotal($pdo);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Elektronik</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .checkout-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            margin-top: 20px;
        }
        
        .checkout-form, .order-summary {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .order-summary h3 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .summary-total {
            font-size: 1.2em;
            font-weight: bold;
            color: #27ae60;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #27ae60;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        
        .btn-success {
            background: #27ae60;
            width: 100%;
            margin-top: 20px;
        }
        
        .btn-success:hover {
            background: #219a52;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .product-list {
            margin-bottom: 20px;
        }
        
        .product-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Checkout</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <div class="checkout-container">
            <div class="checkout-form">
                <h2>Informasi Pengiriman</h2>
                <form method="post">
                    <div class="form-group">
                        <label for="customer_name">Nama Lengkap *</label>
                        <input type="text" id="customer_name" name="customer_name" value="" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_email">Email *</label>
                        <input type="email" id="customer_email" name="customer_email" value="" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_phone">Nomor Telepon *</label>
                        <input type="tel" id="customer_phone" name="customer_phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_address">Alamat Lengkap *</label>
                        <textarea id="customer_address" name="customer_address" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="shipping_method">Metode Pengiriman *</label>
                        <select id="shipping_method" name="shipping_method" required>
                            <option value="regular">Reguler (Rp 15.000, 3-5 hari)</option>
                            <option value="express">Express (Rp 25.000, 1-2 hari)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment_method">Metode Pembayaran *</label>
                        <select id="payment_method" name="payment_method" required>
                            <option value="bank_transfer">Transfer Bank</option>
                            <option value="cod">Cash on Delivery (COD)</option>
                            <option value="e_wallet">E-Wallet</option>
                        </select>
                    </div>
                    
                    <button type="submit" name="checkout" class="btn btn-success">
                        Buat Pesanan
                    </button>
                </form>
            </div>
            
            <div class="order-summary">
                <h3>Ringkasan Pesanan</h3>
                
                <div class="product-list">
                    <?php
                    $subtotal = 0;
                    foreach ($_SESSION['cart'] as $product_id => $quantity):
                        $product = getProductById($pdo, $product_id);
                        if ($product):
                            $item_total = $product['price'] * $quantity;
                            $subtotal += $item_total;
                    ?>
                        <div class="product-item">
                            <span><?php echo htmlspecialchars($product['name']); ?> x <?php echo $quantity; ?></span>
                            <span>Rp <?php echo number_format($item_total, 0, ',', '.'); ?></span>
                        </div>
                    <?php endif; endforeach; ?>
                </div>
                
                <div class="summary-item">
                    <span>Subtotal:</span>
                    <span>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                </div>
                
                <div class="summary-item">
                    <span>Ongkir:</span>
                    <span id="shipping-cost">Rp 15.000</span>
                </div>
                
                <div class="summary-total">
                    <span>Total:</span>
                    <span id="total-amount">Rp <?php echo number_format($subtotal + 15000, 0, ',', '.'); ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Update ongkir dan total saat metode pengiriman berubah
        document.getElementById('shipping_method').addEventListener('change', function() {
            const shippingCost = this.value === 'express' ? 25000 : 15000;
            const subtotal = <?php echo $subtotal; ?>;
            const total = subtotal + shippingCost;
            
            document.getElementById('shipping-cost').textContent = 'Rp ' + shippingCost.toLocaleString('id-ID');
            document.getElementById('total-amount').textContent = 'Rp ' + total.toLocaleString('id-ID');
        });
    </script>
</body>
</html>
