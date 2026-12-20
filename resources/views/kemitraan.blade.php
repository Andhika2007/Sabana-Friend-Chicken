<!doctype html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#b83e43">
    <meta name="description" content="Informasi Paket Kemitraan Sabana Fried Chicken, proposal wilayah, dan pendaftaran mitra.">
    <title>Kemitraan - Sabana Fried Chicken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand: #c94f54;
            --brand-dark: #a9363d;
            --brand-deep: #792b31;
            --cream: #fff9f3;
            --cream-2: #fff0e8;
            --ink: #292322;
            --muted: #746a67;
            --line: #f0e4df;
            --yellow: #f7d36d;
            --white: #fff;
            --shadow: 0 18px 50px rgba(83, 42, 37, .09);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 96px;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--cream);
            font-family: "DM Sans", sans-serif;
            line-height: 1.65;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, .navbar-brand {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        a { text-decoration: none; }

        .announcement {
            padding: 8px 16px;
            color: #fff;
            background: var(--brand-deep);
            text-align: center;
            font-size: .78rem;
            letter-spacing: .02em;
        }

        .announcement a {
            color: var(--yellow);
            font-weight: 800;
            margin-left: 5px;
        }

        .site-navbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 14px 0;
            background: rgba(255, 249, 243, .95);
            border-bottom: 1px solid rgba(201, 79, 84, .1);
            backdrop-filter: blur(14px);
        }

        .navbar-brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--brand-dark) !important;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -1.2px;
        }

        .brand-mark {
            display: inline-grid;
            width: 37px;
            height: 37px;
            place-items: center;
            color: #fff;
            background: var(--brand);
            border-radius: 12px 12px 12px 4px;
            font-size: 1.1rem;
            transform: rotate(-5deg);
        }

        .brand-dot { color: var(--ink); }

        .navbar-nav { gap: 4px; }

        .navbar-nav .nav-link {
            padding: 8px 13px !important;
            color: #514644;
            font-size: .86rem;
            font-weight: 700;
            border-radius: 999px;
            transition: color .2s ease, background .2s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.is-active {
            color: var(--brand-dark);
            background: var(--cream-2);
        }

        .btn-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 11px 22px;
            color: #fff;
            background: var(--brand);
            border: 1px solid var(--brand);
            border-radius: 999px;
            font-size: .88rem;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(201, 79, 84, .18);
            transition: transform .2s ease, background .2s ease;
        }

        .btn-brand:hover {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            transform: translateY(-2px);
        }

        .btn-outline-cream {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 10px 21px;
            color: #fff;
            background: transparent;
            border: 1.5px solid rgba(255, 255, 255, .52);
            border-radius: 999px;
            font-size: .88rem;
            font-weight: 800;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .btn-outline-cream:hover {
            color: var(--brand-deep);
            background: #fff;
            border-color: #fff;
            transform: translateY(-2px);
        }

        .hero-wrap { padding: 28px 0 48px; }

        .hero-panel {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(34px, 5.5vw, 68px);
            color: #fff;
            background:
                radial-gradient(circle at 85% 15%, rgba(255, 220, 164, .18), transparent 28%),
                linear-gradient(125deg, #8f3037 0%, #bd454b 53%, #d76562 100%);
            border-radius: 34px;
            box-shadow: 0 24px 60px rgba(122, 43, 49, .17);
        }

        .hero-panel::after {
            position: absolute;
            z-index: -1;
            right: -110px;
            bottom: -170px;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--brand-dark);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .hero-panel .eyebrow { color: var(--yellow); }

        .eyebrow::before {
            width: 24px;
            height: 2px;
            background: currentColor;
            content: "";
        }

        .hero-panel h1 {
            margin: 0 0 10px;
            font-size: clamp(2.2rem, 4.6vw, 3.8rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.08;
        }

        .hero-price {
            display: inline-block;
            margin-bottom: 16px;
            padding: 6px 16px;
            color: var(--brand-deep);
            background: var(--yellow);
            border-radius: 999px;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: clamp(1.15rem, 2.2vw, 1.5rem);
            font-weight: 800;
        }

        .hero-panel p {
            max-width: 540px;
            color: rgba(255, 255, 255, .9);
            font-size: 1rem;
            line-height: 1.75;
        }

        .hero-panel .btn-yellow {
            color: var(--brand-deep);
            background: var(--yellow);
            border: 1px solid var(--yellow);
            box-shadow: 0 8px 20px rgba(44, 20, 20, .14);
        }

        .hero-panel .btn-yellow:hover {
            background: #ffe08a;
            border-color: #ffe08a;
        }

        .booth-card {
            background: rgba(255, 249, 243, .14);
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 26px;
            padding: 22px;
            backdrop-filter: blur(8px);
        }

        .section-surface {
            background: #fff;
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
            padding: 64px 0;
        }

        .section-cream { padding: 64px 0; }

        .section-title {
            color: var(--brand-deep);
            font-weight: 800;
            letter-spacing: -.035em;
        }

        .facility-card {
            height: 100%;
            padding: 22px;
            background: var(--cream);
            border: 1px solid var(--line);
            border-radius: 20px;
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .facility-card:hover {
            transform: translateY(-4px);
            border-color: #e5c4bf;
            box-shadow: var(--shadow);
        }

        .facility-icon {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            margin-bottom: 14px;
            color: var(--brand-dark);
            background: var(--cream-2);
            border-radius: 14px;
            font-size: 1.25rem;
        }

        .benefit-strip {
            padding: 36px;
            color: #fff;
            background: linear-gradient(125deg, #792b31 0%, #5b2025 100%);
            border-radius: 28px;
            box-shadow: var(--shadow);
        }

        .benefit-badge {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            place-items: center;
            color: var(--brand-deep);
            background: var(--yellow);
            border-radius: 15px;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-weight: 800;
        }

        .proposal-card {
            height: 100%;
            padding: 32px 26px;
            color: #fff;
            background: linear-gradient(150deg, #a9363d 0%, #c94f54 100%);
            border-radius: 24px;
            box-shadow: 0 14px 32px rgba(121, 43, 49, .16);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
            transition: transform .22s ease, box-shadow .22s ease;
        }

        .proposal-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 42px rgba(121, 43, 49, .24);
        }

        .proposal-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 22px;
            padding: 11px 22px;
            color: var(--brand-deep);
            background: var(--yellow);
            border: 0;
            border-radius: 999px;
            font-weight: 800;
            font-size: .88rem;
            transition: background .2s ease, transform .2s ease;
        }

        .proposal-btn:hover {
            background: #ffe08a;
            transform: translateY(-2px);
        }

        .site-footer {
            padding: 52px 0 22px;
            color: rgba(255, 255, 255, .8);
            background: #722a30;
        }

        .footer-brand {
            color: #fff;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 1.55rem;
            font-weight: 800;
        }

        .footer-brand span { color: var(--yellow); }

        .footer-link {
            display: block;
            width: fit-content;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, .72);
            font-size: .84rem;
        }

        .footer-link:hover { color: var(--yellow); }

        .modal-content {
            border: 0;
            border-radius: 24px;
            background: var(--cream);
        }
    </style>
</head>
<body>
    <div class="announcement">
        Paket Kemitraan Sabana Fried Chicken resmi dibuka.
        <a href="{{ route('dashboard') }}">Masuk ke dashboard <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>

    <header>
        <nav class="navbar navbar-expand-lg site-navbar" aria-label="Navigasi kemitraan">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}" aria-label="Sabana, kembali ke beranda">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-fire"></i></span>
                    Sabana<span class="brand-dot">.</span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button"
                        data-bs-toggle="collapse" data-bs-target="#kemitraanNav"
                        aria-controls="kemitraanNav" aria-expanded="false" aria-label="Buka navigasi">
                    <i class="bi bi-list fs-2" aria-hidden="true"></i>
                </button>

                <div class="collapse navbar-collapse" id="kemitraanNav">
                    <ul class="navbar-nav mx-auto my-3 my-lg-0">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#beranda">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('menu') }}">Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                        <li class="nav-item"><a class="nav-link is-active" href="{{ route('kemitraan') }}">Kemitraan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#faq">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#hubungi">Kontak</a></li>
                    </ul>
                    <div class="d-flex justify-content-lg-end">
                        <a href="{{ route('dashboard') }}" class="btn-brand">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero-wrap">
            <div class="container">
                <div class="hero-panel">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-7">
                            <span class="eyebrow">Peluang Usaha Sejak 2006</span>
                            <h1>Paket Kemitraan</h1>
                            <div class="hero-price">Rp. 23.000.000,-</div>
                            <p class="mb-4">
                                Kami membuka peluang kerja sama kemitraan. Dengan Rp 23 juta kamu sudah bisa
                                membuka outlet Sabana lengkap dengan booth, peralatan, dan bahan baku awal.
                            </p>
                            <div class="d-flex flex-wrap gap-3">
                                <a href="#proposal" class="btn-brand btn-yellow">
                                    Pelajari Proposal <i class="bi bi-arrow-down" aria-hidden="true"></i>
                                </a>
                                <button type="button" class="btn-outline-cream" onclick="openPartnerModal('')">
                                    Daftar Kemitraan
                                </button>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="booth-card text-center">
                                <svg viewBox="0 0 420 350" class="w-100 h-auto" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Ilustrasi Booth Sabana">
                                    <rect x="75" y="16" width="270" height="68" rx="12" fill="#792b31" stroke="#fff9f3" stroke-width="4"/>
                                    <rect x="88" y="26" width="128" height="48" rx="8" fill="#fff9f3"/>
                                    <text x="152" y="52" text-anchor="middle" fill="#a9363d" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="22">Sabana</text>
                                    <text x="152" y="67" text-anchor="middle" fill="#514644" font-family="DM Sans, sans-serif" font-weight="700" font-size="8" letter-spacing="1.6">FRIED CHICKEN</text>
                                    <rect x="228" y="31" width="104" height="38" rx="8" fill="#f7d36d"/>
                                    <text x="280" y="48" text-anchor="middle" fill="#792b31" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="10">HALAL &amp;</text>
                                    <text x="280" y="61" text-anchor="middle" fill="#792b31" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="10">BERKUALITAS</text>

                                    <rect x="100" y="84" width="10" height="104" fill="#fff0e8"/>
                                    <rect x="310" y="84" width="10" height="104" fill="#fff0e8"/>

                                    <rect x="165" y="102" width="140" height="86" rx="8" fill="#fff9f3" stroke="#e5c4bf" stroke-width="5"/>
                                    <line x1="165" y1="148" x2="305" y2="148" stroke="#e5c4bf" stroke-width="3"/>
                                    <path d="M188 144 Q202 126 218 138 Q226 146 204 147 Z" fill="#c94f54"/>
                                    <path d="M222 143 Q238 124 252 137 Q258 147 234 147 Z" fill="#a9363d"/>
                                    <path d="M256 144 Q272 126 286 138 Q290 147 266 147 Z" fill="#c94f54"/>
                                    <path d="M196 180 Q214 162 230 174 Q236 184 210 184 Z" fill="#a9363d"/>
                                    <path d="M240 180 Q258 160 276 174 Q280 184 252 184 Z" fill="#c94f54"/>

                                    <rect x="54" y="186" width="312" height="18" rx="5" fill="#fff0e8"/>
                                    <rect x="64" y="204" width="292" height="110" rx="8" fill="#a9363d"/>
                                    <path d="M114 204 A96 96 0 0 0 306 204 Z" fill="#f7d36d"/>
                                    <path d="M136 204 A74 74 0 0 0 284 204 Z" fill="#fff9f3"/>
                                    <text x="210" y="241" text-anchor="middle" fill="#792b31" font-family="Plus Jakarta Sans, sans-serif" font-weight="800" font-size="26">Sabana</text>
                                    <rect x="132" y="268" width="156" height="24" rx="12" fill="#792b31"/>
                                    <text x="210" y="284" text-anchor="middle" fill="#f7d36d" font-family="DM Sans, sans-serif" font-weight="700" font-size="9.5">PILIHAN KELUARGA</text>

                                    <circle cx="96" cy="328" r="13" fill="#292322"/>
                                    <circle cx="324" cy="328" r="13" fill="#292322"/>
                                </svg>
                                <div class="mt-2 small fw-semibold text-white">Booth Sabana.</div>
                                <div class="small text-white-50">Made In Kelompok 5 PAW</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-surface" id="fasilitas">
            <div class="container">
                <div class="mb-4">
                    <span class="eyebrow">Fasilitas Paket</span>
                    <h2 class="section-title h2">Apa Saja yang Didapat?</h2>
                </div>

                <div class="row g-4">
                    <div class="col-sm-6 col-lg">
                        <div class="facility-card">
                            <div class="facility-icon"><i class="bi bi-shop-window"></i></div>
                            <h3 class="h6 fw-bold mb-1">Booth &amp; Etalase</h3>
                            <p class="small text-muted mb-0">Konter display lengkap dengan pemanas sajian.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg">
                        <div class="facility-card">
                            <div class="facility-icon"><i class="bi bi-fire"></i></div>
                            <h3 class="h6 fw-bold mb-1">Peralatan Masak</h3>
                            <p class="small text-muted mb-0">Wajan, kompor, saringan, dan perlengkapan goreng.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg">
                        <div class="facility-card">
                            <div class="facility-icon"><i class="bi bi-box-seam"></i></div>
                            <h3 class="h6 fw-bold mb-1">Bahan Baku Awal</h3>
                            <p class="small text-muted mb-0">Ayam marinasi, tepung bumbu, saus, dan kemasan.</p>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg">
                        <div class="facility-card">
                            <div class="facility-icon"><i class="bi bi-journal-check"></i></div>
                            <h3 class="h6 fw-bold mb-1">Training SOP</h3>
                            <p class="small text-muted mb-0">Panduan menggoreng, kebersihan, dan alur kasir.</p>
                        </div>
                    </div>
                    <div class="col-sm-12 col-lg">
                        <div class="facility-card">
                            <div class="facility-icon"><i class="bi bi-megaphone"></i></div>
                            <h3 class="h6 fw-bold mb-1">Materi Promosi</h3>
                            <p class="small text-muted mb-0">Banner, atribut outlet, dan dukungan pembukaan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-cream">
            <div class="container">
                <div class="benefit-strip">
                    <div class="row g-4">
                        <div class="col-md-4 d-flex gap-3 align-items-start">
                            <div class="benefit-badge">0%</div>
                            <div>
                                <h3 class="h6 fw-bold text-white mb-1">Tanpa Royalty Fee</h3>
                                <p class="small text-white-50 mb-0">Hasil penjualan harian dikelola penuh oleh mitra.</p>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex gap-3 align-items-start">
                            <div class="benefit-badge"><i class="bi bi-shield-check"></i></div>
                            <div>
                                <h3 class="h6 fw-bold text-white mb-1">Brand Sejak 2006</h3>
                                <p class="small text-white-50 mb-0">Dikenal luas oleh keluarga di Jawa dan Sumatra.</p>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex gap-3 align-items-start">
                            <div class="benefit-badge"><i class="bi bi-headset"></i></div>
                            <div>
                                <h3 class="h6 fw-bold text-white mb-1">Pendampingan Rutin</h3>
                                <p class="small text-white-50 mb-0">Bantuan koordinasi suplai dan operasional outlet.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-surface" id="proposal">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="eyebrow">Dokumen Kerja Sama</span>
                    <h2 class="section-title h2">Proposal Kemitraan per Wilayah</h2>
                </div>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="proposal-card">
                            <div>
                                <div class="small text-white-50 fw-semibold">Selengkapnya</div>
                                <h3 class="h5 fw-bold mt-1 mb-0">Proposal Kemitraan Jawa &amp; Lampung</h3>
                            </div>
                            <button type="button" class="proposal-btn" onclick="notifyProposal('Jawa & Lampung')">
                                <i class="bi bi-download"></i> Download Proposal
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="proposal-card">
                            <div>
                                <div class="small text-white-50 fw-semibold">Selengkapnya</div>
                                <h3 class="h5 fw-bold mt-1 mb-0">Proposal Kemitraan Sumatra (Kecuali Lampung)</h3>
                            </div>
                            <button type="button" class="proposal-btn" onclick="notifyProposal('Sumatera (Kecuali Lampung)')">
                                <i class="bi bi-download"></i> Download Proposal
                            </button>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="proposal-card">
                            <div>
                                <div class="small text-white-50 fw-semibold">Selengkapnya</div>
                                <h3 class="h5 fw-bold mt-1 mb-0">Proposal Kemitraan Batam</h3>
                            </div>
                            <button type="button" class="proposal-btn" onclick="notifyProposal('Batam')">
                                <i class="bi bi-download"></i> Download Proposal
                            </button>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="button" class="btn-brand px-5 py-3" onclick="openPartnerModal('')">
                        <i class="bi bi-check2-circle"></i> Gabung Kemitraan
                    </button>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-white border-opacity-10">
                <div class="col-lg-5">
                    <div class="footer-brand mb-2">Sabana<span>.</span></div>
                    <p class="small text-white-50 mb-0" style="max-width: 380px;">
                        Sabana berdiri sejak 2006, dipercaya mitra di seluruh Pulau Sumatra dan Jawa.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="fw-bold text-white mb-2">Navigasi</div>
                    <a class="footer-link" href="{{ route('home') }}">Beranda</a>
                    <a class="footer-link" href="{{ route('menu') }}">Katalog Menu</a>
                    <a class="footer-link" href="{{ route('kemitraan') }}">Kemitraan</a>
                    <a class="footer-link" href="{{ route('dashboard') }}">Dashboard</a>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="fw-bold text-white mb-2">Kontak Pusat</div>
                    <div class="small text-white-50">
                        Jl. Jatimakmur No.36, Pondok Gede, Kota Bekasi<br>
                        0821-2121-0068 &middot; info@sabana.co.id
                    </div>
                </div>
            </div>
            <div class="pt-3 text-center small text-white-50">
                &copy; {{ date('Y') }} Sabana Group. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <div class="modal fade" id="partnerModal" tabindex="-1" aria-labelledby="partnerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3">
                <div class="modal-header border-0 pb-1">
                    <h5 class="modal-title section-title" id="partnerModalLabel">Formulir Minat Kemitraan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="partnerForm" class="modal-body pt-2">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control rounded-3" required placeholder="Nama calon mitra">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">No. WhatsApp</label>
                        <input type="tel" class="form-control rounded-3" required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Wilayah Rencana Outlet</label>
                        <select id="partnerRegion" class="form-select rounded-3">
                            <option value="Jawa & Lampung">Jawa &amp; Lampung</option>
                            <option value="Sumatera (Kecuali Lampung)">Sumatera (Kecuali Lampung)</option>
                            <option value="Batam">Batam</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-brand w-100">Kirim Pengajuan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="appToast" class="toast align-items-center text-bg-dark border-0 rounded-3" role="status" aria-live="polite">
            <div class="d-flex">
                <div id="appToastBody" class="toast-body small"></div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toastEl = document.getElementById('appToast');
        const toastBody = document.getElementById('appToastBody');
        const toastInstance = new bootstrap.Toast(toastEl);
        const modalEl = document.getElementById('partnerModal');
        const modalInstance = new bootstrap.Modal(modalEl);

        function showToast(message) {
            toastBody.textContent = message;
            toastInstance.show();
        }

        function notifyProposal(region) {
            showToast('Proposal wilayah ' + region + ' belum terpasang file PDF di server.');
        }

        function openPartnerModal(region) {
            if (region) {
                document.getElementById('partnerRegion').value = region;
            }
            modalInstance.show();
        }

        document.getElementById('partnerForm').addEventListener('submit', function (event) {
            event.preventDefault();
            modalInstance.hide();
            this.reset();
            showToast('Pengajuan minat kemitraan tercatat di tampilan lokal.');
        });
    </script>
</body>
</html>