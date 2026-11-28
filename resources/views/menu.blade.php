<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Menu - Sabana Fried Chicken</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
          rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
          rel="stylesheet">

    <style>
        :root {
            --sabana-red: #D35A5A;
            --sabana-red-dark: #B34545;
            --sabana-cream: #FDF8F5;
            --sabana-dark: #333333;
            --sabana-yellow: #F7D060;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--sabana-cream);
            color: var(--sabana-dark);
        }

        /* NAVBAR */

        .navbar {
            background-color: var(--sabana-cream);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--sabana-red) !important;
        }

        .nav-link {
            color: var(--sabana-dark) !important;
            font-weight: 600;
            font-size: 0.85rem;
            margin: 0 12px;
            text-transform: uppercase;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--sabana-red) !important;
        }

        .btn-login {
            background-color: var(--sabana-red);
            color: white;
            border-radius: 20px;
            padding: 8px 25px;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: var(--sabana-red-dark);
            color: white;
        }

        /* HERO */

        .menu-hero {
            background-color: var(--sabana-red);
            border-radius: 30px;
            padding: 65px 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            max-width: 550px;
        }

        .hero-icon {
            font-size: 9rem;
            color: rgba(255,255,255,0.2);
        }

        .hero-decoration {
            position: absolute;
            bottom: -35px;
            right: 20px;
            font-size: 9rem;
            font-weight: 800;
            opacity: 0.05;
            pointer-events: none;
        }

        /* MENU SECTION */

        .menu-section {
            background: white;
            border-radius: 35px 35px 0 0;
            margin-top: -25px;
            position: relative;
            padding: 60px 0;
            z-index: 2;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 800;
            color: var(--sabana-red-dark);
        }

        /* SEARCH */

        .search-box {
            position: relative;
            max-width: 550px;
            margin: auto;
        }

        .search-box input {
            border-radius: 50px;
            padding: 15px 50px;
            border: 1px solid #eee;
            background-color: #fff;
        }

        .search-box input:focus {
            border-color: var(--sabana-red);
            box-shadow: 0 0 0 3px rgba(211,90,90,0.1);
        }

        .search-box i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--sabana-red);
        }

        /* CATEGORY FILTER */

        .category-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin: 35px 0;
        }

        .category-btn {
            background: white;
            border: 1px solid #eee;
            border-radius: 50px;
            padding: 11px 23px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--sabana-dark);
            transition: 0.3s;
        }

        .category-btn:hover,
        .category-btn.active {
            background: var(--sabana-red);
            border-color: var(--sabana-red);
            color: white;
        }

        /* CATEGORY TITLE */

        .category-heading {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--sabana-red-dark);
        }

        .category-line {
            width: 55px;
            height: 4px;
            background-color: var(--sabana-yellow);
            border-radius: 10px;
            margin-top: 10px;
        }

        /* PRODUCT CARD */

        .food-card {
            background: white;
            border: 1px solid #f1eeee;
            border-radius: 22px;
            overflow: hidden;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.04);
        }

        .food-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 25px rgba(211,90,90,0.12);
        }

        .food-image-wrapper {
            position: relative;
            background: #FFF0F0;
            height: 195px;
            overflow: hidden;
        }

        .food-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.4s;
        }

        .food-card:hover .food-image {
            transform: scale(1.05);
        }

        .food-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sabana-red);
            font-size: 4.5rem;
        }

        .food-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: white;
            color: var(--sabana-red-dark);
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 700;
            max-width: calc(100% - 24px);
        }

        .food-card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            height: calc(100% - 195px);
        }

        .food-title {
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .food-description {
            font-size: 0.78rem;
            color: #888;
            line-height: 1.7;
            min-height: 40px;
        }

        .food-price {
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--sabana-red);
        }

        .food-bottom {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #f2f2f2;
        }

        .food-status {
            font-size: 0.72rem;
            color: #198754;
            font-weight: 600;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: #999;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--sabana-red);
        }

        /* FOOTER */

        footer {
            background-color: var(--sabana-red-dark);
            color: white;
            padding: 45px 0 20px;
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

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .menu-hero {
                padding: 45px 25px;
            }

            .hero-icon {
                font-size: 5rem;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .food-image-wrapper {
                height: 160px;
            }

            .food-card-body {
                padding: 15px;
                height: calc(100% - 160px);
            }

            .food-title {
                font-size: 0.9rem;
            }

            .food-price {
                font-size: 1rem;
            }

            .category-btn {
                padding: 9px 15px;
                font-size: 0.75rem;
            }
        }

        /* INTERACTIVE MENU */
        html { scroll-behavior: smooth; }
        .navbar { position: sticky; top: 0; z-index: 1030; transition: box-shadow .25s; }
        .navbar.is-scrolled { box-shadow: 0 5px 24px rgba(80, 30, 30, .10); }
        .search-clear { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); border: 0; background: transparent; color: #777; border-radius: 50%; width: 34px; height: 34px; }
        .search-clear i { position: static; transform: none; color: inherit; }
        .search-clear:hover { background: #fff0f0; color: var(--sabana-red-dark); }
        .menu-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; border-bottom: 1px solid #f2eeee; padding-bottom: 18px; margin-bottom: 30px; }
        .menu-toolbar .form-select { width: auto; min-width: 175px; font-size: .85rem; border-radius: 12px; border-color: #e9dddd; }
        .menu-toolbar .form-select:focus { border-color: var(--sabana-red); box-shadow: 0 0 0 3px #d35a5a20; }
        .menu-count { color: #6d6666; font-size: .85rem; }
        .menu-count strong { color: var(--sabana-red-dark); }
        .category-btn:active, .detail-btn:active, .favorite-btn:active { scale: .96; }
        .favorite-btn { position: absolute; right: 12px; top: 12px; z-index: 1; width: 36px; height: 36px; border: 0; border-radius: 50%; background: #fff; color: var(--sabana-red-dark); display: grid; place-items: center; box-shadow: 0 3px 12px #0001; transition: background .2s, color .2s, scale .2s; }
        .favorite-btn:hover, .favorite-btn.is-favorite { background: var(--sabana-red-dark); color: #fff; }
        .food-badge { max-width: calc(100% - 65px); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .detail-btn { background: #fff1f1; color: var(--sabana-red-dark); border: 1px solid #f1dada; font-weight: 600; font-size: .78rem; border-radius: 12px; padding: 9px 10px; width: 100%; transition: .2s; }
        .detail-btn:hover { background: var(--sabana-red-dark); color: white; border-color: var(--sabana-red-dark); }
        .product-item.reveal { animation: cardReveal .38s ease both; }
        @keyframes cardReveal { from { opacity: 0; transform: translateY(13px); } to { opacity: 1; transform: translateY(0); } }
        .hero-icon { animation: heroFloat 4s ease-in-out infinite; }
        @keyframes heroFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-9px); } }
        .product-modal .modal-content { border: 0; border-radius: 24px; overflow: hidden; }
        .modal-product-media { height: 260px; background: #fff0f0; position: relative; }
        .modal-product-media img { width: 100%; height: 100%; object-fit: cover; }
        .modal-description { white-space: pre-wrap; overflow-wrap: anywhere; }
        .back-to-top { position: fixed; right: 22px; bottom: 24px; z-index: 1025; width: 46px; height: 46px; border: 0; border-radius: 50%; background: var(--sabana-red-dark); color: white; box-shadow: 0 6px 20px #78333340; opacity: 0; visibility: hidden; transform: translateY(12px); transition: .25s; }
        .back-to-top.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .back-to-top:hover { background: #963737; }
        .toast-container { bottom: 82px !important; }
        button:focus-visible, a:focus-visible, select:focus-visible { outline: 3px solid var(--sabana-red-dark); outline-offset: 3px; }
        @media (max-width: 576px) {
            .menu-toolbar { align-items: stretch; }
            .menu-toolbar > .d-flex { width: 100%; flex-wrap: wrap; }
            .menu-toolbar .form-select { flex: 1; min-width: 130px; }
            .category-filter { gap: 8px; }
            .modal-product-media { height: 210px; }
            .food-badge { font-size: .63rem; padding: 5px 8px; }
        }
        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after { animation-duration: .01ms !important; transition-duration: .01ms !important; }
        }
        /* PAGE ENTRANCE / SABANA INTRO */
        .sabana-intro {
            position: fixed;
            inset: 0;
            z-index: 2000;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at 50% 35%, #e77c76, var(--sabana-red-dark) 85%);
            color: #fff;
            pointer-events: none;
            animation: introExit .45s .65s ease-in-out both;
        }
        .intro-content { text-align: center; padding: 24px; animation: introLogo .55s cubic-bezier(.2,.8,.2,1) both; }
        .intro-mark { font-size: clamp(2.8rem, 10vw, 5rem); font-weight: 800; letter-spacing: -.06em; line-height: 1.1; }
        .intro-mark span { color: var(--sabana-yellow); }
        .intro-caption { margin: 10px 0 22px; font-size: .8rem; font-weight: 600; letter-spacing: .22em; text-transform: uppercase; }
        .intro-line { width: 70px; height: 4px; background: var(--sabana-yellow); border-radius: 10px; margin: auto; animation: introLine .6s ease both; }
        @keyframes introLogo { from { opacity: 0; transform: translateY(14px) scale(.92); } to { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes introLine { from { transform: scaleX(0); } to { transform: scaleX(1); } }
        @keyframes introExit { from { opacity: 1; visibility: visible; } to { opacity: 0; visibility: hidden; } }
        @keyframes pageEnter { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes navbarEnter { from { opacity: 0; transform: translateY(-12px); } to { opacity: 1; transform: translateY(0); } }
        .navbar > .container { animation: navbarEnter .5s .65s both; }
        .menu-hero { animation: pageEnter .6s .65s both; }
        .menu-hero .badge { animation: pageEnter .5s .82s both; }
        .hero-title { animation: pageEnter .65s .92s both; }
        .hero-subtitle { animation: pageEnter .65s 1.02s both; }
        .menu-hero .row > .col-lg-4 { animation: pageEnter .7s .9s both; }
        .menu-section > .container > .text-center:first-child { animation: pageEnter .55s 1.08s both; }
        .search-box { animation: pageEnter .55s 1.18s both; }
        .category-filter { animation: pageEnter .55s 1.28s both; }
        .menu-toolbar { animation: pageEnter .55s 1.38s both; }
        @media (prefers-reduced-motion: reduce) {
            .sabana-intro { display: none; }
            .navbar > .container, .menu-hero, .menu-hero .badge, .hero-title, .hero-subtitle,
            .menu-hero .row > .col-lg-4, .menu-section > .container > .text-center:first-child,
            .search-box, .category-filter, .menu-toolbar, .hero-icon { animation: none !important; }
        }
    </style>
</head>

<body>

    <!-- ANIMASI PEMBUKA (dekoratif, tidak menghalangi interaksi) -->
    <div id="sabanaIntro" class="sabana-intro" aria-hidden="true">
        <div class="intro-content">
            <div class="intro-mark">Sabana<span>.</span></div>
            <p class="intro-caption">Fried Chicken</p>
            <div class="intro-line"></div>
        </div>
    </div>

    <script>
        (() => {
            const intro = document.getElementById('sabanaIntro');
            if (!intro) return;
            const dismiss = () => intro.remove();
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                dismiss();
                return;
            }
            intro.addEventListener('animationend', event => {
                if (event.target === intro && event.animationName === 'introExit') dismiss();
            });
            // Fallback: do not keep the intro on screen if an animation is interrupted.
            window.setTimeout(dismiss, 1500);
        })();
    </script>


    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">

            <a class="navbar-brand" href="{{ route('home') }}">
                Sabana<span style="color:#333;">.</span>
            </a>

            <button
                class="navbar-toggler border-0 shadow-none"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-label="Toggle navigation">

                <i class="bi bi-list fs-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('menu') }}">
                            Menu
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            News
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Kemitraan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            Hubungi Kami
                        </a>
                    </li>

                </ul>

                <a href="{{ route('dashboard') }}" class="btn btn-login">
                    Login
                </a>

            </div>
        </div>
    </nav>


    <!-- HERO -->
    <div class="container-fluid px-3 mb-0">

        <div class="menu-hero">

            <div class="container">

                <div class="row align-items-center">

                    <div class="col-lg-8">

                        <span class="badge bg-white text-danger rounded-pill px-3 py-2 mb-3">
                            <i class="bi bi-star-fill me-1"></i>
                            Menu Sabana
                        </span>

                        <h1 class="hero-title">
                            PILIH MENU<br>
                            FAVORITMU!
                        </h1>

                        <p class="hero-subtitle mt-3">
                            Dari ayam goreng renyah, paket nasi,
                            hingga berbagai pilihan menu spesial.
                            Temukan favoritmu di Sabana Fried Chicken!
                        </p>

                    </div>

                    <div class="col-lg-4 text-center d-none d-lg-block">
                        <i class="bi bi-egg-fried hero-icon"></i>
                    </div>

                </div>

            </div>

            <div class="hero-decoration">SABANA</div>

        </div>
    </div>


    <!-- MENU SECTION -->
    <section class="menu-section">

        <div class="container">

            <!-- SECTION HEADER -->
            <div class="text-center mb-4">

                <h2 class="section-title">
                    Daftar Menu Kami
                </h2>

                <p class="text-muted">
                    Pilih menu lezat favorit keluarga Anda.
                </p>

            </div>


            <!-- SEARCH MENU -->
            <div class="search-box">

                <i class="bi bi-search"></i>

                <input
                    type="text"
                    id="searchMenu"
                    class="form-control"
                    placeholder="Cari menu favoritmu..."
                    aria-label="Cari menu" autocomplete="off">

                <button type="button" id="clearSearch" class="search-clear d-none" aria-label="Hapus pencarian">
                    <i class="bi bi-x-lg"></i>
                </button>

            </div>


            <!-- CATEGORY FILTER -->
            <div class="category-filter">

                <button
                    type="button"
                    class="category-btn active"
                    data-category="all" aria-pressed="true">

                    <i class="bi bi-grid-fill me-1"></i>
                    Semua Menu

                </button>

                @foreach($categories as $category)

                    <button
                        type="button"
                        class="category-btn"
                        data-category="{{ $category->id }}" aria-pressed="false">

                        {{ $category->category_name }}

                    </button>

                @endforeach

            </div>


            <!-- MENU TOOLBAR -->
            <div class="menu-toolbar">
                <div id="menuCount" class="menu-count" role="status" aria-live="polite"></div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="favoriteFilter" class="category-btn" aria-pressed="false">
                        <i class="bi bi-heart me-1"></i> Favorit (<span id="favoriteCount">0</span>)
                    </button>
                    <select id="sortMenu" class="form-select" aria-label="Urutkan menu per kategori">
                        <option value="default">Urutan awal</option>
                        <option value="price-asc">Harga terendah</option>
                        <option value="price-desc">Harga tertinggi</option>
                        <option value="name-asc">Nama A–Z</option>
                        <option value="name-desc">Nama Z–A</option>
                    </select>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" id="resetFilters">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </button>
                </div>
            </div>

            <!-- PRODUCT LIST -->
            <div id="menuContainer">

                @forelse($categories as $category)

                    <!-- CATEGORY SECTION -->
                    <div
                        class="category-section mb-5"
                        data-category="{{ $category->id }}">

                        <div class="mb-4">

                            <h3 class="category-heading">
                                {{ $category->category_name }}
                            </h3>

                            <div class="category-line"></div>

                            @if($category->description)
                                <p class="text-muted small mt-2">
                                    {{ $category->description }}
                                </p>
                            @endif

                        </div>


                        <!-- PRODUCTS -->
                        <div class="row g-4">

                            @foreach($category->products as $product)

                                <div
                                    class="col-6 col-md-4 col-lg-3 product-item"
                                    data-id="{{ $product->id }}"
                                    data-name="{{ $product->product_name }}"
                                    data-description="{{ $product->description ?? '' }}"
                                    data-price="{{ $product->price }}"
                                    data-category-name="{{ $category->category_name }}">

                                    <div class="food-card">

                                        <!-- PRODUCT IMAGE -->
                                        <div class="food-image-wrapper">

                                            @if($product->image)

                                                <img
                                                    src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->product_name }}"
                                                    class="food-image"
                                                    loading="lazy"
                                                    onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">

                                                <div class="food-placeholder"
                                                     style="display:none;">
                                                    <i class="bi bi-egg-fried"></i>
                                                </div>

                                            @else

                                                <div class="food-placeholder">
                                                    <i class="bi bi-egg-fried"></i>
                                                </div>

                                            @endif

                                            <button type="button" class="favorite-btn" aria-pressed="false" aria-label="Tambahkan {{ $product->product_name }} ke favorit" title="Favorit">
                                                <i class="bi bi-heart" aria-hidden="true"></i>
                                            </button>

                                            <span class="food-badge">
                                                {{ $category->category_name }}
                                            </span>

                                        </div>


                                        <!-- PRODUCT INFORMATION -->
                                        <div class="food-card-body">

                                            <h5 class="food-title">
                                                {{ $product->product_name }}
                                            </h5>

                                            <p class="food-description">

                                                {{ $product->description
                                                    ? Str::limit($product->description, 80)
                                                    : 'Menu lezat pilihan Sabana Fried Chicken.' }}

                                            </p>


                                            <!-- PRICE -->
                                            <div class="food-bottom">

                                                <div class="food-price">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </div>

                                                <div class="food-status mt-1">
                                                    <i class="bi bi-check-circle-fill me-1"></i>
                                                    Tersedia
                                                </div>
                                                <button type="button" class="detail-btn mt-3">
                                                    <i class="bi bi-eye me-1"></i> Lihat Detail
                                                </button>

                                            </div>

                                        </div>

                                    </div>
                                </div>

                            @endforeach

                        </div>

                    </div>

                @empty

                    <div id="initialEmpty" class="empty-state">

                        <i class="bi bi-basket"></i>

                        <h5 class="mt-3">
                            Belum Ada Menu
                        </h5>

                        <p>
                            Menu Sabana belum tersedia saat ini.
                        </p>

                    </div>

                @endforelse

            </div>


            <!-- NO SEARCH RESULTS -->
            <div id="noResults" class="empty-state d-none">

                <i class="bi bi-search"></i>

                <h5 class="mt-3">
                    <span id="noResultsTitle">Menu Tidak Ditemukan</span>
                </h5>

                <p>
                    <span id="noResultsText">Coba gunakan kata kunci atau kategori lain.</span>
                </p>

                <button type="button" id="emptyReset" class="category-btn mt-2">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Tampilkan Semua Menu
                </button>
            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>

        <div class="container">

            <div class="row g-4">

                <div class="col-lg-4">

                    <h3 class="fw-bold mb-3">
                        Sabana.
                    </h3>

                    <p style="color:rgba(255,255,255,0.7);">
                        Sabana Fried Chicken menghadirkan
                        pilihan ayam goreng dan menu lezat
                        untuk keluarga Indonesia.
                    </p>

                </div>

                <div class="col-lg-4">

                    <h5 class="footer-title">
                        Navigasi
                    </h5>

                    <a href="{{ route('home') }}" class="footer-link">
                        Home
                    </a>

                    <a href="{{ route('menu') }}" class="footer-link">
                        Menu
                    </a>

                    <a href="#" class="footer-link">
                        Kemitraan
                    </a>

                    <a href="#" class="footer-link">
                        Hubungi Kami
                    </a>

                </div>

                <div class="col-lg-4">

                    <h5 class="footer-title">
                        Lokasi Outlet
                    </h5>

                    <p style="color:rgba(255,255,255,0.7);">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        Minangkabau, Jakarta Selatan
                    </p>

                    <p style="color:rgba(255,255,255,0.7);">
                        <i class="bi bi-clock me-1"></i>
                        Informasi jam operasional tersedia di outlet.
                    </p>

                </div>

            </div>

            <hr class="border-light opacity-25 mt-4">

            <div class="text-center"
                 style="color:rgba(255,255,255,0.6);">

                <small>
                    &copy; {{ date('Y') }} Sabana Fried Chicken.
                    Dikembangkan oleh Kelompok 5
                    Sistem Informasi Telkom University.
                </small>

            </div>

        </div>

    </footer>


    <!-- PRODUCT DETAIL MODAL -->
    <div class="modal fade product-modal" id="productModal" tabindex="-1" aria-labelledby="modalProductName" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <span id="modalCategory" class="text-danger fw-semibold small"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0">
                    <div class="modal-product-media">
                        <img id="modalImage" class="d-none" alt="">
                        <div id="modalPlaceholder" class="food-placeholder"><i class="bi bi-egg-fried"></i></div>
                    </div>
                    <div class="p-4">
                        <h4 id="modalProductName" class="fw-bold"></h4>
                        <p id="modalDescription" class="modal-description text-muted"></p>
                        <div id="modalPrice" class="food-price fs-4"></div>
                        <button type="button" id="modalFavorite" class="detail-btn mt-3"></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FAVORITE TOAST -->
    <div class="toast-container position-fixed end-0 p-3">
        <div id="favoriteToast" class="toast border-0" role="status" aria-live="polite" aria-atomic="true">
            <div class="toast-header">
                <i class="bi bi-heart-fill text-danger me-2"></i>
                <strong class="me-auto">Sabana</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <button type="button" id="backToTop" class="back-to-top" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- INTERACTIVE MENU JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const $ = id => document.getElementById(id);
            const search = $('searchMenu');
            const sort = $('sortMenu');
            const buttons = [...document.querySelectorAll('.category-btn[data-category]')];
            const sections = [...document.querySelectorAll('.category-section')];
            const products = [...document.querySelectorAll('.product-item')];
            const navbar = document.querySelector('.navbar');
            const currency = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 });
            const collator = new Intl.Collator('id', { sensitivity: 'base', numeric: true });
            const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const storageKey = 'sabana.menu.favorites.v1';
            let selectedCategory = 'all';
            let favoritesOnly = false;
            let activeProduct = null;
            let modalTrigger = null;
            let favorites = new Set();
            let storageAvailable = true;

            // Restore favorites safely, even if local storage is blocked.
            try {
                const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
                if (Array.isArray(saved)) favorites = new Set(saved.map(String));
            } catch (error) { /* Use an empty list for invalid or inaccessible storage. */ }

            const productModal = new bootstrap.Modal($('productModal'));
            const toast = new bootstrap.Toast($('favoriteToast'), { delay: 2500 });
            const order = new Map(products.map((product, index) => [product, index]));
            const visibleState = new WeakMap();

            const normalize = text => String(text || '').toLocaleLowerCase('id-ID').trim();

            function animateCard(product) {
                if (reduceMotion.matches) return;
                product.classList.remove('reveal');
                void product.offsetWidth;
                product.classList.add('reveal');
            }

            // Search, category and favorite filters work together.
            function filterProducts() {
                const words = normalize(search.value).split(/\s+/).filter(Boolean);
                let total = 0;
                $('clearSearch').classList.toggle('d-none', search.value.length === 0);
                sections.forEach(section => {
                    const categoryMatches = selectedCategory === 'all' || selectedCategory === section.dataset.category;
                    let count = 0;
                    section.querySelectorAll('.product-item').forEach(product => {
                        const searchable = normalize([product.dataset.name, product.dataset.description, product.dataset.categoryName].join(' '));
                        const visible = categoryMatches && words.every(word => searchable.includes(word)) && (!favoritesOnly || favorites.has(product.dataset.id));
                        product.classList.toggle('d-none', !visible);
                        if (visible) { count++; total++; }
                        if (visible && visibleState.get(product) !== true) animateCard(product);
                        visibleState.set(product, visible);
                    });
                    section.classList.toggle('d-none', count === 0);
                });
                $('menuCount').textContent = `Menampilkan ${total} dari ${products.length} menu`;
                if ($('initialEmpty')) $('initialEmpty').classList.toggle('d-none', products.length > 0);
                const noProducts = products.length === 0;
                $('noResults').classList.toggle('d-none', total > 0 || (noProducts && !!$('initialEmpty')));
                $('noResultsTitle').textContent = noProducts ? 'Belum Ada Menu' : favoritesOnly ? 'Tidak Ada Favorit yang Cocok' : 'Menu Tidak Ditemukan';
                $('noResultsText').textContent = noProducts ? 'Menu Sabana belum tersedia saat ini.' : favoritesOnly ? 'Simpan menu dengan ikon hati atau ubah filter pencarian.' : 'Coba gunakan kata kunci atau kategori lain.';
                $('emptyReset').classList.toggle('d-none', noProducts);
            }

            function selectCategory(value) {
                selectedCategory = value;
                buttons.forEach(button => {
                    const active = button.dataset.category === value;
                    button.classList.toggle('active', active);
                    button.setAttribute('aria-pressed', String(active));
                });
            }

            // Preserve category groups while sorting the cards inside each group.
            function sortProducts() {
                sections.forEach(section => {
                    const items = [...section.querySelectorAll('.product-item')];
                    if (!items.length) return;
                    const parent = items[0].parentElement;
                    items.sort((a, b) => {
                        let result = 0;
                        switch (sort.value) {
                            case 'price-asc': result = Number(a.dataset.price) - Number(b.dataset.price); break;
                            case 'price-desc': result = Number(b.dataset.price) - Number(a.dataset.price); break;
                            case 'name-asc': result = collator.compare(a.dataset.name, b.dataset.name); break;
                            case 'name-desc': result = collator.compare(b.dataset.name, a.dataset.name); break;
                        }
                        return result || order.get(a) - order.get(b);
                    });
                    items.forEach(item => parent.appendChild(item));
                });
                filterProducts();
            }

            function renderFavorites() {
                let count = 0;
                products.forEach(product => {
                    const active = favorites.has(product.dataset.id);
                    if (active) count++;
                    const button = product.querySelector('.favorite-btn');
                    button.classList.toggle('is-favorite', active);
                    button.setAttribute('aria-pressed', String(active));
                    button.setAttribute('aria-label', `${active ? 'Hapus' : 'Tambahkan'} ${product.dataset.name} ${active ? 'dari' : 'ke'} favorit`);
                    button.querySelector('i').className = active ? 'bi bi-heart-fill' : 'bi bi-heart';
                });
                $('favoriteCount').textContent = count;
                $('favoriteFilter').classList.toggle('active', favoritesOnly);
                $('favoriteFilter').setAttribute('aria-pressed', String(favoritesOnly));
                if (activeProduct) {
                    const active = favorites.has(activeProduct.dataset.id);
                    $('modalFavorite').textContent = active ? '♥ Hapus dari Favorit' : '♡ Tambahkan ke Favorit';
                    $('modalFavorite').setAttribute('aria-pressed', String(active));
                }
            }

            function toggleFavorite(product) {
                const id = product.dataset.id;
                const added = !favorites.has(id);
                if (added) favorites.add(id); else favorites.delete(id);
                try {
                    localStorage.setItem(storageKey, JSON.stringify([...favorites]));
                    storageAvailable = true;
                } catch (error) { storageAvailable = false; }
                renderFavorites();
                filterProducts();
                $('toastMessage').textContent = `${product.dataset.name} ${added ? 'ditambahkan ke' : 'dihapus dari'} favorit.${storageAvailable ? '' : ' Perubahan hanya tersimpan selama halaman ini terbuka.'}`;
                toast.show();
            }

            // Use textContent for database values, not raw HTML.
            function openDetail(product, trigger) {
                activeProduct = product;
                modalTrigger = trigger;
                $('modalProductName').textContent = product.dataset.name;
                $('modalCategory').textContent = product.dataset.categoryName;
                $('modalDescription').textContent = product.dataset.description.trim() || 'Menu lezat pilihan Sabana Fried Chicken.';
                $('modalPrice').textContent = currency.format(Number(product.dataset.price));
                const image = product.querySelector('.food-image');
                const modalImage = $('modalImage');
                modalImage.classList.add('d-none');
                $('modalPlaceholder').classList.remove('d-none');
                modalImage.alt = product.dataset.name;
                if (image && image.style.display !== 'none') {
                    modalImage.src = image.getAttribute('src');
                    if (modalImage.complete && modalImage.naturalWidth) {
                        modalImage.classList.remove('d-none');
                        $('modalPlaceholder').classList.add('d-none');
                    }
                } else { modalImage.removeAttribute('src'); }
                renderFavorites();
                productModal.show(trigger);
            }

            $('modalImage').addEventListener('load', () => {
                $('modalImage').classList.remove('d-none');
                $('modalPlaceholder').classList.add('d-none');
            });
            $('modalImage').addEventListener('error', () => {
                $('modalImage').classList.add('d-none');
                $('modalPlaceholder').classList.remove('d-none');
            });
            $('productModal').addEventListener('hidden.bs.modal', () => {
                if (modalTrigger && modalTrigger.getClientRects().length) modalTrigger.focus();
                else $('favoriteFilter').focus();
                modalTrigger = null;
                activeProduct = null;
            });
            $('modalFavorite').addEventListener('click', () => { if (activeProduct) toggleFavorite(activeProduct); });
            products.forEach(product => {
                product.querySelector('.favorite-btn').addEventListener('click', () => toggleFavorite(product));
                product.querySelector('.detail-btn').addEventListener('click', event => openDetail(product, event.currentTarget));
            });
            buttons.forEach(button => button.addEventListener('click', () => { selectCategory(button.dataset.category); filterProducts(); }));
            $('favoriteFilter').addEventListener('click', () => { favoritesOnly = !favoritesOnly; renderFavorites(); filterProducts(); });
            search.addEventListener('input', filterProducts);
            search.addEventListener('keydown', event => { if (event.key === 'Escape') { search.value = ''; filterProducts(); } });
            $('clearSearch').addEventListener('click', () => { search.value = ''; filterProducts(); search.focus(); });
            sort.addEventListener('change', sortProducts);

            function resetFilters() {
                search.value = '';
                sort.value = 'default';
                favoritesOnly = false;
                selectCategory('all');
                renderFavorites();
                sortProducts();
            }
            $('resetFilters').addEventListener('click', resetFilters);
            $('emptyReset').addEventListener('click', resetFilters);

            // Reveal on scroll, with a fallback for older browsers.
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) { animateCard(entry.target); observer.unobserve(entry.target); }
                    });
                }, { threshold: 0.12 });
                products.forEach(product => observer.observe(product));
            }
            function handleScroll() {
                navbar.classList.toggle('is-scrolled', window.scrollY > 10);
                $('backToTop').classList.toggle('show', window.scrollY > 350);
            }
            window.addEventListener('scroll', handleScroll, { passive: true });
            $('backToTop').addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion.matches ? 'auto' : 'smooth' }));

            renderFavorites();
            filterProducts();
            handleScroll();
        });
    </script>

</body>
</html>
