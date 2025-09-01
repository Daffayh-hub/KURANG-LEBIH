<?php
// order_tracking.php - Halaman pelacakan status pesanan
session_start();
require_once 'config.php';

// Cek apakah ada parameter order_id
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : '';
$order = null;
$items = [];
$tracking_history = [];

if ($order_id) {
    $pdo = getConnection();
    
    // Cari order berdasarkan order_number atau id
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ? OR id = ?");
    $stmt->execute([$order_id, $order_id]);
    $order = $stmt->fetch();
    
    if ($order) {
        // Ambil detail items
        $stmt = $pdo->prepare("
            SELECT oi.*, p.image as image_url 
            FROM order_items oi 
            LEFT JOIN products p ON oi.product_id = p.id 
            WHERE oi.order_id = ?
        ");
        $stmt->execute([$order['id']]);
        $items = $stmt->fetchAll();
        
        // Ambil tracking history
        $stmt = $pdo->prepare("
            SELECT * FROM order_tracking 
            WHERE order_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$order['id']]);
        $tracking_history = $stmt->fetchAll();
    }
}

// Fungsi untuk mendapatkan status label dan warna
function getStatusInfo($status) {
    $statuses = [
        'pending' => ['label' => 'Menunggu Pembayaran', 'color' => '#f39c12', 'icon' => '⏳'],
        'processing' => ['label' => 'Diproses', 'color' => '#3498db', 'icon' => '🔄'],
        'shipped' => ['label' => 'Dikirim', 'color' => '#9b59b6', 'icon' => '📦'],
        'in_transit' => ['label' => 'Dalam Perjalanan', 'color' => '#8e44ad', 'icon' => '🚚'],
        'delivered' => ['label' => 'Terkirim', 'color' => '#27ae60', 'icon' => '✅'],
        'cancelled' => ['label' => 'Dibatalkan', 'color' => '#e74c3c', 'icon' => '❌']
    ];
    
    return $statuses[$status] ?? ['label' => $status, 'color' => '#95a5a6', 'icon' => '📋'];
}

// Fungsi untuk menghitung estimasi pengiriman
function getEstimatedDelivery($shipping_method, $order_date) {
    $days = ($shipping_method === 'express') ? 2 : 5;
    $estimated = date('Y-m-d', strtotime($order_date . " + {$days} days"));
    return $estimated;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lacak Pesanan - Toko Elektronik</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .tracking-header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .tracking-form {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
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
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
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
        
        .btn:hover {
            background: #2980b9;
        }
        
        .order-details {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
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
        
        .tracking-timeline {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .timeline {
            position: relative;
            padding-left: 30px;
        }
        
        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #ddd;
        }
        
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-left: 40px;
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -23px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #3498db;
        }
        
        .timeline-item.completed::before {
            background: #27ae60;
        }
        
        .timeline-item.current::before {
            background: #f39c12;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        
        .timeline-content {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 3px solid #3498db;
        }
        
        .timeline-item.completed .timeline-content {
            border-left-color: #27ae60;
        }
        
        .timeline-item.current .timeline-content {
            border-left-color: #f39c12;
        }
        
        .order-items {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            color: white;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        @media (max-width: 768px) {
            .order-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Lacak Pesanan</h1>
        
        <?php if (!$order): ?>
            <div class="tracking-form">
                <h2>Masukkan Nomor Pesanan</h2>
                <form method="get">
                    <div class="form-group">
                        <label for="order_id">Nomor Pesanan</label>
                        <input type="text" id="order_id" name="order_id" placeholder="Contoh: ORD-20241201-ABC123" required>
                    </div>
                    <button type="submit" class="btn">Lacak Pesanan</button>
                </form>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <p>Contoh nomor pesanan: ORD-20241201-ABC123</p>
                <p>Anda dapat menemukan nomor pesanan di email konfirmasi yang kami kirimkan.</p>
            </div>
        <?php else: ?>
            <div class="tracking-header">
                <h2>Pesanan #<?php echo htmlspecialchars($order['order_number']); ?></h2>
                <p>Status: <span class="status-badge" style="background-color: <?php echo getStatusInfo($order['status'])['color']; ?>">
                    <?php echo getStatusInfo($order['status'])['icon']; ?> <?php echo getStatusInfo($order['status'])['label']; ?>
                </span></p>
                <p>Estimasi Pengiriman: <?php echo date('d M Y', strtotime(getEstimatedDelivery($order['shipping_method'], $order['order_date']))); ?></p>
            </div>
            
            <div class="order-details">
                <h3>Detail Pesanan</h3>
                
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
                
                <div class="order-info">
                    <div class="info-section">
                        <h4>Tanggal Pesanan</h4>
                        <p><?php echo date('d M Y H:i', strtotime($order['order_date'])); ?></p>
                    </div>
                    
                    <div class="info-section">
                        <h4>Total Pembayaran</h4>
                        <p><strong>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong></p>
                    </div>
                </div>
            </div>
            
            <div class="tracking-timeline">
                <h3>Status Pengiriman</h3>
                <div class="timeline">
                    <?php
                    $statuses = ['pending', 'processing', 'shipped', 'in_transit', 'delivered'];
                    $current_status_index = array_search($order['status'], $statuses);
                    
                    foreach ($statuses as $index => $status):
                        $status_info = getStatusInfo($status);
                        $is_completed = $index <= $current_status_index;
                        $is_current = $index === $current_status_index;
                    ?>
                        <div class="timeline-item <?php echo $is_completed ? 'completed' : ''; ?> <?php echo $is_current ? 'current' : ''; ?>">
                            <div class="timeline-content">
                                <h4><?php echo $status_info['icon']; ?> <?php echo $status_info['label']; ?></h4>
                                <p><?php echo $status === 'pending' ? 'Pesanan telah diterima dan menunggu pembayaran' : ''; ?></p>
                                <p><?php echo $status === 'processing' ? 'Pesanan sedang diproses oleh tim kami' : ''; ?></p>
                                <p><?php echo $status === 'shipped' ? 'Pesanan telah dikirim oleh penjual' : ''; ?></p>
                                <p><?php echo $status === 'in_transit' ? 'Pesanan dalam perjalanan menuju alamat Anda' : ''; ?></p>
                                <p><?php echo $status === 'delivered' ? 'Pesanan telah sampai di tujuan' : ''; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="order-items">
                <h3>Produk yang Dipesan</h3>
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
            
            <div style="text-align: center; margin-top: 30px;">
                <a href="index.php" class="btn">Lanjutkan Belanja</a>
                <a href="?order_id=<?php echo $order['order_number']; ?>" class="btn">Refresh Status</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
