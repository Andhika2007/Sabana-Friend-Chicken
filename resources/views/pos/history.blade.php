@extends('layouts.stock')

@section('title', 'Riwayat Penjualan')

@section('content')

<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-4">
    <div>
        <h1 class="page-title mb-1">Riwayat Penjualan</h1>
        <p class="text-muted mb-0">
            Pantau transaksi harian, mingguan, bulanan, dan tahunan.
        </p>
    </div>

    <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('pos.history.export', request()->except('page')) }}"
           class="btn btn-success">
            <i class="bi bi-file-earmark-excel me-1"></i>
            Export Excel
        </a>

        <a href="{{ route('pos.history.export.pdf', request()->except('page')) }}"
        class="btn btn-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i>
            Download PDF
        </a>

        <a class="btn btn-sabana" href="{{ route('pos.index') }}">
            <i class="bi bi-cart3 me-1"></i>
            Kembali ke Kasir
        </a>
    </div>
</div>

<div class="soft-card p-3 p-md-4">

    {{-- FILTER PENJUALAN --}}
    <form method="GET"
          action="{{ route('pos.history') }}"
          id="salesFilterForm"
          class="mb-4">

        <div class="row g-3 align-items-end">

            {{-- Pencarian --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Cari Transaksi</label>

                <input
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Nomor transaksi..."
                >
            </div>

            {{-- Status --}}
            <div class="col-6 col-md-2">
                <label class="form-label">Status</label>

                <select name="status" class="form-select">
                    <option value="">Semua status</option>

                    @foreach([
                        'pending' => 'Pending',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected($status === $value)>
                            {{ $label }}
                        </option>

                    @endforeach
                </select>
            </div>

            {{-- Periode --}}
            <div class="col-6 col-md-3">
                <label class="form-label">Periode Penjualan</label>

                <select
                    name="period"
                    id="salesPeriod"
                    class="form-select">

                    <option value="all"
                        @selected($period === 'all')}>
                        Semua Periode
                    </option>

                    <option value="daily"
                        @selected($period === 'daily')}>
                        Harian
                    </option>

                    <option value="weekly"
                        @selected($period === 'weekly')}>
                        Mingguan
                    </option>

                    <option value="monthly"
                        @selected($period === 'monthly')}>
                        Bulanan
                    </option>

                    <option value="yearly"
                        @selected($period === 'yearly')}>
                        Tahunan
                    </option>

                    <option value="custom"
                        @selected($period === 'custom')}>
                        Rentang Tanggal
                    </option>

                </select>
            </div>

            {{-- Tanggal acuan --}}
            <div class="col-12 col-md-3"
                 id="periodDateWrapper">

                <label class="form-label" id="periodDateLabel">
                    Tanggal Acuan
                </label>

                <input
                    type="date"
                    name="period_date"
                    value="{{ $period_date }}"
                    class="form-control"
                >
            </div>

        </div>

        {{-- Rentang Tanggal Khusus --}}
        <div class="row g-3 mt-1"
             id="customDateWrapper">

            <div class="col-6 col-md-3">
                <label class="form-label">Dari Tanggal</label>

                <input
                    type="date"
                    name="from"
                    value="{{ $from }}"
                    class="form-control"
                >
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label">Sampai Tanggal</label>

                <input
                    type="date"
                    name="to"
                    value="{{ $to }}"
                    class="form-control"
                >
            </div>

        </div>

        {{-- Tombol Filter --}}
        <div class="d-flex gap-2 mt-3">

            <button type="submit" class="btn btn-sabana">
                <i class="bi bi-search me-1"></i>
                Terapkan Filter
            </button>

            <a href="{{ route('pos.history') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Reset
            </a>

        </div>

    </form>

    {{-- INFORMASI PERIODE --}}
    @if($period === 'daily')
        <div class="alert alert-light border">
            <i class="bi bi-calendar-day me-2"></i>
            Menampilkan penjualan harian tanggal
            <strong>{{ \Carbon\Carbon::parse($period_date)->format('d F Y') }}</strong>.
        </div>

    @elseif($period === 'weekly')
        <div class="alert alert-light border">
            <i class="bi bi-calendar-week me-2"></i>
            Menampilkan penjualan mingguan berdasarkan tanggal acuan
            <strong>{{ \Carbon\Carbon::parse($period_date)->format('d F Y') }}</strong>.
            Periode dihitung dari Senin sampai Minggu.
        </div>

    @elseif($period === 'monthly')
        <div class="alert alert-light border">
            <i class="bi bi-calendar-month me-2"></i>
            Menampilkan penjualan bulan
            <strong>{{ \Carbon\Carbon::parse($period_date)->translatedFormat('F Y') }}</strong>.
        </div>

    @elseif($period === 'yearly')
        <div class="alert alert-light border">
            <i class="bi bi-calendar3 me-2"></i>
            Menampilkan penjualan tahun
            <strong>{{ \Carbon\Carbon::parse($period_date)->format('Y') }}</strong>.
        </div>
    @endif

    {{-- TABEL PENJUALAN --}}
    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse($sales as $sale)

                    <tr>

                        <td class="fw-semibold">
                            {{ $sale->transaction_code }}
                        </td>

                        <td>
                            {{ \Illuminate\Support\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $sale->cashier_name ?? '—' }}
                        </td>

                        <td>
                            @if($sale->payment_method === 'midtrans')
                                Midtrans Sandbox
                            @elseif($sale->payment_method === 'qr_demo')
                                QR Demo
                            @elseif($sale->payment_method === 'cash')
                                Cash
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            <span class="badge
                                {{ $sale->status === 'completed'
                                    ? 'bg-success'
                                    : ($sale->status === 'pending'
                                        ? 'bg-warning text-dark'
                                        : 'bg-secondary') }}">

                                {{ ucfirst($sale->status) }}

                            </span>
                        </td>

                        <td class="fw-semibold">
                            Rp {{ number_format($sale->total_price, 0, ',', '.') }}
                        </td>

                        <td>

                            @if($sale->status === 'completed')

                                <a class="btn btn-sm btn-outline-primary"
                                   href="{{ route('pos.receipt', $sale->id) }}">
                                    <i class="bi bi-receipt"></i>
                                    Struk
                                </a>

                            @elseif($sale->status === 'pending'
                                && $sale->payment_method === 'midtrans')

                                <a class="btn btn-sm btn-outline-primary"
                                   href="{{ route('pos.midtrans.show', $sale->id) }}">
                                    Lanjut Bayar
                                </a>

                            @elseif($sale->status === 'pending'
                                && $sale->payment_method === 'qr_demo')

                                <a class="btn btn-sm btn-outline-secondary"
                                   href="{{ route('pos.qr.pending', $sale->id) }}">
                                    Lihat QR
                                </a>

                            @else
                                —
                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7"
                            class="text-center text-muted py-4">

                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>

                            Belum ada transaksi yang sesuai.

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-3">
        {{ $sales->links() }}
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const periodSelect = document.getElementById('salesPeriod');
    const periodDateWrapper = document.getElementById('periodDateWrapper');
    const customDateWrapper = document.getElementById('customDateWrapper');
    const periodDateLabel = document.getElementById('periodDateLabel');

    function updatePeriodFields() {

        const period = periodSelect.value;

        const showPeriodDate = [
            'daily',
            'weekly',
            'monthly',
            'yearly'
        ].includes(period);

        periodDateWrapper.style.display =
            showPeriodDate ? '' : 'none';

        customDateWrapper.style.display =
            period === 'custom' ? '' : 'none';

        const labels = {
            daily: 'Pilih Tanggal',
            weekly: 'Pilih Tanggal dalam Minggu',
            monthly: 'Pilih Bulan',
            yearly: 'Pilih Tahun'
        };

        periodDateLabel.textContent =
            labels[period] || 'Tanggal Acuan';
    }

    periodSelect.addEventListener('change', updatePeriodFields);

    updatePeriodFields();

});
</script>
@endpush
