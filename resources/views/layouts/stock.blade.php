<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Manajemen Stok') | Sabana Fried Chicken</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('layouts.sidebar-style')
    <style>
        .page-title{font-size:clamp(1.5rem,3vw,2rem);font-weight:800;letter-spacing:-.7px}
        .soft-card{border:1px solid var(--line);border-radius:20px;background:white;box-shadow:0 5px 20px rgba(0,0,0,.035)}
        .stat-icon{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:14px;background:#FFF0F0;color:var(--red);font-size:1.4rem}
        .btn-sabana{background:var(--red);color:white;border:1px solid var(--red);font-weight:600;border-radius:12px}
        .btn-sabana:hover{background:var(--red-dark);color:white}
        .btn-outline-sabana{color:var(--red-dark);border:1px solid var(--red);font-weight:600;border-radius:12px}
        .btn-outline-sabana:hover{background:var(--red);color:white}
        .form-control,.form-select{border-radius:12px;padding:11px 14px}
        .form-control:focus,.form-select:focus{border-color:var(--red);box-shadow:0 0 0 .2rem rgba(211,90,90,.12)}
        .table thead th{background:#FFF5F3;color:#80504A;font-size:.78rem;font-weight:700;padding:16px;white-space:nowrap}
        .table tbody td{padding:15px 16px;vertical-align:middle;font-size:.85rem}
        .alert{border-radius:13px}
    </style>
    @stack('styles')
</head>
<body>
    @include('partials.sidebar')
    <main class="main-area">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="text-uppercase fw-bold mb-1" style="font-size:.69rem;letter-spacing:1.4px;color:var(--red-dark)">
                    Operasional / @yield('title', 'Persediaan')
                </div>
                <div class="text-muted small">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="fw-bold">{{ auth()->user()->name }}</div>
                    <div class="tiny muted">{{ auth()->user()->isOwner() ? 'Owner' : 'Staff' }}</div>
                </div>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
