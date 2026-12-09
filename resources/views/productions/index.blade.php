@extends('layouts.stock')
@section('title','Manajemen Produksi Menu')
@section('content')
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Manajemen Produksi Menu</h1>
        <p class="text-muted mb-0">Produksi semua menu yang memiliki resep, pantau stok menu siap jual dan pemakaian bahan.</p>
    </div>
    <a href="{{ route('productions.create') }}" class="btn btn-sabana px-4 py-2">
        <i class="bi bi-plus-circle me-2"></i> Catat Produksi
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="soft-card p-4 h-100"><span class="stat-icon mb-3"><i class="bi bi-card-checklist"></i></span><p class="text-muted small mb-1">Jenis menu dapat diproduksi</p><h2 class="fw-bold mb-0">{{ $productStocks->count() }}</h2></div></div>
    <div class="col-md-4"><div class="soft-card p-4 h-100"><span class="stat-icon mb-3"><i class="bi bi-check2-square"></i></span><p class="text-muted small mb-1">Total pernah diproduksi</p><h2 class="fw-bold mb-0">{{ number_format($producedTotal, 0, ',', '.') }}</h2></div></div>
    <div class="col-md-4"><div class="soft-card p-4 h-100"><span class="stat-icon mb-3"><i class="bi bi-box-seam"></i></span><p class="text-muted small mb-1">Total stok menu siap jual</p><h2 class="fw-bold mb-0">{{ number_format($stocksByProduct->sum(), 0, ',', '.') }}</h2></div></div>
</div>

<div class="soft-card overflow-hidden mb-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between p-4 border-bottom gap-2">
        <div><h5 class="fw-bold mb-1">Persediaan Menu Siap Jual</h5><p class="text-muted small mb-0">Stok bertambah saat produksi disimpan. Tidak termasuk produk tanpa resep.</p></div>
        @if(auth()->user()->isOwner() && Route::has('recipes.index'))
        <a href="{{ route('recipes.index') }}" class="btn btn-outline-sabana btn-sm">Atur Resep Menu</a>
        @endif
    </div>
    <div class="p-3 border-bottom"><input class="form-control" id="searchFinished" placeholder="Cari nama menu siap jual..." aria-label="Cari stok produk jadi"></div>
    <div class="table-responsive"><table class="table table-hover mb-0" id="finishedTable">
        <thead><tr><th>Menu</th><th>Kategori</th><th>Stok siap jual</th><th>Status</th></tr></thead>
        <tbody>
        @forelse($productStocks as $product)
        @php $qty = (int) ($stocksByProduct[$product->id] ?? 0); @endphp
        <tr>
            <td class="fw-semibold">{{ $product->product_name }}</td>
            <td>{{ $product->category?->category_name ?? '-' }}</td>
            <td>{{ number_format($qty, 0, ',', '.') }} porsi</td>
            <td><span class="badge {{ $qty > 0 ? 'bg-success' : 'bg-warning text-dark' }}">{{ $qty > 0 ? 'Tersedia' : 'Habis' }}</span></td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted py-5">Belum ada menu dengan resep. Owner perlu mengatur resep dahulu.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>

<div class="soft-card overflow-hidden">
    <div class="p-4 border-bottom"><h5 class="fw-bold mb-1">Riwayat Produksi</h5><p class="text-muted small mb-0">Riwayat setiap produksi menu.</p></div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Waktu</th><th>Produk</th><th>Jumlah</th><th>Petugas</th><th>Detail</th></tr></thead>
        <tbody>
        @forelse($batches as $batch)
        <tr>
            <td>{{ $batch->created_at?->format('d/m/Y H:i') }}</td>
            <td class="fw-semibold">{{ $batch->product_name }}</td>
            <td>{{ $batch->quantity }} porsi</td>
            <td>{{ $batch->user?->name ?? '-' }}</td>
            <td><a class="btn btn-outline-sabana btn-sm" href="{{ route('productions.show', $batch) }}">Detail</a></td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted py-5">Belum ada produksi yang dicatat.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
<div class="mt-4">{{ $batches->links('pagination::bootstrap-5') }}</div>
@push('scripts')
<script>
document.getElementById('searchFinished').addEventListener('input', function(){
    const keyword=this.value.trim().toLowerCase();
    document.querySelectorAll('#finishedTable tbody tr').forEach(row => {
        row.classList.toggle('d-none', !row.textContent.toLowerCase().includes(keyword));
    });
});
</script>
@endpush
@endsection
