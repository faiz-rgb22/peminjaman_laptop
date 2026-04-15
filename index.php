<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PINJAMLAPTOP - Sistem Peminjaman Laptop Profesional</title>

    <!-- =============================================
         GOOGLE FONTS
         Font modern: Inter untuk body, Plus Jakarta Sans untuk heading
    ============================================== -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* =============================================
           CSS VARIABLES — MODERN COLOR SYSTEM
        ============================================== */
        :root {
            --primary: #1e3a8a;
            --primary-dark: #0f2b6d;
            --primary-light: #3b82f6;
            --secondary: #60a5fa;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            --shadow-2xl: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* =============================================
           RESET & BASE STYLES
        ============================================== */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            line-height: 1.6;
            color: var(--gray-700);
            background: var(--gray-50);
            overflow-x: hidden;
        }

        /* =============================================
           TYPOGRAPHY
        ============================================== */
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            line-height: 1.3;
            color: var(--gray-900);
        }

        /* =============================================
           ANIMATIONS
        ============================================== */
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        /* =============================================
           ANIMATION CLASSES
        ============================================== */
        .fade-up {
            opacity: 0;
            animation: fadeInUp 0.6s ease forwards;
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.6s ease forwards;
        }

        /* =============================================
           LOGOUT NOTIFICATION - MODERN TOAST STYLE
        ============================================== */
        .logout-notification {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            border-radius: 24px;
            box-shadow: var(--shadow-2xl);
            z-index: 10000;
            width: 90%;
            max-width: 400px;
            text-align: center;
            padding: 32px 28px;
            animation: scaleIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .logout-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 9999;
            animation: fadeIn 0.3s ease;
        }

        .logout-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, #10b981, #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .logout-icon i {
            font-size: 32px;
            color: white;
        }

        .logout-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 8px;
        }

        .logout-message {
            color: var(--gray-500);
            font-size: 0.9375rem;
            margin-bottom: 24px;
        }

        .logout-progress {
            width: 100%;
            height: 4px;
            background: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 20px;
        }

        .logout-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #10b981, #059669);
            border-radius: 4px;
            animation: progressShrink 3s linear forwards;
        }

        @keyframes progressShrink {
            from { width: 100%; }
            to { width: 0%; }
        }

        /* =============================================
           NAVBAR
        ============================================== */
        .navbar {
            background: white;
            backdrop-filter: blur(10px);
            padding: 0 5%;
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
            animation: slideDown 0.5s ease;
        }

        .logo {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }

        .logo span {
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            padding: 10px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* =============================================
           HERO SECTION
        ============================================== */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            padding: 100px 5% 120px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 200 200"><path fill="rgba(255,255,255,0.05)" d="M0 0h200v200H0z"/><circle cx="100" cy="100" r="80" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="100" cy="100" r="60" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/><circle cx="100" cy="100" r="40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
            background-size: 60px;
            opacity: 0.3;
            pointer-events: none;
        }

        .hero-content {
            max-width: 700px;
            margin: 0 auto;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            padding: 6px 16px;
            border-radius: 40px;
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
            margin-bottom: 24px;
            letter-spacing: 0.5px;
            animation: fadeInUp 0.6s ease forwards;
        }

        .hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            color: white;
            margin-bottom: 20px;
            animation: fadeInUp 0.6s ease 0.1s forwards;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .hero p {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 32px;
            animation: fadeInUp 0.6s ease 0.2s forwards;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .btn-hero {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--primary);
            padding: 14px 36px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
            animation: fadeInUp 0.6s ease 0.3s forwards;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        /* =============================================
           SECTION COMMON
        ============================================== */
        section {
            padding: 80px 5%;
        }

        .section-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 60px;
        }

        .section-header h2 {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            margin-bottom: 16px;
            position: relative;
            display: inline-block;
        }

        .section-header h2:after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
            border-radius: 3px;
        }

        .section-header p {
            color: var(--gray-500);
            font-size: 1rem;
            margin-top: 20px;
        }

        /* =============================================
           ABOUT SECTION
        ============================================== */
        .about {
            background: white;
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .about-content p {
            color: var(--gray-600);
            font-size: 1.05rem;
            margin-bottom: 20px;
        }

        /* =============================================
           FEATURES SECTION
        ============================================== */
        .features {
            background: var(--gray-50);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 32px 28px;
            border-radius: 24px;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid var(--gray-200);
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 28px;
        }

        .feature-card h3 {
            font-size: 1.25rem;
            margin-bottom: 12px;
            color: var(--gray-800);
        }

        .feature-card p {
            color: var(--gray-500);
            font-size: 0.875rem;
            line-height: 1.6;
        }

        /* =============================================
           HOW IT WORKS
        ============================================== */
        .how-it-works {
            background: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
            max-width: 1100px;
            margin: 0 auto;
        }

        .step-card {
            text-align: center;
            padding: 24px;
            position: relative;
        }

        .step-number {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: var(--shadow-md);
        }

        .step-card h4 {
            font-size: 1.125rem;
            margin-bottom: 10px;
            color: var(--gray-800);
        }

        .step-card p {
            color: var(--gray-500);
            font-size: 0.875rem;
        }

        /* =============================================
           INFO SECTION
        ============================================== */
        .info {
            background: var(--gray-50);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .info-card {
            background: white;
            border-radius: 24px;
            padding: 28px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
        }

        .info-card h3 {
            font-size: 1.125rem;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
        }

        .info-card ul {
            list-style: none;
        }

        .info-card ul li {
            padding: 10px 0;
            color: var(--gray-600);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-bottom: 1px solid var(--gray-100);
        }

        .info-card ul li:last-child {
            border-bottom: none;
        }

        .info-card ul li i {
            color: var(--primary-light);
            font-size: 14px;
            width: 20px;
        }

        /* =============================================
           CTA SECTION
        ============================================== */
        .cta {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            text-align: center;
            padding: 80px 5%;
        }

        .cta h2 {
            color: white;
            font-size: clamp(1.75rem, 4vw, 2.25rem);
            margin-bottom: 16px;
        }

        .cta p {
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 32px;
            font-size: 1rem;
        }

        .btn-cta {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: white;
            color: var(--primary);
            padding: 14px 40px;
            border-radius: 60px;
            text-decoration: none;
            font-weight: 700;
            transition: var(--transition);
            box-shadow: var(--shadow-lg);
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-xl);
        }

        /* =============================================
           FOOTER
        ============================================== */
        footer {
            background: var(--gray-900);
            color: var(--gray-400);
            padding: 40px 5%;
            text-align: center;
        }

        footer p {
            font-size: 0.875rem;
        }

        footer a {
            color: var(--secondary);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }

        /* =============================================
           RESPONSIVE
        ============================================== */
        @media (max-width: 768px) {
            .navbar {
                padding: 0 5%;
                height: 70px;
            }
            
            .hero {
                padding: 60px 5% 80px;
            }
            
            section {
                padding: 60px 5%;
            }
            
            .features-grid,
            .steps-grid,
            .info-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .logout-notification {
                padding: 24px 20px;
                width: 85%;
            }
            
            .logout-title {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>

<!-- Logout Notification Modal -->
<?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'logout'): ?>
<div id="logoutOverlay" class="logout-overlay"></div>
<div id="logoutNotification" class="logout-notification">
    <div class="logout-icon">
        <i class="fas fa-check-circle"></i>
    </div>
    <h3 class="logout-title">Berhasil Keluar</h3>
    <p class="logout-message">Anda telah berhasil keluar dari sistem. Sampai jumpa kembali!</p>
    <div class="logout-progress">
        <div class="logout-progress-bar"></div>
    </div>
</div>
<script>
    // Auto remove notification after 3 seconds
    setTimeout(function() {
        const notification = document.getElementById('logoutNotification');
        const overlay = document.getElementById('logoutOverlay');
        
        if (notification) {
            notification.style.animation = 'scaleIn 0.3s ease reverse';
            setTimeout(() => notification.remove(), 300);
        }
        if (overlay) {
            overlay.style.animation = 'fadeIn 0.3s ease reverse';
            setTimeout(() => overlay.remove(), 300);
        }
        
        // Clean URL without reloading
        const url = new URL(window.location.href);
        url.searchParams.delete('pesan');
        window.history.replaceState({}, document.title, url.pathname);
    }, 3000);
</script>
<?php endif; ?>

<!-- =============================================
     NAVBAR
============================================= -->
<nav class="navbar">
    <div class="logo">
        <strong>PINJAM<span>LAPTOP</span></strong>
    </div>
    <div class="nav-menu">
        <a href="auth/login.php" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
    </div>
</nav>

<!-- =============================================
     HERO SECTION
============================================= -->
<section class="hero">
    <div class="hero-content">
        <span class="hero-badge">
            <i class="fas fa-laptop-code"></i> Solusi Peminjaman Modern
        </span>
        <h1>Sistem Peminjaman Laptop Sekolah</h1>
        <p>Kelola peminjaman laptop dengan mudah, cepat, dan terorganisir. Transparan untuk semua pihak.</p>
        <a href="auth/login.php" class="btn-hero">
            Mulai Sekarang <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</section>

<!-- =============================================
     ABOUT SECTION
============================================= -->
<section class="about">
    <div class="section-header">
        <h2>Tentang PINJAMLAPTOP</h2>
        <p>Solusi cerdas untuk manajemen peminjaman perangkat sekolah</p>
    </div>
    <div class="about-content">
        <p>PINJAMLAPTOP adalah sistem informasi yang dirancang khusus untuk mempermudah proses peminjaman laptop di lingkungan sekolah. Kami hadir untuk menjawab tantangan manajemen perangkat yang selama ini dilakukan secara manual.</p>
        <p>Dengan sistem ini, proses peminjaman menjadi lebih transparan, efisien, dan terdata dengan baik. Siswa dapat mengajukan peminjaman kapan saja, sementara petugas dapat memantau dan mengelola dengan mudah.</p>
    </div>
</section>

<!-- =============================================
     FEATURES SECTION
============================================= -->
<section class="features">
    <div class="section-header">
        <h2>Fitur Unggulan</h2>
        <p>Berbagai fitur modern untuk pengalaman terbaik</p>
    </div>
    <div class="features-grid">
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h3>Pendaftaran Mudah</h3>
            <p>Proses registrasi yang sederhana dan cepat untuk siswa baru</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3>Pemantauan Real-time</h3>
            <p>Pantau status peminjaman kapan saja, di mana saja</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <h3>Monitoring Status</h3>
            <p>Pantau status pengajuan secara transparan dan jelas</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">
                <i class="fas fa-history"></i>
            </div>
            <h3>Riwayat Pribadi</h3>
            <p>Akses riwayat peminjaman untuk dokumentasi lengkap</p>
        </div>
    </div>
</section>

<!-- =============================================
     HOW IT WORKS SECTION
============================================= -->
<section class="how-it-works">
    <div class="section-header">
        <h2>Cara Kerja Sistem</h2>
        <p>Langkah mudah dalam 4 tahap sederhana</p>
    </div>
    <div class="steps-grid">
        <div class="step-card">
            <div class="step-number">1</div>
            <h4>Daftar Akun</h4>
            <p>Buat akun dengan data siswa yang valid</p>
        </div>
        <div class="step-card">
            <div class="step-number">2</div>
            <h4>Ajukan Peminjaman</h4>
            <p>Pilih laptop dan ajukan peminjaman</p>
        </div>
        <div class="step-card">
            <div class="step-number">3</div>
            <h4>Verifikasi Petugas</h4>
            <p>Tunggu konfirmasi dari petugas</p>
        </div>
        <div class="step-card">
            <div class="step-number">4</div>
            <h4>Ambil & Gunakan</h4>
            <p>Ambil laptop dan gunakan sesuai kebutuhan</p>
        </div>
    </div>
</section>

<!-- =============================================
     INFO SECTION
============================================= -->
<section class="info">
    <div class="section-header">
        <h2>Informasi Penting</h2>
        <p>Ketentuan dan syarat yang harus dipatuhi</p>
    </div>
    <div class="info-grid">
        <div class="info-card">
            <h3><i class="fas fa-gavel"></i> Ketentuan Peminjaman</h3>
            <ul>
                <li><i class="fas fa-clock"></i> Durasi peminjaman maksimal 8 jam</li>
                <li><i class="fas fa-calendar-check"></i> Wajib mengembalikan tepat waktu</li>
                <li><i class="fas fa-laptop"></i> Laptop harus dalam kondisi baik</li>
                <li><i class="fas fa-exchange-alt"></i> Tidak boleh dipindahtangankan</li>
                <li><i class="fas fa-shield-alt"></i> Bertanggung jawab atas kerusakan</li>
            </ul>
        </div>
        <div class="info-card">
            <h3><i class="fas fa-file-alt"></i> Syarat Peminjaman</h3>
            <ul>
                <li><i class="fas fa-user-graduate"></i> Terdaftar sebagai siswa aktif</li>
                <li><i class="fas fa-id-card"></i> Memiliki kartu pelajar yang valid</li>
                <li><i class="fas fa-edit"></i> Mengisi formulir peminjaman</li>
                <li><i class="fas fa-check-circle"></i> Menyetujui ketentuan yang berlaku</li>
            </ul>
        </div>
    </div>
</section>

<!-- =============================================
     CTA SECTION
============================================= -->
<section class="cta">
    <h2>Siap Meminjam Laptop?</h2>
    <p>Bergabunglah sekarang dan nikmati kemudahan sistem peminjaman kami</p>
    <a href="auth/login.php" class="btn-cta">
        Mulai Sekarang <i class="fas fa-arrow-right"></i>
    </a>
</section>

<!-- =============================================
     FOOTER
============================================= -->
<?php include 'layouts/footer.php'; ?>

<script>
    // Intersection Observer for scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observe all feature cards, step cards, info cards
    document.querySelectorAll('.feature-card, .step-card, .info-card, .about-content').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
        observer.observe(el);
    });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(255, 255, 255, 0.98)';
            navbar.style.boxShadow = 'var(--shadow-md)';
        } else {
            navbar.style.background = 'white';
            navbar.style.boxShadow = 'var(--shadow-sm)';
        }
    });
</script>

</body>
</html>