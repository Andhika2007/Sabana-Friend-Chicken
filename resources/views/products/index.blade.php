
@extends('layouts.stock')

@section('title', 'Manajemen Produk')

@section('content')

{{-- ========================================== --}}
{{-- HEADER HALAMAN                             --}}
{{-- ========================================== --}}

<div class="d-flex flex-wrap align-items-center
            justify-content-between gap-3 mb-4">

    <div>
        <h1 class="page-title mb-1">
            Manajemen Produk
        </h1>

        <p class="text-muted mb-0">
            Kelola daftar menu, harga, kategori,
            foto, dan status produk Sabana Fried Chicken.
        </p>
    </div>

    <a href="{{ route('products.create') }}"
       class="btn btn-sabana">

        <i class="bi bi-plus-circle me-1"></i>
        Tambah Produk
    </a>

</div>


{{-- ========================================== --}}
{{-- NOTIFIKASI                                 --}}
{{-- ========================================== --}}

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show"
         role="alert">

        <i class="bi bi-check-circle-fill me-2"></i>

        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Tutup">
        </button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show"
         role="alert">

        <i class="bi bi-exclamation-triangle-fill me-2"></i>

        {{ session('error') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Tutup">
        </button>
    </div>
@endif


{{-- ========================================== --}}
{{-- CARD DAFTAR PRODUK                         --}}
{{-- ========================================== --}}

<div class="soft-card p-3 p-md-4">

    {{-- HEADER CARD --}}

    <div class="d-flex flex-wrap align-items-center
                justify-content-between gap-2 mb-4">

        <div>
            <h5 class="fw-bold mb-1">
                <i class="bi bi-bag-check me-2"></i>
                Daftar Produk
            </h5>

            <p class="text-muted small mb-0">
                Total {{ $products->total() }} produk ditemukan.
            </p>
        </div>

    </div>


    {{-- ====================================== --}}
    {{-- FORM PENCARIAN                         --}}
    {{-- ====================================== --}}

    <form method="GET"
          action="{{ route('products.index') }}"
          class="row g-2 mb-4">

        <div class="col-12 col-md-8 col-lg-9">

            <div class="input-group">

                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input
                    type="search"
                    name="search"
                    value="{{ $search ?? request('search', '') }}"
                    class="form-control"
                    placeholder="Cari nama atau kategori produk..."
                    aria-label="Cari produk"
                >

            </div>

        </div>

        <div class="col-12 col-md-4 col-lg-3">

            <div class="d-flex gap-2">

                <button type="submit"
                        class="btn btn-sabana flex-grow-1">

                    <i class="bi bi-search me-1"></i>
                    Cari

                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-secondary">

                    Reset

                </a>

            </div>

        </div>

    </form>


    {{-- ====================================== --}}
    {{-- TABEL PRODUK                           --}}
    {{-- ====================================== --}}

    <div class="table-responsive">

        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">

                <tr>
                    <th scope="col" style="width:85px;">
                        Foto
                    </th>

                    <th scope="col">
                        Nama Produk
                    </th>

                    <th scope="col">
                        Kategori
                    </th>

                    <th scope="col">
                        Harga
                    </th>

                    <th scope="col">
                        Status
                    </th>

                    <th scope="col" class="text-end">
                        Aksi
                    </th>
                </tr>

            </thead>

            <tbody>

                @forelse($products as $product)

                    <tr>

                        {{-- FOTO PRODUK --}}

                        <td>

                            @if($product->image)

                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->product_name }}"
                                    loading="lazy"
                                    class="border"
                                    style="
                                        width:70px;
                                        height:70px;
                                        object-fit:cover;
                                        border-radius:12px;
                                    "
                                >

                            @else

                                <div
                                    class="d-flex align-items-center
                                           justify-content-center
                                           bg-light border text-muted"
                                    style="
                                        width:70px;
                                        height:70px;
                                        border-radius:12px;
                                    "
                                >
                                    <i class="bi bi-image fs-4"></i>
                                </div>

                            @endif

                        </td>


                        {{-- NAMA PRODUK --}}

                        <td>

                            <div class="fw-semibold">
                                {{ $product->product_name }}
                            </div>

                            <div class="small text-muted">
                                ID Produk: #{{ $product->id }}
                            </div>

                        </td>


                        {{-- KATEGORI --}}

                        <td>

                            <span class="badge bg-light text-dark border">
                                {{ $product->category?->category_name ?? 'Tanpa Kategori' }}
                            </span>

                        </td>


                        {{-- HARGA --}}

                        <td>

                            <span class="fw-semibold">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>

                        </td>


                        {{-- STATUS PRODUK --}}

                        <td>

                            @if($product->is_active)

                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Aktif
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    <i class="bi bi-dash-circle me-1"></i>
                                    Nonaktif
                                </span>

                            @endif

                        </td>


                        {{-- TOMBOL AKSI --}}

                        <td class="text-end">

                            <div class="d-inline-flex
                                        justify-content-end
                                        flex-wrap gap-2">

                                {{-- EDIT --}}

                                <a
                                    href="{{ route('products.edit', $product) }}"
                                    class="btn btn-sm btn-outline-primary"
                                    title="Edit produk"
                                >
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>


                                {{-- HAPUS --}}

                                <form
                                    action="{{ route('products.destroy', $product) }}"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini? Produk yang sudah memiliki riwayat penggunaan tidak dapat dihapus.');"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        title="Hapus produk"
                                    >
                                        <i class="bi bi-trash"></i>
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    {{-- KONDISI DATA KOSONG --}}

                    <tr>

                        <td colspan="6"
                            class="text-center py-5">

                            <i class="bi bi-inbox fs-1 text-muted"></i>

                            <h6 class="fw-bold mt-3 mb-1">
                                Tidak Ada Produk
                            </h6>

                            <p class="text-muted mb-3">
                                Belum ada produk atau produk
                                tidak sesuai dengan pencarian.
                            </p>

                            <a
                                href="{{ route('products.index') }}"
                                class="btn btn-outline-secondary btn-sm"
                            >
                                Reset Pencarian
                            </a>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    {{-- ====================================== --}}
    {{-- PAGINATION                             --}}
    {{-- ====================================== --}}

    @if($products->hasPages())

        <div class="d-flex flex-wrap
                    justify-content-between
                    align-items-center
                    gap-3 mt-4">

            <div class="text-muted small">

                Menampilkan
                {{ $products->firstItem() }}
                sampai
                {{ $products->lastItem() }}
                dari
                {{ $products->total() }}
                produk

            </div>

            <div>
                {{ $products->withQueryString()->links() }}
            </div>

        </div>

    @endif

</div>

@endsection
