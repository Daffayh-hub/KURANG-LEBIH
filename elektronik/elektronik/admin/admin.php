<?php
// Admin panel - simplified version to avoid function duplication
// This file is included from index.php, so all functions are already available

// Handle admin actions
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $status = $_POST['status'];

    
    try {
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, status, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $description, $price, $image, $status]);
        header("Location: index.php?page=admin&success=added");
        exit();
    } catch(PDOException $e) {
        echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
    }
}

if (isset($_GET['delete_product'])) {
    $product_id = $_GET['delete_product'];
    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        header("Location: index.php?page=admin&success=deleted");
        exit();
    } catch(PDOException $e) {
        echo '<div class="alert alert-error">Error: ' . $e->getMessage() . '</div>';
    }
}

// Get admin action
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';
?>

<div class="admin-nav">
    <h1>Panel Seller</h1>
    <?php if (isset($_GET['success']) && $_GET['success'] == 'added'): ?>
        <div class="alert">Produk berhasil ditambahkan!</div>
    <?php endif; ?>
    <?php if (isset($_GET['success']) && $_GET['success'] == 'deleted'): ?>
        <div class="alert">Produk berhasil dihapus!</div>
    <?php endif; ?>
    <nav style="margin-top: 15px;">
        <a href="index.php?page=admin&action=dashboard" class="btn" style="margin-right: 10px;">Dashboard</a>
        <a href="index.php?page=admin&action=products" class="btn" style="margin-right: 10px;">Kelola Produk</a>
        <a href="index.php?page=admin&action=orders" class="btn" style="margin-right: 10px;">Pesanan</a>
        <a href="index.php?page=admin&action=add_product" class="btn btn-success">Tambah Produk</a>
    </nav>
</div>

<?php if ($action == 'products'): ?>
    <div class="admin-content">
        <h2>Kelola Produk</h2>
        <?php 
        $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <table class="cart-table" style="margin-top: 20px;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                        <td><?php echo $product['status']; ?></td>
                        <td>
                            <a href="index.php?page=admin&action=products&delete_product=<?php echo $product['id']; ?>" 
                               class="btn btn-danger" 
                               onclick="return confirm('Hapus produk ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
<?php elseif ($action == 'orders'): ?>
    <div class="admin-content">
        <h2>Pesanan Terbaru</h2>
        <?php 
        $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC LIMIT 20");
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <?php if (empty($orders)): ?>
            <p>Belum ada pesanan.</p>
        <?php else: ?>
            <table class="cart-table" style="margin-top: 20px;">
                <thead>
                    <tr>
                        <th>ID Order</th>
                        <th>Nama Customer</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($order['order_date'])); ?></td>
                            <td><?php echo $order['status']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
<?php elseif ($action == 'add_product'): ?>
    <div class="admin-content">
        <h2>Tambah Produk Baru</h2>
        <form method="post" style="max-width: 500px;">
            <div class="form-group">
                <label for="name">Nama Produk:</label>
                <input type="text" id="name" name="name" required>
            </div>
            
            <div class="form-group">
                <label for="description">Deskripsi:</label>
                <textarea id="description" name="description" required></textarea>
            </div>
            
            <div class="form-group">
                <label for="price">Harga:</label>
                <input type="number" id="price" name="price" min="0" required>
            </div>
            
            <div class="form-group">
                <label for="image">URL Gambar:</label>
                <input type="url" id="image" name="image" placeholder="https://example.com/image.jpg">
            </div>
            
            <div class="form-group">
                <label for="status">Status:</label>
                <select id="status" name="status">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            
            <button type="submit" name="add_product" class="btn btn-success">Tambah Produk</button>
            <a href="index.php?page=admin&action=products" class="btn" style="margin-left: 10px;">Batal</a>
        </form>
    </div>
    
<?php else: // Dashboard ?>
    <div class="admin-content">
        <h2>Dashboard Admin</h2>
        <?php 
        $products_count = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
        $orders_count = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $revenue = $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn();
        ?>
        <div class="stats-grid">
            <div class="stat-card">
                <h3>Total Produk</h3>
                <div style="font-size: 2em;"><?php echo $products_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Pesanan</h3>
                <div style="font-size: 2em;"><?php echo $orders_count; ?></div>
            </div>
            <div class="stat-card">
                <h3>Total Pendapatan</h3>
                <div style="font-size: 1.5em;">Rp <?php echo number_format($revenue ? $revenue : 0, 0, ',', '.'); ?></div>
            </div>
        </div>
    </div>
<?php endif; ?>
