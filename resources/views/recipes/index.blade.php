
@extends('layouts.stock')

@section('title', 'Resep Produk')

@section('content')

<style>
    .recipe-page {
        color: #343a40;
    }

    .recipe-header {
        background: linear-gradient(135deg, #fff8f0, #fff1df);
        border: 1px solid #f5e1c9;
        border-radius: 18px;
        padding: 25px;
    }

    .header-icon {
        width: 52px;
        height: 52px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fbe3c9;
        color: #a64b16;
        border-radius: 14px;
        font-size: 25px;
        flex-shrink: 0;
    }

    .recipe-summary {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 15px;
        padding: 18px 20px;
        height: 100%;
    }

    .summary-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fff1df;
        color: #b85c20;
        font-size: 20px;
        flex-shrink: 0;
    }

    .recipe-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 18px;
        overflow: hidden;
    }

    .recipe-table {
        vertical-align: middle;
    }

    .recipe-table thead th {
        background: #faf7f3;
        color: #777;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 16px 20px;
        border-bottom: 1px solid #eee;
        white-space: nowrap;
    }

    .recipe-table tbody td {
        padding: 18px 20px;
        border-bottom: 1px solid #f1f1f1;
    }

    .recipe-table tbody tr:last-child td {
        border-bottom: none;
    }

    .recipe-table tbody tr:hover {
        background: #fffcf8;
    }

    .product-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff3e5;
        color: #b85c20;
        border-radius: 12px;
        font-size: 19px;
        flex-shrink: 0;
    }

    .ingredient-item {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
        font-size: 13px;
    }

    .ingredient-item:last-child {
        margin-bottom: 0;
    }

    .ingredient-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #d78a4a;
        flex-shrink: 0;
    }

    .recipe-empty {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 11px;
        border-radius: 8px;
        background: #fff5dc;
        color: #946200;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-recipe {
        background: #a64b16;
        color: white;
        border: 1px solid #a64b16;
        border-radius: 9px;
        padding: 8px 13px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .btn-recipe:hover {
        background: #84390f;
        border-color: #84390f;
        color: white;
        transform: translateY(-1px);
    }

    .btn-delete {
        border-radius: 9px;
        padding: 8px 12px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .recipe-empty-state {
        padding: 55px 20px;
        text-align: center;
    }

    .empty-icon {
        width: 65px;
        height: 65px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        background: #fff3e5;
        color: #b85c20;
        border-radius: 18px;
        font-size: 28px;
    }

    @media (max-width: 576px) {
        .recipe-header {
            padding: 18px;
        }

        .recipe-table thead th,
        .recipe-table tbody td {
            padding: 13px;
        }
    }
</style>

<div class="recipe-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="recipe-header mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="header-icon">
                <i class="bi bi-journal-text"></i>
            </div>

            <div>
                <h3 class="fw-bold mb-1">Resep & Komposisi Produk</h3>
                <p class="text-muted mb-0 small">
                    Kelola kebutuhan bahan baku untuk setiap produk Sabana Fried Chicken.
                </p>
            </div>
        </div>

        <div class="mt-3 pt-3 border-top">
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Atur kebutuhan bahan untuk membuat
                <strong>1 porsi/potong</strong> setiap produk.
            </small>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4 col-sm-6">
            <div class="recipe-summary d-flex align-items-center gap-3">
                <div class="summary-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Produk</div>
                    <h4 class="fw-bold mb-0">{{ $products->count() }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="recipe-summary d-flex align-items-center gap-3">
                <div class="summary-icon">
                    <i class="bi bi-clipboard-check"></i>
                </div>
                <div>
                    <div class="text-muted small">Resep Tersedia</div>
                    <h4 class="fw-bold mb-0">
                        {{ $products->filter(fn($product) => $product->recipes->isNotEmpty())->count() }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <div class="recipe-summary d-flex align-items-center gap-3">
                <div class="summary-icon">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div>
                    <div class="text-muted small">Belum Ada Resep</div>
                    <h4 class="fw-bold mb-0">
                        {{ $products->filter(fn($product) => $product->recipes->isEmpty())->count() }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL RESEP --}}
    <div class="recipe-card">

        {{-- JUDUL DAN TOMBOL TAMBAH --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-4">

            <div>
                <h5 class="fw-bold mb-1">Daftar Resep Produk</h5>
                <p class="text-muted small mb-0">
                    Informasi komposisi bahan untuk masing-masing produk.
                </p>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">

                <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
                    <i class="bi bi-list-ul me-1"></i>
                    {{ $products->count() }} Produk
                </span>

                <a href="{{ route('recipes.create') }}" class="btn-recipe">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Resep
                </a>

            </div>
        </div>

        {{-- ISI TABEL --}}
        <div class="table-responsive">
            <table class="table table-hover recipe-table mb-0">

                <thead>
                    <tr>
                        <th style="width: 25%;">Produk</th>
                        <th>Komposisi per Porsi</th>
                        <th style="width: 17%;" class="text-center">Status</th>
                        <th style="width: 20%;" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($products as $product)

                        <tr>

                            {{-- PRODUK --}}
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="product-icon">
                                        <i class="bi bi-egg-fried"></i>
                                    </div>

                                    <div>
                                        <div class="fw-semibold">
                                            {{ $product->product_name }}
                                        </div>
                                        <small class="text-muted">Produk</small>
                                    </div>
                                </div>
                            </td>

                            {{-- KOMPOSISI --}}
                            <td>
                                @forelse($product->recipes as $recipe)

                                    <div class="ingredient-item">
                                        <span class="ingredient-dot"></span>

                                        <span>
                                            {{ $recipe->ingredient?->ingredient_name ?? 'Bahan terhapus' }}
                                        </span>

                                        <span class="fw-semibold ms-1">
                                            {{ number_format($recipe->quantity, 3, ',', '.') }}
                                            {{ $recipe->ingredient?->unit }}
                                        </span>
                                    </div>

                                @empty

                                    <span class="text-muted small">
                                        Komposisi belum diatur.
                                    </span>

                                @endforelse
                            </td>

                            {{-- STATUS --}}
                            <td class="text-center">

                                @if($product->recipes->isNotEmpty())

                                    <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Sudah Diatur
                                    </span>

                                @else

                                    <span class="recipe-empty">
                                        <i class="bi bi-exclamation-circle"></i>
                                        Belum Diatur
                                    </span>

                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">

                                    {{-- ATUR RESEP --}}
                                    <a href="{{ route('recipes.edit', $product) }}"
                                       class="btn-recipe">
                                        <i class="bi bi-pencil-square"></i>
                                        Atur
                                    </a>

                                    {{-- HAPUS RESEP --}}
                                    @if($product->recipes->isNotEmpty())

                                        <form action="{{ route('recipes.destroy', $product) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus seluruh resep produk {{ addslashes($product->product_name) }}?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-outline-danger btn-delete">
                                                <i class="bi bi-trash"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4">
                                <div class="recipe-empty-state">

                                    <div class="empty-icon">
                                        <i class="bi bi-box-seam"></i>
                                    </div>

                                    <h6 class="fw-bold">Belum Ada Produk</h6>

                                    <p class="text-muted small mb-0">
                                        Produk belum tersedia.
                                        Tambahkan produk terlebih dahulu
                                        untuk mulai mengatur resep.
                                    </p>

                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- FOOTER --}}
        <div class="px-4 py-3 border-top bg-light">
            <small class="text-muted">
                <i class="bi bi-lightbulb me-1"></i>
                Pastikan komposisi resep sudah sesuai agar
                perhitungan stok bahan baku tetap akurat.
            </small>
        </div>

    </div>

</div>

@endsection
