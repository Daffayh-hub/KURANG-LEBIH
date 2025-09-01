<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Promo Spesial - KURANG LEBIH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --promo-gradient: linear-gradient(135deg, #ff6b6b 0%, #ffa500 100%);
            --text-dark: #2c3e50;
            --text-muted: #7f8c8d;
            --border-color: #e8ecef;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 60px rgba(0, 0, 0, 0.15);
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: var(--text-dark);
            margin: 0;
            padding-top: 70px;
        }
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            padding: 1rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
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
        .nav-link:hover, .nav-link.active {
            background: var(--primary-gradient);
            color: white !important;
            transform: translateY(-2px);
        }
        .container {
            max-width: 1140px;
        }
        .hero-section {
            background: var(--promo-gradient);
            color: white;
            padding: 60px 20px;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 40px;
            box-shadow: var(--shadow);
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
        .hero-section h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }
        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        .countdown-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 50px;
            text-align: center;
        }
        .countdown-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
        }
        .countdown {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .countdown-item {
            background: var(--promo-gradient);
            color: white;
            padding: 20px;
            border-radius: 15px;
            min-width: 80px;
            text-align: center;
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.3);
        }
        .countdown-number {
            font-size: 2.5rem;
            font-weight: 800;
            display: block;
            margin-bottom: 5px;
        }
        .countdown-label {
            font-size: 0.9rem;
            opacity: 0.9;
            font-weight: 500;
        }
        .promo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .promo-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.4s ease;
            position: relative;
        }
        .promo-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-hover);
        }
        .promo-image {
            height: 200px;
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            color: #dee2e6;
            position: relative;
        }
        .promo-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--promo-gradient);
            color: white;
            padding: 8px 15px;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.9rem;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
        }
        .promo-content {
            padding: 25px;
        }
        .promo-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
        }
        .promo-description {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .promo-pricing {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .original-price {
            text-decoration: line-through;
            color: var(--text-muted);
            font-size: 1rem;
        }
        .discounted-price {
            font-size: 1.5rem;
            font-weight: 800;
            background: var(--promo-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .btn-promo {
            background: var(--promo-gradient);
            border: none;
            color: white;
            padding: 12px 25px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
        }
        .btn-promo:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 107, 107, 0.4);
            color: white;
        }
        .special-offers {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }
        .offer-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
        }
        .offer-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        .offer-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .offer-card.bundling .offer-icon {
            background: var(--promo-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .offer-card.shipping .offer-icon {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .offer-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-dark);
        }
        .offer-subtitle {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-muted);
        }
        .offer-description {
            color: var(--text-muted);
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .btn-offer {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
        }
        .btn-offer:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            color: white;
        }
        .newsletter-section {
            background: var(--primary-gradient);
            color: white;
            padding: 50px 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: var(--shadow);
        }
        .newsletter-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .newsletter-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .newsletter-form {
            max-width: 500px;
            margin: 0 auto;
        }
        .newsletter-input {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 15px 20px;
            border-radius: 50px;
            font-size: 1rem;
            width: 100%;
            margin-bottom: 15px;
        }
        .newsletter-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .newsletter-input:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: white;
            outline: none;
            box-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }
        .btn-newsletter {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-newsletter:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
        }
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2rem;
            }
            .countdown {
                gap: 10px;
            }
            .countdown-item {
                min-width: 60px;
                padding: 15px;
            }
            .countdown-number {
                font-size: 2rem;
            }
            .promo-grid {
                grid-template-columns: 1fr;
            }
            .special-offers {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">KURANG LEBIH</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars text-dark"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link active" href="promo.php">Promo</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <h1>🎉 Promo Spesial Hari Ini! 🎉</h1>
        <p>Diskon hingga 70% untuk produk pilihan</p>
    </section>

    <div class="container">
        <div class="countdown-container">
            <h3 class="countdown-title">⏰ Promo Berakhir Dalam:</h3>
            <div class="countdown">
                <div class="countdown-item">
                    <span class="countdown-number" id="days">02</span>
                    <span class="countdown-label">Hari</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="hours">11</span>
                    <span class="countdown-label">Jam</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="minutes">45</span>
                    <span class="countdown-label">Menit</span>
                </div>
                <div class="countdown-item">
                    <span class="countdown-number" id="seconds">30</span>
                    <span class="countdown-label">Detik</span>
                </div>
            </div>
        </div>

        <div class="promo-grid">
            <div class="promo-card">
                <div class="promo-badge">70% OFF</div>
                <div class="promo-image">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <div class="promo-content">
                    <h4 class="promo-title">iPhone 15 Pro 256GB</h4>
                    <p class="promo-description">Smartphone flagship terbaru dengan chip A17 Pro yang super cepat!</p>
                    <div class="promo-pricing">
                        <div>
                            <span class="original-price">Rp 19.999.000</span>
                            <div class="discounted-price">Rp 5.999.700</div>
                        </div>
                    </div>
                    <a href="index.php" class="btn-promo">Beli Sekarang</a>
                </div>
            </div>

            <div class="promo-card">
                <div class="promo-badge">50% OFF</div>
                <div class="promo-image">
                    <i class="fas fa-tv"></i>
                </div>
                <div class="promo-content">
                    <h4 class="promo-title">Samsung 65" 4K Smart TV</h4>
                    <p class="promo-description">Tontonan lebih seru dengan kualitas gambar 4K yang memukau!</p>
                    <div class="promo-pricing">
                        <div>
                            <span class="original-price">Rp 12.999.000</span>
                            <div class="discounted-price">Rp 6.499.500</div>
                        </div>
                    </div>
                    <a href="index.php" class="btn-promo">Beli Sekarang</a>
                </div>
            </div>

            <div class="promo-card">
                <div class="promo-badge">40% OFF</div>
                <div class="promo-image">
                    <i class="fas fa-laptop"></i>
                </div>
                <div class="promo-content">
                    <h4 class="promo-title">MacBook Air M2 512GB</h4>
                    <p class="promo-description">Laptop ringan dan powerful untuk produktivitas maksimal!</p>
                    <div class="promo-pricing">
                        <div>
                            <span class="original-price">Rp 18.999.000</span>
                            <div class="discounted-price">Rp 11.399.400</div>
                        </div>
                    </div>
                    <a href="index.php" class="btn-promo">Beli Sekarang</a>
                </div>
            </div>
        </div>

        <div class="special-offers">
            <div class="offer-card bundling">
                <div class="offer-icon">🎁</div>
                <h4 class="offer-title">Promo Bundling Spesial</h4>
                <h5 class="offer-subtitle">Beli 3 Produk, Dapat Diskon 25%!</h5>
                <p class="offer-description">Berlaku untuk semua kategori produk. Promo berlangsung sampai akhir bulan ini!</p>
                <a href="index.php" class="btn-offer">Lihat Produk</a>
            </div>
            <div class="offer-card shipping">
                <div class="offer-icon">🚚</div>
                <h4 class="offer-title">Gratis Ongkir</h4>
                <h5 class="offer-subtitle">Untuk Pembelian di Atas Rp 500.000</h5>
                <p class="offer-description">Berlaku untuk seluruh wilayah Indonesia. Tanpa syarat tambahan!</p>
                <a href="index.php" class="btn-offer">Belanja Sekarang</a>
            </div>
        </div>

        <div class="newsletter-section">
            <h3 class="newsletter-title">Jangan Lewatkan Promo Terbaru!</h3>
            <p class="newsletter-subtitle">Daftar newsletter kami untuk mendapatkan info promo eksklusif</p>
            <form class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="Masukkan email Anda" required>
                <button type="submit" class="btn-newsletter">Daftar Sekarang</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Countdown Timer
        function updateCountdown() {
            const now = new Date().getTime();
            const targetDate = new Date();
            targetDate.setDate(targetDate.getDate() + 2);
            targetDate.setHours(23, 59, 59, 999);

            const distance = targetDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = days.toString().padStart(2, '0');
            document.getElementById('hours').textContent = hours.toString().padStart(2, '0');
            document.getElementById('minutes').textContent = minutes.toString().padStart(2, '0');
            document.getElementById('seconds').textContent = seconds.toString().padStart(2, '0');

            if (distance < 0) {
                clearInterval(countdownInterval);
                document.querySelector('.countdown-title').textContent = 'Promo Telah Berakhir!';
            }
        }

        const countdownInterval = setInterval(updateCountdown, 1000);
        updateCountdown();

        // Add some animation effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.promo-card, .offer-card');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            });

            cards.forEach(card => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(30px)';
                card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(card);
            });
        });
    </script>
</body>
</html>
