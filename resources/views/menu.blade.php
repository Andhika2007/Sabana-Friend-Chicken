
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
    </style>
</head>

<body>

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
                    aria-label="Cari menu">

            </div>


            <!-- CATEGORY FILTER -->
            <div class="category-filter">

                <button
                    type="button"
                    class="category-btn active"
                    data-category="all">

                    <i class="bi bi-grid-fill me-1"></i>
                    Semua Menu

                </button>

                @foreach($categories as $category)

                    <button
                        type="button"
                        class="category-btn"
                        data-category="{{ $category->id }}">

                        {{ $category->category_name }}

                    </button>

                @endforeach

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
                                    data-name="{{ strtolower($product->product_name) }}"
                                    data-description="{{ strtolower($product->description ?? '') }}">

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

                                            </div>

                                        </div>

                                    </div>
                                </div>

                            @endforeach

                        </div>

                    </div>

                @empty

                    <div class="empty-state">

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
                    Menu Tidak Ditemukan
                </h5>

                <p>
                    Coba gunakan kata kunci atau kategori lain.
                </p>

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


    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <!-- SEARCH & FILTER -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const searchInput = document.getElementById('searchMenu');
            const categoryButtons = document.querySelectorAll('.category-btn');
            const categorySections = document.querySelectorAll('.category-section');
            const noResults = document.getElementById('noResults');

            let selectedCategory = 'all';

            function filterProducts() {

                const keyword = searchInput.value.toLowerCase().trim();
                let totalVisible = 0;

                categorySections.forEach(section => {

                    const sectionCategory = section.dataset.category;

                    const categoryMatches =
                        selectedCategory === 'all' ||
                        selectedCategory === sectionCategory;

                    let visibleInSection = 0;

                    const products = section.querySelectorAll('.product-item');

                    products.forEach(product => {

                        const name = product.dataset.name || '';
                        const description = product.dataset.description || '';

                        const searchMatches =
                            name.includes(keyword) ||
                            description.includes(keyword);

                        const visible = categoryMatches && searchMatches;

                        product.classList.toggle('d-none', !visible);

                        if (visible) {
                            visibleInSection++;
                            totalVisible++;
                        }

                    });

                    section.classList.toggle(
                        'd-none',
                        visibleInSection === 0
                    );

                });

                noResults.classList.toggle(
                    'd-none',
                    totalVisible > 0 || categorySections.length === 0
                );
            }

            searchInput.addEventListener('input', filterProducts);

            categoryButtons.forEach(button => {

                button.addEventListener('click', function () {

                    categoryButtons.forEach(btn => {
                        btn.classList.remove('active');
                    });

                    this.classList.add('active');

                    selectedCategory = this.dataset.category;

                    filterProducts();

                });

            });

            filterProducts();

        });
    </script>

</body>
</html>
