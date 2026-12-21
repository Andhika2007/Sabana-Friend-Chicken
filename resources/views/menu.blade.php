<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#b83e43">
    <meta name="description" content="Jelajahi daftar menu Sabana Fried Chicken. Cari produk, pilih kategori, urutkan harga, dan simpan menu favorit Anda.">
    <title>Menu Sabana Fried Chicken</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">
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
            --radius-lg: 28px;
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 100px;
        }

        body {
            margin: 0;
            color: var(--ink);
            background: var(--cream);
            font-family: "DM Sans", sans-serif;
            line-height: 1.65;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        a { text-decoration: none; }
        button, input, select { font: inherit; }

        .skip-link {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 2000;
            padding: 10px 16px;
            color: #fff;
            background: var(--brand-deep);
            border-radius: 10px;
            transform: translateY(-150%);
        }

        .skip-link:focus { transform: translateY(0); }

        .announcement {
            padding: 8px 16px;
            color: #fff;
            background: var(--brand-deep);
            text-align: center;
            font-size: .77rem;
            letter-spacing: .02em;
        }

        .announcement a {
            margin-left: 5px;
            color: var(--yellow);
            font-weight: 800;
        }

        /* Header harus sticky, bukan hanya navbar di dalam header. */
        body > header {
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        @supports (overflow: clip) {
            body { overflow-x: clip; }
        }

        .site-navbar {
            position: relative;
            top: 0;
            z-index: 1030;
            padding: 13px 0;
            background: rgba(255, 249, 243, .95);
            border-bottom: 1px solid rgba(201, 79, 84, .08);
            backdrop-filter: blur(14px);
            transition: box-shadow .25s ease, background .25s ease;
        }

        .site-navbar.is-scrolled {
            background: rgba(255, 249, 243, .98);
            box-shadow: 0 8px 28px rgba(54, 31, 28, .08);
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
        .navbar-nav { gap: 5px; }

        .navbar-nav .nav-link {
            padding: 9px 13px !important;
            color: #514644;
            border-radius: 999px;
            font-size: .84rem;
            font-weight: 700;
            transition: color .2s ease, background .2s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:focus-visible,
        .navbar-nav .nav-link.active {
            color: var(--brand-dark);
            background: var(--cream-2);
        }

        .btn-brand,
        .btn-outline-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 45px;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: .86rem;
            font-weight: 800;
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .btn-brand {
            color: #fff;
            background: var(--brand);
            border: 1px solid var(--brand);
            box-shadow: 0 8px 20px rgba(201, 79, 84, .18);
        }

        .btn-brand:hover,
        .btn-brand:focus-visible {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            box-shadow: 0 12px 24px rgba(201, 79, 84, .23);
            transform: translateY(-2px);
        }

        .btn-outline-brand {
            color: var(--brand-dark);
            background: transparent;
            border: 1.5px solid rgba(169, 54, 61, .35);
        }

        .btn-outline-brand:hover,
        .btn-outline-brand:focus-visible {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            transform: translateY(-2px);
        }

        .hero-wrap { padding: 28px 0 54px; }

        .menu-hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(34px, 6vw, 70px);
            color: #fff;
            background:
                radial-gradient(circle at 88% 12%, rgba(255, 220, 164, .18), transparent 25%),
                linear-gradient(125deg, #8f3037 0%, #bd454b 53%, #d76562 100%);
            border-radius: 34px;
            box-shadow: 0 24px 60px rgba(122, 43, 49, .17);
        }

        .menu-hero::before,
        .menu-hero::after {
            position: absolute;
            z-index: -1;
            border: 1px solid rgba(255, 255, 255, .14);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .menu-hero::before {
            top: -190px;
            right: -140px;
            width: 430px;
            height: 430px;
        }

        .menu-hero::after {
            right: -75px;
            bottom: -190px;
            width: 300px;
            height: 300px;
        }

        .hero-copy { position: relative; z-index: 1; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 15px;
            color: var(--brand-dark);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .eyebrow::before {
            width: 25px;
            height: 2px;
            background: currentColor;
            content: "";
        }

        .menu-hero .eyebrow { color: var(--yellow); }

        .hero-title {
            max-width: 620px;
            margin: 0 0 17px;
            color: #fff;
            font-size: clamp(2.35rem, 5vw, 4.25rem);
            font-weight: 800;
            letter-spacing: -.055em;
            line-height: 1.08;
        }

        .hero-title span { color: var(--yellow); }

        .hero-subtitle {
            max-width: 530px;
            margin: 0 0 25px;
            color: rgba(255, 255, 255, .86);
            font-size: 1rem;
            line-height: 1.85;
        }

        .hero-actions { display: flex; flex-wrap: wrap; gap: 11px; }

        .menu-hero .btn-brand {
            color: var(--brand-deep);
            background: var(--yellow);
            border-color: var(--yellow);
            box-shadow: 0 8px 20px rgba(44, 20, 20, .12);
        }

        .menu-hero .btn-brand:hover {
            color: var(--brand-deep);
            background: #ffe08a;
            border-color: #ffe08a;
        }

        .menu-hero .btn-outline-brand {
            color: #fff;
            border-color: rgba(255, 255, 255, .5);
        }

        .menu-hero .btn-outline-brand:hover {
            color: var(--brand-deep);
            background: #fff;
            border-color: #fff;
        }

        .hero-visual {
            position: relative;
            display: flex;
            min-height: 360px;
            align-items: center;
            justify-content: center;
        }

        .hero-image-frame {
            width: min(100%, 370px);
            aspect-ratio: 1;
            padding: 11px;
            background: rgba(255, 255, 255, .18);
            border: 1px solid rgba(255, 255, 255, .38);
            border-radius: 50%;
            box-shadow: 0 22px 55px rgba(52, 17, 20, .2);
            transform: rotate(4deg);
        }

        .hero-image-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border: 7px solid rgba(255, 255, 255, .92);
            border-radius: 50%;
            transform: rotate(-4deg);
        }

        .hero-note {
            position: absolute;
            top: 35px;
            left: 0;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 11px 15px;
            color: var(--ink);
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(42, 19, 19, .15);
            font-size: .74rem;
            font-weight: 800;
            transform: rotate(-5deg);
        }

        .hero-note i { color: var(--brand); font-size: 1.1rem; }

        .hero-sticker {
            position: absolute;
            right: 0;
            bottom: 24px;
            display: grid;
            width: 105px;
            height: 105px;
            place-content: center;
            color: var(--brand-deep);
            background: var(--yellow);
            border: 6px solid rgba(255, 255, 255, .92);
            border-radius: 50%;
            text-align: center;
            box-shadow: 0 12px 30px rgba(42, 19, 19, .2);
            transform: rotate(8deg);
        }

        .hero-sticker strong {
            display: block;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 1.22rem;
            line-height: 1.1;
        }

        .hero-sticker span {
            display: block;
            margin-top: 4px;
            font-size: .58rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .menu-section {
            padding: 70px 0 78px;
            background: #fff;
            border-radius: 32px 32px 0 0;
        }

        .section-heading {
            max-width: 680px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .section-heading .eyebrow { margin-bottom: 10px; }

        .section-heading h2 {
            margin: 0 0 12px;
            color: var(--brand-deep);
            font-size: clamp(1.8rem, 3.5vw, 2.55rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.2;
        }

        .section-heading p {
            margin: 0;
            color: var(--muted);
            font-size: .93rem;
            line-height: 1.85;
        }

        .menu-controls {
            margin-bottom: 28px;
            padding: 22px;
            background: var(--cream);
            border: 1px solid var(--line);
            border-radius: 22px;
        }

        .search-box {
            position: relative;
            width: min(100%, 520px);
            margin: 0 auto 20px;
        }

        .search-box > i {
            position: absolute;
            top: 50%;
            left: 17px;
            color: var(--brand);
            font-size: 1rem;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-box input {
            width: 100%;
            min-height: 49px;
            padding: 11px 48px 11px 45px;
            color: var(--ink);
            background: #fff;
            border: 1px solid #eadbd5;
            border-radius: 999px;
            outline: none;
            font-size: .86rem;
        }

        .search-box input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(201, 79, 84, .12);
        }

        .search-clear {
            position: absolute;
            top: 50%;
            right: 9px;
            display: grid;
            width: 33px;
            height: 33px;
            place-items: center;
            color: #766a66;
            background: transparent;
            border: 0;
            border-radius: 50%;
            transform: translateY(-50%);
        }

        .search-clear:hover { color: var(--brand-dark); background: var(--cream-2); }

        .category-filter {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .category-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            min-height: 39px;
            padding: 8px 15px;
            color: #6d5e5b;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 800;
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .category-btn:hover,
        .category-btn.is-active,
        .category-btn[aria-pressed="true"] {
            color: #fff;
            background: var(--brand);
            border-color: var(--brand);
        }

        .category-btn:active { transform: scale(.97); }

        .menu-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 13px;
            margin-bottom: 28px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--line);
        }

        .menu-count {
            color: var(--muted);
            font-size: .82rem;
        }

        .menu-count strong { color: var(--brand-dark); }

        .toolbar-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
        }

        .sort-select {
            min-width: 175px;
            min-height: 40px;
            padding: 7px 35px 7px 12px;
            color: #554946;
            background-color: #fff;
            border: 1px solid #eadbd5;
            border-radius: 12px;
            font-size: .78rem;
        }

        .sort-select:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(201, 79, 84, .12);
        }

        .reset-btn {
            min-height: 39px;
            padding: 7px 13px;
            color: #6d5e5b;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 999px;
            font-size: .76rem;
            font-weight: 800;
        }

        .reset-btn:hover { color: var(--brand-dark); background: var(--cream-2); }

        .category-section { margin-bottom: 48px; }
        .category-section:last-child { margin-bottom: 0; }

        .category-heading-row {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 21px;
        }

        .category-heading {
            margin: 0;
            color: var(--brand-deep);
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -.035em;
        }

        .category-line {
            width: 48px;
            height: 4px;
            margin-top: 9px;
            background: var(--yellow);
            border-radius: 99px;
        }

        .category-description {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: .79rem;
        }

        .category-total {
            color: #8a7b76;
            font-size: .74rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .product-item[hidden],
        .category-section[hidden],
        [hidden] { display: none !important; }

        .food-card {
            height: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid #f1e9e5;
            border-radius: 21px;
            box-shadow: 0 8px 24px rgba(64, 35, 30, .045);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .food-card:hover {
            border-color: #e9c7c4;
            box-shadow: var(--shadow);
            transform: translateY(-5px);
        }

        .food-image-wrapper {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1.38 / 1;
            background: var(--cream-2);
        }

        .food-image {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .food-card:hover .food-image { transform: scale(1.055); }

        .image-fallback {
            display: grid;
            width: 100%;
            height: 100%;
            place-items: center;
            color: var(--brand);
            background:
                radial-gradient(circle at 30% 20%, rgba(255,255,255,.9), transparent 34%),
                var(--cream-2);
            font-size: 3.4rem;
        }

        .food-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            max-width: calc(100% - 62px);
            overflow: hidden;
            padding: 6px 10px;
            color: var(--brand-deep);
            background: rgba(255, 255, 255, .94);
            border-radius: 999px;
            font-size: .65rem;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .favorite-btn {
            position: absolute;
            top: 11px;
            right: 11px;
            z-index: 2;
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            color: var(--brand-dark);
            background: #fff;
            border: 0;
            border-radius: 50%;
            box-shadow: 0 3px 12px rgba(0,0,0,.12);
            transition: color .2s ease, background .2s ease, transform .2s ease;
        }

        .favorite-btn:hover,
        .favorite-btn.is-favorite {
            color: #fff;
            background: var(--brand-dark);
        }

        .favorite-btn:active { transform: scale(.94); }

        .food-card-body {
            display: flex;
            min-height: 190px;
            flex-direction: column;
            padding: 17px;
        }

        .food-title {
            margin: 0 0 7px;
            color: var(--ink);
            font-size: .96rem;
            font-weight: 800;
            letter-spacing: -.02em;
            line-height: 1.4;
        }

        .food-description {
            display: -webkit-box;
            min-height: 42px;
            margin: 0 0 15px;
            overflow: hidden;
            color: var(--muted);
            font-size: .75rem;
            line-height: 1.65;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .food-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: auto;
            padding-top: 13px;
            border-top: 1px solid #f2eeee;
        }

        .food-price {
            color: var(--brand-dark);
            font-size: .96rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .detail-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 35px;
            padding: 7px 11px;
            color: var(--brand-dark);
            background: var(--cream-2);
            border: 1px solid #f1dada;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 800;
            white-space: nowrap;
            transition: color .2s ease, background .2s ease, border-color .2s ease;
        }

        .detail-btn:hover {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
        }

        .empty-state {
            padding: 55px 20px;
            color: var(--muted);
            background: var(--cream);
            border: 1px dashed #e7cbc5;
            border-radius: 22px;
            text-align: center;
        }

        .empty-state > i {
            display: block;
            margin-bottom: 12px;
            color: var(--brand);
            font-size: 2.7rem;
        }

        .empty-state h3 {
            margin-bottom: 7px;
            color: var(--brand-deep);
            font-size: 1.05rem;
            font-weight: 800;
        }

        .empty-state p {
            margin: 0;
            font-size: .82rem;
        }

        .site-footer {
            padding: 52px 0 20px;
            color: rgba(255, 255, 255, .78);
            background: #722a30;
        }

        .footer-brand {
            display: inline-block;
            margin-bottom: 13px;
            color: #fff;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .footer-brand span { color: var(--yellow); }

        .footer-copy {
            max-width: 360px;
            color: rgba(255, 255, 255, .68);
            font-size: .81rem;
            line-height: 1.8;
        }

        .footer-title {
            margin-bottom: 15px;
            color: #fff;
            font-size: .9rem;
            font-weight: 800;
        }

        .footer-link {
            display: block;
            width: fit-content;
            margin-bottom: 9px;
            color: rgba(255, 255, 255, .7);
            font-size: .79rem;
            transition: color .2s ease;
        }

        .footer-link:hover { color: var(--yellow); }

        .footer-address {
            color: rgba(255, 255, 255, .7);
            font-size: .78rem;
            line-height: 1.8;
        }

        .footer-bottom {
            margin-top: 30px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, .15);
            color: rgba(255, 255, 255, .55);
            text-align: center;
            font-size: .71rem;
        }

        .product-modal .modal-content {
            overflow: hidden;
            border: 0;
            border-radius: 23px;
            box-shadow: var(--shadow);
        }

        .product-modal .modal-header { border: 0; }

        .modal-product-media {
            position: relative;
            height: 260px;
            overflow: hidden;
            background: var(--cream-2);
        }

        .modal-product-media img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .modal-product-media .image-fallback {
            position: absolute;
            inset: 0;
            font-size: 4rem;
        }

        .modal-product-content { padding: 23px; }

        .modal-category {
            display: inline-block;
            margin-bottom: 7px;
            color: var(--brand-dark);
            font-size: .72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .modal-product-title {
            margin: 0 0 9px;
            color: var(--brand-deep);
            font-size: 1.25rem;
            font-weight: 800;
        }

        .modal-description {
            margin-bottom: 16px;
            color: var(--muted);
            font-size: .85rem;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .modal-product-price {
            color: var(--brand-dark);
            font-size: 1.25rem;
            font-weight: 800;
        }

        .modal-favorite {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 17px;
            padding: 9px 14px;
            color: var(--brand-dark);
            background: var(--cream-2);
            border: 1px solid #f1dada;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 800;
        }

        .modal-favorite:hover,
        .modal-favorite.is-favorite {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
        }

        .toast-container { z-index: 1080; bottom: 78px !important; }

        .back-to-top {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 1025;
            display: grid;
            width: 47px;
            height: 47px;
            place-items: center;
            color: #fff;
            background: var(--brand-dark);
            border: 0;
            border-radius: 50%;
            box-shadow: 0 8px 22px rgba(92, 35, 39, .25);
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity .2s ease, visibility .2s ease, transform .2s ease;
        }

        .back-to-top.is-visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover { background: var(--brand-deep); }

        :focus-visible {
            outline: 3px solid rgba(247, 211, 109, .95);
            outline-offset: 3px;
        }

        @media (max-width: 991.98px) {
            .site-navbar { padding: 10px 0; }
            .navbar-collapse { padding: 14px 0 5px; }
            .navbar-nav { gap: 2px; }
            .navbar-nav .nav-link { padding: 10px 12px !important; }
            .navbar-action { margin-top: 10px; }
            .hero-visual { min-height: 315px; }
            .hero-image-frame { width: min(78%, 330px); }
            .hero-note { left: 3%; top: 18px; }
            .hero-sticker { right: 4%; bottom: 10px; }
        }

        @media (max-width: 767.98px) {
            html { scroll-padding-top: 82px; }
            .announcement { font-size: .69rem; }
            .hero-wrap { padding: 16px 0 34px; }
            .menu-hero { padding: 34px 23px 25px; border-radius: 25px; }
            .hero-title { font-size: clamp(2.25rem, 10vw, 3.2rem); }
            .hero-visual { min-height: 285px; margin-top: 12px; }
            .hero-image-frame { width: min(76%, 285px); }
            .hero-note { left: 0; top: 15px; padding: 9px 12px; font-size: .67rem; }
            .hero-sticker { right: 0; bottom: 5px; width: 90px; height: 90px; border-width: 5px; }
            .hero-sticker strong { font-size: 1.05rem; }
            .hero-sticker span { font-size: .53rem; }
            .menu-section { padding: 54px 0 60px; border-radius: 25px 25px 0 0; }
            .menu-controls { padding: 17px; }
            .category-filter { justify-content: flex-start; flex-wrap: nowrap; overflow-x: auto; padding: 2px 2px 8px; scrollbar-width: thin; }
            .category-btn { flex: 0 0 auto; }
            .menu-toolbar { align-items: flex-start; }
            .toolbar-actions { width: 100%; }
            .sort-select { flex: 1; min-width: 125px; }
            .category-heading { font-size: 1.18rem; }
            .food-card-body { min-height: 180px; padding: 14px; }
            .food-title { font-size: .87rem; }
            .food-price { font-size: .84rem; }
            .detail-btn { padding: 7px 9px; font-size: .65rem; }
            .modal-product-media { height: 215px; }
            .back-to-top { right: 15px; bottom: 15px; }
        }

        @media (max-width: 400px) {
            .food-card-body { min-height: 190px; padding: 12px; }
            .food-bottom { align-items: flex-start; flex-direction: column; }
            .detail-btn { width: 100%; }
            .hero-actions > a { width: 100%; }
        }


        /* ANIMASI MENU: ringan, konsisten dengan halaman beranda. */
        @keyframes sabana-menu-enter {
            from { opacity: 0; translate: 0 18px; }
            to { opacity: 1; translate: 0 0; }
        }

        @keyframes sabana-menu-hero {
            from { opacity: 0; scale: .92; translate: 0 14px; }
            to { opacity: 1; scale: 1; translate: 0 0; }
        }

        @keyframes sabana-menu-float {
            0%, 100% { translate: 0 0; }
            50% { translate: 0 -8px; }
        }

        @keyframes sabana-heart-pop {
            0%, 100% { scale: 1; }
            40% { scale: 1.25; }
            70% { scale: .94; }
        }

        @media (prefers-reduced-motion: no-preference) {
            .hero-copy > .eyebrow,
            .hero-copy > .hero-title,
            .hero-copy > .hero-subtitle,
            .hero-copy > .hero-actions {
                animation: sabana-menu-enter .65s cubic-bezier(.22,1,.36,1) backwards;
            }
            .hero-copy > .hero-title { animation-delay: .10s; }
            .hero-copy > .hero-subtitle { animation-delay: .20s; }
            .hero-copy > .hero-actions { animation-delay: .30s; }
            .hero-visual {
                animation: sabana-menu-hero .85s cubic-bezier(.22,1,.36,1) .15s backwards;
            }
            .hero-note { animation: sabana-menu-float 2s ease-in-out 1s 2; }
            .hero-sticker { animation: sabana-menu-float 1.9s ease-in-out 1.2s 2; }
            .favorite-btn.is-favorite i,
            .modal-favorite.is-favorite i { animation: sabana-heart-pop .38s ease-out; }
            .product-modal.show .modal-product-content {
                animation: sabana-menu-enter .35s cubic-bezier(.22,1,.36,1);
            }
            .empty-state:not([hidden]) { animation: sabana-menu-enter .35s ease-out; }
            .search-box input, .sort-select, .reset-btn {
                transition: border-color .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
            }
            .btn-brand i, .btn-outline-brand i, .detail-btn i, .footer-link, .brand-mark {
                transition: translate .22s ease, rotate .22s ease, scale .22s ease, color .2s ease;
            }
            .btn-brand:active, .btn-outline-brand:active, .detail-btn:active { scale: .97; }
            @media (hover: hover) and (pointer: fine) {
                .btn-brand:hover i, .btn-outline-brand:hover i, .detail-btn:hover i { translate: 3px 0; }
                .navbar-brand:hover .brand-mark { scale: 1.08; rotate: 8deg; }
                .footer-link:hover { translate: 3px 0; }
            }
        }

        /* Jaga harga dan tombol detail agar tidak bertumpuk pada layar sempit. */
        .food-title { overflow-wrap: anywhere; }
        .food-bottom { flex-wrap: wrap; }
        @media (max-width: 575.98px) {
            .food-bottom { align-items: flex-start; flex-direction: column; }
            .detail-btn { width: 100%; }
            .food-price { white-space: normal; overflow-wrap: anywhere; }
        }

        @media print {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            body > header { position: static; }
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <div class="announcement">
        Selamat datang di Sabana Fried Chicken.
        <a href="{{ route('home') }}#kemitraan">Kenali Sabana <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>

    <header>
        <nav class="navbar navbar-expand-lg site-navbar" aria-label="Navigasi utama">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}" aria-label="Sabana, kembali ke beranda">
                    <span class="brand-mark" aria-hidden="true"><i class="bi bi-fire"></i></span>
                    Sabana<span class="brand-dot">.</span>
                </a>

                <button class="navbar-toggler border-0 shadow-none" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainNavigation"
                        aria-controls="mainNavigation" aria-expanded="false"
                        aria-label="Buka navigasi">
                    <i class="bi bi-list fs-2" aria-hidden="true"></i>
                </button>

                <div class="collapse navbar-collapse" id="mainNavigation">
                    <ul class="navbar-nav mx-auto my-3 my-lg-0">
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{ route('menu') }}" aria-current="page">Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Kami</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kemitraan">Kemitraan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#hubungi">Hubungi Kami</a></li>
                    </ul>

                    <div class="navbar-action d-flex justify-content-lg-end">
                        <a href="{{ route('dashboard') }}" class="btn-brand">
                            <i class="bi bi-person-circle" aria-hidden="true"></i>
                            Login
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main id="konten-utama" tabindex="-1">
        <section class="hero-wrap" aria-labelledby="hero-title">
            <div class="container">
                <div class="menu-hero">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6">
                            <div class="hero-copy">
                                <span class="eyebrow">Pilihan menu Sabana</span>
                                <h1 class="hero-title" id="hero-title">Temukan menu <span>favoritmu.</span></h1>
                                <p class="hero-subtitle">
                                    Dari ayam goreng hingga pilihan menu pendamping, jelajahi sajian
                                    Sabana yang cocok untuk menemani waktu makan bersama.
                                </p>
                                <div class="hero-actions">
                                    <a href="#daftar-menu" class="btn-brand">
                                        Lihat Daftar Menu <i class="bi bi-arrow-down" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('home') }}" class="btn-outline-brand">
                                        Kembali ke Beranda <i class="bi bi-house" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="hero-visual" aria-label="Ilustrasi sajian ayam goreng">
                                <div class="hero-image-frame">
                                    <img
                                        src="https://images.unsplash.com/photo-1562967914-608f82629710?q=85&w=900&auto=format&fit=crop"
                                        alt="Ilustrasi hidangan ayam goreng crispy"
                                        fetchpriority="high">
                                </div>
                                <div class="hero-note">
                                    <i class="bi bi-heart-fill" aria-hidden="true"></i>
                                    Pilihan untuk momen bersama
                                </div>
                                <div class="hero-sticker" aria-label="Sabana sejak 2006">
                                    <strong>Sejak</strong>
                                    <strong>2006</strong>
                                    <span>Sabana</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="menu-section" id="daftar-menu" aria-labelledby="menu-title">
            <div class="container">
                <div class="section-heading">
                    <span class="eyebrow">Menu pilihan</span>
                    <h2 id="menu-title">Daftar Menu Sabana</h2>
                    <p>
                        Cari menu berdasarkan nama, pilih kategori, atau urutkan berdasarkan harga.
                        Simpan produk yang Anda sukai ke daftar favorit.
                    </p>
                </div>

                <div class="menu-controls">
                    <div class="search-box">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <label class="visually-hidden" for="searchMenu">Cari menu favorit</label>
                        <input
                            type="search"
                            id="searchMenu"
                            placeholder="Cari nama menu atau deskripsi..."
                            autocomplete="off"
                            aria-controls="menuContainer">
                        <button type="button" id="clearSearch" class="search-clear" aria-label="Hapus pencarian" hidden>
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="category-filter" role="group" aria-label="Filter kategori menu">
                        <button type="button" class="category-btn is-active"
                                data-category-filter="all" aria-pressed="true">
                            <i class="bi bi-grid-fill" aria-hidden="true"></i>
                            Semua Menu
                        </button>

                        @foreach($categories as $category)
                            @if($category->products->isNotEmpty())
                                <button type="button" class="category-btn"
                                        data-category-filter="{{ $category->id }}" aria-pressed="false">
                                    {{ $category->category_name }}
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="menu-toolbar">
                    <div class="menu-count" id="menuCount" role="status" aria-live="polite">
                        Menyiapkan daftar menu...
                    </div>

                    <div class="toolbar-actions">
                        <button type="button" id="favoriteFilter" class="category-btn" aria-pressed="false">
                            <i class="bi bi-heart" aria-hidden="true"></i>
                            Favorit (<span id="favoriteCount">0</span>)
                        </button>

                        <label class="visually-hidden" for="sortMenu">Urutkan menu dalam setiap kategori</label>
                        <select id="sortMenu" class="sort-select" title="Pengurutan berlaku dalam setiap kategori">
                            <option value="default">Urutan awal kategori</option>
                            <option value="price-asc">Harga terendah</option>
                            <option value="price-desc">Harga tertinggi</option>
                            <option value="name-asc">Nama A–Z</option>
                            <option value="name-desc">Nama Z–A</option>
                        </select>

                        <button type="button" id="resetFilters" class="reset-btn">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                            Reset
                        </button>
                    </div>
                </div>

                <div id="menuContainer">
                    @foreach($categories as $category)
                        @if($category->products->isNotEmpty())
                            <section class="category-section"
                                     data-category-section="{{ $category->id }}"
                                     aria-labelledby="category-title-{{ $category->id }}">
                                <div class="category-heading-row">
                                    <div>
                                        <h3 class="category-heading" id="category-title-{{ $category->id }}">
                                            {{ $category->category_name }}
                                        </h3>
                                        <div class="category-line"></div>

                                        @if($category->description)
                                            <p class="category-description">{{ $category->description }}</p>
                                        @endif
                                    </div>

                                    <span class="category-total">
                                        {{ $category->products->count() }} produk
                                    </span>
                                </div>

                                <div class="row g-3 g-md-4 product-grid">
                                    @foreach($category->products as $product)
                                        <div
                                            class="col-6 col-md-4 col-xl-3 product-item"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->product_name }}"
                                            data-description="{{ $product->description ?? '' }}"
                                            data-price="{{ (float) $product->price }}"
                                            data-category-name="{{ $category->category_name }}">

                                            <article class="food-card">
                                                <div class="food-image-wrapper">
                                                    @if($product->image)
                                                        <img
                                                            src="{{ asset('storage/' . $product->image) }}"
                                                            alt="{{ $product->product_name }}"
                                                            class="food-image"
                                                            loading="lazy">
                                                        <div class="image-fallback d-none" aria-hidden="true">
                                                            <i class="bi bi-egg-fried"></i>
                                                        </div>
                                                    @else
                                                        <div class="image-fallback" aria-hidden="true">
                                                            <i class="bi bi-egg-fried"></i>
                                                        </div>
                                                    @endif

                                                    <span class="food-badge">{{ $category->category_name }}</span>

                                                    <button
                                                        type="button"
                                                        class="favorite-btn"
                                                        aria-pressed="false"
                                                        aria-label="Tambahkan {{ $product->product_name }} ke favorit"
                                                        title="Simpan ke favorit">
                                                        <i class="bi bi-heart" aria-hidden="true"></i>
                                                    </button>
                                                </div>

                                                <div class="food-card-body">
                                                    <h4 class="food-title">{{ $product->product_name }}</h4>

                                                    <p class="food-description">
                                                        {{ $product->description
                                                            ? \Illuminate\Support\Str::limit($product->description, 90)
                                                            : 'Menu pilihan Sabana Fried Chicken.' }}
                                                    </p>

                                                    <div class="food-bottom">
                                                        <span class="food-price">
                                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                                        </span>

                                                        <button type="button" class="detail-btn">
                                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                                            Detail
                                                        </button>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    @endforeach
                </div>

                <div id="emptyCatalog" class="empty-state" hidden>
                    <i class="bi bi-basket" aria-hidden="true"></i>
                    <h3>Menu Belum Tersedia</h3>
                    <p>Belum ada produk yang ditampilkan saat ini. Silakan periksa kembali nanti.</p>
                </div>

                <div id="noResults" class="empty-state" hidden>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <h3 id="noResultsTitle">Menu Tidak Ditemukan</h3>
                    <p id="noResultsText">Coba gunakan kata kunci atau kategori yang berbeda.</p>
                    <button type="button" id="emptyReset" class="btn-outline-brand mt-3">
                        <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        Tampilkan Semua Menu
                    </button>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <a href="{{ route('home') }}" class="footer-brand">Sabana<span>.</span></a>
                    <p class="footer-copy">
                        Sabana Fried Chicken menghadirkan pilihan ayam goreng dan menu untuk
                        menemani momen makan bersama keluarga Indonesia.
                    </p>
                </div>

                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">Jelajahi</h2>
                    <a href="{{ route('home') }}" class="footer-link">Beranda</a>
                    <a href="{{ route('menu') }}" class="footer-link">Menu</a>
                    <a href="{{ route('home') }}#tentang" class="footer-link">Tentang Kami</a>
                    <a href="{{ route('home') }}#kemitraan" class="footer-link">Kemitraan</a>
                </div>

                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">Bantuan</h2>
                    <a href="{{ route('home') }}#faq" class="footer-link">FAQ</a>
                    <a href="{{ route('home') }}#hubungi" class="footer-link">Hubungi Kami</a>
                    <a href="https://sabana.co.id/" class="footer-link" target="_blank" rel="noopener noreferrer">Website Resmi</a>
                </div>

                <div class="col-lg-4">
                    <h2 class="footer-title">Informasi Outlet</h2>
                    <p class="footer-address">
                        <i class="bi bi-geo-alt-fill me-1" aria-hidden="true"></i>
                        Minangkabau, Jakarta Selatan
                    </p>
                    <p class="footer-address">
                        <i class="bi bi-clock me-1" aria-hidden="true"></i>
                        Informasi jam operasional dapat dikonfirmasi langsung kepada outlet.
                    </p>
                    <a href="https://sabana.co.id/" class="footer-link" target="_blank" rel="noopener noreferrer">
                        Kunjungi kanal resmi <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} Sabana Fried Chicken.
                Dikembangkan oleh Kelompok 5 Sistem Informasi Telkom University.
            </div>
        </div>
    </footer>

    <div class="modal fade product-modal" id="productModal" tabindex="-1"
         aria-labelledby="modalProductName" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-category" id="modalCategory"></span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-product-media">
                    <img id="modalImage" class="d-none" alt="">
                    <div id="modalPlaceholder" class="image-fallback" aria-hidden="true">
                        <i class="bi bi-egg-fried"></i>
                    </div>
                </div>

                <div class="modal-product-content">
                    <h2 class="modal-product-title" id="modalProductName"></h2>
                    <p class="modal-description" id="modalDescription"></p>
                    <div class="modal-product-price" id="modalPrice"></div>

                    <button type="button" id="modalFavorite" class="modal-favorite" aria-pressed="false">
                        <i class="bi bi-heart" aria-hidden="true"></i>
                        Tambahkan ke Favorit
                    </button>

                    <p class="small text-muted mt-3 mb-0">
                        Harga dan ketersediaan produk dapat berubah sesuai outlet.
                        Silakan konfirmasi langsung kepada outlet terkait.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed end-0 p-3">
        <div id="favoriteToast" class="toast border-0" role="status" aria-live="polite" aria-atomic="true">
            <div class="toast-header">
                <i class="bi bi-heart-fill text-danger me-2" aria-hidden="true"></i>
                <strong class="me-auto">Sabana</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
            <div class="toast-body" id="toastMessage"></div>
        </div>
    </div>

    <div id="favoriteStatus" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true"></div>

    <button type="button" id="backToTop" class="back-to-top" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            "use strict";

            const $ = (id) => document.getElementById(id);
            const search = $("searchMenu");
            const sort = $("sortMenu");
            const categoryButtons = [...document.querySelectorAll("[data-category-filter]")];
            const categorySections = [...document.querySelectorAll("[data-category-section]")];
            const products = [...document.querySelectorAll(".product-item")];
            const navbar = document.querySelector(".site-navbar");
            const navCollapse = $("mainNavigation");
            const backToTop = $("backToTop");
            const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
            const storageKey = "sabana.menu.favorites.v2";
            const currency = new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                maximumFractionDigits: 0
            });
            const collator = new Intl.Collator("id", { sensitivity: "base", numeric: true });
            const originalOrder = new Map(products.map((product, index) => [product, index]));

            // Efek muncul saat masuk viewport, tanpa menyembunyikan konten terlebih dahulu.
            const runningAnimations = new Map();
            let catalogReady = false;
            const inViewport = (element) => {
                if (!element.getClientRects().length) return false;
                const rect = element.getBoundingClientRect();
                return rect.bottom > 0 && rect.top < window.innerHeight;
            };

            function enterMotion(element, delay = 0, distance = 16) {
                if (!element || reduceMotion.matches || typeof element.animate !== "function"
                    || element.matches(":focus-within") || !inViewport(element)) return;
                runningAnimations.get(element)?.cancel();
                const animation = element.animate(
                    [{ opacity: .22, transform: "translateY(" + distance + "px)" },
                     { opacity: 1, transform: "translateY(0)" }],
                    { duration: 440, delay: Math.min(delay, 200),
                      easing: "cubic-bezier(.22,1,.36,1)", fill: "backwards" }
                );
                runningAnimations.set(element, animation);
                const cleanup = () => {
                    if (runningAnimations.get(element) === animation) runningAnimations.delete(element);
                };
                animation.addEventListener("finish", cleanup, { once: true });
                animation.addEventListener("cancel", cleanup, { once: true });
            }

            let scrollObserver;
            function initScrollMotion() {
                if (reduceMotion.matches || !("IntersectionObserver" in window)) return;
                scrollObserver = new IntersectionObserver((entries) => {
                    let index = 0;
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) return;
                        scrollObserver.unobserve(entry.target);
                        if (!runningAnimations.has(entry.target)) enterMotion(entry.target, index++ * 45);
                    });
                }, { threshold: 0.08 });
                document.querySelectorAll(".section-heading, .menu-controls, .menu-toolbar, .category-heading-row, .product-item, .site-footer .row > div")
                    .forEach((element) => {
                        scrollObserver.observe(element);
                        element.addEventListener("focusin", () => {
                            scrollObserver.unobserve(element);
                            runningAnimations.get(element)?.cancel();
                        });
                    });
            }

            reduceMotion.addEventListener?.("change", (event) => {
                if (event.matches) {
                    scrollObserver?.disconnect();
                    runningAnimations.forEach((animation) => animation.cancel());
                    runningAnimations.clear();
                }
            });


            let selectedCategory = "all";
            let favoritesOnly = false;
            let favorites = new Set();
            let activeProduct = null;
            let modalTrigger = null;
            let storageAvailable = true;

            try {
                const savedFavorites = JSON.parse(localStorage.getItem(storageKey) || "[]");
                if (Array.isArray(savedFavorites)) {
                    favorites = new Set(savedFavorites.map(String));
                }
            } catch (error) {
                storageAvailable = false;
            }

            const productModalElement = $("productModal");
            const productModal = window.bootstrap
                ? window.bootstrap.Modal.getOrCreateInstance(productModalElement)
                : null;
            const favoriteToast = window.bootstrap
                ? window.bootstrap.Toast.getOrCreateInstance($("favoriteToast"), { delay: 2500 })
                : null;

            // Tampilkan placeholder jika gambar produk tidak ditemukan.
            document.querySelectorAll(".food-image").forEach((image) => {
                const showFallback = () => {
                    image.classList.add("d-none");
                    const fallback = image.parentElement.querySelector(".image-fallback");
                    fallback?.classList.remove("d-none");
                    image.dataset.failed = "true";
                };
                image.addEventListener("error", showFallback, { once: true });
                if (image.complete && image.naturalWidth === 0) showFallback();
            });

            // Navbar sticky dan tombol kembali ke atas.
            const handleScroll = () => {
                navbar?.classList.toggle("is-scrolled", window.scrollY > 12);
                backToTop?.classList.toggle("is-visible", window.scrollY > 420);
            };

            window.addEventListener("scroll", handleScroll, { passive: true });
            handleScroll();

            backToTop?.addEventListener("click", () => {
                window.scrollTo({
                    top: 0,
                    behavior: reduceMotion.matches ? "auto" : "smooth"
                });
            });

            // Tutup navigasi mobile setelah memilih tautan dalam halaman.
            document.querySelectorAll('.navbar-nav a[href*="#"]').forEach((link) => {
                link.addEventListener("click", () => {
                    if (window.bootstrap && navCollapse?.classList.contains("show")) {
                        window.bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                    }
                });
            });

            const normalize = (value) => String(value || "").toLocaleLowerCase("id-ID").trim();

            function updateFavoriteButtons() {
                let favoriteCount = 0;

                products.forEach((product) => {
                    const isFavorite = favorites.has(product.dataset.id);
                    const button = product.querySelector(".favorite-btn");

                    if (isFavorite) favoriteCount += 1;

                    if (button) {
                        button.classList.toggle("is-favorite", isFavorite);
                        button.setAttribute("aria-pressed", String(isFavorite));
                        button.setAttribute(
                            "aria-label",
                            `${isFavorite ? "Hapus" : "Tambahkan"} ${product.dataset.name} ${isFavorite ? "dari" : "ke"} favorit`
                        );
                        button.title = isFavorite ? "Hapus dari favorit" : "Simpan ke favorit";
                        const icon = button.querySelector("i");
                        if (icon) icon.className = isFavorite ? "bi bi-heart-fill" : "bi bi-heart";
                    }
                });

                $("favoriteCount").textContent = favoriteCount;
                $("favoriteFilter").classList.toggle("is-active", favoritesOnly);
                $("favoriteFilter").setAttribute("aria-pressed", String(favoritesOnly));

                const filterIcon = $("favoriteFilter").querySelector("i");
                if (filterIcon) {
                    filterIcon.className = favoritesOnly ? "bi bi-heart-fill" : "bi bi-heart";
                }

                updateModalFavoriteButton();
            }

            function updateModalFavoriteButton() {
                if (!activeProduct) return;

                const isFavorite = favorites.has(activeProduct.dataset.id);
                const button = $("modalFavorite");
                button.classList.toggle("is-favorite", isFavorite);
                button.setAttribute("aria-pressed", String(isFavorite));
                button.innerHTML = isFavorite
                    ? '<i class="bi bi-heart-fill" aria-hidden="true"></i> Hapus dari Favorit'
                    : '<i class="bi bi-heart" aria-hidden="true"></i> Tambahkan ke Favorit';
            }

            function updateCatalog() {
                const keywords = normalize(search.value).split(/\s+/).filter(Boolean);
                let visibleCount = 0;
                const newlyVisible = [];

                $("clearSearch").hidden = search.value.length === 0;

                categorySections.forEach((section) => {
                    const sectionMatches = selectedCategory === "all"
                        || section.dataset.categorySection === selectedCategory;
                    let sectionVisibleCount = 0;

                    section.querySelectorAll(".product-item").forEach((product) => {
                        const searchableText = normalize([
                            product.dataset.name,
                            product.dataset.description,
                            product.dataset.categoryName
                        ].join(" "));

                        const matchesSearch = keywords.every((word) => searchableText.includes(word));
                        const matchesFavorite = !favoritesOnly || favorites.has(product.dataset.id);
                        const isVisible = sectionMatches && matchesSearch && matchesFavorite;

                        const wasHidden = product.hidden || section.hidden;
                        product.hidden = !isVisible;
                        if (!isVisible) runningAnimations.get(product)?.cancel();

                        if (isVisible) {
                            if (wasHidden) newlyVisible.push(product);
                            sectionVisibleCount += 1;
                            visibleCount += 1;
                        }
                    });

                    section.hidden = sectionVisibleCount === 0;
                    const total = section.querySelectorAll(".product-item").length;
                    const countLabel = section.querySelector(".category-total");
                    if (countLabel) countLabel.textContent = sectionVisibleCount === total
                        ? total + " produk"
                        : sectionVisibleCount + " dari " + total + " produk";
                });

                if (catalogReady) {
                    newlyVisible.filter(inViewport).forEach((item, index) => {
                        scrollObserver?.unobserve(item);
                        enterMotion(item, index * 35, 10);
                    });
                }

                $("menuCount").innerHTML =
                    `Menampilkan <strong>${visibleCount}</strong> dari <strong>${products.length}</strong> menu`;

                $("emptyCatalog").hidden = products.length !== 0;
                $("noResults").hidden = products.length === 0 || visibleCount !== 0;

                if (products.length > 0 && visibleCount === 0) {
                    $("noResultsTitle").textContent = favoritesOnly
                        ? "Belum Ada Favorit yang Cocok"
                        : "Menu Tidak Ditemukan";

                    $("noResultsText").textContent = favoritesOnly
                        ? "Simpan menu dengan ikon hati atau ubah filter pencarian."
                        : "Coba gunakan kata kunci atau kategori yang berbeda.";
                }
            }

            function selectCategory(categoryId) {
                selectedCategory = String(categoryId);

                categoryButtons.forEach((button) => {
                    const isActive = button.dataset.categoryFilter === selectedCategory;
                    button.classList.toggle("is-active", isActive);
                    button.setAttribute("aria-pressed", String(isActive));
                });
            }

            function sortProducts() {
                categorySections.forEach((section) => {
                    const grid = section.querySelector(".product-grid");
                    if (!grid) return;

                    const items = [...grid.querySelectorAll(".product-item")];

                    items.sort((a, b) => {
                        let comparison = 0;

                        switch (sort.value) {
                            case "price-asc":
                                comparison = Number(a.dataset.price) - Number(b.dataset.price);
                                break;
                            case "price-desc":
                                comparison = Number(b.dataset.price) - Number(a.dataset.price);
                                break;
                            case "name-asc":
                                comparison = collator.compare(a.dataset.name, b.dataset.name);
                                break;
                            case "name-desc":
                                comparison = collator.compare(b.dataset.name, a.dataset.name);
                                break;
                            default:
                                comparison = originalOrder.get(a) - originalOrder.get(b);
                        }

                        return comparison || originalOrder.get(a) - originalOrder.get(b);
                    });

                    items.forEach((item) => grid.appendChild(item));
                });

                updateCatalog();
                if (catalogReady) {
                    products.filter((item) => !item.hidden && inViewport(item)).forEach((item, index) => {
                        scrollObserver?.unobserve(item);
                        enterMotion(item, index * 25, 8);
                    });
                }
            }

            function showFavoriteToast(message) {
                $("toastMessage").textContent = message;

                if (favoriteToast) {
                    favoriteToast.show();
                } else {
                    $("favoriteStatus").textContent = message;
                }
            }

            function toggleFavorite(product) {
                const productId = product.dataset.id;
                const isAdding = !favorites.has(productId);

                if (isAdding) {
                    favorites.add(productId);
                } else {
                    favorites.delete(productId);
                }

                try {
                    localStorage.setItem(storageKey, JSON.stringify([...favorites]));
                    storageAvailable = true;
                } catch (error) {
                    storageAvailable = false;
                }

                updateFavoriteButtons();
                const hadFocus = product.contains(document.activeElement);
                updateCatalog();
                if (hadFocus && product.hidden) $("favoriteFilter").focus();

                showFavoriteToast(
                    `${product.dataset.name} ${isAdding ? "ditambahkan ke" : "dihapus dari"} favorit.` +
                    (storageAvailable ? "" : " Perubahan hanya tersimpan selama halaman ini terbuka.")
                );
            }

            function openProductDetail(product, trigger) {
                if (!productModal) {
                    return;
                }

                activeProduct = product;
                modalTrigger = trigger;

                $("modalProductName").textContent = product.dataset.name || "Detail Menu";
                $("modalCategory").textContent = product.dataset.categoryName || "";
                $("modalDescription").textContent =
                    product.dataset.description?.trim() || "Menu pilihan Sabana Fried Chicken.";
                $("modalPrice").textContent = currency.format(Number(product.dataset.price || 0));

                const modalImage = $("modalImage");
                const modalPlaceholder = $("modalPlaceholder");
                const productImage = product.querySelector(".food-image");

                modalImage.classList.add("d-none");
                modalPlaceholder.classList.remove("d-none");
                modalImage.alt = product.dataset.name || "Foto produk";

                if (productImage && productImage.dataset.failed !== "true" && productImage.getAttribute("src")) {
                    modalImage.src = productImage.src;

                    if (modalImage.complete && modalImage.naturalWidth > 0) {
                        modalImage.classList.remove("d-none");
                        modalPlaceholder.classList.add("d-none");
                    }
                } else {
                    modalImage.removeAttribute("src");
                }

                updateModalFavoriteButton();
                productModal.show(trigger);
            }

            $("modalImage").addEventListener("load", () => {
                $("modalImage").classList.remove("d-none");
                $("modalPlaceholder").classList.add("d-none");
            });

            $("modalImage").addEventListener("error", () => {
                $("modalImage").classList.add("d-none");
                $("modalPlaceholder").classList.remove("d-none");
            });

            $("productModal").addEventListener("hidden.bs.modal", () => {
                if (modalTrigger && modalTrigger.isConnected && !modalTrigger.closest("[hidden]")) {
                    modalTrigger.focus();
                } else {
                    $("favoriteFilter").focus();
                }

                modalTrigger = null;
                activeProduct = null;
            });

            // Event untuk tombol favorit dan detail di setiap kartu produk.
            products.forEach((product) => {
                product.querySelector(".favorite-btn")?.addEventListener("click", () => {
                    toggleFavorite(product);
                });

                product.querySelector(".detail-btn")?.addEventListener("click", (event) => {
                    openProductDetail(product, event.currentTarget);
                });
            });

            $("modalFavorite").addEventListener("click", () => {
                if (activeProduct) toggleFavorite(activeProduct);
            });

            // Event filter kategori.
            categoryButtons.forEach((button) => {
                button.addEventListener("click", () => {
                    selectCategory(button.dataset.categoryFilter);
                    updateCatalog();
                });
            });

            // Event pencarian, pengurutan, favorit, dan reset.
            search.addEventListener("input", updateCatalog);

            search.addEventListener("keydown", (event) => {
                if (event.key === "Escape") {
                    search.value = "";
                    updateCatalog();
                }
            });

            $("clearSearch").addEventListener("click", () => {
                search.value = "";
                updateCatalog();
                search.focus();
            });

            sort.addEventListener("change", sortProducts);

            $("favoriteFilter").addEventListener("click", () => {
                favoritesOnly = !favoritesOnly;
                updateFavoriteButtons();
                updateCatalog();
            });

            function resetFilters() {
                search.value = "";
                sort.value = "default";
                favoritesOnly = false;
                selectCategory("all");
                updateFavoriteButtons();
                sortProducts();
            }

            $("resetFilters").addEventListener("click", resetFilters);
            $("emptyReset").addEventListener("click", resetFilters);

            // Inisialisasi tampilan pertama.
            updateFavoriteButtons();
            sortProducts();
            catalogReady = true;
            initScrollMotion();
        });
    </script>
</body>
</html>
