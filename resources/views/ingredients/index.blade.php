
@extends('layouts.stock')

@section('title', 'Manajemen Bahan Baku')

@section('content')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="page-title mb-1">Manajemen Bahan Baku</h1>
        <p class="text-muted mb-0">
            Pantau dan kelola persediaan Sabana Fried Chicken.
        </p>
    </div>

    @if(auth()->user()->isOwner())
        <a href="{{ route('ingredients.create') }}"
           class="btn btn-sabana px-4 py-2">
            <i class="bi bi-plus-lg me-2"></i> Tambah Bahan
        </a>
    @endif
</div>

<!-- STATISTIK -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <span class="stat-icon mb-3">
                <i class="bi bi-box-seam"></i>
            </span>
            <p class="text-muted small mb-1">Total Jenis Bahan</p>
            <h2 class="fw-bold mb-0">{{ $totalIngredients }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <span class="stat-icon mb-3">
                <i class="bi bi-exclamation-triangle"></i>
            </span>
            <p class="text-muted small mb-1">Stok Menipis / Minimum</p>
            <h2 class="fw-bold mb-0">{{ $lowStockCount }}</h2>
        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <span class="stat-icon mb-3">
                <i class="bi bi-x-circle"></i>
            </span>
            <p class="text-muted small mb-1">Stok Habis</p>
            <h2 class="fw-bold mb-0">{{ $outOfStockCount }}</h2>
        </div>
    </div>
</div>

<!-- FILTER -->
<div class="soft-card p-3 mb-4">
    <form method="GET" action="{{ route('ingredients.index') }}"
          class="row g-2 align-items-center">
        <div class="col-md-6">
            <input type="search" name="search"
                   class="form-control"
                   placeholder="Cari nama bahan baku..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <select name="stock_status" class="form-select">
                <option value="">Semua stok</option>
                <option value="low"
                    @selected(request('stock_status') === 'low')>
                    Stok menipis
                </option>
            </select>
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-sabana flex-fill">
                <i class="bi bi-search"></i> Cari
            </button>
            <a href="{{ route('ingredients.index') }}"
               class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<!-- TABEL -->
<div class="soft-card overflow-hidden">
    <div class="p-4 border-bottom d-flex justify-content-between">
        <h5 class="fw-bold mb-0">Daftar Persediaan</h5>
        <a href="{{ route('ingredients.history') }}"
           class="text-decoration-none small" style="color:#B34545">
            Riwayat Stok
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Bahan Baku</th>
                    <th>Stok</th>
                    <th>Minimum</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ingredients as $ingredient)
                    <tr>
                        <td class="fw-semibold">
                            {{ $ingredient->ingredient_name }}
                        </td>

                        <td>
                            {{ number_format($ingredient->stock, 3, ',', '.') }}
                            {{ $ingredient->unit }}
                        </td>

                        <td>
                            {{ number_format($ingredient->minimum_stock, 3, ',', '.') }}
                            {{ $ingredient->unit }}
                        </td>

                        <td>
                            @if((float)$ingredient->stock <= 0)
                                <span class="badge bg-danger">Habis</span>
                            @elseif($ingredient->is_low_stock)
                                <span class="badge bg-warning text-dark">Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('ingredients.show', $ingredient) }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    Detail
                                </a>

                                <a href="{{ route('ingredients.stock-in-form', $ingredient) }}"
                                   class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-plus"></i> Masuk
                                </a>

                                <a href="{{ route('ingredients.stock-out-form', $ingredient) }}"
                                   class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-dash"></i> Keluar
                                </a>

                                @if(auth()->user()->isOwner())
                                    <a href="{{ route('ingredients.edit', $ingredient) }}"
                                       class="btn btn-outline-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('ingredients.destroy', $ingredient) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus bahan baku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada bahan baku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $ingredients->links('pagination::bootstrap-5') }}
</div>

@endsection
