<?php
// order_confirmation.php - Halaman konfirmasi order
session_start();
require_once 'config.php';

if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = (int)$_GET['order_id'];
$pdo = getConnection();

// Ambil detail order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header("Location: index.php");
    exit();
}

// Ambil detail items
    $stmt = $pdo->prepare("
        SELECT oi.*, p.image as image_url 
        FROM order_items oi 
        LEFT JOIN products p ON oi.product_id = p.id 
        WHERE oi.order_id = ?
    ");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pesanan - Toko Elektronik</title>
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
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .confirmation-box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            margin-bottom: 30px;
        }
        
        .success-icon {
            font-size: 60px;
            color: #27ae60;
            margin-bottom: 20px;
        }
        
        .order-details {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
        
        .info-section h4 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        
        .info-section p {
            margin-bottom: 5px;
            color: #555;
        }
        
        .order-items {
            margin-top: 20px;
        }
        
        .item {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        
        .item-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .item-details h5 {
            margin-bottom: 5px;
            color: #2c3e50;
        }
        
        .item-details p {
            color: #666;
            font-size: 14px;
        }
        
        .order-summary {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .summary-row.total {
            font-size: 1.2em;
            font-weight: bold;
            color: #27ae60;
            border-top: 2px solid #27ae60;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 5px;
            transition: background 0.3s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .payment-info {
            background: #e8f5e8;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            text-align: left;
        }
        
        .payment-info h4 {
            color: #27ae60;
            margin-bottom: 10px;
        }
        
        @media (max-width: 768px) {
            .order-info {
                grid-template-columns: 1fr;
            }
            
            .item {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="confirmation-box">
            <div class="success-icon">✓</div>
            <h1>Pesanan Berhasil Dibuat!</h1>
            <p>Terima kasih telah berbelanja di Toko Elektronik kami.</p>
            <h3>Nomor Pesanan: <?php echo htmlspecialchars($order['order_number']); ?></h3>
        </div>
        
        <div class="order-details">
            <h2>Detail Pesanan</h2>
            
            <div class="order-info">
                <div class="info-section">
                    <h4>Informasi Pelanggan</h4>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                    <p><strong>Telepon:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                </div>
                
                <div class="info-section">
                    <h4>Informasi Pengiriman</h4>
                    <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></p>
                    <p><strong>Metode:</strong> <?php echo ucfirst($order['shipping_method']); ?></p>
                    <p><strong>Pembayaran:</strong> <?php echo ucwords(str_replace('_', ' ', $order['payment_method'])); ?></p>
                </div>
            </div>
            
            <div class="order-items">
                <h4>Produk yang Dipesan</h4>
                <?php foreach ($items as $item): ?>
                    <div class="item">
                        <div class="item-info">
                            <?php if ($item['image_url']): ?>
                                <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="item-image">
                            <?php endif; ?>
                            <div class="item-details">
                                <h5><?php echo htmlspecialchars($item['product_name']); ?></h5>
                                <p><?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></p>
                            </div>
                        </div>
                        <div class="item-price">
                            <strong>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></strong>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="order-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>Rp <?php echo number_format($order['subtotal'], 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row">
                    <span>Ongkos Kirim:</span>
                    <span>Rp <?php echo number_format($order['shipping_cost'], 0, ',', '.'); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total Pembayaran:</span>
                    <span>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></span>
                </div>
            </div>
            
            <div class="payment-info">
                <h4>Informasi Pembayaran</h4>
                <?php if ($order['payment_method'] === 'bank_transfer'): ?>
                    <p>Silakan transfer ke rekening berikut:</p>
                    <p><strong>Bank BCA</strong></p>
                    <p>No. Rekening: 1234567890</p>
                    <p>Atas Nama: Toko Elektronik</p>
                    <p><strong>Jumlah: Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong></p>
                    <p>Konfirmasi pembayaran akan diproses dalam 1x24 jam.</p>
                <?php elseif ($order['payment_method'] === 'cod'): ?>
                    <p>Pembayaran dilakukan saat barang sampai di tempat Anda.</p>
                    <p>Pastikan Anda memiliki uang tunai yang cukup.</p>
                <?php else: ?>
                    <p>Pembayaran melalui E-Wallet akan diproses otomatis.</p>
                    <p>Anda akan menerima notifikasi untuk melakukan pembayaran.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div style="text-align: center;">
            <a href="index.php" class="btn">Lanjutkan Belanja</a>
            <a href="order_tracking.php?order_id=<?php echo $order['order_number']; ?>" class="btn">Lacak Pesanan</a>
        </div>
    </div>
</body>
</html>
