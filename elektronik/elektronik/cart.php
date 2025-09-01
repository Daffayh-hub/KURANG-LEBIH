<?php
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo '<p>Keranjang belanja Anda kosong.</p>';
    echo '<a href="index.php" class="btn btn-primary">Lanjut Belanja</a>';
    return;
}

$total = 0;
?>

<h2>Keranjang Belanja</h2>
<table class="table table-bordered align-middle">
    <thead class="table-dark">
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($_SESSION['cart'] as $product_id => $quantity): 
            $product = getProductById($pdo, $product_id);
            if (!$product) continue;
            $subtotal = $product['price'] * $quantity;
            $total += $subtotal;
        ?>
        <tr>
            <td><?php echo htmlspecialchars($product['name']); ?></td>
            <td>Rp <?php echo number_format($product['price'], 0, ',', '.'); ?></td>
            <td><?php echo $quantity; ?></td>
            <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
            <td>
                <a href="index.php?remove_from_cart=<?php echo $product_id; ?>" class="btn btn-danger btn-sm">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="bg-light p-3 rounded d-flex justify-content-between align-items-center">
    <div class="fw-bold fs-5">Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></div>
    <div>
        <a href="index.php" class="btn btn-secondary me-2">Lanjut Belanja</a>
        <a href="checkout.php" class="btn btn-success">Checkout</a>
    </div>
</div>
