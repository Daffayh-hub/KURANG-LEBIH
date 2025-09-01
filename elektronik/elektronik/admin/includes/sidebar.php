<?php
// Sidebar navigation for admin panel
?>
<nav class="sidebar">
    <div class="p-3">
        <h4 class="text-white text-center mb-4">
            <i class="fas fa-store"></i> TokoKu Admin
        </h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>" href="dashboard.php">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' ? 'active' : ''; ?>" href="products.php">
            <i class="fas fa-box me-2"></i> Kelola Produk
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>" href="categories.php">
            <i class="fas fa-tags me-2"></i> Kategori
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>" href="orders.php">
            <i class="fas fa-shopping-cart me-2"></i> Pesanan
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'customers.php' ? 'active' : ''; ?>" href="customers.php">
            <i class="fas fa-users me-2"></i> Pelanggan
        </a>
        <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : ''; ?>" href="reports.php">
            <i class="fas fa-chart-bar me-2"></i> Laporan
        </a>

      

        <a class="nav-link text-danger" href="logout.php">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>
            </nav>
        </div>
    </div>
</nav>
