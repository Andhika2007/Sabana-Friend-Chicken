@extends('layouts.stock')

@section('title', 'Data Penjualan')

@section('content')
<style>
    .sales-monitor { --sm-brand:#b83e43; --sm-deep:#792b31; --sm-muted:#716967; --sm-line:#eee4e0; }
    .sales-monitor .sm-header { display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:16px; margin-bottom:24px; }
    .sales-monitor .sm-card { background:#fff; border:1px solid var(--sm-line); border-radius:18px; padding:20px; height:100%; box-shadow:0 7px 25px rgba(76,40,35,.045); }
    .sales-monitor .sm-kpi { min-height:150px; display:flex; flex-direction:column; gap:8px; }
    .sales-monitor .sm-kpi-head { display:flex; align-items:center; justify-content:space-between; gap:8px; color:var(--sm-muted); font-size:.84rem; font-weight:600; }
    .sales-monitor .sm-icon { width:38px; height:38px; display:grid; place-items:center; border-radius:12px; flex-shrink:0; font-size:1.05rem; }
    .sales-monitor .sm-icon-red { color:#a9363d; background:#fff0ed; }
    .sales-monitor .sm-icon-green { color:#14765a; background:#e8f6ef; }
    .sales-monitor .sm-icon-amber { color:#925a10; background:#fff4db; }
    .sales-monitor .sm-icon-gray { color:#5c5b67; background:#f2f1f5; }
    .sales-monitor .sm-kpi-value { font-size:clamp(1.3rem,2vw,1.8rem); font-weight:800; letter-spacing:-.035em; color:#292322; overflow-wrap:anywhere; line-height:1.18; font-variant-numeric:tabular-nums; }
    .sales-monitor .sm-kpi-main { background:linear-gradient(135deg,#873038,#bf4c50); border-color:transparent; }
    .sales-monitor .sm-kpi-main .sm-kpi-value, .sales-monitor .sm-kpi-main .sm-kpi-head {color:#fff;}
    .sales-monitor .sm-kpi-main .sm-note {color:#fff2ee;}
    .sales-monitor .sm-kpi-main .sm-icon { background:rgba(255,255,255,.18); color:#fff; }
    .sales-monitor .sm-note {font-size:.75rem;color:var(--sm-muted);line-height:1.55;}
    .sales-monitor .sm-title { font-size:1rem; font-weight:750; margin:0 0 5px; color:var(--sm-deep); }
    .sales-monitor .sm-filter .form-label {font-size:.8rem;font-weight:650;}
    .sales-monitor .sm-filter .form-control,.sales-monitor .sm-filter .form-select {min-height:42px;}
    .sales-monitor .sm-filter .form-control:focus,.sales-monitor .sm-filter .form-select:focus {border-color:#d58487;box-shadow:0 0 0 .2rem rgba(184,62,67,.12);}
    .sales-monitor .sm-permission { display:flex; gap:10px; align-items:flex-start; background:#fff8ed; color:#684e31; border:1px solid #f5e5cb; padding:12px 15px; border-radius:13px; font-size:.82rem; }
    .sales-monitor .sm-bar-list { display:flex; flex-direction:column; gap:12px; margin-top:18px; }
    .sales-monitor .sm-bar-row {display:grid; grid-template-columns:minmax(76px,95px) minmax(60px,1fr) minmax(86px,120px);gap:9px;align-items:center;font-size:.73rem;}
    .sales-monitor .sm-bar-track {height:13px;background:#f6eeeb;border-radius:6px;overflow:hidden;}
    .sales-monitor .sm-bar-fill {height:100%;width:var(--sm-width,0%);background:linear-gradient(90deg,#a9363d,#df8581);border-radius:6px;transform-origin:left;}
    .sales-monitor .sm-bar-value {text-align:right;font-weight:700;color:#4d403d;font-variant-numeric:tabular-nums;}
    .sales-monitor .sm-payment { padding:13px 0; border-bottom:1px solid #f1ece9; }
    .sales-monitor .sm-payment:last-child {border:0;padding-bottom:0;}
    .sales-monitor .sm-payment-top {display:flex;justify-content:space-between;gap:12px;align-items:flex-start;}
    .sales-monitor .sm-payment-label {font-weight:700;font-size:.83rem;overflow-wrap:anywhere;}
    .sales-monitor .sm-payment-amount {font-weight:700;font-size:.83rem;text-align:right;overflow-wrap:anywhere;}
    .sales-monitor .sm-mini-track {height:7px;margin:9px 0 5px;background:#f2efec;border-radius:99px;overflow:hidden;}
    .sales-monitor .sm-mini-fill {height:100%;width:var(--sm-width,0%);background:#c94f54;transform-origin:left;border-radius:99px;}
    .sales-monitor .sm-status-row {display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;}
    .sales-monitor .sm-status-row span {font-size:.78rem;border:1px solid var(--sm-line);background:#faf8f6;padding:7px 10px;border-radius:10px;}
    .sales-monitor .sm-table th {color:var(--sm-muted);font-size:.76rem;white-space:nowrap;font-weight:650;border-bottom:1px solid #eae4e1;}
    .sales-monitor .sm-table td {font-size:.8rem;vertical-align:middle;padding-top:14px;padding-bottom:14px;}
    .sales-monitor .sm-empty {text-align:center;padding:28px 10px;color:var(--sm-muted);}
    .sales-monitor .sm-empty i {display:block;font-size:1.8rem;margin-bottom:7px;color:#ad7472;}
    .sales-monitor [hidden] {display:none!important;}
    .sales-monitor .btn { white-space:normal; }
    @keyframes sm-enter {from {opacity:0;translate:0 12px;}to {opacity:1;translate:0 0;}}
    @keyframes sm-grow {from {transform:scaleX(0);}to {transform:scaleX(1);}}
    @media (prefers-reduced-motion:no-preference) {
        .sales-monitor .sm-animate { animation:sm-enter .48s cubic-bezier(.22,1,.36,1) backwards;animation-delay:var(--sm-delay,0ms); }
        .sales-monitor .sm-bar-fill,.sales-monitor .sm-mini-fill {animation:sm-grow .65s cubic-bezier(.22,1,.36,1) .2s backwards;}
        .sales-monitor .sm-kpi {transition:box-shadow .22s ease,translate .22s ease;}
        @media (hover:hover) and (pointer:fine) { .sales-monitor .sm-kpi:hover {translate:0 -3px;box-shadow:0 12px 28px rgba(76,40,35,.09);} }
    }
    @media (max-width:575.98px) {
        .sales-monitor .sm-card {padding:15px;border-radius:15px;}
        .sales-monitor .sm-kpi {min-height:125px;}
        .sales-monitor .sm-bar-row {grid-template-columns:66px minmax(35px,1fr) minmax(72px,95px);gap:5px;font-size:.68rem;}
    }
</style>

@php
    $filterPeriod = $period ?? request('period', 'all');
    $filterStatus = $status ?? request('status', '');
    $filterSearch = $search ?? request('search', '');
    $filterDate = $period_date ?? request('period_date', now()->toDateString());
    $filterFrom = $from ?? request('from', '');
    $filterTo = $to ?? request('to', '');
    $periodLabels = ['all' => 'Semua periode', 'daily' => 'Harian', 'weekly' => 'Mingguan',
                     'monthly' => 'Bulanan', 'yearly' => 'Tahunan', 'custom' => 'Rentang tanggal'];
    $statusLabels = ['completed' => 'Selesai', 'pending' => 'Pending', 'cancelled' => 'Dibatalkan'];
    $paymentLabels = ['cash' => 'Tunai', 'midtrans' => 'Midtrans Sandbox', 'qr_demo' => 'QR Demo'];
    $formatMoney = fn ($value) => 'Rp ' . number_format((float) $value, 0, ',', '.');
    $filterParams = array_filter([
        'search' => $filterSearch, 'status' => $filterStatus, 'period' => $filterPeriod,
        'period_date' => $filterDate, 'from' => $filterFrom, 'to' => $filterTo,
    ], fn ($value) => $value !== null && $value !== '');
@endphp

<div class="sales-monitor">
    <div class="sm-header">
        <div>
            <h1 class="page-title mb-1">Data Penjualan</h1>
            <p class="text-muted mb-0">Pantau nilai penjualan dan aktivitas transaksi Sabana.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pos.history', $filterParams) }}" class="btn btn-outline-secondary">
                <i class="bi bi-clock-history me-1" aria-hidden="true"></i> Riwayat
            </a>
            @if(\Illuminate\Support\Facades\Route::has('pos.history.export'))
                <a href="{{ route('pos.history.export', $filterParams) }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i> Excel
                </a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('pos.history.export.pdf'))
                <a href="{{ route('pos.history.export.pdf', $filterParams) }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> PDF
                </a>
            @endif
            <a href="{{ route('pos.index') }}" class="btn btn-sabana">
                <i class="bi bi-cart3 me-1" aria-hidden="true"></i> Kasir
            </a>
        </div>
    </div>

    <div class="sm-card sm-filter mb-4 sm-animate">
        <form action="{{ route('pos.sales-data') }}" method="GET" id="salesMonitorForm">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-lg-3 col-md-6">
                    <label for="sm-search" class="form-label">Cari transaksi</label>
                    <input id="sm-search" type="search" name="search" value="{{ $filterSearch }}" class="form-control" placeholder="Nomor transaksi">
                </div>
                <div class="col-6 col-lg-2 col-md-3">
                    <label for="sm-status" class="form-label">Status</label>
                    <select id="sm-status" name="status" class="form-select">
                        <option value="">Semua status</option>
                        @foreach($statusLabels as $key => $label)
                            <option value="{{ $key }}" @selected($filterStatus === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-3 col-md-3">
                    <label for="sm-period" class="form-label">Periode</label>
                    <select id="sm-period" name="period" class="form-select">
                        @foreach($periodLabels as $key => $label)
                            <option value="{{ $key }}" @selected($filterPeriod === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-4" id="sm-date-wrapper" @if(!in_array($filterPeriod, ['daily','weekly','monthly','yearly'], true)) hidden @endif>
                    <label for="sm-date" id="sm-date-label" class="form-label">Tanggal acuan</label>
                    <input id="sm-date" name="period_date" type="date" class="form-control" value="{{ $filterDate }}">
                </div>
            </div>
            <div class="row g-3 mt-1" id="sm-custom-wrapper" @if($filterPeriod !== 'custom') hidden @endif>
                <div class="col-6 col-md-4">
                    <label for="sm-from" class="form-label">Dari tanggal</label>
                    <input id="sm-from" name="from" type="date" class="form-control" value="{{ $filterFrom }}">
                </div>
                <div class="col-6 col-md-4">
                    <label for="sm-to" class="form-label">Sampai tanggal</label>
                    <input id="sm-to" name="to" type="date" class="form-control" value="{{ $filterTo }}">
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap mt-3">
                <button type="submit" class="btn btn-sabana"><i class="bi bi-funnel me-1" aria-hidden="true"></i> Terapkan filter</button>
                <a href="{{ route('pos.sales-data') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
            @if($errors->any())
                <div class="alert alert-danger mt-3 mb-0" role="alert">
                    @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
                </div>
            @endif
        </form>
    </div>

    @isset($monitoring)
        @php
            $summary = $monitoring['summary'];
            $trend = $monitoring['trend'];
            $payments = $monitoring['payments'];
            $recent = $monitoring['recent'];
            $trendMax = max(1, (float) $trend->max('revenue'));
            $kpis = [
                ['label'=>'Nilai transaksi selesai', 'value'=>$formatMoney($summary['completed_value']), 'note'=>'Termasuk transaksi Sandbox dan QR Demo', 'icon'=>'bi-wallet2', 'tone'=>'main'],
                ['label'=>'Total transaksi', 'value'=>number_format($summary['total_transactions'], 0, ',', '.'), 'note'=>'Semua status sesuai filter', 'icon'=>'bi-receipt', 'tone'=>'red'],
                ['label'=>'Transaksi selesai', 'value'=>number_format($summary['completed_count'], 0, ',', '.'), 'note'=>number_format($summary['completion_rate'], 1, ',', '.') . '% dari total transaksi', 'icon'=>'bi-check-circle', 'tone'=>'green'],
                ['label'=>'Menunggu pembayaran', 'value'=>number_format($summary['pending_count'], 0, ',', '.'), 'note'=>$formatMoney($summary['pending_value']) . ' belum selesai', 'icon'=>'bi-hourglass-split', 'tone'=>'amber'],
                ['label'=>'Transaksi dibatalkan', 'value'=>number_format($summary['cancelled_count'], 0, ',', '.'), 'note'=>'Tidak dihitung dalam nilai selesai', 'icon'=>'bi-x-circle', 'tone'=>'gray'],
                ['label'=>'Rata-rata transaksi selesai', 'value'=>$formatMoney($summary['average_value']), 'note'=>'Nilai selesai dibagi jumlah selesai', 'icon'=>'bi-calculator', 'tone'=>'red'],
            ];
        @endphp
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h2 class="sm-title mb-0">Ringkasan penjualan</h2>
            <span class="sm-note">{{ $periodLabels[$filterPeriod] ?? $filterPeriod }}
                @if($filterPeriod === 'custom' && $filterFrom && $filterTo) · {{ $filterFrom }} s.d. {{ $filterTo }}
                @elseif($filterPeriod !== 'all' && $filterPeriod !== 'custom' && $filterDate) · {{ $filterDate }}
                @endif
                @if($filterStatus) · {{ $statusLabels[$filterStatus] ?? $filterStatus }} @endif
            </span>
        </div>
        <div class="row g-3 mb-4">
            @foreach($kpis as $index => $kpi)
                <div class="col-12 col-sm-6 col-xl-4 sm-animate" style="--sm-delay:{{ $index * 45 }}ms">
                    <article class="sm-card sm-kpi {{ $kpi['tone'] === 'main' ? 'sm-kpi-main' : '' }}">
                        <div class="sm-kpi-head"><span>{{ $kpi['label'] }}</span>
                            <span class="sm-icon sm-icon-{{ $kpi['tone'] }}"><i class="bi {{ $kpi['icon'] }}" aria-hidden="true"></i></span>
                        </div>
                        <div class="sm-kpi-value">{{ $kpi['value'] }}</div>
                        <div class="sm-note mt-auto">{{ $kpi['note'] }}</div>
                    </article>
                </div>
            @endforeach
        </div>
        <div class="sm-permission mb-4"><i class="bi bi-info-circle" aria-hidden="true"></i>
            <span>Ringkasan menghitung seluruh transaksi yang sesuai dengan filter. Nilai transaksi selesai tidak sama dengan laba bersih atau dana yang sudah masuk ke rekening; Midtrans Sandbox dan QR Demo merupakan metode uji coba pada sistem ini.</span>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-xl-7 sm-animate" style="--sm-delay:100ms">
                <section class="sm-card" aria-labelledby="sm-trend-heading">
                    <h2 id="sm-trend-heading" class="sm-title">Tren nilai transaksi selesai</h2>
                    <p class="sm-note mb-0">Maksimal 14 tanggal transaksi selesai terakhir dalam periode terpilih (rupiah).</p>
                    @if($trend->isEmpty())
                        <div class="sm-empty"><i class="bi bi-bar-chart" aria-hidden="true"></i>Belum ada transaksi selesai pada filter ini.</div>
                    @else
                        <div class="sm-bar-list">
                            @foreach($trend as $point)
                                @php
                                    $barWidth = max(0, min(100, (float) $point->revenue * 100 / $trendMax));
                                @endphp
                                <div class="sm-bar-row">
                                    <time datetime="{{ $point->sale_date }}">{{ \Illuminate\Support\Carbon::parse($point->sale_date)->format('d/m/Y') }}</time>
                                    <div class="sm-bar-track" aria-hidden="true"><div class="sm-bar-fill" style="--sm-width:{{ $barWidth }}%"></div></div>
                                    <span class="sm-bar-value">{{ $formatMoney($point->revenue) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>
            <div class="col-12 col-xl-5 sm-animate" style="--sm-delay:150ms">
                <section class="sm-card" aria-labelledby="sm-payment-heading">
                    <h2 id="sm-payment-heading" class="sm-title">Metode pembayaran</h2>
                    <p class="sm-note mb-0">Proporsi jumlah transaksi selesai, bukan proporsi nilai rupiah.</p>
                    @forelse($payments as $payment)
                        @php
                            $share = $summary['completed_count'] > 0 ? (int) $payment->transactions * 100 / $summary['completed_count'] : 0;
                        @endphp
                        <div class="sm-payment">
                            <div class="sm-payment-top">
                                <span class="sm-payment-label">{{ $paymentLabels[$payment->payment_method] ?? ($payment->payment_method ?: 'Tidak diketahui') }}</span>
                                <span class="sm-payment-amount">{{ $formatMoney($payment->revenue) }}</span>
                            </div>
                            <div class="sm-mini-track" aria-hidden="true"><div class="sm-mini-fill" style="--sm-width:{{ max(0,min(100,$share)) }}%"></div></div>
                            <div class="d-flex justify-content-between gap-2 sm-note"><span>{{ $payment->transactions }} transaksi</span><span>{{ number_format($share,1,',','.') }}%</span></div>
                        </div>
                    @empty
                        <div class="sm-empty"><i class="bi bi-credit-card" aria-hidden="true"></i>Belum ada pembayaran selesai.</div>
                    @endforelse
                    <div class="sm-status-row" aria-label="Jumlah menurut status">
                        <span>Selesai <strong>{{ $summary['completed_count'] }}</strong></span>
                        <span>Pending <strong>{{ $summary['pending_count'] }}</strong></span>
                        <span>Batal <strong>{{ $summary['cancelled_count'] }}</strong></span>
                    </div>
                </section>
            </div>
        </div>

        <section class="sm-card sm-animate" aria-labelledby="sm-recent-heading" style="--sm-delay:170ms">
            <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
                <div><h2 id="sm-recent-heading" class="sm-title">Transaksi terbaru</h2><p class="sm-note mb-0">Maksimal 10 transaksi sesuai filter.</p></div>
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('pos.history', $filterParams) }}">Lihat semua riwayat <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover sm-table mb-0">
                    <thead><tr><th scope="col">Nomor transaksi</th><th scope="col">Tanggal</th><th scope="col">Metode</th><th scope="col">Status</th><th scope="col" class="text-end">Total</th><th scope="col">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($recent as $sale)
                            <tr>
                                <td class="fw-semibold">{{ $sale->transaction_code }}</td>
                                <td>{{ $sale->transaction_date ? \Illuminate\Support\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') : 'Tidak tersedia' }}</td>
                                <td>{{ $paymentLabels[$sale->payment_method] ?? ($sale->payment_method ?: 'Tidak diketahui') }}</td>
                                <td><span class="badge {{ $sale->status === 'completed' ? 'bg-success' : ($sale->status === 'pending' ? 'bg-warning text-dark' : 'bg-secondary') }}">{{ $statusLabels[$sale->status] ?? $sale->status }}</span></td>
                                <td class="text-end fw-semibold text-nowrap">{{ $formatMoney($sale->total_price) }}</td>
                                <td>
                                    @if($sale->status === 'completed')
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('pos.receipt', $sale->id) }}"><i class="bi bi-receipt" aria-hidden="true"></i> Struk</a>
                                    @else
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('pos.history', array_merge($filterParams,['search'=>$sale->transaction_code])) }}">Lihat</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="sm-empty"><i class="bi bi-inbox" aria-hidden="true"></i>Tidak ada transaksi yang sesuai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @else
        <div class="alert alert-warning" role="alert">
            Data penjualan belum terhubung. Controller perlu mengirimkan variabel <code>$monitoring</code> dari query riwayat transaksi. Lihat petunjuk pemasangan.
        </div>
    @endisset
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('sm-period');
    const date = document.getElementById('sm-date');
    const start = document.getElementById('sm-from');
    const end = document.getElementById('sm-to');
    if (!select || !date || !start || !end) return;
    const update = () => {
        const period = select.value;
        const dated = ['daily','weekly','monthly','yearly'].includes(period);
        const custom = period === 'custom';
        document.getElementById('sm-date-wrapper').hidden = !dated;
        document.getElementById('sm-custom-wrapper').hidden = !custom;
        date.disabled = !dated; date.required = dated;
        start.disabled = !custom; end.disabled = !custom;
        start.required = custom; end.required = custom;
        document.getElementById('sm-date-label').textContent =
            ({daily:'Pilih tanggal',weekly:'Tanggal dalam minggu',monthly:'Tanggal dalam bulan',yearly:'Tanggal dalam tahun'})[period] || 'Tanggal acuan';
        end.min = start.value || '';
    };
    select.addEventListener('change', update);
    start.addEventListener('change', update);
    update();
});
</script>
@endpush
