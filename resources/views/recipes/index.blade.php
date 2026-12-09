@extends('layouts.stock')
@section('title','Resep Produk')
@section('content')
<div class="mb-4"><h1 class="page-title mb-1">Resep & Komposisi Produk</h1><p class="text-muted">Khusus Owner. Atur kebutuhan bahan untuk membuat <strong>1 porsi/potong</strong> setiap produk.</p></div>
<div class="soft-card overflow-hidden"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Produk</th><th>Komposisi per porsi</th><th>Aksi</th></tr></thead><tbody>
@forelse($products as $product)<tr><td class="fw-semibold">{{ $product->product_name }}</td><td>@forelse($product->recipes as $recipe)<div>{{ $recipe->ingredient?->ingredient_name ?? 'Bahan terhapus' }}: {{ number_format($recipe->quantity,3,',','.') }} {{ $recipe->ingredient?->unit }}</div>@empty<span class="badge bg-warning text-dark">Belum ada resep</span>@endforelse</td><td><a class="btn btn-outline-sabana btn-sm" href="{{ route('recipes.edit',$product) }}">Atur Resep</a></td></tr>@empty<tr><td colspan="3" class="text-center text-muted py-5">Belum ada produk.</td></tr>@endforelse
</tbody></table></div></div>
@endsection
