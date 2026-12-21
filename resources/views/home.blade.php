<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#b83e43">
    <meta name="description" content="Jelajahi pilihan menu Sabana Fried Chicken, informasi kemitraan, dan kontak resmi Sabana.">
    <title>Sabana Fried Chicken | Sajian untuk Momen Bersama</title>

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
            --radius-md: 18px;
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
        img { max-width: 100%; }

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
            font-size: .78rem;
            letter-spacing: .02em;
        }

        .announcement a {
            color: var(--yellow);
            font-weight: 800;
            margin-left: 5px;
        }

        body > header { position: sticky; top: 0; z-index: 1030; }
        @supports (overflow: clip) {
            body { overflow-x: clip; }
        }

        .site-navbar {
            position: relative;
            top: 0;
            z-index: 1030;
            padding: 14px 0;
            background: rgba(255, 249, 243, .94);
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
            font-size: .86rem;
            font-weight: 700;
            border-radius: 999px;
            transition: color .2s ease, background .2s ease;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link:focus-visible {
            color: var(--brand-dark);
            background: var(--cream-2);
        }

        .btn-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 11px 21px;
            color: #fff;
            background: var(--brand);
            border: 1px solid var(--brand);
            border-radius: 999px;
            font-size: .88rem;
            font-weight: 800;
            box-shadow: 0 8px 20px rgba(201, 79, 84, .18);
            transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .btn-brand:hover,
        .btn-brand:focus-visible {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(201, 79, 84, .23);
        }

        .btn-outline-brand {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            min-height: 46px;
            padding: 10px 20px;
            color: var(--brand-dark);
            background: transparent;
            border: 1.5px solid rgba(169, 54, 61, .35);
            border-radius: 999px;
            font-size: .88rem;
            font-weight: 800;
            transition: background .2s ease, color .2s ease, transform .2s ease;
        }

        .btn-outline-brand:hover,
        .btn-outline-brand:focus-visible {
            color: #fff;
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            transform: translateY(-2px);
        }

        .hero-wrap { padding: 28px 0 58px; }

        .hero {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: clamp(34px, 6vw, 76px);
            color: #fff;
            background:
                radial-gradient(circle at 85% 15%, rgba(255, 220, 164, .18), transparent 25%),
                linear-gradient(125deg, #8f3037 0%, #bd454b 53%, #d76562 100%);
            border-radius: 34px;
            box-shadow: 0 24px 60px rgba(122, 43, 49, .17);
        }

        .hero::before,
        .hero::after {
            position: absolute;
            z-index: -1;
            content: "";
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50%;
        }

        .hero::before {
            width: 430px;
            height: 430px;
            right: -145px;
            top: -190px;
        }

        .hero::after {
            width: 300px;
            height: 300px;
            right: -78px;
            bottom: -190px;
        }

        .hero-copy { position: relative; z-index: 2; }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 17px;
            color: var(--brand-dark);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .hero .eyebrow {
            color: var(--yellow);
        }

        .eyebrow::before {
            width: 25px;
            height: 2px;
            background: currentColor;
            content: "";
        }

        .hero h1 {
            max-width: 620px;
            margin: 0 0 19px;
            font-size: clamp(2.35rem, 5vw, 4.5rem);
            font-weight: 800;
            letter-spacing: -.055em;
            line-height: 1.08;
        }

        .hero h1 span { color: var(--yellow); }

        .hero-copy p {
            max-width: 520px;
            margin-bottom: 27px;
            color: rgba(255, 255, 255, .86);
            font-size: clamp(.96rem, 1.4vw, 1.08rem);
            line-height: 1.8;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero .btn-brand {
            color: var(--brand-deep);
            background: var(--yellow);
            border-color: var(--yellow);
            box-shadow: 0 8px 20px rgba(44, 20, 20, .12);
        }

        .hero .btn-brand:hover {
            color: var(--brand-deep);
            background: #ffe08a;
            border-color: #ffe08a;
        }

        .hero .btn-outline-brand {
            color: #fff;
            border-color: rgba(255, 255, 255, .5);
        }

        .hero .btn-outline-brand:hover {
            color: var(--brand-deep);
            background: #fff;
            border-color: #fff;
        }

        .hero-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 390px;
        }

        .hero-image-frame {
            position: relative;
            width: min(100%, 410px);
            aspect-ratio: 1 / 1;
            padding: 12px;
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

        .hero-sticker {
            position: absolute;
            right: 0;
            bottom: 38px;
            display: grid;
            width: 116px;
            height: 116px;
            place-content: center;
            color: var(--brand-deep);
            background: var(--yellow);
            border: 7px solid rgba(255, 255, 255, .92);
            border-radius: 50%;
            text-align: center;
            box-shadow: 0 12px 30px rgba(42, 19, 19, .2);
            transform: rotate(8deg);
        }

        .hero-sticker strong {
            display: block;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 1.35rem;
            line-height: 1.1;
        }

        .hero-sticker span {
            display: block;
            margin-top: 4px;
            font-size: .64rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .hero-note {
            position: absolute;
            left: 0;
            top: 45px;
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 12px 16px;
            color: var(--ink);
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 12px 28px rgba(42, 19, 19, .15);
            font-size: .76rem;
            font-weight: 800;
            transform: rotate(-5deg);
        }

        .hero-note i { color: var(--brand); font-size: 1.15rem; }

        .section-space { padding: 78px 0; }

        .section-heading {
            max-width: 680px;
            margin: 0 auto 34px;
            text-align: center;
        }

        .section-heading .eyebrow { margin-bottom: 10px; }

        .section-heading h2,
        .content-heading {
            margin: 0 0 12px;
            color: var(--brand-deep);
            font-size: clamp(1.8rem, 3.5vw, 2.65rem);
            font-weight: 800;
            letter-spacing: -.045em;
            line-height: 1.2;
        }

        .section-heading p,
        .content-copy {
            margin: 0;
            color: var(--muted);
            font-size: .96rem;
            line-height: 1.85;
        }

        .menu-section { background: #fff; }

        .menu-tools {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 25px;
        }

        .category-list {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
        }

        .category-btn {
            padding: 9px 16px;
            color: #6d5e5b;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 800;
            transition: color .2s ease, background .2s ease, border-color .2s ease;
        }

        .category-btn:hover,
        .category-btn.is-active {
            color: #fff;
            background: var(--brand);
            border-color: var(--brand);
        }

        .menu-search {
            position: relative;
            width: min(100%, 270px);
        }

        .menu-search i {
            position: absolute;
            top: 50%;
            left: 15px;
            color: #9a8984;
            transform: translateY(-50%);
        }

        .menu-search input {
            width: 100%;
            min-height: 43px;
            padding: 9px 14px 9px 41px;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 999px;
            outline: none;
            font-size: .82rem;
        }

        .menu-search input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(201, 79, 84, .12);
        }

        .menu-card {
            height: 100%;
            overflow: hidden;
            background: #fff;
            border: 1px solid #f1e9e5;
            border-radius: 22px;
            box-shadow: 0 8px 24px rgba(64, 35, 30, .045);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .menu-card:hover {
            border-color: #e9c7c4;
            box-shadow: var(--shadow);
            transform: translateY(-5px);
        }

        .menu-image-wrap {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1.45 / 1;
            background: var(--cream-2);
        }

        .menu-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .45s ease;
        }

        .menu-card:hover .menu-image-wrap img { transform: scale(1.055); }

        .menu-tag {
            position: absolute;
            top: 13px;
            left: 13px;
            padding: 6px 11px;
            color: var(--brand-deep);
            background: rgba(255, 249, 243, .94);
            border-radius: 999px;
            font-size: .66rem;
            font-weight: 800;
        }

        [hidden] { display: none !important; }
        .menu-card { display: flex; flex-direction: column; }
        .menu-card-body { padding: 19px; flex: 1; display: flex; flex-direction: column; }
        .menu-card h3 { overflow-wrap: anywhere; }
        .menu-card-bottom { margin-top: auto; flex-wrap: wrap; }
        .menu-image-fallback {
            width: 100%; height: 100%; display: grid; place-items: center;
            color: var(--brand); background: var(--cream-2); font-size: 3rem;
        }
        .menu-tag {
            max-width: calc(100% - 26px); overflow: hidden;
            white-space: nowrap; text-overflow: ellipsis;
        }
        .modal-menu-media {
            height: 230px; background: var(--cream-2); border-radius: 15px; overflow: hidden;
        }
        .modal-menu-media img { height: 100%; width: 100%; object-fit: cover; }
        #productModalDescription { white-space: pre-wrap; overflow-wrap: anywhere; }

        .menu-card h3 {
            margin: 0 0 7px;
            font-size: 1.03rem;
            font-weight: 800;
            letter-spacing: -.02em;
        }

        .menu-card p {
            min-height: 43px;
            margin: 0 0 15px;
            color: var(--muted);
            font-size: .78rem;
            line-height: 1.65;
        }

        .menu-card-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .menu-price {
            color: var(--brand-dark);
            font-size: .98rem;
            font-weight: 800;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 12px;
            color: var(--brand-dark);
            background: var(--cream-2);
            border: 0;
            border-radius: 999px;
            font-size: .74rem;
            font-weight: 800;
            transition: color .2s ease, background .2s ease;
        }

        .btn-detail:hover {
            color: #fff;
            background: var(--brand);
        }

        .menu-empty {
            padding: 35px 15px;
            color: var(--muted);
            background: var(--cream);
            border: 1px dashed #e5c9c4;
            border-radius: 18px;
            text-align: center;
        }

        .menu-empty i {
            display: block;
            margin-bottom: 8px;
            color: var(--brand);
            font-size: 1.8rem;
        }

        .menu-footer {
            margin-top: 30px;
            text-align: center;
        }

        .promise-section { background: var(--cream); }

        .promise-card {
            height: 100%;
            padding: 25px 22px;
            background: #fff;
            border: 1px solid #f2e5df;
            border-radius: 20px;
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .promise-card:hover {
            box-shadow: var(--shadow);
            transform: translateY(-4px);
        }

        .promise-icon {
            display: grid;
            width: 54px;
            height: 54px;
            margin-bottom: 17px;
            place-items: center;
            color: var(--brand-dark);
            background: var(--cream-2);
            border-radius: 17px;
            font-size: 1.45rem;
        }

        .promise-card h3 {
            margin-bottom: 7px;
            font-size: .98rem;
            font-weight: 800;
        }

        .promise-card p {
            margin: 0;
            color: var(--muted);
            font-size: .8rem;
            line-height: 1.75;
        }

        .about-photo {
            position: relative;
            min-height: 390px;
            overflow: hidden;
            background: #f3d8cf;
            border-radius: 28px;
            box-shadow: var(--shadow);
        }

        .about-photo img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .year-badge {
            position: absolute;
            left: 20px;
            bottom: 20px;
            padding: 15px 20px;
            color: var(--brand-deep);
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(30, 15, 15, .15);
        }

        .year-badge strong {
            display: block;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 1.8rem;
            line-height: 1.1;
        }

        .year-badge span {
            font-size: .7rem;
            font-weight: 700;
        }

        .about-copy .content-heading { margin-bottom: 17px; }
        .about-copy .content-copy + .content-copy { margin-top: 12px; }
        .about-copy .btn-brand { margin-top: 23px; }

        .partner-section { background: #fff; }

        .partner-panel {
            position: relative;
            overflow: hidden;
            padding: clamp(28px, 5vw, 55px);
            color: #fff;
            background: linear-gradient(125deg, #7d2931, #c84e54);
            border-radius: 30px;
            box-shadow: 0 20px 45px rgba(125, 41, 49, .15);
        }

        .partner-panel::after {
            position: absolute;
            right: -110px;
            bottom: -190px;
            width: 390px;
            height: 390px;
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .partner-panel .eyebrow { color: var(--yellow); }
        .partner-panel .content-heading { color: #fff; }
        .partner-panel .content-copy { color: rgba(255, 255, 255, .82); }

        .partner-feature {
            position: relative;
            z-index: 1;
            height: 100%;
            padding: 18px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 17px;
        }

        .partner-feature i {
            color: var(--yellow);
            font-size: 1.5rem;
        }

        .partner-feature h3 {
            margin: 9px 0 5px;
            font-size: .9rem;
            font-weight: 800;
        }

        .partner-feature p {
            margin: 0;
            color: rgba(255, 255, 255, .78);
            font-size: .75rem;
            line-height: 1.65;
        }

        .partner-panel .btn-brand {
            margin-top: 22px;
            color: var(--brand-deep);
            background: var(--yellow);
            border-color: var(--yellow);
        }

        .faq-section { background: var(--cream); }

        .faq-list .accordion-item {
            margin-bottom: 11px;
            overflow: hidden;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 15px;
        }

        .faq-list .accordion-button {
            gap: 10px;
            padding: 18px 20px;
            color: var(--ink);
            background: #fff;
            box-shadow: none;
            font-size: .88rem;
            font-weight: 800;
        }

        .faq-list .accordion-button:not(.collapsed) {
            color: var(--brand-dark);
            background: var(--cream-2);
        }

        .faq-list .accordion-button:focus {
            border-color: var(--brand);
            box-shadow: inset 0 0 0 2px rgba(201, 79, 84, .35);
        }

        .faq-list .accordion-body {
            padding: 4px 20px 19px;
            color: var(--muted);
            font-size: .83rem;
            line-height: 1.8;
        }

        .contact-section { background: #fff; }

        .contact-panel {
            height: 100%;
            padding: 27px;
            background: var(--cream);
            border: 1px solid var(--line);
            border-radius: 22px;
        }

        .contact-row {
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .contact-row + .contact-row {
            margin-top: 22px;
            padding-top: 22px;
            border-top: 1px solid var(--line);
        }

        .contact-icon {
            display: grid;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            place-items: center;
            color: var(--brand-dark);
            background: var(--cream-2);
            border-radius: 14px;
            font-size: 1.15rem;
        }

        .contact-row small {
            display: block;
            margin-bottom: 3px;
            color: var(--muted);
            font-size: .72rem;
        }

        .contact-row strong,
        .contact-row a {
            color: var(--ink);
            font-size: .86rem;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .contact-row a:hover { color: var(--brand-dark); }

        .map-frame {
            min-height: 220px;
            overflow: hidden;
            background: var(--cream-2);
            border: 1px solid var(--line);
            border-radius: 20px;
        }

        .map-frame img {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .site-footer {
            padding: 55px 0 20px;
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
            font-size: .82rem;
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
            font-size: .8rem;
            transition: color .2s ease;
        }

        .footer-link:hover { color: var(--yellow); }

        .footer-address {
            color: rgba(255, 255, 255, .7);
            font-size: .78rem;
            line-height: 1.8;
        }

        .footer-bottom {
            margin-top: 32px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, .15);
            color: rgba(255, 255, 255, .55);
            text-align: center;
            font-size: .72rem;
        }

        .back-to-top {
            position: fixed;
            right: 22px;
            bottom: 22px;
            z-index: 1020;
            display: grid;
            width: 48px;
            height: 48px;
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

        .product-modal .modal-content {
            overflow: hidden;
            border: 0;
            border-radius: 22px;
            box-shadow: var(--shadow);
        }

        .product-modal .modal-header { border: 0; }
        .product-modal .modal-body { padding-top: 0; }
        .product-modal img {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 15px;
        }

        .product-modal .modal-title {
            color: var(--brand-deep);
            font-weight: 800;
        }

        .product-modal-price {
            margin-top: 15px;
            color: var(--brand-dark);
            font-size: 1.25rem;
            font-weight: 800;
        }

        :focus-visible {
            outline: 3px solid rgba(247, 211, 109, .95);
            outline-offset: 3px;
        }

        @media (max-width: 991.98px) {
            .site-navbar { padding: 10px 0; }
            .navbar-collapse {
                padding: 14px 0 5px;
            }
            .navbar-nav { gap: 2px; }
            .navbar-nav .nav-link { padding: 10px 12px !important; }
            .navbar-action { margin-top: 10px; }
            .hero-visual { min-height: 340px; }
            .hero-image-frame { width: min(78%, 360px); }
            .hero-note { left: 4%; top: 25px; }
            .hero-sticker { right: 5%; bottom: 18px; }
        }

        @media (max-width: 767.98px) {
            html { scroll-padding-top: 82px; }
            .announcement { font-size: .7rem; }
            .hero-wrap { padding: 16px 0 35px; }
            .hero { padding: 34px 23px 24px; border-radius: 25px; }
            .hero h1 { font-size: clamp(2.25rem, 10vw, 3.3rem); }
            .hero-visual { min-height: 300px; margin-top: 15px; }
            .hero-image-frame { width: min(76%, 300px); }
            .hero-note { left: 0; top: 20px; padding: 9px 12px; font-size: .68rem; }
            .hero-sticker { right: 0; bottom: 8px; width: 94px; height: 94px; border-width: 5px; }
            .hero-sticker strong { font-size: 1.1rem; }
            .hero-sticker span { font-size: .56rem; }
            .section-space { padding: 58px 0; }
            .menu-tools { align-items: stretch; }
            .category-list { width: 100%; }
            .menu-search { width: 100%; }
            .about-photo { min-height: 300px; }
            .partner-panel { border-radius: 23px; }
            .contact-panel { padding: 22px; }
            .back-to-top { right: 15px; bottom: 15px; }
        }


        /* ANIMASI TAMBAHAN: gerakan ringan, tanpa library tambahan. */
        @keyframes sabana-enter {
            from { opacity: 0; translate: 0 var(--motion-distance, 22px); }
            to { opacity: 1; translate: 0 0; }
        }

        @keyframes sabana-hero-image {
            from { opacity: 0; scale: .91; translate: 0 16px; }
            to { opacity: 1; scale: 1; translate: 0 0; }
        }

        @keyframes sabana-float {
            0%, 100% { translate: 0 0; }
            50% { translate: 0 -8px; }
        }

        @keyframes sabana-filter-enter {
            from { opacity: 0; translate: 0 10px; scale: .98; }
            to { opacity: 1; translate: 0 0; scale: 1; }
        }

        @keyframes sabana-faq-enter {
            from { opacity: 0; translate: 0 -5px; }
            to { opacity: 1; translate: 0 0; }
        }

        @media (prefers-reduced-motion: no-preference) {
            /* Hero muncul berurutan, tanpa menunggu aset gambar. */
            .hero-copy > .eyebrow,
            .hero-copy > h1,
            .hero-copy > p,
            .hero-copy > .hero-actions {
                animation: sabana-enter .65s cubic-bezier(.22, 1, .36, 1) backwards;
            }
            .hero-copy > h1 { animation-delay: .10s; }
            .hero-copy > p { animation-delay: .20s; }
            .hero-copy > .hero-actions { animation-delay: .30s; }
            .hero-visual {
                animation: sabana-hero-image .85s cubic-bezier(.22, 1, .36, 1) .15s backwards;
            }
            .hero-note {
                animation: sabana-float 2.1s ease-in-out 1.1s 2;
            }
            .hero-sticker {
                animation: sabana-float 2s ease-in-out 1.4s 2;
            }

            /* Scroll reveal. Class ditambahkan hanya jika browser mendukung observer. */
            .motion-pending:not(:focus-within) {
                opacity: 0;
                translate: 0 var(--motion-distance, 22px);
            }
            .motion-revealed {
                animation: sabana-enter .65s cubic-bezier(.22, 1, .36, 1)
                    var(--motion-delay, 0ms) backwards;
            }
            .motion-revealed:focus-within { animation: none; }

            .menu-item.motion-filter-enter {
                animation: sabana-filter-enter .35s ease-out backwards;
            }
            .faq-list .accordion-collapse.show .accordion-body {
                animation: sabana-faq-enter .25s ease-out;
            }

            /* Micro-interactions pada perangkat yang mendukung hover. */
            .btn-brand i, .btn-outline-brand i, .btn-detail i,
            .promise-icon, .contact-icon, .partner-feature > i,
            .brand-mark, .footer-link {
                transition: translate .25s ease, rotate .25s ease, scale .25s ease, color .2s ease;
            }
            .partner-feature {
                transition: translate .25s ease, background .25s ease, border-color .25s ease;
            }
            .category-btn { transition: color .2s ease, background .2s ease, border-color .2s ease, scale .2s ease; }
            .category-btn:active, .btn-brand:active, .btn-outline-brand:active { scale: .97; }

            @media (hover: hover) and (pointer: fine) {
                .btn-brand:hover i, .btn-outline-brand:hover i, .btn-detail:hover i { translate: 3px 0; }
                .navbar-brand:hover .brand-mark { rotate: 8deg; scale: 1.08; }
                .promise-card:hover .promise-icon,
                .contact-row:hover .contact-icon { scale: 1.10; rotate: -5deg; }
                .partner-feature:hover {
                    translate: 0 -4px;
                    background: rgba(255,255,255,.17);
                    border-color: rgba(255,255,255,.42);
                }
                .partner-feature:hover > i { scale: 1.12; }
                .footer-link:hover { translate: 3px 0; }
            }
        }

        @media (max-width: 767.98px) {
            .motion-pending, .motion-revealed { --motion-distance: 14px; }
        }

        @media print {
            .motion-pending, .motion-revealed, .motion-filter-enter,
            .hero-copy > *, .hero-visual, .hero-note, .hero-sticker {
                opacity: 1 !important;
                translate: none !important;
                scale: none !important;
                animation: none !important;
            }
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
        <a href="{{ route('menu') }}">Jelajahi pilihan menu <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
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
                        <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                        <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
                        <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('kemitraan') }}">Kemitraan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#faq">FAQ</a></li>
                        <li class="nav-item"><a class="nav-link" href="#hubungi">Kontak</a></li>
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

    <main id="konten-utama">
        <section class="hero-wrap" id="beranda" aria-labelledby="hero-title">
            <div class="container">
                <div class="hero">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6">
                            <div class="hero-copy">
                                <span class="eyebrow">Sabana Fried Chicken</span>
                                <h1 id="hero-title">Renyahnya bikin <span>momen</span> makin hangat.</h1>
                                <p>
                                    Temukan pilihan ayam dan menu pendamping untuk menemani waktu makan
                                    bersama keluarga, teman, maupun orang-orang terdekat.
                                </p>
                                <div class="hero-actions">
                                    <a href="{{ route('menu') }}" class="btn-brand">
                                        Jelajahi Menu <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                    <a href="#tentang" class="btn-outline-brand">
                                        Kenali Sabana <i class="bi bi-arrow-down" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="hero-visual" aria-label="Sajian ayam goreng">
                                <div class="hero-image-frame">
                                    <img
                                        src="https://images.unsplash.com/photo-1562967914-608f82629710?q=85&w=900&auto=format&fit=crop"
                                        alt="Sajian ayam goreng crispy"
                                        fetchpriority="high">
                                </div>
                                <div class="hero-note">
                                    <i class="bi bi-heart-fill" aria-hidden="true"></i>
                                    Teman momen kebersamaan
                                </div>
                                <div class="hero-sticker" aria-label="Sejak 2006">
                                    <strong>Sejak</strong>
                                    <strong>2006</strong>
                                    <span>Untuk keluarga</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="menu-section section-space" id="menu" aria-labelledby="menu-title">
            <div class="container">
                <div class="section-heading">
                    <span class="eyebrow">Pilihan favorit</span>
                    <h2 id="menu-title">Temukan Menu Favoritmu</h2>
                    <p>Jelajahi hingga lima pilihan menu Sabana. Buka halaman Menu untuk melihat katalog lengkap.</p>
                </div>

                @php
                    // Data dikirim oleh controller yang menggunakan sumber sama dengan halaman Menu.
                    $catalogCategories = $categories ?? collect();
                    $previewItems = $catalogCategories->flatMap(function ($category) {
                        return $category->products->map(function ($product) use ($category) {
                            return ['category' => $category, 'product' => $product];
                        })->values();
                    })->take(5)->values();
                    $previewCategories = $previewItems->pluck('category')->unique('id')->values();
                    $catalogCount = $previewItems->count();
                @endphp

                <div class="menu-tools">
                    <div class="category-list" role="group" aria-label="Filter kategori menu">
                        <button class="category-btn is-active" type="button" data-filter="all" aria-pressed="true">Semua Menu</button>
                        @foreach($previewCategories as $category)
                            @if($category->products->isNotEmpty())
                                <button class="category-btn" type="button"
                                        data-filter="{{ $category->id }}" aria-pressed="false">
                                    {{ $category->category_name }}
                                </button>
                            @endif
                        @endforeach
                    </div>

                    <label class="menu-search">
                        <span class="visually-hidden">Cari menu</span>
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <input id="menuSearch" type="search" placeholder="Cari menu..." autocomplete="off">
                    </label>
                </div>

                <p class="small text-muted mb-3" id="menuResultCount" aria-live="polite">Menampilkan {{ $catalogCount }} menu</p>

                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-5 g-4 justify-content-center" id="menuGrid">
                    @foreach($previewItems as $item)
                        @php
                            $category = $item['category'];
                            $product = $item['product'];
                        @endphp
                            <div class="col menu-item"
                                 data-id="{{ $product->id }}"
                                 data-category="{{ $category->id }}"
                                 data-name="{{ $product->product_name }}"
                                 data-description="{{ $product->description ?? '' }}"
                                 data-category-name="{{ $category->category_name }}">
                                <article class="menu-card">
                                    <div class="menu-image-wrap">
                                        @if($product->image)
                                            <img class="menu-product-image"
                                                 src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->product_name }}" loading="lazy">
                                            <div class="menu-image-fallback" hidden aria-hidden="true">
                                                <i class="bi bi-egg-fried"></i>
                                            </div>
                                        @else
                                            <div class="menu-image-fallback" aria-hidden="true">
                                                <i class="bi bi-egg-fried"></i>
                                            </div>
                                        @endif
                                        <span class="menu-tag">{{ $category->category_name }}</span>
                                    </div>
                                    <div class="menu-card-body">
                                        <h3>{{ $product->product_name }}</h3>
                                        <p>{{ $product->description
                                            ? \Illuminate\Support\Str::limit($product->description, 90)
                                            : 'Menu pilihan Sabana Fried Chicken.' }}</p>
                                        <div class="menu-card-bottom">
                                            <span class="menu-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                            <button class="btn-detail" type="button" data-product-detail
                                                    data-name="{{ $product->product_name }}"
                                                    data-price="Rp {{ number_format($product->price, 0, ',', '.') }}"
                                                    data-description="{{ $product->description ?? '' }}"
                                                    data-category="{{ $category->category_name }}"
                                                    data-image="{{ $product->image ? asset('storage/' . $product->image) : '' }}">
                                                Detail <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            </div>
                    @endforeach
                </div>

                <div class="menu-empty mt-4" id="menuEmpty" @if($catalogCount > 0) hidden @endif>
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <strong id="menuEmptyTitle">{{ $catalogCount > 0 ? 'Menu tidak ditemukan.' : 'Menu belum tersedia.' }}</strong>
                    <div class="small" id="menuEmptyText">{{ $catalogCount > 0 ? 'Coba kata kunci atau kategori yang berbeda.' : 'Silakan periksa halaman menu untuk informasi produk.' }}</div>
                </div>

                <div class="menu-footer">
                    <a href="{{ route('menu') }}" class="btn-outline-brand">
                        Lihat Semua Menu <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </section>

        <section class="promise-section section-space" aria-labelledby="promise-title">
            <div class="container">
                <div class="section-heading">
                    <span class="eyebrow">Kenapa Sabana?</span>
                    <h2 id="promise-title">Menemani Setiap Momen</h2>
                    <p>Informasi dan pilihan yang memudahkan Anda mengenal menu Sabana.</p>
                </div>

                <div class="row g-3 g-lg-4">
                    <div class="col-sm-6 col-lg-3">
                        <article class="promise-card">
                            <div class="promise-icon"><i class="bi bi-egg-fried" aria-hidden="true"></i></div>
                            <h3>Pilihan Menu</h3>
                            <p>Jelajahi pilihan ayam dan menu pendamping melalui daftar menu.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="promise-card">
                            <div class="promise-icon"><i class="bi bi-card-list" aria-hidden="true"></i></div>
                            <h3>Informasi Produk</h3>
                            <p>Periksa informasi produk dan harga yang ditampilkan pada halaman menu.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="promise-card">
                            <div class="promise-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></div>
                            <h3>Informasi Outlet</h3>
                            <p>Hubungi kanal resmi untuk memperoleh informasi outlet dan ketersediaan menu.</p>
                        </article>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <article class="promise-card">
                            <div class="promise-icon"><i class="bi bi-people" aria-hidden="true"></i></div>
                            <h3>Momen Bersama</h3>
                            <p>Temukan pilihan sajian untuk dinikmati sendiri maupun bersama keluarga.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space" id="tentang" aria-labelledby="about-title">
            <div class="container">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-6">
                        <div class="about-photo">
                            <img src="https://images.unsplash.com/photo-1562967914-608f82629710?q=85&w=1000&auto=format&fit=crop"
                                 alt="Hidangan ayam goreng" loading="lazy">
                            <div class="year-badge">
                                <strong>2006</strong>
                                <span>Awal perjalanan Sabana</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 about-copy">
                        <span class="eyebrow">Tentang kami</span>
                        <h2 class="content-heading" id="about-title">Dari Indonesia,<br>Untuk Keluarga Indonesia.</h2>
                        <p class="content-copy">
                            Sejak 2006, Sabana mengembangkan usaha ayam goreng melalui jaringan mitra
                            di berbagai daerah, termasuk Jawa dan Sumatra.
                        </p>
                        <p class="content-copy">
                            Sabana hadir sebagai pilihan sajian untuk menemani keseharian dan momen
                            kebersamaan. Kenali lebih jauh perjalanan serta informasi terbaru melalui
                            kanal resmi Sabana.
                        </p>
                        <a href="https://sabana.co.id/" class="btn-brand" target="_blank" rel="noopener noreferrer">
                            Kunjungi Website Resmi <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="partner-section section-space" id="kemitraan" aria-labelledby="partner-title">
            <div class="container">
                <div class="partner-panel">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-5">
                            <span class="eyebrow">Peluang usaha</span>
                            <h2 class="content-heading" id="partner-title">Tumbuh Bersama Sabana</h2>
                            <p class="content-copy">
                                Tertarik mengenal peluang kemitraan Sabana? Dapatkan informasi program,
                                persyaratan, dan proses pendaftaran melalui kanal resmi.
                            </p>
                            <a href="https://sabana.co.id/" class="btn-brand" target="_blank" rel="noopener noreferrer">
                                Informasi Kemitraan <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div class="col-lg-7">
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <article class="partner-feature">
                                        <i class="bi bi-shop" aria-hidden="true"></i>
                                        <h3>Peluang Usaha</h3>
                                        <p>Pelajari gambaran program dan peluang menjadi mitra Sabana.</p>
                                    </article>
                                </div>
                                <div class="col-sm-6">
                                    <article class="partner-feature">
                                        <i class="bi bi-journal-check" aria-hidden="true"></i>
                                        <h3>Informasi Persiapan</h3>
                                        <p>Kenali persyaratan dan tahapan yang perlu dipersiapkan.</p>
                                    </article>
                                </div>
                                <div class="col-sm-6">
                                    <article class="partner-feature">
                                        <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                        <h3>Rencana Lokasi</h3>
                                        <p>Konfirmasikan ketentuan dan informasi lokasi kepada tim resmi.</p>
                                    </article>
                                </div>
                                <div class="col-sm-6">
                                    <article class="partner-feature">
                                        <i class="bi bi-chat-dots" aria-hidden="true"></i>
                                        <h3>Konsultasi</h3>
                                        <p>Hubungi kanal kemitraan untuk memperoleh penjelasan lebih lanjut.</p>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="faq-section section-space" id="faq" aria-labelledby="faq-title">
            <div class="container">
                <div class="row g-4 align-items-start">
                    <div class="col-lg-4">
                        <span class="eyebrow">Pusat bantuan</span>
                        <h2 class="content-heading" id="faq-title">Ada yang ingin ditanyakan?</h2>
                        <p class="content-copy">
                            Temukan jawaban singkat seputar menu dan informasi kemitraan Sabana.
                            Untuk ketentuan terbaru, silakan hubungi kanal resmi.
                        </p>
                        <a href="#hubungi" class="btn-outline-brand mt-4">
                            Hubungi Kami <i class="bi bi-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="col-lg-8">
                        <div class="accordion faq-list" id="faqAccordion">
                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faqOne"
                                            aria-expanded="false" aria-controls="faqOne">
                                        Di mana saya bisa melihat semua menu?
                                    </button>
                                </h3>
                                <div id="faqOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Buka halaman Menu untuk melihat daftar produk yang ditampilkan pada website.
                                        Harga dan ketersediaan dapat dikonfirmasi kembali ke outlet terkait.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faqTwo"
                                            aria-expanded="false" aria-controls="faqTwo">
                                        Bagaimana cara mengetahui ketersediaan produk?
                                    </button>
                                </h3>
                                <div id="faqTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Ketersediaan produk dapat berbeda di setiap outlet. Silakan konfirmasi
                                        langsung kepada outlet yang ingin Anda kunjungi.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faqThree"
                                            aria-expanded="false" aria-controls="faqThree">
                                        Bagaimana cara mendapatkan informasi kemitraan?
                                    </button>
                                </h3>
                                <div id="faqThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Kunjungi website resmi Sabana untuk mendapatkan informasi program,
                                        persyaratan, dan jalur komunikasi kemitraan.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h3 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#faqFour"
                                            aria-expanded="false" aria-controls="faqFour">
                                        Di mana saya bisa melihat informasi promo terbaru?
                                    </button>
                                </h3>
                                <div id="faqFour" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Periksa kanal informasi resmi Sabana atau tanyakan langsung kepada outlet.
                                        Promo dapat berbeda berdasarkan periode dan lokasi.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contact-section section-space" id="hubungi" aria-labelledby="contact-title">
            <div class="container">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <span class="eyebrow">Hubungi kami</span>
                        <h2 class="content-heading" id="contact-title">Kami siap membantu Anda.</h2>
                        <p class="content-copy">
                            Untuk informasi merek dan kemitraan, gunakan kanal komunikasi Sabana.
                            Informasi outlet dapat dikonfirmasi melalui kontak terkait.
                        </p>
                        <a href="https://sabana.co.id/" class="btn-brand mt-4" target="_blank" rel="noopener noreferrer">
                            Website Sabana <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>

                    <div class="col-lg-7">
                        <div class="contact-panel">
                            <div class="contact-row">
                                <div class="contact-icon"><i class="bi bi-envelope" aria-hidden="true"></i></div>
                                <div>
                                    <small>Email</small>
                                    <a href="mailto:info@sabana.co.id">info@sabana.co.id</a>
                                </div>
                            </div>
                            <div class="contact-row">
                                <div class="contact-icon"><i class="bi bi-whatsapp" aria-hidden="true"></i></div>
                                <div>
                                    <small>Telepon / WhatsApp pusat</small>
                                    <a href="https://wa.me/6282121210068" target="_blank" rel="noopener noreferrer">0821-2121-0068</a>
                                </div>
                            </div>
                            <div class="contact-row">
                                <div class="contact-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></div>
                                <div>
                                    <small>Kantor pusat Sabana Group</small>
                                    <strong>Jl. Jatimakmur No. 36, Pondok Gede, Kota Bekasi</strong>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        Sabana Fried Chicken memulai perjalanannya pada 2006 dan mengembangkan
                        jaringan kemitraan di berbagai wilayah Indonesia.
                    </p>
                </div>

                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">Jelajahi</h2>
                    <a href="#beranda" class="footer-link">Beranda</a>
                    <a href="{{ route('menu') }}" class="footer-link">Menu</a>
                    <a href="#tentang" class="footer-link">Tentang Kami</a>
                    <a href="#kemitraan" class="footer-link">Kemitraan</a>
                </div>

                <div class="col-6 col-lg-2">
                    <h2 class="footer-title">Bantuan</h2>
                    <a href="#faq" class="footer-link">FAQ</a>
                    <a href="#hubungi" class="footer-link">Hubungi Kami</a>
                    <a href="https://sabana.co.id/" class="footer-link" target="_blank" rel="noopener noreferrer">Website Resmi</a>
                </div>

                <div class="col-lg-4">
                    <h2 class="footer-title">Lokasi cabang</h2>
                    <p class="footer-address">
                        Jl. Payakumbuh No. 11 2, RT.1/RW.9, Ps. Manggis, Kecamatan Setiabudi,
                        Kota Jakarta Selatan, DKI Jakarta 12970
                    </p>
                    <a href="https://maps.app.goo.gl/zTGP8EKFQEMkYWwBA"
                       target="_blank" rel="noopener noreferrer"
                       class="btn btn-light text-danger rounded-pill fw-bold px-4">
                        <i class="bi bi-map me-1" aria-hidden="true"></i> Buka Google Maps
                    </a>
                    <div class="map-frame mt-3">
                        <img src="{{ asset('img/peta-sabana.png') }}"
                             alt="Peta lokasi Sabana Fried Chicken" loading="lazy">
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} Sabana Fried Chicken. Dikembangkan oleh Kelompok 5 Sistem Informasi Telkom University.
            </div>
        </div>
    </footer>

    <button class="back-to-top" id="backToTop" type="button" aria-label="Kembali ke atas">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

    <div class="modal fade product-modal" id="productModal" tabindex="-1"
         aria-labelledby="productModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="productModalTitle">Detail Menu</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="modal-menu-media">
                        <img id="productModalImage" alt="" hidden>
                        <div class="menu-image-fallback" id="productModalPlaceholder" aria-hidden="true">
                            <i class="bi bi-egg-fried"></i>
                        </div>
                    </div>
                    <div class="small fw-bold text-muted mt-3" id="productModalCategory"></div>
                    <div class="product-modal-price" id="productModalPrice"></div>
                    <p class="small mt-2 mb-0" id="productModalDescription"></p>
                    <p class="small text-muted mt-2 mb-0">
                        Informasi ini merupakan pratinjau. Harga dan ketersediaan produk dapat berubah
                        sesuai outlet. Silakan periksa halaman menu atau hubungi outlet terkait.
                    </p>
                </div>
                <div class="modal-footer border-0">
                    <a href="{{ route('menu') }}" class="btn-brand">
                        Buka Halaman Menu <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            "use strict";

            const navbar = document.querySelector(".site-navbar");
            const backToTop = document.getElementById("backToTop");
            const navCollapse = document.getElementById("mainNavigation");

            // Efek navbar dan tombol kembali ke atas.
            const handleScroll = () => {
                const hasScrolled = window.scrollY > 12;
                navbar?.classList.toggle("is-scrolled", hasScrolled);
                backToTop?.classList.toggle("is-visible", window.scrollY > 420);
            };

            window.addEventListener("scroll", handleScroll, { passive: true });
            handleScroll();

            backToTop?.addEventListener("click", () => {
                const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
                window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
            });

            // Tutup menu navigasi mobile setelah tautan bagian halaman dipilih.
            document.querySelectorAll('.navbar-nav a[href^="#"]').forEach((link) => {
                link.addEventListener("click", () => {
                    if (window.bootstrap && navCollapse?.classList.contains("show")) {
                        window.bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                    }
                });
            });


            // ANIMASI TAMBAHAN: reveal sekali saat elemen masuk viewport.
            const motionPreference = window.matchMedia("(prefers-reduced-motion: reduce)");
            const motionGroups = [
                [".section-heading", 0],
                [".menu-tools", 0],
                ["#menuGrid > .menu-item", 75],
                [".menu-footer", 0],
                [".promise-section .row > div", 75],
                ["#tentang .row > div", 110],
                [".partner-panel .row > .col-lg-5", 0],
                [".partner-panel .col-lg-7 .row > div", 70],
                ["#faq .col-lg-4", 0],
                [".faq-list .accordion-item", 55],
                ["#hubungi .col-lg-5, #hubungi .col-lg-7", 100],
                [".site-footer .row > div", 55]
            ];
            const motionTargets = new Set();
            let motionObserver;
            const revealMotion = (element, animate = true) => {
                motionObserver?.unobserve(element);
                if (!element.classList.contains("motion-pending")) return;
                element.classList.remove("motion-pending");
                if (animate && !motionPreference.matches) {
                    element.classList.add("motion-revealed");
                }
            };

            if ("IntersectionObserver" in window && !motionPreference.matches) {
                motionObserver = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) revealMotion(entry.target);
                    });
                }, { threshold: 0.08 });

                motionGroups.forEach(([selector, step]) => {
                    document.querySelectorAll(selector).forEach((element, index) => {
                        if (motionTargets.has(element)) return;
                        motionTargets.add(element);
                        element.style.setProperty("--motion-delay", Math.min(index * step, 240) + "ms");
                        element.classList.add("motion-pending");
                        motionObserver.observe(element);
                        // Navigasi keyboard tidak perlu menunggu animasi.
                        element.addEventListener("focusin", () => revealMotion(element, false));
                    });
                });
            }

            motionPreference.addEventListener?.("change", (event) => {
                if (event.matches) {
                    motionObserver?.disconnect();
                    motionTargets.forEach((element) => {
                        element.classList.remove("motion-pending", "motion-revealed", "motion-filter-enter");
                    });
                }
            });

            // Animasi singkat hanya untuk kartu yang baru tampil dari filter.
            const animateFilteredItem = (item) => {
                revealMotion(item, false);
                item.classList.remove("motion-revealed", "motion-filter-enter");
                if (motionPreference.matches) return;
                // Memulai ulang animasi saat kategori berubah.
                void item.offsetWidth;
                item.classList.add("motion-filter-enter");
            };

            // Filter kategori dan pencarian menu.
            const categoryButtons = [...document.querySelectorAll("[data-filter]")];
            const menuItems = [...document.querySelectorAll(".menu-item")];
            const searchInput = document.getElementById("menuSearch");
            const resultCount = document.getElementById("menuResultCount");
            const emptyState = document.getElementById("menuEmpty");
            let activeCategory = "all";

            const updateMenu = () => {
                const keyword = (searchInput?.value || "").trim().toLocaleLowerCase("id");
                let visibleCount = 0;

                menuItems.forEach((item) => {
                    const categoryMatch = activeCategory === "all" || item.dataset.category === activeCategory;
                    const searchable = [item.dataset.name, item.dataset.description, item.dataset.categoryName]
                        .join(" ").toLocaleLowerCase("id");
                    const nameMatch = keyword.split(/\s+/).filter(Boolean).every((word) => searchable.includes(word));
                    const isVisible = categoryMatch && nameMatch;

                    const wasHidden = item.hidden;
                    item.hidden = !isVisible;
                    if (isVisible) {
                        visibleCount += 1;
                        if (wasHidden) animateFilteredItem(item);
                    }
                });

                if (resultCount) {
                    resultCount.textContent = `Menampilkan ${visibleCount} dari ${menuItems.length} menu`;
                }
                if (emptyState) {
                    emptyState.hidden = visibleCount !== 0;
                    document.getElementById("menuEmptyTitle").textContent = menuItems.length
                        ? "Menu tidak ditemukan." : "Menu belum tersedia.";
                    document.getElementById("menuEmptyText").textContent = menuItems.length
                        ? "Coba kata kunci atau kategori yang berbeda." : "Silakan periksa halaman menu untuk informasi produk.";
                }
            };

            categoryButtons.forEach((button) => {
                button.addEventListener("click", () => {
                    activeCategory = button.dataset.filter || "all";

                    categoryButtons.forEach((item) => {
                        const isActive = item === button;
                        item.classList.toggle("is-active", isActive);
                        item.setAttribute("aria-pressed", String(isActive));
                    });

                    updateMenu();
                });
            });

            searchInput?.addEventListener("input", updateMenu);
            updateMenu();

            // Tangani gambar gagal dimuat, termasuk gambar yang sudah gagal sebelum event terpasang.
            document.querySelectorAll(".menu-product-image").forEach((image) => {
                const showFallback = () => {
                    image.hidden = true;
                    image.closest(".menu-image-wrap")?.querySelector(".menu-image-fallback")?.removeAttribute("hidden");
                };
                image.addEventListener("error", showFallback, { once: true });
                if (image.complete && image.naturalWidth === 0) showFallback();
            });

            // Modal detail produk. Tombol ini hanya menampilkan detail, bukan membuat transaksi.
            const modalElement = document.getElementById("productModal");
            const modalImage = document.getElementById("productModalImage");
            const modalTitle = document.getElementById("productModalTitle");
            const modalPrice = document.getElementById("productModalPrice");
            const modalDescription = document.getElementById("productModalDescription");
            const modalCategory = document.getElementById("productModalCategory");
            const modalPlaceholder = document.getElementById("productModalPlaceholder");
            let modalTrigger = null;

            modalImage.addEventListener("load", () => {
                if (modalImage.naturalWidth > 0 && modalImage.getAttribute("src")) {
                    modalImage.hidden = false;
                    modalPlaceholder.hidden = true;
                }
            });
            modalImage.addEventListener("error", () => {
                modalImage.hidden = true;
                modalPlaceholder.hidden = false;
            });
            modalElement.addEventListener("hidden.bs.modal", () => {
                if (modalTrigger && !modalTrigger.closest("[hidden]")) modalTrigger.focus();
                else searchInput?.focus();
                modalTrigger = null;
            });

            document.querySelectorAll("[data-product-detail]").forEach((button) => {
                button.addEventListener("click", () => {
                    if (!window.bootstrap || !modalElement) {
                        window.location.href = @json(route('menu'));
                        return;
                    }

                    const productName = button.dataset.name || "Detail Menu";
                    modalTitle.textContent = productName;
                    modalPrice.textContent = button.dataset.price || "";
                    modalDescription.textContent = button.dataset.description || "Menu pilihan Sabana Fried Chicken.";
                    modalCategory.textContent = button.dataset.category || "";
                    modalImage.alt = productName;
                    modalImage.hidden = true;
                    modalPlaceholder.hidden = false;
                    if (button.dataset.image) {
                        modalImage.src = button.dataset.image;
                        if (modalImage.complete && modalImage.naturalWidth > 0) {
                            modalImage.hidden = false;
                            modalPlaceholder.hidden = true;
                        }
                    } else {
                        modalImage.removeAttribute("src");
                    }
                    modalTrigger = button;
                    window.bootstrap.Modal.getOrCreateInstance(modalElement).show(button);
                });
            });
        })();
    </script>
</body>
</html>
