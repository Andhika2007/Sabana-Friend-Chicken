
@extends('layouts.stock')

@section('title', 'Tambah Bahan Baku')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">
        <a href="{{ route('ingredients.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

        <h1 class="page-title mt-3 mb-4">Tambah Bahan Baku</h1>

        <div class="soft-card p-4 p-md-5">
            <form action="{{ route('ingredients.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Bahan Baku</label>
                    <input type="text"
                           name="ingredient_name"
                           class="form-control @error('ingredient_name') is-invalid @enderror"
                           value="{{ old('ingredient_name') }}"
                           placeholder="Contoh: Ayam Sayap"
                           required>

                    @error('ingredient_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Satuan</label>
                    <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                        <option value="">Pilih satuan</option>
                        @foreach(['pcs','kg','gram','liter','ml','pack'] as $unit)
                            <option value="{{ $unit }}" @selected(old('unit') === $unit)>
                                {{ strtoupper($unit) }}
                            </option>
                        @endforeach
                    </select>

                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Stok Minimum</label>
                    <input type="number"
                           name="minimum_stock"
                           class="form-control @error('minimum_stock') is-invalid @enderror"
                           min="0"
                           step="0.001"
                           value="{{ old('minimum_stock', 0) }}"
                           required>

                    @error('minimum_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Sistem akan memberikan peringatan ketika stok mencapai batas ini.
                    </div>
                </div>

                <div class="alert alert-info small">
                    <i class="bi bi-info-circle me-2"></i>
                    Stok awal otomatis 0. Setelah bahan dibuat,
                    gunakan fitur Stok Masuk untuk menambahkan stok.
                </div>

                <button type="submit" class="btn btn-sabana px-4">
                    <i class="bi bi-check-lg me-1"></i> Simpan Bahan Baku
                </button>
                <a href="{{ route('ingredients.index') }}"
                   class="btn btn-light ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>

@endsection
