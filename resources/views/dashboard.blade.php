<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard {{ $isOwner ? 'Owner' : 'Staff' }} | Sabana Fried Chicken</title>
    <meta name="theme-color" content="#fff9f3">
    <meta name="description" content="Dashboard pengelolaan outlet Sabana Fried Chicken.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --brand: #c94f54;
            --brand-dark: #a9363d;
            --brand-deep: #792b31;
            --cream: #fff9f3;
            --cream-soft: #fff0e8;
            --ink: #292322;
            --muted: #746a67;
            --line: #f0e4df;
            --yellow: #f7d36d;
            --green: #319d69;
            --orange: #ce8a20;
            --purple: #8174cb;
            --sidebar-width: 260px;
            --shadow: 0 14px 38px rgba(83, 42, 37, .07);
        }

        * { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 24px;
        }

        body {
            min-height: 100vh;
            margin: 0;
            color: var(--ink);
            background:
                radial-gradient(circle at 94% 2%, rgba(247, 211, 109, .10), transparent 22rem),
                var(--cream);
            font-family: "DM Sans", sans-serif;
            font-size: .9rem;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, .brand {
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        a { text-decoration: none; }
        button, input, select { font: inherit; }

        :focus-visible {
            outline: 3px solid rgba(247, 211, 109, .95);
            outline-offset: 3px;
        }

        /* Sidebar desktop: selector tetap kompatibel dengan partial.sidebar */
        .sidebar {
            position: fixed;
            z-index: 1020;
            top: 0;
            bottom: 0;
            left: 0;
            display: flex;
            width: var(--sidebar-width);
            flex-direction: column;
            padding: 25px 16px 18px;
            background: rgba(255, 255, 255, .97);
            border-right: 1px solid var(--line);
            box-shadow: 8px 0 28px rgba(73, 38, 34, .025);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 0 10px;
            color: var(--brand-dark);
            font-size: 1.7rem;
            font-weight: 800;
            letter-spacing: -1.2px;
        }

        .brand span { color: var(--ink); }

        .brand i {
            display: inline-grid;
            width: 37px;
            height: 37px;
            place-items: center;
            color: #fff;
            background: var(--brand);
            border-radius: 12px 12px 12px 4px;
            font-size: 1.05rem;
            transform: rotate(-5deg);
        }

        .sidebar-label {
            margin: 25px 0 10px;
            padding: 0 14px;
            color: #a69a96;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
            padding: 11px 13px;
            color: #746a67;
            border: 1px solid transparent;
            border-radius: 13px;
            font-size: .84rem;
            font-weight: 700;
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease;
        }

        .side-link i {
            width: 20px;
            color: #a58c88;
            font-size: 1.12rem;
            text-align: center;
        }

        .side-link.active,
        .side-link:hover {
            color: var(--brand-dark);
            background: var(--cream-soft);
            border-color: #f4dfdc;
        }

        .side-link.active i,
        .side-link:hover i { color: var(--brand-dark); }

        .side-link:hover { transform: translateX(2px); }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid var(--line);
        }

        .logout-button {
            width: 100%;
            border: 0;
            background: transparent;
            text-align: left;
        }

        .logout-button:hover {
            color: var(--brand-dark);
            background: #fff0f0;
        }

        .main-area {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            padding: 28px 34px 42px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 25px;
        }

        .identity {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            display: grid;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            place-items: center;
            color: var(--brand-dark);
            background: #ffe8e5;
            border: 1px solid #f5d5d1;
            border-radius: 15px;
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: 1rem;
            font-weight: 800;
        }

        .eyebrow {
            margin-bottom: 5px;
            color: var(--brand-dark);
            font-size: .67rem;
            font-weight: 800;
            letter-spacing: .15em;
            text-transform: uppercase;
        }

        .page-title {
            margin: 0;
            color: var(--brand-deep);
            font-size: clamp(1.45rem, 2.4vw, 2rem);
            font-weight: 800;
            letter-spacing: -.055em;
            line-height: 1.2;
        }

        .muted { color: var(--muted); }
        .tiny { font-size: .73rem; }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 7px 12px;
            color: var(--brand-dark);
            background: var(--cream-soft);
            border: 1px solid #f3dfdb;
            border-radius: 999px;
            font-size: .69rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .welcome {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            padding: 30px 32px;
            color: #fff;
            background:
                radial-gradient(circle at 88% 10%, rgba(255, 225, 170, .16), transparent 20%),
                linear-gradient(120deg, #8f3037 0%, #bd454b 56%, #d76562 100%);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 26px;
            box-shadow: 0 20px 48px rgba(122, 43, 49, .15);
        }

        .welcome::before,
        .welcome::after {
            position: absolute;
            z-index: -1;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .welcome::before {
            top: -145px;
            right: -30px;
            width: 330px;
            height: 330px;
            border-width: 36px;
        }

        .welcome::after {
            right: 175px;
            bottom: -175px;
            width: 240px;
            height: 240px;
        }

        .welcome h2 {
            margin: 0 0 9px;
            color: #fff;
            font-size: clamp(1.3rem, 2.2vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .welcome p {
            max-width: 650px;
            margin-bottom: 19px;
            color: rgba(255, 255, 255, .84);
            font-size: .87rem;
            line-height: 1.8;
        }

        .welcome .small {
            color: var(--yellow) !important;
            font-size: .67rem;
            letter-spacing: .14em;
        }

        .welcome .btn {
            min-height: 42px;
            padding: 9px 16px;
            border-radius: 999px;
            font-size: .77rem;
            font-weight: 800;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .welcome .btn:hover {
            box-shadow: 0 8px 20px rgba(45, 16, 18, .15);
            transform: translateY(-2px);
        }

        .welcome .btn-light {
            color: var(--brand-deep) !important;
            background: var(--yellow);
            border-color: var(--yellow);
        }

        .welcome .btn-outline-light {
            color: #fff;
            border-color: rgba(255, 255, 255, .55);
        }

        .welcome .btn-outline-light:hover {
            color: var(--brand-deep);
            background: #fff;
            border-color: #fff;
        }

        .metric {
            position: relative;
            height: 100%;
            overflow: hidden;
            padding: 20px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 19px;
            box-shadow: 0 7px 24px rgba(65, 40, 40, .035);
            transition: transform .22s ease, box-shadow .22s ease, border-color .22s ease;
        }

        .metric::after {
            position: absolute;
            right: -25px;
            bottom: -38px;
            width: 100px;
            height: 100px;
            background: rgba(201, 79, 84, .035);
            border-radius: 50%;
            content: "";
            pointer-events: none;
        }

        .metric:hover {
            border-color: #e9c7c4;
            box-shadow: var(--shadow);
            transform: translateY(-3px);
        }

        .metric-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
        }

        .metric-icon {
            display: grid;
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            place-items: center;
            color: var(--brand);
            background: #fff0f0;
            border-radius: 14px;
            font-size: 1.2rem;
        }

        .metric-icon.orange { color: var(--orange); background: #fff4df; }
        .metric-icon.green { color: var(--green); background: #e8f6ef; }
        .metric-icon.purple { color: var(--purple); background: #f0edff; }

        .metric-name {
            padding-top: 4px;
            color: var(--muted);
            font-size: .74rem;
            font-weight: 700;
        }

        .metric-value {
            position: relative;
            z-index: 1;
            overflow-wrap: anywhere;
            margin: 15px 0 3px;
            color: var(--ink);
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: clamp(1.25rem, 2vw, 1.75rem);
            font-weight: 800;
            letter-spacing: -.055em;
            line-height: 1.25;
        }

        .metric-sub {
            color: #988d89;
            font-size: .7rem;
        }

        .panel {
            height: 100%;
            padding: 22px;
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: 0 7px 24px rgba(65, 40, 40, .03);
        }

        .panel-title {
            margin: 0;
            color: var(--brand-deep);
            font-family: "Plus Jakarta Sans", sans-serif;
            font-size: .98rem;
            font-weight: 800;
            letter-spacing: -.025em;
        }

        .period-nav {
            display: flex;
            gap: 3px;
            padding: 4px;
            background: #f6efeb;
            border: 1px solid #f0e5df;
            border-radius: 12px;
        }

        .period-nav a {
            padding: 7px 12px;
            color: #8a7d78;
            border-radius: 9px;
            font-size: .71rem;
            font-weight: 800;
            transition: color .2s ease, background .2s ease, box-shadow .2s ease;
        }

        .period-nav a:hover,
        .period-nav a.active {
            color: var(--brand-dark);
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .045);
        }

        .table-responsive { border-radius: 12px; }

        .table {
            --bs-table-bg: transparent;
            --bs-table-color: var(--ink);
            margin-bottom: 0;
            font-size: .77rem;
        }

        .table > :not(caption) > * > * {
            padding: 12px 9px;
            border-bottom-color: #f1eae6;
            vertical-align: middle;
        }

        .table th {
            color: #a09591;
            font-size: .65rem;
            font-weight: 800;
            letter-spacing: .07em;
            white-space: nowrap;
        }

        .table tbody tr:last-child td { border-bottom: 0; }
        .table tbody tr:hover { background: #fffaf7; }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: .65rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .status.completed { color: #278854; background: #e5f7ed; }
        .status.pending { color: #a56d12; background: #fff3db; }
        .status.cancelled { color: #b45b5b; background: #fdeaea; }

        .stock-progress {
            height: 7px;
            overflow: hidden;
            background: #f7eDEA;
            border-radius: 99px;
        }

        .stock-progress > div {
            height: 100%;
            background: linear-gradient(90deg, var(--brand), #e17b72);
            border-radius: inherit;
        }

        .item-icon {
            display: grid;
            width: 39px;
            height: 39px;
            flex: 0 0 39px;
            place-items: center;
            color: var(--brand);
            background: var(--cream-soft);
            border-radius: 12px;
            font-size: 1rem;
        }

        .activity-row {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            padding: 12px 0;
            border-bottom: 1px solid var(--line);
        }

        .activity-row:last-child { border-bottom: 0; }

        .action-card {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 67px;
            padding: 12px;
            color: var(--ink);
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 15px;
            transition: color .2s ease, background .2s ease, border-color .2s ease, transform .2s ease, box-shadow .2s ease;
        }

        .action-card:hover {
            color: var(--brand-dark);
            background: #fffaf7;
            border-color: #e8c3bf;
            box-shadow: 0 8px 18px rgba(201, 79, 84, .07);
            transform: translateY(-2px);
        }

        .action-card .fw-bold { font-size: .8rem; }
        .action-card .tiny { margin-top: 2px; }

        .empty {
            padding: 30px 12px !important;
            color: #998f8f;
            text-align: center;
            font-size: .77rem;
        }

        .empty i {
            display: block;
            margin-bottom: 9px;
            color: #d9bcbc;
            font-size: 2rem;
        }

        #stockSearch {
            min-height: 42px;
            padding: 9px 13px;
            background: #fffdfa;
            border: 1px solid #eadbd5;
            font-size: .78rem;
        }

        #stockSearch:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(201, 79, 84, .12);
        }

        #stockNoMatch {
            padding: 15px 8px;
            color: var(--muted);
        }

        .alert {
            border: 0;
            box-shadow: 0 5px 18px rgba(40, 30, 25, .04);
            font-size: .83rem;
        }

        .mobile-header { display: none; }
        .offcanvas { --bs-offcanvas-width: 260px; }
        .offcanvas .side-link { font-size: .88rem; }

        .main-area > .tiny.text-center {
            padding-top: 18px;
            border-top: 1px solid var(--line);
            color: #a09490 !important;
        }

        @media (max-width: 1199.98px) {
            .main-area { padding-right: 25px; padding-left: 25px; }
            .panel { padding: 19px; }
        }

        @media (max-width: 991.98px) {
            .sidebar { display: none; }
            .main-area {
                margin-left: 0;
                padding: 17px 17px 34px;
            }
            .mobile-header {
                position: sticky;
                top: 0;
                z-index: 1010;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                margin: -17px -17px 18px;
                padding: 12px 17px;
                background: rgba(255, 249, 243, .96);
                border-bottom: 1px solid var(--line);
                backdrop-filter: blur(14px);
            }
            .topbar { margin-top: 0; }
            .welcome { padding: 25px; }
        }

        @media (max-width: 767.98px) {
            .main-area { padding: 14px 13px 28px; }
            .mobile-header {
                margin: -14px -13px 17px;
                padding: 11px 13px;
            }
            .topbar { align-items: flex-start; margin-bottom: 19px; }
            .page-title { font-size: 1.4rem; }
            .welcome { padding: 23px 20px; border-radius: 22px; }
            .welcome h2 { font-size: 1.28rem; }
            .welcome p { font-size: .8rem; }
            .metric { padding: 15px; border-radius: 16px; }
            .metric-name { font-size: .68rem; }
            .metric-value { margin-top: 12px; font-size: 1.28rem; }
            .metric-icon { width: 38px; height: 38px; flex-basis: 38px; font-size: 1.05rem; }
            .panel { padding: 16px; border-radius: 17px; }
            .panel-title { font-size: .91rem; }
            .period-nav a { padding: 7px 9px; font-size: .66rem; }
            .table { font-size: .72rem; }
            .table > :not(caption) > * > * { padding: 10px 7px; }
        }

        @media (max-width: 420px) {
            .identity { gap: 7px; }
            .identity .pill { display: none !important; }
            .avatar { width: 39px; height: 39px; flex-basis: 39px; }
            .welcome .btn { width: 100%; margin-right: 0 !important; }
            .period-nav a { padding: 7px 8px; }
            .metric-sub { font-size: .65rem; }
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
@php
    $money = fn($value) => 'Rp'.number_format((float) $value, 0, ',', '.');
    $stockFormat = fn($value) => number_format((float) $value, 3, ',', '.');
    $dateFmt = fn($value) => \Carbon\Carbon::parse($value)->locale('id')->translatedFormat('d M Y, H:i');
    $roleLabel = $isOwner ? 'Owner' : 'Staff';
@endphp

@include('partials.sidebar')

<main class="main-area">
    <div class="topbar">
        <div><div class="eyebrow">Overview / {{ $roleLabel }}</div><h1 class="page-title mb-1">Dashboard {{ $roleLabel }}</h1><div class="muted tiny">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div></div>
        <div class="identity"><span class="pill d-none d-sm-inline-block"><i class="bi bi-shield-check me-1"></i>{{ $roleLabel }}</span><div class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</div></div>
    </div>

    @if(session('success'))<div class="alert alert-success rounded-4">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger rounded-4">{{ session('error') }}</div>@endif

    <section class="welcome mb-4">
        <div class="position-relative" style="z-index:1">
            <div class="small fw-bold mb-2" style="color:#FFE6E6">SABANA FRIED CHICKEN · OUTLET MANAGEMENT</div>
            <h2>Halo, {{ $user->name }}! <span aria-hidden="true">👋</span></h2>
            <p class="mb-3">{{ $isOwner ? 'Pantau performa penjualan, kondisi stok, serta aktivitas operasional outlet dalam satu tampilan.' : 'Pantau transaksi yang Anda catat, perubahan stok, dan persediaan yang perlu diperhatikan hari ini.' }}</p>
            <a href="{{ route('ingredients.index') }}" class="btn btn-light text-danger me-2 mb-1"><i class="bi bi-box-seam me-1"></i>Lihat Persediaan</a>
            @if($isOwner)<a href="{{ route('register') }}" class="btn btn-outline-light mb-1"><i class="bi bi-person-plus me-1"></i>Tambah Staff</a>@endif
        </div>
    </section>

    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div><h2 class="panel-title">Ringkasan {{ $period }} Hari Terakhir</h2><div class="tiny muted mt-1">{{ $isOwner ? 'Seluruh transaksi outlet' : 'Transaksi yang Anda catat' }} · Data langsung dari database</div></div>
        <nav class="period-nav" aria-label="Rentang waktu">
            @foreach([7,30,90] as $days)
                <a href="{{ route('dashboard', ['period' => $days]) }}" class="{{ $period === $days ? 'active' : '' }}" aria-current="{{ $period === $days ? 'page' : 'false' }}">{{ $days }} hari</a>
            @endforeach
        </nav>
    </div>

    <section class="row g-3 mb-4" aria-label="Statistik ringkas">
        <div class="col-6 col-xl-3"><div class="metric"><div class="metric-head"><div class="metric-name">{{ $isOwner ? 'Omzet Penjualan' : 'Penjualan Saya' }}</div><div class="metric-icon"><i class="bi bi-wallet2"></i></div></div><div class="metric-value">{{ $money($stats['revenue']) }}</div><div class="metric-sub">Transaksi selesai</div></div></div>
        <div class="col-6 col-xl-3"><div class="metric"><div class="metric-head"><div class="metric-name">Transaksi Selesai</div><div class="metric-icon green"><i class="bi bi-bag-check"></i></div></div><div class="metric-value">{{ number_format($stats['completed'], 0, ',', '.') }}</div><div class="metric-sub">Dalam periode terpilih</div></div></div>
        <div class="col-6 col-xl-3"><div class="metric"><div class="metric-head"><div class="metric-name">Menunggu Proses</div><div class="metric-icon orange"><i class="bi bi-hourglass-split"></i></div></div><div class="metric-value">{{ number_format($stats['pending'], 0, ',', '.') }}</div><div class="metric-sub">Transaksi pending</div></div></div>
        <div class="col-6 col-xl-3"><div class="metric"><div class="metric-head"><div class="metric-name">Stok Perlu Perhatian</div><div class="metric-icon purple"><i class="bi bi-exclamation-triangle"></i></div></div><div class="metric-value">{{ number_format($stats['low_stock'], 0, ',', '.') }}</div><div class="metric-sub">Bahan di bawah / sama minimum</div></div></div>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-xl-8"><div class="panel">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><div><h2 class="panel-title">Tren Penjualan</h2><div class="tiny muted mt-1">Total transaksi completed per hari</div></div><span class="pill">{{ $period }} Hari</span></div>
            <div style="height:265px;position:relative"><canvas id="salesChart" role="img" aria-label="Grafik penjualan {{ $period }} hari terakhir"></canvas><div id="chartUnavailable" class="empty d-none">Grafik tidak dapat dimuat. Data angka tetap tersedia di kartu ringkasan.</div></div>
        </div></div>
        <div class="col-xl-4"><div class="panel">
            <div class="d-flex align-items-center justify-content-between mb-3"><h2 class="panel-title">Aksi Cepat</h2><i class="bi bi-lightning-charge text-warning"></i></div>
            <div class="d-grid gap-2">
                <a class="action-card" href="{{ route('ingredients.index') }}"><div class="item-icon"><i class="bi bi-box-seam"></i></div><div><div class="fw-bold">Kelola Persediaan</div><div class="tiny muted">Cek stok bahan baku</div></div><i class="bi bi-chevron-right ms-auto muted"></i></a>
                <a class="action-card" href="{{ route('ingredients.history') }}"><div class="item-icon"><i class="bi bi-clock-history"></i></div><div><div class="fw-bold">Riwayat Perubahan</div><div class="tiny muted">Lihat stok masuk dan keluar</div></div><i class="bi bi-chevron-right ms-auto muted"></i></a>
                <a class="action-card" href="{{ route('menu') }}"><div class="item-icon"><i class="bi bi-shop"></i></div><div><div class="fw-bold">Lihat Menu</div><div class="tiny muted">Katalog produk aktif</div></div><i class="bi bi-chevron-right ms-auto muted"></i></a>
                @if($isOwner)
                <a class="action-card" href="{{ route('ingredients.create') }}"><div class="item-icon"><i class="bi bi-plus-circle"></i></div><div><div class="fw-bold">Tambah Bahan Baku</div><div class="tiny muted">Master persediaan baru</div></div><i class="bi bi-chevron-right ms-auto muted"></i></a>
                @endif
            </div>
        </div></div>
    </section>

    <section class="row g-3 mb-4">
        <div class="col-xl-7"><div class="panel">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3"><div><h2 class="panel-title">Peringatan Stok Minimum</h2><div class="tiny muted mt-1">Bahan baku yang membutuhkan perhatian</div></div><a href="{{ route('ingredients.index', ['stock_status' => 'low']) }}" class="tiny fw-bold" style="color:var(--red-dark)">Lihat semua <i class="bi bi-arrow-right"></i></a></div>
            <input id="stockSearch" class="form-control rounded-3 mb-3" type="search" placeholder="Cari bahan baku di daftar ini..." aria-label="Cari stok menipis">
            <div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>BAHAN</th><th>STOK</th><th>MINIMUM</th><th>STATUS</th></tr></thead><tbody id="stockRows">
                @forelse($lowStock as $item)
                    <tr data-name="{{ mb_strtolower($item->ingredient_name) }}"><td class="fw-semibold">{{ $item->ingredient_name }}</td><td>{{ $stockFormat($item->stock) }} {{ $item->unit }}</td><td>{{ $stockFormat($item->minimum_stock) }} {{ $item->unit }}</td><td><span class="status cancelled">{{ (float)$item->stock <= 0 ? 'Habis' : 'Menipis' }}</span></td></tr>
                @empty
                    <tr><td colspan="4" class="empty"><i class="bi bi-check-circle"></i>Semua stok berada di atas batas minimum.</td></tr>
                @endforelse
            </tbody></table></div>
            <div id="stockNoMatch" class="tiny muted text-center py-3 d-none">Bahan baku tidak ditemukan pada daftar ini.</div>
        </div></div>
        <div class="col-xl-5"><div class="panel">
            @if($isOwner)
                <div class="d-flex justify-content-between mb-3 align-items-center"><h2 class="panel-title">Menu Terlaris</h2><span class="pill">{{ $period }} Hari</span></div>
                @forelse($topProducts as $product)
                    @php $maxSold = max(1, (int) ($topProducts->max('sold') ?? 1)); @endphp
                    <div class="mb-3"><div class="d-flex justify-content-between gap-2 mb-2"><span class="fw-semibold text-truncate" title="{{ $product->name }}">{{ $product->name }}</span><span class="tiny muted flex-shrink-0">{{ (int)$product->sold }} terjual</span></div><div class="stock-progress"><div style="width:{{ min(100, (int) round($product->sold / $maxSold * 100)) }}%"></div></div></div>
                @empty
                    <div class="empty"><i class="bi bi-basket"></i>Belum ada menu terjual pada periode ini.</div>
                @endforelse
            @else
                <h2 class="panel-title mb-3">Info Operasional</h2>
                <div class="d-flex align-items-center gap-3 py-3 border-bottom"><div class="item-icon"><i class="bi bi-basket"></i></div><div><div class="fw-bold">{{ $stats['products'] }} Produk Aktif</div><div class="tiny muted">Tersedia pada katalog menu</div></div></div>
                <div class="d-flex align-items-center gap-3 py-3 border-bottom"><div class="item-icon"><i class="bi bi-box"></i></div><div><div class="fw-bold">{{ $stats['ingredients'] }} Bahan Baku</div><div class="tiny muted">Terdaftar dalam persediaan</div></div></div>
                <div class="d-flex align-items-center gap-3 py-3"><div class="item-icon"><i class="bi bi-exclamation-circle"></i></div><div><div class="fw-bold">{{ $stats['low_stock'] }} Perlu Dicek</div><div class="tiny muted">Stok minimum atau habis</div></div></div>
            @endif
        </div></div>
    </section>

    <section class="row g-3">
        <div class="col-xl-7"><div class="panel">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-3"><div><h2 class="panel-title">Transaksi Terbaru</h2><div class="tiny muted mt-1">{{ $isOwner ? 'Aktivitas seluruh kasir' : 'Hanya transaksi yang Anda input' }}</div></div><span class="pill">{{ $period }} Hari</span></div>
            <div class="table-responsive"><table class="table align-middle"><thead><tr><th>TRANSAKSI</th><th>TOTAL</th><th>STATUS</th></tr></thead><tbody>
                @forelse($recentTransactions as $transaction)
                    <tr><td><div class="fw-semibold">{{ $transaction->transaction_code }}</div><div class="tiny muted">{{ $dateFmt($transaction->transaction_date) }} · {{ $transaction->cashier_name }}</div></td><td class="fw-semibold">{{ $money($transaction->total_price) }}</td><td><span class="status {{ in_array($transaction->status, ['pending','completed','cancelled']) ? $transaction->status : 'pending' }}">{{ match($transaction->status) { 'completed' => 'Selesai', 'pending' => 'Menunggu', 'cancelled' => 'Batal', default => ucfirst($transaction->status) } }}</span></td></tr>
                @empty
                    <tr><td colspan="3" class="empty"><i class="bi bi-receipt"></i>Belum ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody></table></div>
        </div></div>
        <div class="col-xl-5"><div class="panel">
            <h2 class="panel-title mb-1">Aktivitas Stok Terbaru</h2><div class="tiny muted mb-3">{{ $isOwner ? 'Aktivitas seluruh pengguna' : 'Aktivitas stok yang Anda catat' }}</div>
            @forelse($recentMovements as $move)
                <div class="activity-row"><div class="item-icon"><i class="bi {{ $move->movement_type === 'in' ? 'bi-arrow-down-left' : ($move->movement_type === 'out' ? 'bi-arrow-up-right' : 'bi-arrow-left-right') }}"></i></div><div class="flex-grow-1"><div class="fw-bold">{{ $move->ingredient_name }}</div><div class="tiny muted">{{ $move->actor_name }} · {{ $dateFmt($move->created_at) }}</div></div><span class="tiny fw-bold" style="color:var(--red-dark)">{{ $move->movement_type === 'in' ? '+' : ($move->movement_type === 'out' ? '−' : '±') }}{{ $stockFormat(abs((float)$move->quantity)) }} {{ $move->unit }}</span></div>
            @empty
                <div class="empty"><i class="bi bi-clock-history"></i>Belum ada riwayat perubahan stok.</div>
            @endforelse
        </div></div>
    </section>

    <div class="tiny muted text-center mt-4">© {{ date('Y') }} Sabana Fried Chicken · Kelompok 5 · Dashboard {{ $roleLabel }}</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    // Pencarian bahan baku pada daftar stok minimum.
    const search = document.getElementById('stockSearch');
    const rows = [...document.querySelectorAll('#stockRows tr[data-name]')];
    const noMatch = document.getElementById('stockNoMatch');

    if (search && noMatch) {
        search.addEventListener('input', () => {
            const query = search.value.toLocaleLowerCase('id-ID').trim();
            let visibleRows = 0;

            rows.forEach((row) => {
                const ingredientName = (row.dataset.name || '').toLocaleLowerCase('id-ID');
                const matches = ingredientName.includes(query);

                row.classList.toggle('d-none', !matches);
                if (matches) visibleRows += 1;
            });

            noMatch.classList.toggle('d-none', visibleRows > 0 || rows.length === 0);
        });
    }

    // Grafik penjualan. Jika Chart.js gagal dimuat, tampilkan pesan pengganti.
    const canvas = document.getElementById('salesChart');
    const unavailable = document.getElementById('chartUnavailable');

    if (!canvas) return;

    if (window.Chart) {
        const chartLabels = {{ \Illuminate\Support\Js::from($chartLabels) }};
        const chartValues = {{ \Illuminate\Support\Js::from($chartValues) }};
        const compactCurrency = new Intl.NumberFormat('id-ID', {
            notation: 'compact',
            maximumFractionDigits: 1
        });
        const fullCurrency = new Intl.NumberFormat('id-ID');

        new Chart(canvas, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: chartValues,
                    borderColor: '#c94f54',
                    backgroundColor: (context) => {
                        const chart = context.chart;
                        const { ctx, chartArea } = chart;
                        if (!chartArea) return 'rgba(201,79,84,.10)';

                        const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                        gradient.addColorStop(0, 'rgba(201,79,84,.22)');
                        gradient.addColorStop(1, 'rgba(201,79,84,.015)');
                        return gradient;
                    },
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#c94f54',
                    pointBorderWidth: 2,
                    pointRadius: {{ $period > 30 ? 0 : 3 }},
                    pointHoverRadius: 6,
                    fill: true,
                    tension: .38,
                    borderWidth: 2.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        displayColors: false,
                        backgroundColor: '#382a28',
                        padding: 12,
                        titleFont: { family: 'DM Sans', weight: '700' },
                        bodyFont: { family: 'DM Sans', weight: '600' },
                        callbacks: {
                            label: (context) => 'Rp' + fullCurrency.format(context.parsed.y || 0)
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        border: { display: false },
                        ticks: {
                            color: '#948782',
                            maxTicksLimit: 8,
                            font: { family: 'DM Sans', size: 10 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f2eae6', drawBorder: false },
                        border: { display: false },
                        ticks: {
                            color: '#948782',
                            maxTicksLimit: 5,
                            padding: 8,
                            font: { family: 'DM Sans', size: 10 },
                            callback: (value) => 'Rp' + compactCurrency.format(value)
                        }
                    }
                }
            }
        });
    } else {
        canvas.classList.add('d-none');
        unavailable?.classList.remove('d-none');
    }
});
</script>
</body>
</html>
