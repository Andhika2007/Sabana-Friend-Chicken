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
        /* === PENAMBAHAN HOME: visual dan interaksi === */
        html { scroll-behavior: smooth; scroll-padding-top: 94px; }
        .navbar { position: sticky; top: 0; z-index: 1030; transition: box-shadow .3s, background .3s; }
        .navbar.home-scrolled { background: rgba(253,248,245,.97); box-shadow: 0 8px 30px #55333313; }
        .home-progress { position: fixed; top: 0; left: 0; height: 3px; width: 100%; transform: scaleX(0); transform-origin: left; background: var(--sabana-yellow); z-index: 1040; pointer-events: none; }
        .home-intro { position: fixed; inset: 0; z-index: 2000; display: grid; place-items: center; background: var(--sabana-red-dark); color: white; pointer-events: none; animation: homeIntroExit .4s .72s both; }
        .home-intro-inner { text-align: center; animation: homeIntroLogo .55s both; }
        .home-intro-logo { font-size: clamp(3rem, 10vw, 5rem); font-weight: 800; letter-spacing: -3px; line-height: 1.1; }
        .home-intro-logo span { color: var(--sabana-yellow); }
        .home-intro small { display: block; letter-spacing: .32em; font-size: .72rem; margin-top: .65rem; }
        .home-intro-track { width: 105px; height: 4px; background: #ffffff40; margin: 24px auto 0; border-radius: 99px; overflow: hidden; }
        .home-intro-track::after { content: ''; display: block; height: 100%; background: var(--sabana-yellow); transform-origin: left; animation: homeIntroBar .7s ease both; }
        @keyframes homeIntroExit { to { opacity: 0; visibility: hidden; } }
        @keyframes homeIntroLogo { from { opacity: 0; transform: translateY(18px) scale(.9); } to { opacity: 1; transform: none; } }
        @keyframes homeIntroBar { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        @keyframes homeEntrance { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
        @keyframes homeFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
        .home-playing .hero-title { animation: homeEntrance .65s .75s both; }
        .home-playing .hero-subtitle { animation: homeEntrance .65s .9s both; }
        .home-playing .hero .d-inline-block { animation: homeEntrance .65s 1.05s both; }
        .home-playing .hero-img-main { animation: homeEntrance .8s .8s both; }
        .home-playing .hero-img-side { animation: homeEntrance .7s 1s both, homeFloat 4.8s 1.8s ease-in-out infinite; }
        .home-playing .hero-img-side.bottom { animation-delay: 1.13s, 2.1s; }
        .hero-img-main { max-width: 100%; height: auto; aspect-ratio: 1; }
        .home-motion .home-reveal { opacity: 0; transform: translateY(24px); transition: opacity .65s ease, transform .65s ease; transition-delay: var(--home-delay, 0ms); }
        .home-motion .home-reveal.home-visible { opacity: 1; transform: none; }
        .home-motion .home-reveal:focus-within { opacity: 1; transform: none; }
        .menu-slider { scroll-snap-type: x proximity; }
        .menu-card { flex: 0 0 250px; scroll-snap-align: start; transition: box-shadow .3s, border-color .3s; }
        .menu-card:hover { border-color: #f0cece; box-shadow: 0 8px 22px #b345451b; }
        .menu-img { transition: filter .3s; }
        .menu-card:hover .menu-img { filter: saturate(1.12); }
        .promise-card { transition: transform .3s, box-shadow .3s; }
        .promise-card:hover { transform: translateY(-5px); box-shadow: 0 10px 24px #b3454517; }
        .category-card.home-active { background: #fff0f0; border-color: var(--sabana-red); }
        .home-slider-tools { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .home-round { display: inline-grid; place-items: center; border: 1px solid #ebd5d5; border-radius: 50%; background: white; color: var(--sabana-red-dark); width: 42px; height: 42px; transition: background .2s, color .2s; }
        .home-round:not(:disabled):hover { background: var(--sabana-red-dark); color: white; }
        .home-round:disabled { opacity: .35; }
        .home-extra { padding: 72px 0; }
        .home-white { background: white; }
        .home-kicker { color: var(--sabana-red-dark); font-weight: 700; font-size: .74rem; text-transform: uppercase; letter-spacing: .16em; display: inline-block; margin-bottom: 12px; }
        .home-heading { font-size: clamp(1.85rem, 4vw, 2.6rem); font-weight: 800; line-height: 1.2; color: var(--sabana-red-dark); margin-bottom: 12px; }
        .home-lead { color: #68616a; max-width: 640px; line-height: 1.8; font-size: .95rem; }
        .home-extra-card { background: white; border: 1px solid #f0e2df; padding: 26px; border-radius: 22px; height: 100%; transition: box-shadow .3s, border-color .3s; }
        .home-extra-card:hover { box-shadow: 0 12px 32px #b3454512; border-color: #e8bcbc; }
        .home-extra-icon { width: 58px; height: 58px; background: #fff0f0; color: var(--sabana-red-dark); display: grid; place-items: center; border-radius: 18px; font-size: 1.65rem; margin-bottom: 18px; }
        .home-extra-card h3 { font-weight: 700; font-size: 1.05rem; }
        .home-extra-card p { font-size: .86rem; color: #70676a; line-height: 1.7; }
        .home-link { color: var(--sabana-red-dark); text-decoration: none; font-size: .85rem; font-weight: 700; }
        .home-link:hover { text-decoration: underline; }
        .home-photo { min-height: 310px; height: 100%; border-radius: 26px; background: #f6e0db; overflow: hidden; position: relative; }
        .home-photo img { width: 100%; height: 100%; min-height: 310px; object-fit: cover; display: block; }
        .home-year { position: absolute; left: 20px; bottom: 20px; background: white; border-radius: 18px; padding: 14px 22px; color: var(--sabana-red-dark); box-shadow: 0 6px 20px #0002; }
        .home-year strong { display: block; font-size: 2rem; line-height: 1.1; }
        .home-partner { border-radius: 30px; background: linear-gradient(120deg, #a63c3c, #d35a5a); color: white; padding: clamp(28px, 5vw, 56px); overflow: hidden; position: relative; }
        .home-partner .home-heading, .home-partner .home-kicker { color: white; }
        .home-partner .home-lead { color: #fff2ef; }
        .home-partner-feature { padding: 16px; height: 100%; background: #ffffff15; border: 1px solid #ffffff30; border-radius: 16px; }
        .home-partner-feature i { color: var(--sabana-yellow); font-size: 1.45rem; }
        .home-partner-feature strong { display: block; margin-top: 8px; font-size: .9rem; }
        .home-partner-feature p { font-size: .8rem; margin: 7px 0 0; color: #fff2ef; }
        .home-cta { display: inline-flex; align-items: center; gap: 10px; border-radius: 99px; padding: 12px 24px; background: var(--sabana-yellow); color: #442929; font-weight: 700; text-decoration: none; border: 0; transition: transform .2s, box-shadow .2s; }
        .home-cta:hover { color: #442929; transform: translateY(-2px); box-shadow: 0 7px 18px #0002; }
        .home-faq .accordion-item { border: 1px solid #efdfdc; border-radius: 16px; overflow: hidden; margin-bottom: 12px; }
        .home-faq .accordion-button { font-weight: 600; color: #433535; padding: 20px; gap: 10px; }
        .home-faq .accordion-button:not(.collapsed) { color: var(--sabana-red-dark); background: #fff0f0; box-shadow: none; }
        .home-faq .accordion-button:focus { box-shadow: inset 0 0 0 2px #d35a5a; }
        .home-faq .accordion-body { color: #6a6060; font-size: .9rem; line-height: 1.8; }
        .home-contact { background: #fff0f0; border-radius: 24px; padding: 28px; height: 100%; }
        .home-contact a { overflow-wrap: anywhere; }
        .home-backtop { position: fixed; right: 22px; bottom: 22px; z-index: 1020; color: white; background: var(--sabana-red-dark); border: 0; border-radius: 50%; width: 48px; height: 48px; box-shadow: 0 8px 22px #7c303044; opacity: 0; visibility: hidden; transform: translateY(12px); transition: .25s; }
        .home-backtop.home-show { opacity: 1; visibility: visible; transform: none; }
        .home-backtop:hover { background: #903939; }
        #homeProductModal img { width: 100%; max-height: 240px; object-fit: cover; border-radius: 16px; }
        #homeProductModal .modal-content { border: 0; border-radius: 24px; }
        @media(max-width: 767px) { .home-extra { padding: 46px 0; } .hero { padding: 36px 24px 50px; } .hero-title { font-size: clamp(2rem, 9vw, 3rem); } .hero-img-main { width: min(270px, 100%); border-width: 7px; } .home-slider-tools { font-size: .8rem; } .home-photo, .home-photo img { min-height: 240px; } .home-backtop { right: 15px; bottom: 15px; } }
        @media(prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } .home-intro { display: none !important; } .home-playing .hero-title, .home-playing .hero-subtitle, .home-playing .hero .d-inline-block, .home-playing .hero-img-main, .home-playing .hero-img-side { animation: none; } .home-motion .home-reveal { opacity: 1; transform: none; transition: none; } .home-round, .home-backtop, .home-cta, .menu-card, .promise-card { transition: none; } }
        .menu-card[hidden] { display: none !important; }
    </style>
</head>
<body>
    <div class="home-progress" id="homeProgress" aria-hidden="true"></div>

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

    <!-- === BAGIAN BARU: MENU TAMBAHAN === -->
    <section id="additional-menu" class="home-extra home-white">
        <div class="container">
            <div class="text-center mb-4 home-reveal">
                <span class="home-kicker">Additional menu</span>
                <h2 class="home-heading">Lengkapi Momen Makanmu</h2>
                <p class="home-lead mx-auto">Jelajahi pilihan pendamping untuk menemani menu ayam favorit Anda. Cek ketersediaan dan harga di daftar menu.</p>
            </div>
            <div class="row g-3 g-lg-4">
                <div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-fire" aria-hidden="true"></i></div><h3>Kulit Crispy</h3><p>Kenali pilihan camilan renyah untuk melengkapi sajian utama.</p><a href="/menu" class="home-link">Jelajahi menu <i class="bi bi-arrow-up-right"></i></a></article></div>
                <div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></div><h3>Menu Pendamping</h3><p>Cari pilihan pelengkap sesuai daftar produk yang tersedia di outlet.</p><a href="/menu" class="home-link">Jelajahi menu <i class="bi bi-arrow-up-right"></i></a></article></div>
                <div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-cup-straw" aria-hidden="true"></i></div><h3>Minuman</h3><p>Temukan minuman untuk menemani waktu makan bersama.</p><a href="/menu" class="home-link">Jelajahi menu <i class="bi bi-arrow-up-right"></i></a></article></div>
            </div>
        </div>
    </section>

    <!-- === BAGIAN BARU: TENTANG KAMI === -->
    <section id="about" class="home-extra">
        <div class="container"><div class="row g-4 g-lg-5 align-items-center">
            <div class="col-lg-6 home-reveal"><div class="home-photo">
                <img src="https://images.unsplash.com/photo-1562967914-608f82629710?q=80&w=800&auto=format&fit=crop" alt="Ilustrasi sajian ayam goreng" loading="lazy">
                <div class="home-year"><strong>2006</strong><small>Awal perjalanan Sabana</small></div>
            </div></div>
            <div class="col-lg-6 home-reveal"><span class="home-kicker">Tentang kami</span><h2 class="home-heading">Dari Indonesia,<br>Untuk Keluarga Indonesia.</h2><p class="home-lead">Sejak 2006, Sabana mengembangkan usaha ayam goreng melalui jaringan mitra di Jawa dan Sumatra. Sabana mengutamakan produk halal dan berkualitas untuk menemani keseharian keluarga.</p><p class="home-lead">Kenali pilihan menu kami dan nikmati momen makan bersama orang-orang terdekat.</p><a class="home-cta" href="/menu">Lihat pilihan menu <i class="bi bi-arrow-right"></i></a></div>
        </div></div>
    </section>

    <!-- === BAGIAN BARU: KEMITRAAN === -->
    <section id="kemitraan" class="home-extra home-white">
        <div class="container"><div class="home-partner home-reveal"><div class="row align-items-center g-4">
            <div class="col-lg-5"><span class="home-kicker">Peluang usaha</span><h2 class="home-heading">Tumbuh Bersama Sabana</h2><p class="home-lead">Kenali program kemitraan Sabana dan dukungan yang tersedia bagi calon pelaku usaha.</p><a href="https://sabana.co.id/" target="_blank" rel="noopener noreferrer" class="home-cta">Info kemitraan resmi <i class="bi bi-arrow-up-right"></i></a></div>
            <div class="col-lg-7"><div class="row g-3">
                <div class="col-sm-6"><div class="home-partner-feature"><i class="bi bi-wallet2"></i><strong>Tanpa royalti</strong><p>Sistem kemitraan tanpa biaya royalti menurut informasi Sabana.</p></div></div>
                <div class="col-sm-6"><div class="home-partner-feature"><i class="bi bi-mortarboard"></i><strong>Pelatihan mitra</strong><p>Persiapan operasional dan pelayanan pelanggan.</p></div></div>
                <div class="col-sm-6"><div class="home-partner-feature"><i class="bi bi-geo-alt"></i><strong>Dukungan lokasi</strong><p>Bantuan rekomendasi lokasi untuk calon outlet.</p></div></div>
                <div class="col-sm-6"><div class="home-partner-feature"><i class="bi bi-megaphone"></i><strong>Dukungan promosi</strong><p>Pendampingan pemasaran dan manajemen usaha.</p></div></div>
            </div></div>
        </div></div></div>
    </section>

    <!-- === BAGIAN BARU: MITRA SABANA (tanpa testimoni fiktif) === -->
    <section id="mitra" class="home-extra">
        <div class="container"><div class="text-center mb-4 home-reveal"><span class="home-kicker">Komunitas mitra</span><h2 class="home-heading">Bersama Pelaku Usaha Lokal</h2><p class="home-lead mx-auto">Jaringan kemitraan menjadi bagian dari perjalanan Sabana dalam mendukung usaha kuliner di Indonesia.</p></div>
            <div class="row g-3"><div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-shop"></i></div><h3>Jaringan outlet</h3><p>Kenali perkembangan jaringan Sabana di berbagai daerah.</p></article></div><div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-people"></i></div><h3>Belajar bersama</h3><p>Pelatihan dan dukungan usaha bagi mitra Sabana.</p></article></div><div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-chat-square-quote"></i></div><h3>Cerita mitra</h3><p>Untuk informasi dan cerita mitra yang dipublikasikan Sabana, kunjungi halaman resminya.</p><a class="home-link" href="https://sabana.co.id/" target="_blank" rel="noopener noreferrer">Lihat situs resmi <i class="bi bi-arrow-up-right"></i></a></article></div></div>
        </div>
    </section>

    <!-- === BAGIAN BARU: FAQ === -->
    <section id="faq" class="home-extra home-white">
        <div class="container"><div class="row g-4"><div class="col-lg-4 home-reveal"><span class="home-kicker">Pusat bantuan</span><h2 class="home-heading">Ada Pertanyaan?</h2><p class="home-lead">Informasi singkat mengenai menu dan kemitraan. Ketentuan terbaru dapat dikonfirmasi melalui kontak resmi.</p><a href="#hubungi" class="home-link">Hubungi kami <i class="bi bi-arrow-right"></i></a></div><div class="col-lg-8 home-reveal"><div class="accordion home-faq" id="homeFaqAccordion">
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq1" aria-expanded="false" aria-controls="homeFaq1">Di mana saya bisa melihat semua menu?</button></h3><div id="homeFaq1" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion"><div class="accordion-body">Buka halaman Menu untuk melihat daftar produk dan harga yang tersedia pada website ini.</div></div></div>
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq2" aria-expanded="false" aria-controls="homeFaq2">Bagaimana cara mengetahui ketersediaan produk?</button></h3><div id="homeFaq2" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion"><div class="accordion-body">Periksa daftar menu atau konfirmasi langsung ke outlet yang bersangkutan.</div></div></div>
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq3" aria-expanded="false" aria-controls="homeFaq3">Bagaimana cara mendapatkan informasi kemitraan?</button></h3><div id="homeFaq3" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion"><div class="accordion-body">Kunjungi situs resmi Sabana dan gunakan jalur pendaftaran atau kontak kemitraan yang tercantum di sana.</div></div></div>
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq4" aria-expanded="false" aria-controls="homeFaq4">Apakah calon mitra mendapatkan pelatihan?</button></h3><div id="homeFaq4" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion"><div class="accordion-body">Menurut situs resmi Sabana, calon mitra mendapatkan pelatihan operasional, termasuk persiapan memasak dan melayani pelanggan.</div></div></div>
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq5" aria-expanded="false" aria-controls="homeFaq5">Apakah ada bantuan untuk memilih lokasi?</button></h3><div id="homeFaq5" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion"><div class="accordion-body">Sabana menyediakan bantuan rekomendasi lokasi. Hubungi tim kemitraan untuk mengetahui ketentuan terbaru.</div></div></div>
            <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#homeFaq6" aria-expanded="false" aria-controls="homeFaq6">Di mana memperoleh informasi promo terbaru?</button></h3><div id="homeFaq6" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion"><div class="accordion-body">Lihat kanal informasi resmi Sabana atau tanyakan langsung ke outlet. Promo dapat berbeda sesuai periode dan lokasi.</div></div></div>
        </div></div></div></div>
    </section>

    <!-- === BAGIAN BARU: NEWS & UPDATE === -->
    <section id="news" class="home-extra">
        <div class="container"><div class="text-center mb-4 home-reveal"><span class="home-kicker">News &amp; update</span><h2 class="home-heading">Ikuti Kabar Sabana</h2><p class="home-lead mx-auto">Temukan kabar, informasi produk, dan perkembangan kemitraan melalui kanal resmi Sabana.</p></div><div class="row g-3">
            <div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-newspaper"></i></div><h3>Kabar dan informasi</h3><p>Temukan informasi yang diterbitkan Sabana.</p><a class="home-link" href="https://sabana.co.id/" target="_blank" rel="noopener noreferrer">Website resmi <i class="bi bi-arrow-up-right"></i></a></article></div>
            <div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-tag"></i></div><h3>Menu dan promo</h3><p>Jelajahi pilihan produk, serta konfirmasi promo yang berlaku pada outlet.</p><a class="home-link" href="/menu">Lihat menu <i class="bi bi-arrow-right"></i></a></article></div>
            <div class="col-md-4 home-reveal"><article class="home-extra-card"><div class="home-extra-icon"><i class="bi bi-briefcase"></i></div><h3>Info kemitraan</h3><p>Pelajari peluang usaha dan dukungan bagi calon mitra.</p><a class="home-link" href="#kemitraan">Pelajari kemitraan <i class="bi bi-arrow-right"></i></a></article></div>
        </div></div>
    </section>

    <!-- === BAGIAN BARU: KONTAK RESMI === -->
    <section id="hubungi" class="home-extra home-white">
        <div class="container"><div class="row g-4 align-items-center"><div class="col-lg-5 home-reveal"><span class="home-kicker">Hubungi kami</span><h2 class="home-heading">Kami Siap Mendengarkan</h2><p class="home-lead">Untuk informasi merek dan kemitraan, gunakan kontak Sabana pusat. Informasi lokasi cabang tersedia di bagian bawah halaman.</p><a href="https://sabana.co.id/" class="home-cta" target="_blank" rel="noopener noreferrer">Website Sabana <i class="bi bi-arrow-up-right"></i></a></div><div class="col-lg-7 home-reveal"><div class="home-contact"><div class="d-flex gap-3 mb-3 align-items-center"><div class="home-extra-icon mb-0 flex-shrink-0"><i class="bi bi-envelope"></i></div><div><small class="text-muted">Email resmi</small><br><a class="home-link" href="mailto:info@sabana.co.id">info@sabana.co.id</a></div></div><div class="d-flex gap-3 mb-3 align-items-center"><div class="home-extra-icon mb-0 flex-shrink-0"><i class="bi bi-whatsapp"></i></div><div><small class="text-muted">Telepon / WhatsApp pusat</small><br><a class="home-link" href="https://wa.me/6282121210068" target="_blank" rel="noopener noreferrer">0821-2121-0068</a></div></div><div class="d-flex gap-3 align-items-center"><div class="home-extra-icon mb-0 flex-shrink-0"><i class="bi bi-geo-alt"></i></div><div><small class="text-muted">Kantor pusat Sabana Group</small><div class="fw-semibold small">Jl. Jatimakmur No. 36, Pondok Gede, Kota Bekasi</div></div></div></div></div></div></div>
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

    <!-- Komponen interaktif baru -->
    <button id="homeBackTop" type="button" class="home-backtop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up" aria-hidden="true"></i></button>
    <div class="modal fade" id="homeProductModal" tabindex="-1" aria-labelledby="homeProductTitle" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header border-0"><h2 class="modal-title fs-5 fw-bold" id="homeProductTitle">Detail menu</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div><div class="modal-body pt-0"><img id="homeProductImage" alt=""><div id="homeProductPrice" class="fw-bold fs-4 mt-3" style="color:var(--sabana-red-dark)"></div><p id="homeProductRating" class="text-muted small mb-2"></p><p class="small text-muted mb-0">Lihat daftar menu untuk memastikan harga dan ketersediaan produk. Belum ada transaksi yang dibuat.</p></div><div class="modal-footer border-0"><a href="/menu" class="home-cta">Buka halaman menu <i class="bi bi-arrow-right"></i></a></div></div></div></div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (() => {
        'use strict';
        const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const $ = (s, root = document) => root.querySelector(s);
        const $$ = (s, root = document) => [...root.querySelectorAll(s)];
        const body = document.body;
        // Intro singkat, tidak menunggu gambar eksternal selesai dimuat.
        if (!reduced) {
            const intro = document.createElement('div');
            intro.className = 'home-intro';
            intro.setAttribute('aria-hidden', 'true');
            intro.innerHTML = '<div class="home-intro-inner"><div class="home-intro-logo">Sabana<span>.</span></div><small>FRIED CHICKEN</small><div class="home-intro-track"></div></div>';
            body.prepend(intro);
            body.classList.add('home-playing');
            intro.addEventListener('animationend', e => { if (e.target === intro) intro.remove(); });
            window.setTimeout(() => intro.remove(), 1600);
        }
        // Reveal on scroll: konten tetap terlihat jika JS/observer tidak tersedia.
        if (!reduced && 'IntersectionObserver' in window) {
            const existing = $$('.menu-section .text-center, .category-slider, .menu-slider, .promise-section .section-title, .promise-section .container > p, .promise-section .row > div');
            existing.forEach(el => el.classList.add('home-reveal'));
            const elements = $$('.home-reveal');
            const observer = new IntersectionObserver(entries => entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('home-visible');
                observer.unobserve(entry.target);
            }), { threshold: .08 });
            elements.forEach(el => {
                const siblings = [...el.parentElement.children].filter(x => x.classList.contains('home-reveal'));
                el.style.setProperty('--home-delay', `${Math.min(siblings.indexOf(el), 4) * 75}ms`);
                observer.observe(el);
            });
            body.classList.add('home-motion');
        }
        const navbar = $('.navbar');
        const progress = $('#homeProgress');
        const topButton = $('#homeBackTop');
        function onScroll() {
            const y = window.scrollY;
            const max = document.documentElement.scrollHeight - window.innerHeight;
            navbar.classList.toggle('home-scrolled', y > 12);
            topButton.classList.toggle('home-show', y > 400);
            progress.style.transform = `scaleX(${max > 0 ? Math.min(1, y / max) : 0})`;
        }
        window.addEventListener('scroll', onScroll, {passive:true});
        window.addEventListener('resize', onScroll);
        onScroll();
        topButton.addEventListener('click', () => window.scrollTo({top:0, behavior:reduced?'auto':'smooth'}));
        // Aktifkan tautan placeholder lama, tanpa mengubah isi labelnya.
        const destinations = {'News':'#news','Kemitraan':'#kemitraan','Hubungi Kami':'#hubungi','FAQ':'#faq','Sejarah Kami':'#about'};
        $$('.navbar a[href="#"], footer a[href="#"]').forEach(a => {
            const label = a.textContent.trim();
            if (destinations[label]) a.href = destinations[label];
        });
        $$('.navbar a[href^="#"]').forEach(a => a.addEventListener('click', () => {
            const collapse = $('#navbarNav');
            if (window.bootstrap && collapse.classList.contains('show')) bootstrap.Collapse.getOrCreateInstance(collapse, {toggle:false}).hide();
        }));
        const toggler = $('.navbar-toggler');
        if (toggler) { toggler.setAttribute('aria-label','Buka menu navigasi'); toggler.setAttribute('aria-controls','navbarNav'); toggler.setAttribute('aria-expanded','false'); }
        // Slider menu lama: tombol, keyboard, scroll native dan indikator.
        const slider = $('.menu-slider');
        const cards = $$('.menu-card', slider);
        const controls = document.createElement('div');
        controls.className = 'home-slider-tools';
        controls.innerHTML = '<span class="text-muted small" id="homeSliderStatus" aria-live="polite"></span><div class="d-flex gap-2"><button type="button" class="home-round" id="homePrev" aria-label="Menu sebelumnya"><i class="bi bi-chevron-left"></i></button><button type="button" class="home-round" id="homeNext" aria-label="Menu selanjutnya"><i class="bi bi-chevron-right"></i></button></div>';
        slider.before(controls);
        slider.tabIndex = 0;
        slider.setAttribute('aria-label','Daftar menu spesial');
        const prev = $('#homePrev'), next = $('#homeNext'), status = $('#homeSliderStatus');
        function updateSlider() {
            const visible = cards.filter(c => !c.hidden);
            status.textContent = `${visible.length} dari ${cards.length} menu spesial`;
            prev.disabled = slider.scrollLeft <= 2;
            next.disabled = slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 2;
        }
        function move(dir) { slider.scrollBy({left:dir * (cards.find(c=>!c.hidden)?.getBoundingClientRect().width + 20 || 270),behavior:reduced?'auto':'smooth'}); }
        prev.addEventListener('click',()=>move(-1)); next.addEventListener('click',()=>move(1));
        slider.addEventListener('scroll',updateSlider,{passive:true}); window.addEventListener('resize',updateSlider);
        slider.addEventListener('keydown', e => { if(e.target!==slider) return; if(e.key==='ArrowLeft'||e.key==='ArrowRight'){e.preventDefault();move(e.key==='ArrowLeft'?-1:1);} });
        // Filter menggunakan data kartu yang memang sudah ada; minuman menuju bagian tambahan.
        const categoryLinks = $$('.category-card');
        const matches = {'Best Seller':()=>true,'Ayam Crispy':name=>name.includes('crispy')||name.includes('spicy'),'Ayam Bakar':name=>name.includes('bakar'),'Paket Combo':name=>name.includes('combo')};
        categoryLinks.forEach(link => {
            const label = $('.category-text',link).textContent.trim();
            if(label==='Minuman'){link.href='#additional-menu';return;}
            if(!matches[label]) return;
            link.href='#home-menu-list';
            link.addEventListener('click',e=>{
                e.preventDefault();
                const reset = link.classList.contains('home-active');
                categoryLinks.forEach(a=>{a.classList.remove('home-active');a.removeAttribute('aria-current');});
                if(!reset){link.classList.add('home-active');link.setAttribute('aria-current','true');}
                cards.forEach(card=>{card.hidden = !reset && !matches[label]($('.menu-title',card).textContent.toLowerCase());});
                slider.scrollTo({left:0,behavior:'instant'}); updateSlider();
            });
        });
        slider.id='home-menu-list';
        updateSlider();
        // Tombol + lama membuka detail, bukan membuat transaksi dengan data statis.
        const modal = $('#homeProductModal');
        cards.forEach(card=>{
            const btn=$('.btn-add',card), name=$('.menu-title',card).textContent.trim();
            btn.type='button';btn.setAttribute('aria-label',`Lihat detail ${name}`);btn.title='Lihat detail menu';
            btn.addEventListener('click',()=>{
                if(!window.bootstrap){window.location.href='/menu';return;}
                const image=$('.menu-img',card);
                $('#homeProductTitle').textContent=name;
                const modalImage=$('#homeProductImage');modalImage.src=image.src;modalImage.alt=image.alt;
                $('#homeProductPrice').textContent=$('.menu-price',card).textContent.trim();
                $('#homeProductRating').textContent=$$('.menu-rating',card).map(el=>el.textContent.trim()).join(' · ');
                bootstrap.Modal.getOrCreateInstance(modal).show(btn);
            });
        });
    })();
    </script>

</body>
</html>
