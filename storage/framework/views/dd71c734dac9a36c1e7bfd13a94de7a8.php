<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - Temukan Dunia Pengetahuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .main-container {
            padding: 0;
        }

        /* Navbar */
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b !important;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-brand i {
            font-size: 2rem;
            color: #8b5cf6;
        }

        .nav-link {
            color: #64748b !important;
            font-weight: 500;
            margin: 0 15px;
            font-size: 0.95rem;
            transition: color 0.2s ease;
        }

        .nav-link:hover {
            color: #8b5cf6 !important;
        }

        .btn-nav {
            background: #8b5cf6;
            color: white;
            padding: 10px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            margin-left: 15px;
        }

        .btn-nav:hover {
            background: #7c3aed;
            color: white;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            padding: 100px 0 120px;
            text-align: center;
            color: white;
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
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="50" height="50" patternUnits="userSpaceOnUse"><path d="M 50 0 L 0 0 0 50" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.4;
        }

        /* Animated Floating Icons */
        .floating-icons {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 0;
        }

        .floating-icon {
            position: absolute;
            color: rgba(255, 255, 255, 0.4);
            animation: float 20s infinite ease-in-out;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.4));
        }

        .floating-icon.icon-1 {
            top: 10%;
            left: 10%;
            font-size: 4rem;
            animation-delay: 0s;
        }

        .floating-icon.icon-2 {
            top: 20%;
            right: 15%;
            font-size: 3.5rem;
            animation-delay: 2s;
        }

        .floating-icon.icon-3 {
            bottom: 20%;
            left: 15%;
            font-size: 3rem;
            animation-delay: 4s;
        }

        .floating-icon.icon-4 {
            bottom: 15%;
            right: 10%;
            font-size: 5rem;
            animation-delay: 1s;
        }

        .floating-icon.icon-5 {
            top: 50%;
            left: 5%;
            font-size: 3rem;
            animation-delay: 3s;
        }

        .floating-icon.icon-6 {
            top: 60%;
            right: 8%;
            font-size: 3.5rem;
            animation-delay: 5s;
        }

        .floating-icon.icon-7 {
            top: 30%;
            left: 50%;
            font-size: 3rem;
            animation-delay: 2.5s;
        }

        .floating-icon.icon-8 {
            bottom: 30%;
            left: 30%;
            font-size: 4rem;
            animation-delay: 1.5s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg) scale(1);
                opacity: 0.4;
            }
            25% {
                transform: translateY(-40px) rotate(8deg) scale(1.1);
                opacity: 0.6;
            }
            50% {
                transform: translateY(-80px) rotate(-8deg) scale(1.05);
                opacity: 0.5;
            }
            75% {
                transform: translateY(-40px) rotate(5deg) scale(1.08);
                opacity: 0.55;
            }
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.3rem;
            font-weight: 400;
            margin-bottom: 35px;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            background: white;
            color: #8b5cf6;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            border: none;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .btn-hero-primary:hover {
            transform: translateY(-2px);
            color: #7c3aed;
        }

        .btn-hero-secondary {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            padding: 14px 32px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, 0.25);
            color: white;
        }

        /* Statistics Section */
        .stats-section {
            background: white;
            padding: 60px 0;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }

        .stats-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
            border-right: 1px solid #e2e8f0;
        }

        .stat-item:last-child {
            border-right: none;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #8b5cf6;
            margin-bottom: 8px;
        }

        .stat-label {
            font-size: 0.95rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background: #f8fafc;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 15px;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 50px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            padding: 35px 25px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.15);
            border-color: #8b5cf6;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #8b5cf6, #6366f1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .feature-icon i {
            font-size: 2rem;
            color: white;
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
        }

        .feature-description {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.6;
        }

        /* Roles Section */
        .roles-section {
            padding: 80px 0;
            background: white;
        }

        .role-card {
            background: white;
            border-radius: 15px;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }

        .role-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
        }

        .role-card-header {
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .role-card.admin .role-card-header {
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        .role-card.petugas .role-card-header {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
        }

        .role-card.anggota .role-card-header {
            background: linear-gradient(135deg, #10b981, #059669);
        }

        .role-icon-wrapper {
            width: 80px;
            height: 80px;
            margin: 0 auto 15px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .role-icon-wrapper i {
            font-size: 2.5rem;
            color: white;
        }

        .role-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: white;
            margin: 0;
        }

        .role-card-body {
            padding: 35px 30px;
            text-align: center;
        }

        .role-description {
            color: #64748b;
            font-size: 0.95rem;
            line-height: 1.7;
            margin-bottom: 30px;
            min-height: 70px;
        }

        .role-features {
            text-align: left;
            margin-bottom: 25px;
        }

        .role-features li {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 8px;
            list-style: none;
            padding-left: 25px;
            position: relative;
        }

        .role-features li::before {
            content: '\f00c';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 0;
            color: #8b5cf6;
        }

        .role-button {
            padding: 12px 35px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            text-decoration: none;
            display: inline-block;
            width: 100%;
            color: white;
            transition: all 0.2s ease;
        }

        .btn-admin {
            background: #ef4444;
        }

        .btn-admin:hover {
            background: #dc2626;
            color: white;
        }

        .btn-petugas {
            background: #3b82f6;
        }

        .btn-petugas:hover {
            background: #2563eb;
            color: white;
        }

        .btn-anggota {
            background: #10b981;
        }

        .btn-anggota:hover {
            background: #059669;
            color: white;
        }

        .register-text {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #64748b;
        }

        .register-text a {
            color: #8b5cf6;
            font-weight: 600;
            text-decoration: none;
        }

        .register-text a:hover {
            text-decoration: underline;
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
            padding: 80px 0;
            text-align: center;
            color: white;
        }

        .cta-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .cta-description {
            font-size: 1.2rem;
            margin-bottom: 35px;
            opacity: 0.95;
        }

        /* Footer */
        .footer-section {
            background: #1e293b;
            padding: 50px 0 30px;
            color: white;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 50px;
            margin-bottom: 40px;
            align-items: start;
        }

        .footer-brand h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: white;
        }

        .footer-brand p {
            color: #94a3b8;
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .footer-links h4 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 20px;
            color: white;
        }

        .footer-links ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links ul li {
            margin-bottom: 12px;
        }

        .footer-links ul li a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.95rem;
            transition: color 0.2s ease;
        }

        .footer-links ul li a:hover {
            color: #8b5cf6;
        }

        .footer-bottom {
            border-top: 1px solid #334155;
            padding-top: 30px;
            text-align: center;
        }

        .footer-text {
            color: #94a3b8;
            font-size: 0.95rem;
            margin: 0;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-section {
                padding: 80px 0 100px;
            }

            .hero-title {
                font-size: 2.8rem;
            }

            .features-section,
            .roles-section,
            .cta-section {
                padding: 60px 0;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0 80px;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .stats-container {
                grid-template-columns: 1fr 1fr;
                gap: 20px;
                padding: 30px 20px;
            }

            .stat-item {
                border-right: none;
                border-bottom: 1px solid #e2e8f0;
                padding-bottom: 20px;
            }

            .stat-item:last-child,
            .stat-item:nth-last-child(2) {
                border-bottom: none;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .section-title {
                font-size: 2rem;
            }

            .cta-title {
                font-size: 2rem;
            }

            .footer-content {
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="main-container">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-custom">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <i class="fas fa-book-open"></i>
                    <span>Perpustakaan Digital</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="#beranda">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#layanan">Layanan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#portal">Portal</a>
                        </li>
                        <li class="nav-item">
                            <a href="#portal" class="btn btn-nav">Masuk</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section id="beranda" class="hero-section">
            <!-- Floating Icons Animation -->
            <div class="floating-icons">
                <i class="fas fa-book floating-icon icon-1"></i>
                <i class="fas fa-book-open floating-icon icon-2"></i>
                <i class="fas fa-graduation-cap floating-icon icon-3"></i>
                <i class="fas fa-bookmark floating-icon icon-4"></i>
                <i class="fas fa-book-reader floating-icon icon-5"></i>
                <i class="fas fa-lightbulb floating-icon icon-6"></i>
                <i class="fas fa-pen-fancy floating-icon icon-7"></i>
                <i class="fas fa-feather-alt floating-icon icon-8"></i>
            </div>
            
            <div class="hero-content">
                <div class="container">
                    <h1 class="hero-title">Buka Jendela Pengetahuan<br>Melalui Bacaan Terbaik</h1>
                    <p class="hero-subtitle">
                        Mulai petualangan membaca dari ribuan koleksi buku berkualitas.
                    </p>
                    <div class="hero-buttons">
                        <a href="#portal" class="btn-hero-primary">
                            <i class="fas fa-sign-in-alt"></i> Masuk untuk Meminjam
                        </a>
                        <a href="#layanan" class="btn-hero-secondary">
                            <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="stats-section">
            <div class="container">
                <div class="stats-container">
                    <div class="stat-item">
                        <div class="stat-number">5000+</div>
                        <div class="stat-label">Koleksi Buku</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">1200+</div>
                        <div class="stat-label">Anggota Aktif</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">800+</div>
                        <div class="stat-label">Transaksi/Bulan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">4.8</div>
                        <div class="stat-label">Rating Kepuasan</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="layanan" class="features-section">
            <div class="container">
                <h2 class="section-title">Fitur Perpustakaan Digital</h2>
                <p class="section-subtitle">Kemudahan akses perpustakaan untuk semua pengguna</p>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="feature-title">Katalog Digital</h3>
                        <p class="feature-description">
                            Telusuri ribuan koleksi buku dengan pencarian cepat dan filter kategori yang lengkap
                        </p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <h3 class="feature-title">Peminjaman Online</h3>
                        <p class="feature-description">
                            Ajukan request peminjaman buku secara online tanpa perlu datang langsung
                        </p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-history"></i>
                        </div>
                        <h3 class="feature-title">Riwayat Peminjaman</h3>
                        <p class="feature-description">
                            Pantau status peminjaman dan riwayat transaksi Anda dengan mudah
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Roles Section -->
        <section id="portal" class="roles-section">
            <div class="container">
                <h2 class="section-title">Portal Login</h2>
                <p class="section-subtitle">Silakan pilih portal sesuai dengan peran Anda</p>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="role-card admin h-100">
                            <div class="role-card-header">
                                <div class="role-icon-wrapper">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h3 class="role-title">Administrator</h3>
                            </div>
                            <div class="role-card-body">
                                <p class="role-description">
                                    Kelola seluruh sistem perpustakaan dengan akses penuh
                                </p>
                                <ul class="role-features">
                                    <li>Manajemen buku & katalog</li>
                                    <li>Kelola pengguna & petugas</li>
                                    <li>Laporan lengkap sistem</li>
                                    <li>Pengaturan perpustakaan</li>
                                </ul>
                                <a href="/admin/login" class="role-button btn-admin">
                                    <i class="fas fa-sign-in-alt"></i> Login Admin
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="role-card petugas h-100">
                            <div class="role-card-header">
                                <div class="role-icon-wrapper">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h3 class="role-title">Petugas</h3>
                            </div>
                            <div class="role-card-body">
                                <p class="role-description">
                                    Proses transaksi dan layani anggota perpustakaan
                                </p>
                                <ul class="role-features">
                                    <li>Proses peminjaman buku</li>
                                    <li>Verifikasi pengembalian</li>
                                    <li>Buat pengumuman</li>
                                    <li>Cek data keanggotaan</li>
                                </ul>
                                <a href="/petugas/login" class="role-button btn-petugas">
                                    <i class="fas fa-sign-in-alt"></i> Login Petugas
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="role-card anggota h-100">
                            <div class="role-card-header">
                                <div class="role-icon-wrapper">
                                    <i class="fas fa-user"></i>
                                </div>
                                <h3 class="role-title">Anggota</h3>
                            </div>
                            <div class="role-card-body">
                                <p class="role-description">
                                    Akses katalog dan pinjam buku favorit Anda
                                </p>
                                <ul class="role-features">
                                    <li>Browse katalog buku</li>
                                    <li>Request peminjaman</li>
                                    <li>Lihat riwayat pinjaman</li>
                                    <li>Cek status pengembalian</li>
                                </ul>
                                <a href="/anggota/login" class="role-button btn-anggota">
                                    <i class="fas fa-sign-in-alt"></i> Login Anggota
                                </a>
                                <div class="register-text">
                                    Belum punya akun? <a href="/anggota/register">Daftar Sekarang</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section">
            <div class="container">
                <h2 class="cta-title">Mulai Membaca Sekarang</h2>
                <p class="cta-description">Daftar dan akses ribuan koleksi buku kami</p>
                <div class="hero-buttons">
                    <a href="/anggota/register" class="btn-hero-primary">
                        <i class="fas fa-user-plus"></i> Daftar Gratis
                    </a>
                    <a href="#portal" class="btn-hero-secondary">
                        <i class="fas fa-sign-in-alt"></i> Sudah Punya Akun? Masuk
                    </a>
                </div>
            </div>
        </section>


        <!-- Footer Section -->
        <footer class="footer-section">
            <div class="container">
                <div class="footer-content">
                    <div class="footer-brand">
                        <h3><i class="fas fa-book-open"></i> Perpustakaan Digital</h3>
                        <p>
                            Menyediakan akses ke ribuan koleksi buku digital dan fisik untuk mendukung
                            pembelajaran dan pengembangan diri siswa dan guru.
                        </p>
                    </div>
                    <div class="footer-links">
                        <h4>Portal Login</h4>
                        <ul>
                            <li><a href="/admin/login">Admin</a></li>
                            <li><a href="/petugas/login">Petugas</a></li>
                            <li><a href="/anggota/login">Anggota</a></li>
                            <li><a href="/anggota/register">Daftar Akun</a></li>
                        </ul>
                    </div>
                    <div class="footer-links">
                        <h4>Navigasi</h4>
                        <ul>
                            <li><a href="#beranda">Beranda</a></li>
                            <li><a href="#layanan">Layanan</a></li>
                            <li><a href="#portal">Portal</a></li>
                        </ul>
                    </div>
                </div>
                <div class="footer-bottom">
                    <p class="footer-text">
                        <i class="fas fa-copyright"></i> 2024 Sistem Perpustakaan Digital. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\perpuskigo\resources\views/landing.blade.php ENDPATH**/ ?>