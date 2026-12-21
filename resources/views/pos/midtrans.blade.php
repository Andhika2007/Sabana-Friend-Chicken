@extends('layouts.stock')
@section('title', 'Pembayaran Midtrans Sandbox')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Pembayaran Midtrans Sandbox</h1>
        <p class="text-muted mb-0">Simulasi pembayaran, tidak menggunakan uang sungguhan.</p>
    </div>
    <a href="{{ route('pos.history') }}" class="btn btn-outline-secondary">Riwayat Penjualan</a>
</div>

@if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
@if(session('info')) <div class="alert alert-info">{{ session('info') }}</div> @endif

<div class="soft-card p-3 p-md-4" style="max-width:700px">
    <div class="badge bg-warning text-dark mb-3">SANDBOX — BUKAN PEMBAYARAN NYATA</div>
    <dl class="row mb-3">
        <dt class="col-sm-4">Nomor Transaksi</dt><dd class="col-sm-8">{{ $sale->transaction_code }}</dd>
        <dt class="col-sm-4">Total</dt><dd class="col-sm-8 fw-bold">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</dd>
        <dt class="col-sm-4">Status</dt><dd class="col-sm-8">{{ strtoupper($sale->status) }} / {{ strtoupper($payment->payment_status) }}</dd>
    </dl>
    @if($sale->status === 'completed' && $payment->payment_status === 'paid')
        <div class="alert alert-success">Pembayaran sudah diverifikasi oleh server.</div>
        <a href="{{ route('pos.receipt', $sale->id) }}" class="btn btn-sabana">Lihat Struk</a>
    @elseif($sale->status === 'pending' && $payment->payment_status === 'pending')
        <p class="text-muted">Klik tombol pembayaran untuk membuka pilihan metode Sandbox pada Midtrans Snap.</p>
        <button id="pay-midtrans" type="button" class="btn btn-sabana w-100 mb-3">Buka Midtrans Snap Sandbox</button>
        <div class="d-flex flex-column gap-2">
        <form method="POST"
            action="{{ route('pos.midtrans.check', $sale->id) }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">
                Periksa Status Pembayaran
            </button>
        </form>

        <form method="POST"
            action="{{ route('pos.midtrans.cancel', $sale->id) }}"
            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan transaksi ini?');">
            @csrf

            <button type="submit" class="btn btn-outline-danger w-100">
                <i class="bi bi-x-circle me-1"></i>
                Batalkan Pembayaran
            </button>
        </form>
    </div>
        <p class="small text-muted mt-3 mb-0">Status pembayaran dari browser tidak dianggap berhasil sebelum diverifikasi oleh server. Jika popup selesai, gunakan tombol Periksa Status.</p>
    @else
        <div class="alert alert-secondary">Transaksi ini sudah tidak menerima pembayaran. Buat transaksi baru dari kasir.</div>
    @endif
</div>
@if($sale->status === 'pending' && $payment->payment_status === 'pending')
    <script src="{{ config('midtrans.snap_js') }}" data-client-key="{{ config('midtrans.client_key') }}"></script>
    <script>
      (() => {
        const btn = document.getElementById('pay-midtrans');
        const token = @json($payment->midtrans_snap_token);
        if (!btn) return;
        btn.addEventListener('click', () => {
          if (!window.snap || !token) { alert('Snap belum tersedia. Periksa koneksi dan konfigurasi Midtrans.'); return; }
          window.snap.pay(token, {
            onSuccess: () => { window.location.reload(); },
            onPending: () => { window.location.reload(); },
            onError: () => { alert('Pembayaran belum berhasil. Silakan periksa status atau coba lagi.'); },
            onClose: () => {}
          });
        });
      })();
    </script>
@endif
@endsection
