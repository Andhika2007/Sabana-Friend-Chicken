@extends('layouts.stock')
@section('title', 'Manajemen Produk')
@section('content')
<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
    <div><h1 class="page-title mb-1">Manajemen Produk</h1><p class="text-muted mb-0">Kelola nama menu, harga, kategori, dan foto produk.</p></div>
    <a href="{{ route('products.create') }}" class="btn btn-sabana"><i class="bi bi-plus-circle me-1"></i> Tambah Produk</a>
</div>
<div class="soft-card p-3 p-md-4">
    <form method="GET" action="{{ route('products.index') }}" class="row g-2 mb-4">
        <div class="col-md-9"><input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nama atau kategori produk..."></div>
        <div class="col-md-3 d-flex gap-2"><button type="submit" class="btn btn-sabana flex-grow-1">Cari</button><a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Foto</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse($products as $product)
            <tr>
                <td>@if($product->image)<img src="{{ asset('storage/'.$product->image) }}" alt="Foto {{ $product->product_name }}" style="height:60px;width:65px;object-fit:cover;border-radius:10px">@else<span class="text-muted small">Belum ada</span>@endif</td>
                <td class="fw-semibold">{{ $product->product_name }}</td>
                <td>{{ $product->category?->category_name ?? '—' }}</td>
                <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td>@if($product->is_active)<span class="badge bg-success">Aktif</span>@else<span class="badge bg-secondary">Nonaktif</span>@endif</td>
                <td class="text-end"><div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('products.edit', $product) }}"><i class="bi bi-pencil-square"></i> Edit</a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin hapus produk ini? Produk yang sudah digunakan tidak bisa dihapus.');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Hapus</button>
                    </form>
                </div></td>
            </tr>
            @empty<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada produk yang sesuai.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection
