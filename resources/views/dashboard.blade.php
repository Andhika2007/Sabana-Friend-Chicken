<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard {{ $isOwner ? 'Owner' : 'Staff' }} | Sabana</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--red:#D35A5A;--red-dark:#B34545;--cream:#FDF8F5;--ink:#333333;--muted:#8F8790;--line:#F0E8E4}
        body{background:var(--cream);font-family:Poppins,sans-serif;color:var(--ink);font-size:.88rem}
        a{text-decoration:none}.sidebar{width:255px;position:fixed;top:0;bottom:0;left:0;background:white;border-right:1px solid var(--line);z-index:1020;display:flex;flex-direction:column;padding:26px 16px}
        .brand{font-size:1.65rem;font-weight:800;letter-spacing:-1px;color:var(--red)}.brand span{color:var(--ink)}
        .sidebar-label{font-size:.67rem;text-transform:uppercase;letter-spacing:1.6px;color:#A9A2A2;font-weight:700;padding:0 14px;margin:24px 0 10px}
        .side-link{color:#746D6D;border-radius:12px;display:flex;align-items:center;gap:12px;padding:12px 14px;font-weight:600;margin-bottom:4px;transition:.2s}
        .side-link i{font-size:1.15rem}.side-link.active,.side-link:hover{background:#FFF0F0;color:var(--red-dark)}
        .sidebar-bottom{margin-top:auto;border-top:1px solid var(--line);padding-top:14px}
        .logout-button{border:0;background:transparent;width:100%;text-align:left}
        .main-area{margin-left:255px;min-height:100vh;padding:25px 32px 42px}
        .topbar{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:25px}
        .identity{display:flex;align-items:center;gap:12px}.avatar{width:42px;height:42px;background:#FFE5E5;border-radius:14px;display:grid;place-items:center;color:var(--red-dark);font-weight:800}
        .eyebrow{font-size:.69rem;letter-spacing:1.4px;font-weight:800;text-transform:uppercase;color:var(--red-dark)}
        .page-title{font-size:clamp(1.4rem,2.7vw,2rem);font-weight:800;letter-spacing:-.7px}
        .welcome{background:linear-gradient(115deg,#D35A5A,#B9484F);border-radius:24px;padding:30px;color:white;position:relative;overflow:hidden}
        .welcome:after{content:"";position:absolute;width:255px;height:255px;right:-35px;top:-110px;border-radius:50%;border:55px solid #ffffff12;pointer-events:none}
        .welcome h2{font-size:1.55rem;font-weight:800}.welcome p{color:#FFF0F0;line-height:1.8;max-width:640px}
        .welcome .btn{border-radius:50px;font-weight:700;font-size:.78rem;padding:10px 18px}
        .metric{height:100%;background:#fff;border-radius:19px;border:1px solid var(--line);padding:21px;box-shadow:0 6px 22px rgba(65,40,40,.035)}
        .metric-head{display:flex;justify-content:space-between;align-items:start;gap:8px}.metric-icon{width:43px;height:43px;display:grid;place-items:center;border-radius:13px;font-size:1.25rem;background:#FFF0F0;color:var(--red)}
        .metric-icon.orange{background:#FFF4DF;color:#CE8A20}.metric-icon.green{background:#E8F6EF;color:#319D69}.metric-icon.purple{background:#F0EDFF;color:#8174CB}
        .metric-name{font-size:.76rem;font-weight:600;color:var(--muted)}.metric-value{font-size:clamp(1.25rem,2vw,1.75rem);font-weight:800;margin:15px 0 3px;letter-spacing:-.5px;overflow-wrap:anywhere}
        .metric-sub{color:var(--muted);font-size:.72rem}.panel{background:white;border-radius:19px;border:1px solid var(--line);padding:22px;height:100%;box-shadow:0 6px 22px rgba(65,40,40,.03)}
        .panel-title{font-size:1rem;font-weight:800;margin:0}.muted{color:var(--muted)}.tiny{font-size:.72rem}.pill{display:inline-block;border-radius:50px;background:#FFF1F1;padding:7px 12px;color:var(--red-dark);font-weight:700;font-size:.7rem}
        .period-nav{background:#F8F5F3;border-radius:11px;padding:4px;display:flex;gap:3px}.period-nav a{font-size:.72rem;font-weight:700;padding:8px 11px;border-radius:8px;color:#8A8181}
        .period-nav a.active{background:white;color:var(--red-dark);box-shadow:0 2px 8px #00000009}
        .table{--bs-table-bg:transparent;font-size:.79rem}.table>:not(caption)>*>*{padding:13px 9px;border-bottom-color:#F3EEEA}
        .table th{color:#A19A9A;font-weight:600;font-size:.7rem}.table tbody tr:last-child td{border-bottom:0}
        .status{font-weight:700;font-size:.68rem;padding:6px 10px;border-radius:20px;display:inline-block}
        .status.completed{background:#E5F7ED;color:#278854}.status.pending{background:#FFF3DB;color:#A56D12}.status.cancelled{background:#FDEAEA;color:#B45B5B}
        .stock-progress{height:6px;border-radius:10px;background:#F7EDEA;overflow:hidden}.stock-progress>div{height:100%;background:var(--red);border-radius:10px}
        .item-icon{width:37px;height:37px;border-radius:11px;display:grid;place-items:center;background:#FFF0F0;color:var(--red);flex-shrink:0}
        .activity-row{display:flex;align-items:start;gap:11px;padding:11px 0;border-bottom:1px solid var(--line)}.activity-row:last-child{border:0}
        .action-card{border:1px solid var(--line);border-radius:15px;padding:15px;color:var(--ink);display:flex;align-items:center;gap:12px;transition:.2s}
        .action-card:hover{transform:translateY(-2px);border-color:#E8B6B6;color:var(--red-dark);box-shadow:0 8px 18px #D35A5A10}
        .empty{padding:28px 12px;text-align:center;color:#998F8F}.empty i{display:block;font-size:2rem;color:#D9BCBC;margin-bottom:9px}
        .mobile-header{display:none}.offcanvas{--bs-offcanvas-width:255px}.offcanvas .side-link{font-size:.9rem}
        @media(max-width:991px){.sidebar{display:none}.main-area{margin:0;padding:15px 14px 32px}.mobile-header{display:flex}.topbar{margin-top:8px}.welcome{padding:24px}.panel{padding:18px}}
        @media(max-width:576px){.welcome h2{font-size:1.22rem}.metric{padding:15px}.metric-value{font-size:1.3rem}.panel-title{font-size:.93rem}.period-nav a{padding:7px}.page-title{font-size:1.4rem}}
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
    const search = document.getElementById('stockSearch');
    const rows = [...document.querySelectorAll('#stockRows tr[data-name]')];
    const noMatch = document.getElementById('stockNoMatch');
    search.addEventListener('input', () => {
        const q = search.value.toLocaleLowerCase('id-ID').trim();
        let visible = 0;
        rows.forEach(row => {
            const match = row.dataset.name.includes(q);
            row.classList.toggle('d-none', !match);
            if (match) visible++;
        });
        noMatch.classList.toggle('d-none', visible > 0 || rows.length === 0);
    });

    const canvas = document.getElementById('salesChart');
    if (window.Chart) {
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: {{ \Illuminate\Support\Js::from($chartLabels) }},
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: {{ \Illuminate\Support\Js::from($chartValues) }},
                    borderColor: '#D35A5A',
                    backgroundColor: 'rgba(211,90,90,.10)',
                    pointRadius: {{ $period > 30 ? 0 : 2 }},
                    pointHoverRadius: 5,
                    fill: true, tension: .35, borderWidth: 2.5
                }]
            },
            options: {
                responsive:true,maintainAspectRatio:false,
                interaction:{mode:'index',intersect:false},
                plugins:{legend:{display:false},tooltip:{callbacks:{label:c => 'Rp'+new Intl.NumberFormat('id-ID').format(c.parsed.y)}}},
                scales:{x:{grid:{display:false},ticks:{maxTicksLimit:8}},y:{beginAtZero:true,ticks:{callback:v => 'Rp'+new Intl.NumberFormat('id-ID',{notation:'compact'}).format(v)}}}
            }
        });
    } else {
        canvas.classList.add('d-none');
        document.getElementById('chartUnavailable').classList.remove('d-none');
    }
});
</script>
</body>
</html>
