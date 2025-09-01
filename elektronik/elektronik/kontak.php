<?php
include 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kontak Kami - KURANG LEBIH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
            background: var(--primary-gradient);
            color: white;
            padding: 60px 20px;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 40px;
            box-shadow: var(--shadow);
        }
        .hero-section h1 {
            font-size: 2.8rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }
        .hero-section p {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        .contact-cards {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            margin-bottom: 50px;
        }
        .contact-card {
            background: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            flex: 1 1 300px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        .contact-icon {
            font-size: 3rem;
            color: var(--primary-gradient);
            margin-bottom: 15px;
        }
        .contact-card h4 {
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        .contact-card p {
            color: var(--text-muted);
            font-size: 1rem;
            line-height: 1.5;
        }
        form.contact-form {
            background: white;
            padding: 40px 30px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            max-width: 700px;
            margin: 0 auto 60px;
        }
        form.contact-form h3 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            color: var(--text-dark);
        }
        form.contact-form .form-label {
            font-weight: 600;
            color: var(--text-dark);
        }
        form.contact-form .form-control {
            border-radius: 10px;
            border: 1px solid var(--border-color);
            padding: 12px 15px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        form.contact-form .form-control:focus {
            border-color: var(--primary-gradient);
            box-shadow: 0 0 8px var(--primary-gradient);
            outline: none;
        }
        form.contact-form button.btn-submit {
            background: var(--primary-gradient);
            border: none;
            color: white;
            font-weight: 700;
            padding: 12px 30px;
            border-radius: 50px;
            font-size: 1.1rem;
            width: 100%;
            transition: background 0.3s ease;
        }
        form.contact-form button.btn-submit:hover {
            background: var(--secondary-gradient);
        }
        .map-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            max-width: 900px;
            margin: 0 auto 60px;
            height: 400px;
        }
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        @media (max-width: 768px) {
            .contact-cards {
                flex-direction: column;
            }
            .contact-card {
                flex: 1 1 100%;
            }
            .hero-section h1 {
                font-size: 2rem;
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
                    <li class="nav-item"><a class="nav-link active" href="kontak.php">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link" href="promo.php">Promo</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <h1>Hubungi Kami</h1>
        <p>Kami siap membantu kebutuhan elektronik Anda</p>
    </section>

    <div class="container">
        <div class="contact-cards">
            <div class="contact-card">
                <div class="contact-icon">📍</div>
                <h4>Alamat Toko</h4>
                <p>
                    <strong>Toko Utama:</strong><br />
                    Jl. Merdeka No. 123<br />
                    Jakarta Pusat, 10110<br />
                    Indonesia
                </p>
                <p>
                    <strong>Cabang:</strong><br />
                    Jl. Sudirman No. 456<br />
                    Jakarta Selatan, 12190<br />
                    Indonesia
                </p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">📞</div>
                <h4>Kontak Telepon</h4>
                <p>
                    <strong>Customer Service:</strong><br />
                    📱 WhatsApp: 0812-3456-7890<br />
                    📞 Telepon: (021) 5555-1234<br />
                    📞 Hotline: 0800-1234-5678 (Gratis)
                </p>
                <p>
                    <strong>Jam Operasional:</strong><br />
                    Senin - Jumat: 08.00 - 20.00<br />
                    Sabtu - Minggu: 09.00 - 18.00
                </p>
            </div>
            <div class="contact-card">
                <div class="contact-icon">📧</div>
                <h4>Email & Media Sosial</h4>
                <p>
                    <strong>Email:</strong><br />
                    📧 info@tokoelektronik.id<br />
                    📧 support@tokoelektronik.id<br />
                    📧 cs@tokoelektronik.id
                </p>
                <p>
                    <strong>Media Sosial:</strong><br />
                    📘 Facebook: TokoElektronikID<br />
                    📸 Instagram: @tokoelektronik.id<br />
                    🐦 Twitter: @TokoElektronikID
                </p>
            </div>
        </div>

        <form class="contact-form" action="kontak.php" method="post">
            <h3>Formulir Kontak</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required />
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required />
                </div>
                <div class="col-md-6">
                    <label for="telepon" class="form-label">Nomor Telepon</label>
                    <input type="tel" class="form-control" id="telepon" name="telepon" />
                </div>
                <div class="col-md-6">
                    <label for="subjek" class="form-label">Subjek</label>
                    <input type="text" class="form-control" id="subjek" name="subjek" required />
                </div>
                <div class="col-12">
                    <label for="pesan" class="form-label">Pesan</label>
                    <textarea class="form-control" id="pesan" name="pesan" rows="5" required></textarea>
                </div>
                <div class="col-12 text-center">
                    <button type="submit" class="btn-submit">Kirim Pesan</button>
                </div>
            </div>
        </form>

        <div class="map-container">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521260322283!2d106.8195613507864!3d-6.194741395493371!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5390917b12e%3A0x6b45e67356080477!2sPT%20Traveloka%20Indonesia!5e0!3m2!1sid!2sid!4v1687000000000!5m2!1sid!2sid" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi Toko">
            </iframe>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
