
@extends('layouts.stock')

@section('title', 'Tambah Resep')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Tambah Resep Produk</h3>
    <p class="text-muted">
        Pilih produk yang ingin dibuatkan komposisi resepnya.
    </p>
</div>

<div class="soft-card p-4">
    <form action="{{ route('recipes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Produk</label>

            <select name="product_id" class="form-select" required>
                <option value="">-- Pilih Produk --</option>

                @foreach($products as $product)
                    <option value="{{ $product->id }}"
                        {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->product_name }}
                    </option>
                @endforeach
            </select>

            @error('product_id')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        @if($products->isEmpty())
            <div class="alert alert-warning">
                Semua produk sudah memiliki resep.
            </div>
        @endif

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('recipes.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-warning"
                {{ $products->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-arrow-right-circle me-1"></i>
                Lanjutkan
            </button>
        </div>
    </form>
</div>
@endsection
