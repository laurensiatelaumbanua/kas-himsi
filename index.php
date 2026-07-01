<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page - KAS HIMSI USM</title>
    
    <!-- Google Fonts Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ==========================================================================
           1. CORE & RESET STYLES (Tema Gelap Premium Hijau Botol)
           ========================================================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: linear-gradient(135deg, #062420 0%, #0b352f 40%, #05463c 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            color: #f1f5f9;
        }

        /* ==========================================================================
           2. NAVBAR SECTION (Glassmorphism)
           ========================================================================== */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background-color: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .img-logo {
            width: 48px;          
            height: 48px;         
            border-radius: 50%;   
            object-fit: cover;    
            border: 2px solid #ffb300; 
            box-shadow: 0 4px 12px rgba(255, 179, 0, 0.3);
        }

        .logo-text {
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #ffffff 0%, #ffb300 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        nav {
            display: flex;
            align-items: center;
            gap: 35px;
        }

        nav a {
            text-decoration: none;
            color: #cbd5e1;
            font-weight: 600;
            font-size: 15px;
            position: relative;
            transition: color 0.3s;
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -6px;
            left: 0;
            background-color: #ffb300; 
            transition: width 0.3s ease;
        }

        nav a:hover {
            color: #ffb300;
        }

        nav a:hover::after {
            width: 100%;
        }

        .btn-get-started {
            background: linear-gradient(135deg, #ffb300 0%, #ff8f00 100%); 
            color: #062420 !important;
            padding: 12px 28px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(255, 179, 0, 0.4);
            transition: transform 0.3s, box-shadow 0.3s !important;
        }

        .btn-get-started:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 179, 0, 0.6);
        }

        .btn-get-started::after {
            display: none;
        }

        /* ==========================================================================
           3. HERO SECTION
           ========================================================================== */
        .hero {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            padding: 80px 8%;
            flex: 1;
            position: relative;
        }

        .hero-text {
            padding-right: 50px;
        }

        .hero-text h1 {
            font-size: 64px;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #ffffff 0%, #ccfbf1 60%, #34d399 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        }

        .hero-text h2 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 4px;
            margin-bottom: 30px;
            background: linear-gradient(90deg, #ffb300 0%, #fde047 100%); 
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            display: inline-block;
        }

        .hero-text h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #ffb300, rgba(255,255,255,0));
            border-radius: 2px;
        }

        .hero-text p {
            color: #cbd5e1;
            font-size: 16.5px;
            line-height: 1.75;
            margin-bottom: 40px;
            max-width: 540px;
        }

        .btn-learn-more {
            display: inline-block;
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff;
            padding: 16px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            transition: all 0.3s;
        }

        .btn-learn-more:hover {
            background: #ffb300;
            color: #062420;
            border-color: #ffb300;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 179, 0, 0.4);
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        @keyframes floatEffect {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .hero-image img {
            width: 100%;
            max-width: 520px;
            height: auto;
            border-radius: 24px; 
            border: 1px solid rgba(255, 255, 255, 0.15);
            filter: drop-shadow(0 25px 45px rgba(0, 0, 0, 0.4));
            animation: floatEffect 6s ease-in-out infinite;
        }

        /* ==========================================================================
           4. GLOBAL SECTION HEADERS
           ========================================================================== */
        .section-tag {
            font-size: 13px;
            font-weight: 700;
            color: #ffb300; 
            letter-spacing: 3px;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .section-title {
            font-size: 38px;
            font-weight: 800;
            color: #ffffff; 
            margin-bottom: 20px;
            line-height: 1.2;
        }

        /* ==========================================================================
           5. TENTANG KAMI SECTION
           ========================================================================== */
        .about-section {
            padding: 100px 8%;
            background-color: rgba(255, 255, 255, 0.02);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .about-container {
            max-width: 850px;
            margin: 0 auto;
            text-align: center;
        }

        .about-text p {
            color: #cbd5e1;
            font-size: 17px;
            line-height: 1.8;
        }

        /* ==========================================================================
           6. FITUR SECTION (PERBAIKAN TATA LETAK TENGAH BARIS BAWAH)
           ========================================================================== */
        .features-section {
            padding: 100px 8%;
            background: rgba(0, 0, 0, 0.15); 
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .features-header {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 65px auto;
        }

        .features-header p, .contact-header p {
            color: #94a3b8;
            font-size: 16px;
            line-height: 1.6;
        }

        /* SUDAH DIPERBAIKI: Menggunakan sistem flexbox pembungkus grid agar baris bawah seimbang di tengah */
        .features-grid-wrapper {
            display: flex;
            justify-content: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .features-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            justify-content: center; /* Membuat item baris terakhir otomatis bergeser ke tengah */
            width: 100%;
        }

        .feature-card {
            background-color: rgba(255, 255, 255, 0.04);
            padding: 45px 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            border: 1px solid rgba(255, 255, 255, 0.08);
            position: relative;
            overflow: hidden;
            flex: 1 1 calc(33.333% - 20px); /* Membagi 3 kolom sama rata pada layar desktop */
            min-width: 300px;
            max-width: 370px;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #ffb300, #34d399);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            background-color: rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 35px rgba(255, 179, 0, 0.06); 
            border-color: rgba(255, 179, 0, 0.3);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            font-size: 26px;
            margin-bottom: 24px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            background: rgba(255, 255, 255, 0.08); 
            border-radius: 14px;
            color: #ffb300;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .feature-card:hover .feature-icon {
            background: linear-gradient(135deg, #ffb300 0%, #ff8f00 100%);
            color: #062420;
            box-shadow: 0 4px 15px rgba(255, 179, 0, 0.3);
        }

        .feature-card h4 {
            font-size: 21px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .feature-card p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ==========================================================================
           7. KONTAK SECTION
           ========================================================================== */
        .contact-section {
            padding: 100px 8%;
            background-color: rgba(255, 255, 255, 0.01);
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .contact-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 55px auto;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .contact-card {
            background-color: rgba(255, 255, 255, 0.03);
            padding: 30px 25px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: inherit;
            display: block;
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            border-color: #ffb300; 
            background-color: rgba(255, 255, 255, 0.06);
            box-shadow: 0 12px 25px rgba(255, 179, 0, 0.08);
            transform: translateY(-4px);
        }

        .contact-card.ig-link:hover {
            border-color: #e1306c;
            box-shadow: 0 12px 25px rgba(225, 48, 108, 0.15);
        }

        .contact-card h5 {
            font-size: 16px;
            color: #ffb300;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .contact-card.ig-link h5 {
            color: #e1306c;
        }

        .contact-card p {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ==========================================================================
           8. RESPONSIVE BREAKPOINTS (MEDIA QUERIES)
           ========================================================================== */
        @media (max-width: 968px) {
            header { padding: 15px 5%; }
            nav { display: none; }
            .hero { grid-template-columns: 1fr; text-align: center; padding: 60px 5% 40px 5%; gap: 50px; }
            .hero-text { padding-right: 0; }
            .hero-text h1 { font-size: 44px; }
            .hero-text h2 { font-size: 22px; }
            .about-section, .features-section, .contact-section { padding: 70px 5%; }
            .section-title { font-size: 30px; }
            .feature-card { flex: 1 1 100%; max-width: 100%; }
        }
    </style>
</head>
<body>

    <!-- Navigasi Atas (Glassmorphism Navbar) -->
    <header>
        <div class="logo-container">
            <img src="assets/Logo.jpeg" alt="Logo HIMSI" class="img-logo">
            <span class="logo-text">KAS HIMSI</span>
        </div>
        <nav>
            <a href="#">Home</a>
            <a href="#tentang">Tentang Kami</a>
            <a href="#fitur">Fitur</a>
            <a href="#kontak">Kontak</a>
            <a href="auth/login.php" class="btn-get-started">LOGIN</a>
        </nav>
    </header>

    <!-- Utama / Hero Section -->
    <main class="hero">
        <div class="hero-text">
            <h1>Sistem Cerdas<br>Kas Keuangan</h1>
            <h2>SOLUSI TEPAT REKAPITULASI DANA</h2>
            <p>Solusi digital terintegrasi untuk mempermudah pencatatan, pemantauan, dan audit dana iuran Himpunan Mahasiswa Sistem Informasi secara terpusat, akurat, serta akuntabel.</p>
            <a href="auth/login.php" class="btn-learn-more">CEK KAS </a>
        </div>
        <div class="hero-image">
            <img src="assets/fotohimsi.jpeg" alt="Ilustrasi KAS HIMSI">
        </div>
    </main>

    <!-- Section Tentang Kami -->
    <section id="tentang" class="about-section">
        <div class="about-container">
            <div class="about-text">
                <div class="section-tag">Tentang Kami</div>
                <h3 class="section-title">Transparansi Dana Himpunan untuk Semua</h3>
                <p>KAS HIMSI adalah platform digital resmi yang dikelola oleh Bendahara Himpunan Mahasiswa Sistem Informasi (HIMSI) Fakultas Sainti, Universitas Sari Mutiara Indonesia. Platform ini bertujuan menciptakan keterbukaan dan efisiensi dalam pengelolaan, pelaporan, serta penyetoran iuran kas bulanan oleh seluruh pengurus.</p>
            </div>
        </div>
    </section>

    <!-- Section Fitur -->
    <section id="fitur" class="features-section">
        <div class="features-header">
            <div class="section-tag">Arsitektur Sistem</div>
            <h3 class="section-title">Fitur Panel Utama KAS HIMSI</h3>
            <p>Akses kontrol menu yang dirancang secara sistematis untuk memudahkan manajemen keuangan internal organisasi.</p>
        </div>

        <!-- Pembungkus Grid dengan Properti Flex Center -->
        <div class="features-grid-wrapper">
            <div class="features-grid">
                <!-- 1. Dashboard -->
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h4>Dashboard Analisis</h4>
                    <p>Menampilkan arus kas masuk, pengeluaran, serta akumulasi total saldo aktif secara real-time.</p>
                </div>
                <!-- 2. Data Transaksi -->
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h4>Data Transaksi</h4>
                    <p>Fasilitas pencatatan log mutasi kas masuk dan keluar secara mendetail untuk mempermudah audit pembukuan bendahara.</p>
                </div>
                <!-- 3. Laporan Keuangan -->
                <div class="feature-card">
                    <div class="feature-icon">📂</div>
                    <h4>Laporan Keuangan</h4>
                    <p>Modul kompilasi data transaksi keuangan berkala yang siap diunduh secara berkala demi menjamin keterbukaan publik.</p>
                </div>
                <!-- 4. Iuran Anggota (Otomatis Bergeser ke Tengah Baris Ke-2) -->
                <div class="feature-card">
                    <div class="feature-icon">💳</div>
                    <h4>Iuran Anggota</h4>
                    <p>Sistem rekam kontrol khusus untuk memantau status kewajiban setoran bulanan setiap pengurus aktif HIMSI.</p>
                </div>
                <!-- 5. Pengaturan (Otomatis Bergeser ke Tengah Baris Ke-2) -->
                <div class="feature-card">
                    <div class="feature-icon">⚙️</div>
                    <h4>Pengaturan Sistem</h4>
                    <p>Konfigurasi parameter aplikasi, pembaruan data profil pengelola kas, serta pengaturan hak keamanan akun login bendahara.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Kontak -->
    <section id="kontak" class="contact-section">
        <div class="contact-header">
            <div class="section-tag">Hubungi Kami</div>
            <h3 class="section-title">Ada Pertanyaan Mengenai Kas?</h3>
            <p>Silakan hubungi tim keuangan atau kunjungi sekretariat kami jika Anda mengalami kendala pembayaran.</p>
        </div>
        <div class="contact-grid">
            <div class="contact-card">
                <h5>📍 Sekretariat</h5>
                <p>Gedung Ruang Kemahasiswaan Fakultas Sainti, USM Indonesia</p>
            </div>
            <div class="contact-card">
                <h5>✉️ Email Resmi</h5>
                <p>keuangan@himsi.org</p>
            </div>
            <div class="contact-card">
                <h5>📞 WhatsApp</h5>
                <p>+62 812-3456-7890</p>
            </div>
            <a href="https://instagram.com" target="_blank" class="contact-card ig-link">
                <h5>📸 Instagram</h5>
                <p>@himsiusmi_</p>
            </a>
        </div>
    </section>

</body>
</html>