@extends('layouts.stock')
@section('title','Detail Produksi')
@section('content')
<a href="{{ route('productions.index') }}" class="text-muted small"><i class="bi bi-arrow-left me-1"></i>Kembali ke Riwayat Produksi</a>
<div class="d-flex flex-wrap justify-content-between align-items-center mt-3 mb-4 gap-3"><div><h1 class="page-title mb-1">Produksi #{{ $production->id }}</h1><p class="text-muted mb-0">{{ $production->product_name }} — {{ $production->quantity }} porsi</p></div><span class="badge bg-success rounded-pill px-3 py-2">Bahan & produk jadi diperbarui</span></div>
<div class="soft-card p-4 mb-4"><div class="row g-3"><div class="col-md-4"><small class="text-muted">Tanggal</small><p class="fw-bold">{{ $production->created_at->format('d/m/Y H:i') }}</p></div><div class="col-md-4"><small class="text-muted">Staff</small><p class="fw-bold">{{ $production->user?->name }}</p></div><div class="col-md-4"><small class="text-muted">Catatan</small><p class="fw-bold">{{ $production->notes ?: '-' }}</p></div></div></div>
<div class="soft-card overflow-hidden"><div class="p-4 border-bottom"><h5 class="fw-bold mb-0">Rincian Bahan Terpakai</h5></div><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Bahan baku</th><th>Untuk 1 porsi</th><th>Jumlah produksi</th><th>Total dikurangi</th></tr></thead><tbody>
@foreach($production->ingredients as $row)<tr><td class="fw-semibold">{{ $row->ingredient_name }}</td><td>{{ number_format($row->quantity_per_product,3,',','.') }} {{ $row->unit }}</td><td>{{ $production->quantity }}</td><td class="text-danger fw-bold">−{{ number_format($row->total_used,3,',','.') }} {{ $row->unit }}</td></tr>@endforeach
</tbody></table></div></div>
@endsection
