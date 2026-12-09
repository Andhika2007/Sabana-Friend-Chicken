
@extends('layouts.stock')

@section('title', $type === 'in' ? 'Stok Masuk' : 'Stok Keluar')

@section('content')

@php
    $isIn = $type === 'in';
    $action = $isIn
        ? route('ingredients.stock-in', $ingredient)
        : route('ingredients.stock-out', $ingredient);
@endphp

<div class="row justify-content-center">
    <div class="col-lg-7">
        <h1 class="page-title mb-2">
            {{ $isIn ? 'Tambah Stok' : 'Kurangi Stok' }}
        </h1>
        <p class="text-muted mb-4">
            Catat perubahan persediaan bahan baku.
        </p>

        <div class="soft-card p-4 p-md-5">

            <div class="p-3 rounded-4 mb-4" style="background:#FFF0F0">
                <p class="small text-muted mb-1">Bahan Baku</p>
                <h5 class="fw-bold">{{ $ingredient->ingredient_name }}</h5>
                <p class="mb-0">
                    Stok tersedia:
                    <strong>
                        {{ number_format($ingredient->stock, 3, ',', '.') }}
                        {{ $ingredient->unit }}
                    </strong>
                </p>
            </div>

            <form action="{{ $action }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Jumlah {{ $isIn ? 'Stok Masuk' : 'Stok Keluar' }}
                    </label>

                    <div class="input-group">
                        <input type="number"
                               id="quantity"
                               name="quantity"
                               class="form-control @error('quantity') is-invalid @enderror"
                               min="0.001"
                               step="0.001"
                               value="{{ old('quantity') }}"
                               required>
                        <span class="input-group-text">
                            {{ $ingredient->unit }}
                        </span>
                    </div>

                    @error('quantity')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <textarea name="description"
                              class="form-control"
                              rows="3"
                              placeholder="Contoh: Pembelian stok baru / bahan rusak">{{ old('description') }}</textarea>

                    @error('description')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="alert alert-light border">
                    Perkiraan stok setelah perubahan:
                    <strong id="stockPreview">
                        {{ number_format($ingredient->stock, 3, ',', '.') }}
                        {{ $ingredient->unit }}
                    </strong>
                </div>

                <button type="submit"
                        class="btn {{ $isIn ? 'btn-success' : 'btn-danger' }} px-4">
                    <i class="bi bi-check-circle me-2"></i>
                    Simpan Stok {{ $isIn ? 'Masuk' : 'Keluar' }}
                </button>

                <a href="{{ route('ingredients.show', $ingredient) }}"
                   class="btn btn-light ms-2">Batal</a>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('quantity');
    const preview = document.getElementById('stockPreview');
    const currentStock = @json((float) $ingredient->stock);
    const type = @json($type);
    const unit = @json($ingredient->unit);

    input.addEventListener('input', function () {
        const qty = Number(this.value) || 0;

        const result = type === 'in'
            ? currentStock + qty
            : currentStock - qty;

        preview.textContent =
            result.toLocaleString('id-ID', {
                minimumFractionDigits: 3,
                maximumFractionDigits: 3
            }) + ' ' + unit;

        preview.classList.toggle('text-danger', result < 0);
    });
});
</script>
@endpush

@endsection
