@extends('layouts.stock')
@section('title', 'Pembayaran QR Demo')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
 <div><h1 class="page-title mb-1">Pembayaran QR Demo</h1><p class="text-muted mb-0">{{ $sale->transaction_code }}</p></div>
 <a href="{{ route('pos.history') }}" class="btn btn-outline-secondary">Riwayat Penjualan</a>
</div>
<div class="soft-card p-4 text-center mx-auto" style="max-width:570px">
 <span class="badge bg-warning text-dark mb-3">Simulasi — Tidak Menggunakan Uang Sungguhan</span>
 <h2 class="h5">Total Rp {{ number_format($sale->total_price, 0, ',', '.') }}</h2>
 @if($sale->status === 'completed')
  <div class="alert alert-success">Transaksi sudah selesai.</div>
  <a class="btn btn-sabana" href="{{ route('pos.receipt', $sale->id) }}">Lihat Struk</a>
 @elseif($sale->status !== 'pending' || $payment->payment_status !== 'pending' || now()->greaterThan($payment->qr_expires_at))
  <div class="alert alert-danger">QR tidak aktif atau sudah kedaluwarsa. Jangan gunakan kode ini.</div>
 @else
  @php($scanUrl = route('pos.qr.scan', ['token' => $payment->qr_token]))
  <p>Pindai QR menggunakan HP, lalu tekan tombol konfirmasi simulasi di halaman yang terbuka.</p>
  <div id="qr-code" class="d-flex justify-content-center my-3" aria-label="Kode QR untuk pembayaran demo"></div>
  <p class="small text-muted">Berlaku sampai {{ \Illuminate\Support\Carbon::parse($payment->qr_expires_at)->format('d/m/Y H:i') }}.</p>
  <label for="qr-link" class="form-label">Tautan alternatif bila QR tidak muncul</label>
  <input id="qr-link" class="form-control" readonly value="{{ $scanUrl }}" onclick="this.select()">
  <button type="button" class="btn btn-outline-secondary btn-sm mt-2" onclick="navigator.clipboard?.writeText(document.getElementById('qr-link').value)">Salin Tautan</button>
  <p class="small text-muted mt-3">Setelah konfirmasi di HP, refresh halaman ini untuk melihat status terbaru.</p>
  <button class="btn btn-sabana" onclick="location.reload()" type="button">Perbarui Status</button>
  {{-- Script juga diletakkan langsung agar bekerja jika layout tidak memiliki @stack('scripts') --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js" defer></script>
  <script>
  window.addEventListener('load', function () {
    const el = document.getElementById('qr-code');
    if (el && typeof QRCode !== 'undefined' && !el.hasChildNodes()) {
      new QRCode(el, {text: @json($scanUrl), width: 220, height: 220});
    }
  });
  </script>
 @endif
</div>
@endsection
