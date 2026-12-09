
@extends('layouts.stock')

@section('title', 'Detail Bahan Baku')

@section('content')

<a href="{{ route('ingredients.index') }}"
   class="text-decoration-none text-muted small">
    <i class="bi bi-arrow-left"></i> Kembali ke bahan baku
</a>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 my-4">
    <div>
        <h1 class="page-title mb-1">{{ $ingredient->ingredient_name }}</h1>
        <p class="text-muted mb-0">Detail persediaan dan riwayat perubahan.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('ingredients.stock-in-form', $ingredient) }}"
           class="btn btn-success">
            <i class="bi bi-plus-lg"></i> Stok Masuk
        </a>

        <a href="{{ route('ingredients.stock-out-form', $ingredient) }}"
           class="btn btn-outline-danger">
            <i class="bi bi-dash-lg"></i> Stok Keluar
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <p class="text-muted small mb-2">Stok Tersedia</p>
            <h3 class="fw-bold mb-0">
                {{ number_format($ingredient->stock, 3, ',', '.') }}
                <small class="fs-6">{{ $ingredient->unit }}</small>
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <p class="text-muted small mb-2">Batas Minimum</p>
            <h3 class="fw-bold mb-0">
                {{ number_format($ingredient->minimum_stock, 3, ',', '.') }}
                <small class="fs-6">{{ $ingredient->unit }}</small>
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="soft-card p-4 h-100">
            <p class="text-muted small mb-2">Status Persediaan</p>
            @if((float)$ingredient->stock <= 0)
                <span class="badge bg-danger fs-6">Habis</span>
            @elseif($ingredient->is_low_stock)
                <span class="badge bg-warning text-dark fs-6">Menipis</span>
            @else
                <span class="badge bg-success fs-6">Aman</span>
            @endif
        </div>
    </div>
</div>

<div class="soft-card overflow-hidden">
    <div class="p-4 border-bottom">
        <h5 class="fw-bold mb-0">Riwayat Bahan Baku</h5>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok Akhir</th>
                    <th>Pengguna</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($movement->movement_type === 'in')
                                <span class="badge bg-success">Masuk</span>
                            @elseif($movement->movement_type === 'out')
                                <span class="badge bg-danger">Keluar</span>
                            @else
                                <span class="badge bg-warning text-dark">Penyesuaian</span>
                            @endif
                        </td>
                        <td>
                            {{ number_format($movement->quantity, 3, ',', '.') }}
                            {{ $ingredient->unit }}
                        </td>
                        <td>{{ number_format($movement->stock_after, 3, ',', '.') }}</td>
                        <td>{{ $movement->user?->name ?? '-' }}</td>
                        <td>{{ $movement->description ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            Belum ada riwayat stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $movements->links('pagination::bootstrap-5') }}
</div>

@endsection
