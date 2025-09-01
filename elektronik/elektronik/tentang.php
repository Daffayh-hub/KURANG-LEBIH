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

// Inisialisasi keranjang belanja
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Fungsi untuk menambah produk ke keranjang
if (isset($_POST['add_to_cart'])) {
    $product_id = isset($_POST['product_id']) ? $_POST['product_id'] : 'undefined';
    $quantity = isset($_POST['quantity']) ? $_POST['quantity'] : 'undefined';
    error_log("Product ID: $product_id, Quantity: $quantity");
    $quantity = $_POST['quantity'];

    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = $quantity;
    }

    header("Location: tentang.php?success=added");
    exit();
}

// Fungsi untuk menghapus produk dari keranjang
if (isset($_GET['remove_from_cart'])) {
    $product_id = $_GET['remove_from_cart'];
    unset($_SESSION['cart'][$product_id]);
    header("Location: tentang.php?page=cart");
    exit();
}

// Mengambil data produk dari database
function getProducts($pdo) {
    $stmt = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Mengambil data produk berdasarkan ID
function getProductById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Mengambil total item di keranjang
function getCartItemCount() {
    $count = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $quantity) {
            $count += $quantity;
        }
    }
    return $count;
}

// Menghitung total harga keranjang
function getCartTotal($pdo) {
    $total = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $product_id => $quantity) {
            $product = getProductById($pdo, $product_id);
            if ($product) {
                $total += $product['price'] * $quantity;
            }
        }
    }
    return $total;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tentang Kami - KURANG LEBIH - Toko Elektronik Terpercaya Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --accent-color: #f5576c;
            --success-color: #00f2fe;
            --text-dark: #2c3e50;
            --text-muted: #7f8c8d;
            --border-color: #e8ecef;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 60px rgba(0, 0, 0, 0.15);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Navigation */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 1rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 1px;
        }

        .nav-link {
            font-weight: 500;
            color: var(--text-dark) !important;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem !important;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background: var(--primary-gradient);
            color: white !important;
            transform: translateY(-2px);
        }

        .cart-link {
            background: var(--secondary-gradient) !important;
            color: white !important;
            border-radius: 25px !important;
            padding: 0.5rem 1.5rem !important;
            font-weight: 600;
        }

        .cart-badge {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.75rem;
            margin-left: 0.5rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-5px); }
            60% { transform: translateY(-3px); }
        }

        /* Hero Section */
        .hero-section {
            background: var(--primary-gradient);
            color: white;
            padding: 120px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" style="stop-color:rgba(255,255,255,0.1)"/><stop offset="100%" style="stop-color:rgba(255,255,255,0)"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="400" cy="700" r="120" fill="url(%23a)"/></svg>');
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            animation: fadeInUp 1s ease;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 2rem;
            opacity: 0.9;
            animation: fadeInUp 1s ease 0.2s both;
        }

        .hero-cta {
            animation: fadeInUp 1s ease 0.4s both;
        }

        .btn-hero {
            background: var(--secondary-gradient);
            border: none;
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.3);
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(245, 87, 108, 0.4);
            color: white;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background: white;
            position: relative;
        }

        .feature-card {
            text-align: center;
            padding: 2rem;
            border-radius: 20px;
            background: white;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            background: var(--primary-gradient);
        }

        .feature-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--text-dark);
        }

        .feature-description {
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* About Section */
        .about-section {
            padding: 80px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }

        .about-content {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: var(--shadow);
        }

        .about-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 2rem;
            text-align: center;
        }

        .about-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--text-muted);
            margin-bottom: 2rem;
        }

        .stats-section {
            background: var(--dark-gradient);
            color: white;
            padding: 60px 0;
        }

        .stat-item {
            text-align: center;
            padding: 2rem 1rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            display: block;
            background: var(--success-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            margin-top: 0.5rem;
        }

        .team-section {
            padding: 80px 0;
            background: white;
        }

        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            height: 100%;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }

        .team-image {
            height: 250px;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: white;
        }

        .team-info {
            padding: 1.5rem;
            text-align: center;
        }

        .team-name {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .team-role {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .team-description {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* Success Alert */
        .alert-success-modern {
            background: var(--success-gradient);
            border: none;
            color: white;
            border-radius: 15px;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(79, 172, 254, 0.3);
            animation: slideInDown 0.5s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .navbar-brand {
                font-size: 1.5rem;
            }

            .about-content {
                padding: 2rem;
            }

            .stats-section {
                padding: 40px 0;
            }

            .stat-number {
                font-size: 2rem;
            }
        }

        /* Scroll Animations */
        .scroll-animate {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.6s ease;
        }

        .scroll-animate.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-gradient);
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
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-dark"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="tentang.php">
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
                        <a class="nav-link cart-link" href="index.php?page=cart">
                            <i class="fas fa-shopping-cart me-1"></i>Keranjang
                            <span class="cart-badge"><?php echo getCartItemCount(); ?></span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 mb-3">Tentang KURANG LEBIH</h1>
            <p class="lead">Mitra Terpercaya untuk Kebutuhan Elektronik Anda di Indonesia</p>
        </div>
    </section>

    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <h2 class="text-center mb-4">Sejarah Kami</h2>
                <p class="text-center mb-5">
                    Berdiri sejak tahun 2015, KURANG LEBIH telah berkembang dari sebuah toko kecil di Jakarta 
                    menjadi salah satu destinasi utama untuk kebutuhan elektronik di seluruh Indonesia. 
                    Dengan komitmen untuk menyediakan produk berkualitas dan layanan terbaik, 
                    kami telah melayani lebih dari 50.000 pelanggan di seluruh nusantara.
                </p>
            </div>
        </div>

        <div class="row text-center mb-5">
            <div class="col-md-3 mb-4">
                <div class="feature-icon">🏆</div>
                <h5>Produk Original</h5>
                <p>Semua produk bergaransi resmi dan 100% original</p>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-icon">🚚</div>
                <h5>Pengiriman Cepat</h5>
                <p>Gratis ongkir untuk wilayah Jakarta dan sekitarnya</p>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-icon">💰</div>
                <h5>Harga Terbaik</h5>
                <p>Harga kompetitif dengan promo menarik setiap bulan</p>
            </div>
            <div class="col-md-3 mb-4">
                <div class="feature-icon">🛡️</div>
                <h5>Garansi Resmi</h5>
                <p>Garansi penuh dari distributor resmi Indonesia</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <h3>Visi Kami</h3>
                <p>
                    Menjadi penyedia solusi elektronik terdepan di Indonesia yang memberikan 
                    kemudahan akses ke teknologi terkini dengan harga terjangkau untuk seluruh masyarakat.
                </p>
                
                <h3>Misi Kami</h3>
                <ul>
                    <li>Menyediakan produk elektronik berkualitas tinggi</li>
                    <li>Memberikan pelayanan pelanggan yang luar biasa</li>
                    <li>Memudahkan akses teknologi untuk masyarakat Indonesia</li>
                    <li>Mendukung pertumbuhan ekonomi digital nasional</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <h3>Nilai-nilai Kami</h3>
                <div class="mb-3">
                    <strong>Integritas:</strong> Kami beroperasi dengan kejujuran dan transparansi
                </div>
                <div class="mb-3">
                    <strong>Pelanggan Pertama:</strong> Kepuasan pelanggan adalah prioritas utama kami
                </div>
                <div class="mb-3">
                    <strong>Inovasi:</strong> Terus berinovasi untuk memberikan layanan terbaik
                </div>
                <div class="mb-3">
                    <strong>Kolaborasi:</strong> Bekerja sama dengan mitra terbaik untuk hasil optimal
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12">
                <h3 class="text-center mb-4">Tim Kami</h3>
                <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="card team-card">
                            <div class="card-body text-center">
                                <div class="bg-primary rounded-circle mx-auto mb-3" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-white fs-1">👨‍💼</span>
                                </div>
                                <h5>Fadhil Mudaffar</h5>
                                <p class="text-muted">Founder & CEO</p>
                                <p>Pengalaman 15+ tahun di industri elektronik retail</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card team-card">
                            <div class="card-body text-center">
                                <div class="bg-success rounded-circle mx-auto mb-3" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-white fs-1">🧑‍💻</span>
                                </div>
                                <h5>Budiono siregar</h5>
                                <p class="text-muted">Head of Customer Service</p>
                                <p>Spesialis dalam pelayanan pelanggan premium</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card team-card">
                            <div class="card-body text-center">
                                <div class="bg-info rounded-circle mx-auto mb-3" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                    <span class="text-white fs-1">👨‍💻</span>
                                </div>
                                <h5>Daffa Falah</h5>
                                <p class="text-muted">Technical Manager</p>
                                <p>Ahli dalam teknologi dan inovasi produk elektronik</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // Observe all elements with scroll-animate class
        document.querySelectorAll('.scroll-animate').forEach(el => {
            observer.observe(el);
        });

        // Success message handling
        <?php if (isset($_GET['success']) && $_GET['success'] == 'added'): ?>
            setTimeout(() => {
                const alert = document.querySelector('.alert-success-modern');
                if (alert) {
                    alert.style.display = 'none';
                }
            }, 3000);
        <?php endif; ?>
    </script>
</body>
</html>
