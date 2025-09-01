<?php
session_start();

// Konfigurasi database
$host = 'localhost';
$dbname = 'toko_online';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Ambil ID produk dari parameter URL
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header("Location: index.php");
    exit();
}

// Ambil detail produk
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: index.php");
    exit();
}

// Ambil produk terkait (produk lain yang aktif, kecuali produk saat ini)
$stmt = $pdo->prepare("SELECT * FROM products WHERE id != ? AND status = 'active' ORDER BY RAND() LIMIT 4");
$stmt->execute([$product_id]);
$related_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fungsi untuk format harga
function formatPrice($price) {
    return 'Rp ' . number_format($price, 0, ',', '.');
}

// Hitung total item di keranjang
function getCartItemCount() {
    $count = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $quantity) {
            $count += $quantity;
        }
    }
    return $count;
}

// Handle penambahan ke keranjang
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $quantity = (int)$_POST['quantity'];
    if ($quantity > 0) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        $success_message = "Produk berhasil ditambahkan ke keranjang!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?php echo htmlspecialchars($product['name']); ?> - KURANG LEBIH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #3f51b5;
            --accent-color: #ff4081;
            --success-color: #4caf50;
            --warning-color: #ff9800;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
            --muted-text: #6c757d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }

        /* Header dengan desain berbeda */
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(26, 35, 126, 0.15);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 2px;
            color: white !important;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 0.5rem;
            transition: all 0.3s ease;
            border-radius: 20px;
            padding: 0.5rem 1rem !important;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white !important;
            transform: translateY(-1px);
        }

        .cart-badge {
            background: var(--accent-color);
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            margin-left: 0.5rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Breadcrumb */
        .breadcrumb-section {
            background-color: white;
            padding: 1rem 0;
            border-bottom: 1px solid #e9ecef;
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: var(--secondary-color);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--muted-text);
        }

        /* Main content */
        .main-content {
            padding: 3rem 0;
        }

        .product-detail-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 3rem;
        }

        .product-image-section {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            padding: 2rem;
            text-align: center;
            position: relative;
        }

        .product-main-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .product-main-image:hover {
            transform: scale(1.05);
        }

        .product-info-section {
            padding: 2.5rem;
        }

        .product-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .product-rating {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .stars {
            color: #ffc107;
            margin-right: 0.5rem;
        }

        .rating-text {
            color: var(--muted-text);
            font-size: 0.9rem;
        }

        .product-price-section {
            background: linear-gradient(135deg, #ff4081, #e91e63);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            text-align: center;
        }

        .price-label {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0;
        }

        .price-discount {
            font-size: 1rem;
            opacity: 0.8;
            text-decoration: line-through;
            margin-top: 0.5rem;
        }

        .product-features {
            background: var(--light-bg);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .feature-list li {
            padding: 0.5rem 0;
            display: flex;
            align-items: center;
        }

        .feature-list li i {
            color: var(--success-color);
            margin-right: 0.75rem;
            width: 20px;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            border: 2px solid #dee2e6;
            border-radius: 8px;
            padding: 0.5rem;
            font-weight: 600;
        }

        .btn-quantity {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 50%;
            background: var(--secondary-color);
            color: white;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-quantity:hover {
            background: var(--primary-color);
            transform: scale(1.1);
        }

        .btn-add-cart {
            background: linear-gradient(135deg, var(--success-color), #66bb6a);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            width: 100%;
        }

        .btn-add-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
            background: linear-gradient(135deg, #43a047, var(--success-color));
        }

        .btn-buy-now {
            background: linear-gradient(135deg, var(--accent-color), #f06292);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(255, 64, 129, 0.3);
            width: 100%;
            margin-top: 1rem;
        }

        .btn-buy-now:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 64, 129, 0.4);
        }

        .product-description {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
        }

        .description-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            position: relative;
        }

        .description-title::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 2px;
        }

        .related-products {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .related-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .related-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: linear-gradient(90deg, var(--accent-color), var(--secondary-color));
            border-radius: 2px;
        }

        .related-product-card {
            background: white;
            border: none;
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            height: 100%;
        }

        .related-product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .related-product-image {
            height: 150px;
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .related-product-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .related-product-card:hover .related-product-image img {
            transform: scale(1.1);
        }

        .alert-success-custom {
            background: linear-gradient(135deg, var(--success-color), #66bb6a);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        }

        .specs-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .specs-table th {
            background: var(--primary-color);
            color: white;
            font-weight: 600;
            padding: 1rem;
            border: none;
        }

        .specs-table td {
            padding: 1rem;
            border-bottom: 1px solid #f1f3f4;
        }

        .specs-table tr:last-child td {
            border-bottom: none;
        }

        .stock-status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .stock-available {
            background: rgba(76, 175, 80, 0.1);
            color: var(--success-color);
        }

        .stock-low {
            background: rgba(255, 152, 0, 0.1);
            color: var(--warning-color);
        }

        .back-button {
            background: transparent;
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }

        .back-button:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateX(-5px);
        }

        @media (max-width: 768px) {
            .product-title {
                font-size: 1.5rem;
            }
            
            .product-price {
                font-size: 2rem;
            }
            
            .main-content {
                padding: 2rem 0;
            }
        }

        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-bolt me-2"></i>KURANG LEBIH
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tentang.php">
                            <i class="fas fa-info-circle me-1"></i>Tentang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kontak.php">
                            <i class="fas fa-phone me-1"></i>Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="promo.php">
                            <i class="fas fa-tags me-1"></i>Promo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=cart">
                            <i class="fas fa-shopping-cart me-1"></i>Keranjang
                            <span class="cart-badge"><?php echo getCartItemCount(); ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <section class="breadcrumb-section">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Produk</a></li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Back Button -->
            <a href="index.php" class="back-button fade-in">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Beranda
            </a>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success-custom fade-in">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <!-- Product Detail -->
            <div class="product-detail-container fade-in">
                <div class="row g-0">
                    <div class="col-lg-6">
                        <div class="product-image-section">
                            <?php if ($product['image']): ?>
                                <img src="<?php echo htmlspecialchars($product['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-main-image">
                            <?php else: ?>
                                <div class="no-image-placeholder">
                                    <i class="fas fa-image fa-4x" style="color: #dee2e6;"></i>
                                    <p class="mt-3 text-muted">Gambar tidak tersedia</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="product-info-section">
                            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                            
                            <!-- Rating -->
                            <div class="product-rating">
                                <div class="stars">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                </div>
                                <span class="rating-text">(4.5 dari 127 ulasan)</span>
                            </div>

                            <!-- Price -->
                            <div class="product-price-section">
                                <div class="price-label">Harga Terbaik</div>
                                <div class="product-price"><?php echo formatPrice($product['price']); ?></div>
                                <div class="price-discount">Rp <?php echo number_format($product['price'] * 1.2, 0, ',', '.'); ?></div>
                            </div>

                            <!-- Stock Status -->
                            <div class="mb-3">
                                <span class="stock-status stock-available">
                                    <i class="fas fa-check-circle"></i>
                                    Stok Tersedia
                                </span>
                            </div>

                            <!-- Key Features -->
                            <div class="product-features">
                                <h5 class="mb-3"><i class="fas fa-star me-2"></i>Fitur Unggulan</h5>
                                <ul class="feature-list">
                                    <li><i class="fas fa-shield-alt"></i>Garansi resmi 1 tahun</li>
                                    <li><i class="fas fa-truck"></i>Gratis ongkir seluruh Indonesia</li>
                                    <li><i class="fas fa-medal"></i>Kualitas premium terjamin</li>
                                    <li><i class="fas fa-headset"></i>Customer service 24/7</li>
                                </ul>
                            </div>

                            <!-- Add to Cart Form -->
                            <form method="POST" class="add-to-cart-form">
                                <div class="quantity-selector">
                                    <label for="quantity" class="form-label fw-bold">Jumlah:</label>
                                    <button type="button" class="btn-quantity" onclick="decreaseQuantity()">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="10" class="quantity-input">
                                    <button type="button" class="btn-quantity" onclick="increaseQuantity()">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                
                                <button type="submit" name="add_to_cart" class="btn-add-cart">
                                    <i class="fas fa-cart-plus me-2"></i>
                                    Tambah ke Keranjang
                                </button>
                                
                                <button type="button" class="btn-buy-now">
                                    <i class="fas fa-lightning-bolt me-2"></i>
                                    Beli Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Description -->
            <div class="product-description fade-in">
                <h3 class="description-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Deskripsi Produk
                </h3>
                <p class="lead"><?php echo nl2br(htmlspecialchars($product['description'] ?? 'Produk elektronik berkualitas tinggi dengan teknologi terdepan. Dirancang untuk memberikan performa optimal dan daya tahan yang luar biasa.')); ?></p>
                
                <!-- Specifications Table -->
                <h5 class="mt-4 mb-3"><i class="fas fa-cogs me-2"></i>Spesifikasi</h5>
                <div class="table-responsive">
                    <table class="table specs-table">
                        <thead>
                            <tr>
                                <th>Spesifikasi</th>
                                <th>Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Kategori</strong></td>
                                <td>Elektronik</td>
                            </tr>
                            <tr>
                                <td><strong>Brand</strong></td>
                                <td>Premium Electronics</td>
                            </tr>
                            <tr>
                                <td><strong>Garansi</strong></td>
                                <td>1 Tahun Resmi</td>
                            </tr>
                            <tr>
                                <td><strong>Kondisi</strong></td>
                                <td>Baru</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Related Products -->
            <?php if (!empty($related_products)): ?>
            <div class="related-products fade-in">
                <h3 class="related-title">
                    <i class="fas fa-heart me-2"></i>
                    Produk Terkait
                </h3>
                <div class="row">
                    <?php foreach ($related_products as $related): ?>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card related-product-card h-100">
                                <div class="related-product-image">
                                    <?php if ($related['image']): ?>
                                        <img src="<?php echo htmlspecialchars($related['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($related['name']); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-image fa-2x text-muted"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title"><?php echo htmlspecialchars($related['name']); ?></h6>
                                    <p class="card-text text-primary fw-bold"><?php echo formatPrice($related['price']); ?></p>
                                    <a href="product_detail.php?id=<?php echo $related['id']; ?>" 
                                       class="btn btn-outline-primary btn-sm mt-auto">
                                        <i class="fas fa-eye me-1"></i>Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="fas fa-bolt me-2"></i>KURANG LEBIH</h5>
                    <p class="text-light">Toko elektronik terpercaya dengan produk berkualitas dan pelayanan terbaik di Indonesia.</p>
                </div>
                <div class="col-md-6">
                    <h6>Hubungi Kami</h6>
                    <p class="text-light mb-1"><i class="fas fa-phone me-2"></i>+62 812-3456-7890</p>
                    <p class="text-light mb-1"><i class="fas fa-envelope me-2"></i>info@kuranglebih.com</p>
                    <p class="text-light"><i class="fas fa-map-marker-alt me-2"></i>Jakarta, Indonesia</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 KURANG LEBIH. Semua hak dilindungi undang-undang.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Quantity selector functions
        function increaseQuantity() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            if (currentValue < 10) {
                input.value = currentValue + 1;
            }
        }

        function decreaseQuantity() {
            const input = document.getElementById('quantity');
            const currentValue = parseInt(input.value);
            if (currentValue > 1) {