<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Konfirmasi QR Demo | Sabana</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body style="background:#FDF8F5"><main class="container py-5" style="max-width:520px">
<div class="card shadow-sm border-0 rounded-4 p-4 text-center">
<h1 class="h3" style="color:#B34545">Sabana Fried Chicken</h1>
<p class="badge bg-warning text-dark mx-auto">Simulasi Pembayaran — Tanpa Uang Sungguhan</p>
<p class="text-muted mb-1">Nomor: {{ $sale->transaction_code }}</p>
<h2 class="my-3">Rp {{ number_format($sale->total_price, 0, ',', '.') }}</h2>
@if(session('qr_result') === 'out_of_stock')
 <div class="alert alert-danger">Stok produk tidak mencukupi saat konfirmasi. Hubungi kasir. Transaksi belum selesai.</div>
@elseif(session('qr_result') === 'expired')
 <div class="alert alert-danger">Kode QR sudah kedaluwarsa.</div>
@elseif(session('qr_result') === 'invalid')
 <div class="alert alert-danger">Kode QR tidak valid atau tidak dapat digunakan.</div>
@endif
@if($sale->status === 'completed' && $payment->payment_status === 'paid')
 <div class="alert alert-success">Pembayaran simulasi selesai. Silakan kembali ke kasir untuk struk.</div>
@elseif($sale->status === 'pending' && $payment->payment_status === 'pending' && now()->lessThanOrEqualTo($payment->qr_expires_at))
 <p>Tekan tombol berikut untuk mengonfirmasi pembayaran <strong>demo</strong>.</p>
 <form method="POST" action="{{ route('pos.qr.confirm', ['token' => $token]) }}">@csrf
 <button class="btn btn-lg w-100 text-white" style="background:#B34545">Konfirmasi Pembayaran Demo</button></form>
 <p class="small text-muted mt-3 mb-0">Tidak ada saldo atau dana yang dipindahkan.</p>
@else
 <div class="alert alert-secondary">Pembayaran tidak aktif atau telah berakhir. Minta kasir membuat transaksi baru.</div>
@endif
</div></main></body></html>
