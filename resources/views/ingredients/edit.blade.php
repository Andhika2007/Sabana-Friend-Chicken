
@extends('layouts.stock')

@section('title', 'Edit Bahan Baku')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-7">

        <h1 class="page-title mb-4">Edit Bahan Baku</h1>

        <div class="soft-card p-4 p-md-5">
            <form action="{{ route('ingredients.update', $ingredient) }}"
                  method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-semibold">Nama Bahan Baku</label>
                    <input type="text"
                           name="ingredient_name"
                           class="form-control @error('ingredient_name') is-invalid @enderror"
                           value="{{ old('ingredient_name', $ingredient->ingredient_name) }}"
                           required>

                    @error('ingredient_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Satuan</label>
                    <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                        @foreach(['pcs','kg','gram','liter','ml','pack'] as $unit)
                            <option value="{{ $unit }}"
                                @selected(old('unit', $ingredient->unit) === $unit)>
                                {{ strtoupper($unit) }}
                            </option>
                        @endforeach
                    </select>

                    @error('unit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">
                        Satuan tidak dapat diubah jika bahan telah memiliki stok atau riwayat.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Stok Saat Ini</label>
                    <input type="text" class="form-control"
                           value="{{ $ingredient->stock }} {{ $ingredient->unit }}"
                           disabled>
                    <div class="form-text">
                        Gunakan fitur Stok Masuk/Keluar untuk mengubah jumlah stok.
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Stok Minimum</label>
                    <input type="number" name="minimum_stock"
                           class="form-control @error('minimum_stock') is-invalid @enderror"
                           value="{{ old('minimum_stock', $ingredient->minimum_stock) }}"
                           min="0" step="0.001" required>

                    @error('minimum_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-sabana px-4">
                    Simpan Perubahan
                </button>
                <a href="{{ route('ingredients.index') }}"
                   class="btn btn-light ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>

@endsection
