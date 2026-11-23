<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sabana Fried Chicken - Pilihan Keluarga Indonesia</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            /* Warna Pastel Sabana */
            --sabana-red: #D35A5A; 
            --sabana-red-dark: #B34545;
            --sabana-cream: #FDF8F5;
            --sabana-dark: #333333;
            --sabana-yellow: #F7D060;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--sabana-cream);
            color: var(--sabana-dark);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: var(--sabana-cream);
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--sabana-red) !important;
            letter-spacing: -0.5px;
        }
        .nav-link {
            color: var(--sabana-dark) !important;
            font-weight: 600;
            font-size: 0.85rem;
            margin: 0 12px;
            text-transform: uppercase;
        }
        .nav-link:hover {
            color: var(--sabana-red) !important;
        }
        .btn-login {
            background-color: var(--sabana-red);
            color: white;
            border-radius: 20px;
            padding: 8px 25px;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            border: none;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: var(--sabana-red-dark);
            color: white;
        }

        /* Hero Section */
        .hero-wrapper {
            padding: 0 15px;
        }
        .hero {
            background-color: var(--sabana-red);
            border-radius: 30px;
            color: white;
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
        }
        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .hero-subtitle {
            font-size: 1.1rem;
            margin-bottom: 25px;
            opacity: 0.9;
        }
        .hero-img-main {
            border-radius: 50%;
            border: 10px solid white;
            width: 350px;
            height: 350px;
            object-fit: cover;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
            z-index: 2;
        }
        .hero-img-side {
            border-radius: 50%;
            border: 5px solid white;
            width: 120px;
            height: 120px;
            object-fit: cover;
            position: absolute;
            right: 50px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            z-index: 2;
        }
        .hero-img-side.top { top: 40px; }
        .hero-img-side.bottom { bottom: 40px; }

        /* Decorative background text */
        .bg-text {
            position: absolute;
            font-size: 10rem;
            font-weight: 800;
            color: rgba(255,255,255,0.05);
            bottom: -20px;
            right: 20px;
            z-index: 1;
            pointer-events: none;
            white-space: nowrap;
        }

        /* Menu Section */
        .menu-section {
            background-color: white;
            border-radius: 40px 40px 0 0;
            margin-top: -30px;
            position: relative;
            z-index: 3;
            padding: 50px 0;
            box-shadow: 0 -10px 30px rgba(0,0,0,0.05);
        }
        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--sabana-red-dark);
            margin-bottom: 5px;
        }
        
        /* Slider Kategori (Tengah) */
        .category-slider {
            display: flex;
            justify-content: center; /* Membuat card ke tengah */
            flex-wrap: wrap; /* Agar turun ke bawah jika layar kecil */
            gap: 15px;
            padding-bottom: 15px;
        }
        .category-card {
            min-width: 120px;
            background: white;
            border: 1px solid #eee;
            border-radius: 15px;
            padding: 20px 10px;
            text-align: center;
            text-decoration: none;
            color: var(--sabana-dark);
            transition: 0.3s;
        }
        .category-card:hover {
            border-color: var(--sabana-red);
            box-shadow: 0 5px 15px rgba(211, 90, 90, 0.1);
            transform: translateY(-3px);
        }
        .category-icon {
            width: 50px;
            height: 50px;
            background-color: #FFF0F0;
            color: var(--sabana-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 10px;
        }
        .category-text {
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        /* Slider Menu (Bentuk Card) */
        .menu-slider {
            display: flex;
            overflow-x: auto;
            gap: 20px;
            padding-bottom: 20px;
            scrollbar-width: none;
        }
        .menu-slider::-webkit-scrollbar {
            display: none;
        }
        .menu-card {
            min-width: 250px;
            background: white;
            border: 1px solid #f0f0f0;
            border-radius: 20px;
            padding: 20px;
            position: relative;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            padding-bottom: 70px; /* Ruang ekstra di bawah agar tombol + tidak nabrak teks */
        }
        .menu-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 15px;
        }
        .menu-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .menu-price {
            font-weight: 700;
            color: var(--sabana-red);
            font-size: 0.95rem;
        }
        .menu-rating {
            font-size: 0.75rem;
            color: #888;
        }
        
        /* Tombol Plus yang sudah diperbaiki posisinya */
        .btn-add {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: var(--sabana-red);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(211, 90, 90, 0.3);
        }
        .btn-add:hover {
            background-color: var(--sabana-red-dark);
            transform: scale(1.1);
        }

        /* Promise Section */
        .promise-section {
            padding: 50px 0;
        }
        .promise-card {
            background-color: #FFF0F0;
            border-radius: 20px;
            padding: 30px;
            height: 100%;
        }
        .promise-icon {
            font-size: 2rem;
            color: var(--sabana-red);
            margin-bottom: 15px;
        }

        /* Footer */
        footer {
            background-color: var(--sabana-red-dark);
            color: white;
            padding: 40px 0 20px;
            font-size: 0.85rem;
        }
        .footer-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        .footer-link {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
        }
        .footer-link:hover {
            color: white;
        }
    </style>
</head>
<body>

    <!-- Navbar Baru -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="/">Sabana<span style="color: var(--sabana-dark);">.</span></a>
            
            <!-- Tombol Toggle Mobile -->
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <!-- Menu Navigasi -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link active" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/menu">Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">News</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Kemitraan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Hubungi Kami</a></li>
                </ul>
                
                <!-- Tombol Login -->
                <div class="d-flex">
                    <a href="/dashboard" class="btn btn-login">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-wrapper">
        <div class="container-fluid">
            <div class="hero">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <h1 class="hero-title">AYAM GORENG<br>SPESIAL<br>KELUARGA</h1>
                        <p class="hero-subtitle">Nikmati kelezatan ayam goreng dengan bumbu rahasia yang meresap hingga ke tulang. Halal dan 100% Higienis.</p>
                        <div class="d-inline-block bg-white text-danger rounded-pill px-4 py-2 fw-bold shadow-sm">
                            Spesial Offer <span class="ms-2 badge bg-danger">Diskon 20%</span>
                        </div>
                    </div>
                    <div class="col-lg-6 position-relative d-flex justify-content-center">
                        <!-- Gambar Ayam Utama -->
                        <img src="https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=600&auto=format&fit=crop" alt="Ayam Goreng" class="hero-img-main">
                        
                        <!-- Gambar Kecil Kanan -->
                        <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=300&auto=format&fit=crop" alt="Ayam Crispy" class="hero-img-side top d-none d-lg-block">
                        <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?q=80&w=300&auto=format&fit=crop" alt="Paket Combo" class="hero-img-side bottom d-none d-lg-block">
                    </div>
                </div>
                <div class="bg-text">SABANA</div>
            </div>
        </div>
    </div>

    <!-- Menu Section (Slider) -->
    <section class="menu-section">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="section-title">Menu Spesial</h2>
                <p class="text-muted mb-0">Mau makan apa hari ini?</p>
            </div>

            <!-- Slider Kategori (Di Tengah) -->
            <div class="category-slider mb-5">
                <a href="#" class="category-card">
                    <div class="category-icon"><i class="bi bi-star-fill"></i></div>
                    <div class="category-text">Best Seller</div>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon"><i class="bi bi-egg-fried"></i></div>
                    <div class="category-text">Ayam Crispy</div>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon"><i class="bi bi-fire"></i></div>
                    <div class="category-text">Ayam Bakar</div>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="category-text">Paket Combo</div>
                </a>
                <a href="#" class="category-card">
                    <div class="category-icon"><i class="bi bi-cup-straw"></i></div>
                    <div class="category-text">Minuman</div>
                </a>
            </div>

            <!-- Slider Menu -->
            <div class="menu-slider">
                <!-- Menu 1 -->
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=400&auto=format&fit=crop" alt="Ayam Crispy" class="menu-img">
                    <h5 class="menu-title">Ayam Crispy Original</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="menu-price">Rp 25.000</div>
                        <div class="menu-rating"><i class="bi bi-star-fill text-warning"></i> 4.9</div>
                    </div>
                    <div class="menu-rating mt-1">Terjual 500+</div>
                    <!-- Tombol + -->
                    <button class="btn-add"><i class="bi bi-plus"></i></button>
                </div>
                <!-- Menu 2 -->
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1569691899455-88464f6d3ab1?q=80&w=400&auto=format&fit=crop" alt="Ayam Bakar" class="menu-img">
                    <h5 class="menu-title">Ayam Bakar Madu</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="menu-price">Rp 28.000</div>
                        <div class="menu-rating"><i class="bi bi-star-fill text-warning"></i> 4.8</div>
                    </div>
                    <div class="menu-rating mt-1">Terjual 320+</div>
                    <!-- Tombol + -->
                    <button class="btn-add"><i class="bi bi-plus"></i></button>
                </div>
                <!-- Menu 3 -->
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?q=80&w=400&auto=format&fit=crop" alt="Paket Combo" class="menu-img">
                    <h5 class="menu-title">Paket Combo Berdua</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="menu-price">Rp 55.000</div>
                        <div class="menu-rating"><i class="bi bi-star-fill text-warning"></i> 5.0</div>
                    </div>
                    <div class="menu-rating mt-1">Terjual 150+</div>
                    <!-- Tombol + -->
                    <button class="btn-add"><i class="bi bi-plus"></i></button>
                </div>
                <!-- Menu 4 -->
                <div class="menu-card">
                    <img src="https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=400&auto=format&fit=crop" alt="Ayam Spicy" class="menu-img">
                    <h5 class="menu-title">Ayam Spicy Gurih</h5>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="menu-price">Rp 27.000</div>
                        <div class="menu-rating"><i class="bi bi-star-fill text-warning"></i> 4.7</div>
                    </div>
                    <div class="menu-rating mt-1">Terjual 210+</div>
                    <!-- Tombol + -->
                    <button class="btn-add"><i class="bi bi-plus"></i></button>
                </div>
            </div>

            <!-- Tombol Lihat Semua Menu di Bawah -->
            <div class="text-center mt-4">
                <a href="/menu" class="btn btn-outline-danger rounded-pill px-5 py-2 fw-semibold" style="border-width: 2px;">Lihat Semua Menu</a>
            </div>
        </div>
    </section>

    <!-- Promise Section -->
    <section class="promise-section">
        <div class="container">
            <h2 class="section-title">Janji Kami</h2>
            <p class="text-muted mb-4">Kualitas terbaik tanpa kompromi untuk keluarga Anda.</p>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="promise-card text-center">
                        <i class="bi bi-patch-check promise-icon"></i>
                        <h5 class="fw-bold">100% Halal</h5>
                        <p class="small text-muted mb-0">Bersertifikat MUI dan disembelih sesuai syariat.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="promise-card text-center">
                        <i class="bi bi-droplet-half promise-icon"></i>
                        <h5 class="fw-bold">Bumbu Alami</h5>
                        <p class="small text-muted mb-0">Tanpa pengawet dan pewarna buatan.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="promise-card text-center">
                        <i class="bi bi-truck promise-icon"></i>
                        <h5 class="fw-bold">Pesan Antar</h5>
                        <p class="small text-muted mb-0">Pesan langsung dan antar ke rumah Anda.</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="promise-card text-center">
                        <i class="bi bi-egg-fried promise-icon"></i>
                        <h5 class="fw-bold">Selalu Renyah</h5>
                        <p class="small text-muted mb-0">Digoreng *fresh* saat Anda memesan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <!-- Kolom 1: Info Brand -->
                <div class="col-lg-4 mb-4">
                    <h3 class="fw-bold mb-3">Sabana.</h3>
                    <p class="pe-lg-5" style="color: rgba(255,255,255,0.7);">
                        Dipercaya sejak 2006, Sabana Fried Chicken memiliki mitra yang tersebar di pulau Sumatra dan Jawa.
                    </p>

                     <h5 class="footer-title">Bantuan</h5>
                    <a href="#" class="footer-link">Hubungi Kami</a>
                    <a href="#" class="footer-link">FAQ</a>
                    
                     
                </div>

                <!-- Kolom 2: Tentang Kami -->
                <div class="col-lg-4 mb-4 mb-lg-0 ps-lg-5">
                    <h5 class="footer-title">Tentang Kami</h5>
                    <a href="#" class="footer-link">Sejarah Kami</a>
                    <a href="#" class="footer-link">Kemitraan</a>
                    <a href="#" class="footer-link">Karier</a>

                    
                     <h5 class="footer-title">Lokasi Cabang</h5>
                    <p class="small mb-3" style="color: rgba(255,255,255,0.7); line-height: 1.6;">
                        <i class="bi bi-geo-alt-fill me-1"></i> Jl. Payakumbuh No.11 2, RT.1/RW.9, Ps. Manggis, Kecamatan Setiabudi, Kota Jakarta Selatan, DKI Jakarta 12970
                    </p>

                </div>

                
                <!-- Kolom 4: Lokasi Cabang & Gambar -->
                <div class="col-lg-4 mb-4">
                    <!-- Tombol Maps -->
                    <a href="https://maps.app.goo.gl/zTGP8EKFQEMkYWwBA" target="_blank" rel="noopener noreferrer" class="btn btn-light text-danger w-100 rounded-pill fw-bold mb-3 shadow-sm">
                        <i class="bi bi-map me-1"></i> Buka di Google Maps
                    </a>

                    <!-- Gambar Peta -->
                    <div class="position-relative overflow-hidden rounded shadow-sm" style="border: 2px solid rgba(255,255,255,0.2);">
                        <img src="{{ asset('img/peta-sabana.png') }}" alt="Peta Lokasi Sabana Fried Chicken" class="img-fluid w-100" style="object-fit: cover; height: 170px;">
                    </div>
                </div>
            </div>

            <!-- Garis Pemisah -->
            <hr class="border-light opacity-25 mt-4">
            
            <!-- Copyright -->
            <div class="text-center" style="color: rgba(255,255,255,0.5);">
                <small>&copy; 2026 Sabana Fried Chicken. Dikembangkan oleh Kelompok 5 Sistem Informasi Telkom University.</small>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>