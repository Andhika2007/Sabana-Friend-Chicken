@extends('layouts.stock')
@section('title', 'Struk Pembayaran')
@section('content')
<style>
@media print {
  .sidebar, .mobile-header, .offcanvas, .no-print { display:none !important; }
  body, .main-content, .content, main { margin:0 !important; padding:0 !important; background:white !important; }
  .receipt-sheet { border:0 !important; box-shadow:none !important; width:80mm !important; max-width:80mm !important; padding:8px !important; }
}
.receipt-sheet { max-width:520px; margin:0 auto; background:white; border:1px solid #eee; border-radius:12px; padding:24px; }
.receipt-sheet table { width:100%; font-size:.9rem; }
.receipt-sheet td { vertical-align:top; padding:5px 0; }
</style>
<div class="d-flex justify-content-between align-items-center mb-3 no-print flex-wrap gap-2">
  <h1 class="page-title mb-0">Struk Pembayaran</h1>
  <div class="d-flex gap-2">
    <a href="{{ route('pos.index') }}" class="btn btn-outline-secondary">Kembali ke Kasir</a>
    <button type="button" class="btn btn-sabana" onclick="window.print()"><i class="bi bi-printer me-1"></i>Cetak</button>
  </div>
</div>
@if(session('success'))<div class="alert alert-success no-print">{{ session('success') }}</div>@endif
<div class="receipt-sheet">
  <div class="text-center">
    <h2 class="h4 fw-bold mb-1">Sabana Fried Chicken</h2>
    <div class="small text-muted">Struk pembayaran ({{ $payment?->payment_method === 'midtrans' ? 'Midtrans Sandbox' : ($payment?->payment_method === 'qr_demo' ? 'QR Demo' : 'Cash') }})</div>
    <hr>
  </div>
  <div class="small mb-3">
    <div><strong>No. transaksi:</strong> {{ $sale->transaction_code }}</div>
    <div><strong>Tanggal:</strong> {{ \Illuminate\Support\Carbon::parse($sale->transaction_date)->format('d/m/Y H:i') }}</div>
    <div><strong>Kasir:</strong> {{ $cashier ?? '—' }}</div>
    <div><strong>Status:</strong> {{ $sale->status }}</div>
  </div>
  <hr>
  <table>
    <tbody>
    @foreach($items as $item)
      <tr>
        <td>
          <strong>{{ $item->product_name ?? $item->current_product_name ?? 'Produk' }}</strong>
          <div class="small text-muted">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
        </td>
        <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>
  <hr>
  <div class="d-flex justify-content-between fw-bold"><span>Total</span><span>Rp {{ number_format($sale->total_price, 0, ',', '.') }}</span></div>
  <div class="d-flex justify-content-between"><span>Bayar ({{ $payment?->payment_method === 'midtrans' ? 'Midtrans Sandbox' : ($payment?->payment_method === 'qr_demo' ? 'QR Demo' : 'Cash') }})</span><span>Rp {{ number_format($payment?->amount_paid ?? 0, 0, ',', '.') }}</span></div>
  <div class="d-flex justify-content-between"><span>Kembalian</span><span>Rp {{ number_format($payment?->change_amount ?? 0, 0, ',', '.') }}</span></div>
  <hr>
  <p class="text-center small mb-0">Terima kasih telah berbelanja.</p>
</div>
@endsection
