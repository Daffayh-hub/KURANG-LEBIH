<?php
// config.php - File konfigurasi database dan fungsi umum

// Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'toko_online');
define('DB_USER', 'root');
define('DB_PASS', '');

// Fungsi koneksi database
function getConnection() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch(PDOException $e) {
        die("Koneksi database gagal: " . $e->getMessage());
    }
}

// Fungsi untuk format rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk validasi input
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Fungsi untuk set flash message
function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

// Fungsi untuk get flash message
function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $message = $_SESSION['flash_message'];
        
        // Hapus flash message setelah ditampilkan
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        
        return ['type' => $type, 'message' => $message];
    }
    return false;
}

// Fungsi untuk menampilkan alert
function displayAlert($type, $message) {
    $alertClass = '';
    switch($type) {
        case 'success':
            $alertClass = 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;';
            break;
        case 'error':
            $alertClass = 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;';
            break;
        case 'warning':
            $alertClass = 'background: #fff3cd; color: #856404; border: 1px solid #ffeaa7;';
            break;
        default:
            $alertClass = 'background: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb;';
    }
    
    return "<div class='alert' style='$alertClass'>$message</div>";
}
?>
