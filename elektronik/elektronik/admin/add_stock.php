<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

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

// Handle form submission untuk menambah stok
if (isset($_POST['add_stock'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    
    try {
        $stmt = $pdo->prepare("UPDATE products SET stock = stock + ? WHERE id = ?");
        $stmt->execute([$quantity, $product_id]);
        
        // Ambil nama produk untuk pesan sukses
        $product_stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
        $product_stmt->execute([$product_id]);
        $product = $product_stmt->fetch();
        
        $success = "Stok berhasil ditambahkan untuk produk: " . $product['name'] . " (+" . $quantity . ")";
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Ambil semua produk untuk dropdown
$products = $pdo->query("SELECT id, name, stock FROM products ORDER BY name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Stok - TokoKu Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #2c3e50;
            position: fixed;
            left: 0;
            top: 0;
            padding-top: 20px;
        }
        
        .sidebar h2 {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.5em;
        }
        
        .sidebar ul {
            list-style: none;
        }
        
        .sidebar ul li {
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            transition: all 0.3s;
            padding: 10px;
        }
        
        .sidebar ul li a:hover {
            background: #34495e;
            padding-left: 30px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .form-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group select,
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .stock-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 10px;
            border-left: 4px solid #3498db;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h2><i class="fas fa-store"></i> TokoKu Admin</h2>
        <ul>
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="products.php"><i class="fas fa-box"></i> Kelola Produk</a></li>
            <li><a href="add_stock.php"><i class="fas fa-plus-circle"></i> Tambah Stok</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Pesanan</a></li>
            <li><a href="customers.php"><i class="fas fa-users"></i> Pelanggan</a></li>
            <li><a href="reports.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
            <li><a href="logout.php" style="color: #e74c3c;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Tambah Stok Produk</h1>
        </div>

        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="post">
                <div class="form-group">
                    <label for="product_id">Pilih Produk:</label>
                    <select name="product_id" id="product_id" required onchange="updateStockInfo(this.value)">
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?php echo $product['id']; ?>" data-stock="<?php echo $product['stock']; ?>">
                                <?php echo htmlspecialchars($product['name']); ?> (Stok: <?php echo $product['stock']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div id="stock-info" class="stock-info" style="display: none;">
                    Stok saat ini: <span id="current-stock">0</span>
                </div>

                <div class="form-group">
                    <label for="quantity">Jumlah Stok yang Ditambahkan:</label>
                    <input type="number" name="quantity" min="1" required placeholder="Masukkan jumlah stok">
                </div>

                <button type="submit" name="add_stock" class="btn btn-primary">Tambah Stok</button>
            </form>
        </div>
    </div>

    <script>
        function updateStockInfo(productId) {
            const select = document.getElementById('product_id');
            const selectedOption = select.options[select.selectedIndex];
            const stockInfo = document.getElementById('stock-info');
            const currentStockSpan = document.getElementById('current-stock');
            
            if (productId) {
                const currentStock = selectedOption.getAttribute('data-stock');
                currentStockSpan.textContent = currentStock;
                stockInfo.style.display = 'block';
            } else {
                stockInfo.style.display = 'none';
            }
        }
    </script>
</body>
</html>
