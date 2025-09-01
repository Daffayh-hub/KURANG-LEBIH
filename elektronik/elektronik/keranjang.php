<?php
// cart.php - Halaman keranjang belanja

// Fungsi untuk menghitung total harga keranjang
function getCartTotal($pdo) {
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

// Proses checkout sederhana
if (isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        // Simpan order ke database (implementasi sederhana)
        $total = getCartTotal($pdo);
        $customer_name = $_POST['customer_name'];
        $customer_email = $_POST['customer_email'];
        $customer_address = $_POST['customer_address'];
        
        try {
            $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_address, total_amount, order_date, status) VALUES (?, ?, ?, ?, NOW(), 'pending')");
            $stmt->execute([$customer_name, $customer_email, $customer_address, $total]);
            $order_id = $pdo->lastInsertId();
            
            // Simpan detail order
            foreach ($_SESSION['cart'] as $product_id => $quantity) {
                $product = getProductById($pdo, $product_id);
                if ($product) {
                    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$order_id, $product_id, $quantity, $product['price']]);
                }
            }
            
            // Kosongkan keranjang
            $_SESSION['cart'] = array();
            
            echo '<div class="alert" style="background: #d4edda; color: #155724;">Terima kasih! Pesanan Anda telah berhasil dibuat dengan ID: #' . $order_id . '</div>';
            
        } catch(PDOException $e) {
            echo '<div class="alert" style="background: #f8d7da; color: #721c24;">Terjadi kesalahan: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<h1>Keranjang Belanja</h1>

<?php if (empty($_SESSION['cart'])): ?>
    <p>Keranjang belanja Anda kosong.</p>
    <a href="index.php" class="btn">Lanjutkan Berbelanja</a>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $product_id => $quantity): 
                $product = getProductById($pdo, $product_id);
                if ($product):
                    $subtotal = $product['price'] * $quantity;
                    $total += $subtotal;
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
                    <td><?php echo $quantity; ?></td>
                    <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    <td>
                        <a href="index.php?remove_from_cart=<?php echo $product_id; ?>" class="btn btn-danger" onclick="return confirm('Hapus produk ini dari keranjang?')">Hapus</a>
                    </td>
                </tr>
            <?php 
                endif;
            endforeach; 
            ?>
        </tbody>
    </table>
    
    <div class="cart-total">
        <h3>Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></h3>
    </div>
    
    <!-- Form Checkout -->
    <div style="background: white; padding: 20px; margin-top: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <h2>Checkout</h2>
        <form method="post">
            <div class="form-group">
                <label for="customer_name">Nama Lengkap:</label>
                <input type="text" id="customer_name" name="customer_name" style="width: 100%;" required>
            </div>
            
            <div class="form-group">
                <label for="customer_email">Email:</label>
                <input type="email" id="customer_email" name="customer_email" style="width: 100%;" required>
            </div>
            
            <div class="form-group">
                <label for="customer_address">Alamat Lengkap:</label>
                <textarea id="customer_address" name="customer_address" style="width: 100%; height: 100px; padding: 8px; border: 1px solid #ddd; border-radius: 5px;" required></textarea>
            </div>
            
            <button type="submit" name="checkout" class="btn btn-success" onclick="return confirm('Lanjutkan checkout?')">
                Checkout - Rp <?php echo number_format($total, 0, ',', '.'); ?>
            </button>
        </form>
    </div>
    
    <div style="margin-top: 20px;">
        <a href="index.php" class="btn">Lanjutkan Berbelanja</a>
    </div>
<?php endif; ?>