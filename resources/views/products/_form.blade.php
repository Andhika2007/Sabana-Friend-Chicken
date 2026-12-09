@if($errors->any())
    <div class="alert alert-danger"><div class="fw-semibold mb-1">Periksa kembali data:</div><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="product_name">Nama Produk <span class="text-danger">*</span></label>
        <input class="form-control @error('product_name') is-invalid @enderror" type="text" name="product_name" id="product_name" value="{{ old('product_name', $product->product_name ?? '') }}" maxlength="100" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="category_id">Kategori <span class="text-danger">*</span></label>
        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
            <option value="">-- Pilih kategori --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>{{ $category->category_name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="price">Harga (Rp) <span class="text-danger">*</span></label>
        <input class="form-control @error('price') is-invalid @enderror" type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price', $product->price ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label fw-semibold" for="image">Foto Produk (JPG, PNG, WEBP; maks. 2 MB)</label>
        <input class="form-control @error('image') is-invalid @enderror" type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp">
        @if(!empty($product?->image))
            <div class="mt-2 d-flex align-items-center gap-3"><img src="{{ asset('storage/'.$product->image) }}" alt="Foto saat ini" style="height:80px;width:90px;object-fit:cover;border-radius:10px"><label class="form-check-label"><input class="form-check-input" type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Hapus foto saat ini</label></div>
        @endif
    </div>
    <div class="col-12">
        <label class="form-label fw-semibold" for="description">Deskripsi</label>
        <textarea class="form-control @error('description') is-invalid @enderror" name="description" id="description" rows="3" maxlength="2000">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <input type="hidden" name="is_active" value="0">
        <label class="form-check-label"><input class="form-check-input me-1" type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $product->is_active ?? true))> Produk aktif dan dapat ditampilkan pada katalog</label>
    </div>
</div>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-sabana px-4" type="submit"><i class="bi bi-save me-1"></i> Simpan Produk</button>
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
</div>
