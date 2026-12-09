@extends('layouts.stock')
@section('title','Catat Produksi')
@section('content')
<div class="row g-4">
<div class="col-lg-7"><div class="mb-4"><h1 class="page-title mb-1">Catat Produksi Menu</h1><p class="text-muted">Pilih menu yang dibuat dan masukkan jumlahnya. Tidak perlu mengurangi stok satu per satu.</p></div>
<div class="soft-card p-4 p-lg-5">
    @if($errors->any())<div class="alert alert-danger"><strong>Produksi belum dapat disimpan:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('productions.store') }}" id="productionForm">@csrf
        <div class="mb-4"><label for="product_id" class="form-label fw-semibold">Menu yang diproduksi</label>
            <select id="product_id" name="product_id" class="form-select" required><option value="">Pilih produk dengan resep</option>
                @foreach($products as $product)<option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->product_name }} — {{ $product->category?->category_name ?? 'Tanpa kategori' }}</option>@endforeach
            </select><div class="form-text">Produk tidak muncul? Owner perlu mengisi komposisi di menu Resep Produk.</div></div>
        <div class="mb-4"><label for="quantity" class="form-label fw-semibold">Jumlah dibuat (porsi/potong)</label>
            <div class="input-group"><input id="quantity" name="quantity" type="number" value="{{ old('quantity',10) }}" class="form-control" min="1" max="10000" step="1" required><span class="input-group-text">porsi</span></div></div>
        <div class="mb-4"><label for="notes" class="form-label fw-semibold">Catatan (opsional)</label><textarea id="notes" name="notes" maxlength="500" rows="3" class="form-control" placeholder="Contoh: Persiapan stok pagi">{{ old('notes') }}</textarea></div>
        <div class="alert alert-light border"><i class="bi bi-shield-check me-2"></i>Bahan baku akan berkurang dan stok menu siap jual bertambah. Semua stok dicek di server. Jika ada satu bahan yang tidak cukup, produksi ditolak dan tidak ada stok yang dikurangi.</div>
        <button class="btn btn-sabana px-4" type="submit" @disabled($products->isEmpty())><i class="bi bi-check-circle me-2"></i>Simpan Produksi</button>
        <a href="{{ route('productions.index') }}" class="btn btn-light ms-2">Batal</a>
    </form>
</div></div>
<div class="col-lg-5"><div class="soft-card p-4"><div class="d-flex align-items-center gap-2 mb-3"><span class="stat-icon"><i class="bi bi-calculator"></i></span><div><h5 class="fw-bold mb-0">Estimasi Bahan</h5><small class="text-muted">Dihitung dari tabel recipes</small></div></div><div id="recipeEstimate" class="text-muted small">Pilih produk untuk melihat kebutuhan bahan baku.</div><hr><small class="text-muted">Perhitungan di sini merupakan pratinjau. Stok sebenarnya diperiksa ulang ketika tombol Simpan diklik.</small></div></div>
</div>
@push('scripts')
<script>
const recipeData = @json($recipeData);
const productSelect = document.getElementById('product_id');
const quantityInput = document.getElementById('quantity');
const target = document.getElementById('recipeEstimate');
function renderEstimate(){
    const selected = recipeData[productSelect.value] || [];
    const qty = Math.max(0,Number(quantityInput.value) || 0);
    if(!selected.length){target.textContent='Pilih produk untuk melihat kebutuhan bahan baku.';return;}
    const format = n => n.toLocaleString('id-ID',{maximumFractionDigits:3});
    const ul = document.createElement('ul');ul.className='list-group list-group-flush';
    selected.forEach(row=>{
       const needed=Math.round(Number(row.per)*qty*1000)/1000;
       const li=document.createElement('li');li.className='list-group-item px-0 d-flex justify-content-between align-items-center gap-2';
       const left=document.createElement('span');left.textContent=row.name;
       const right=document.createElement('span');right.className='text-end';
       right.textContent=format(needed)+' '+row.unit+' (stok: '+format(Number(row.stock))+')';
       if(needed>Number(row.stock)) right.classList.add('text-danger','fw-bold');
       li.append(left,right);ul.append(li);
    });target.replaceChildren(ul);
}
productSelect.addEventListener('change',renderEstimate);quantityInput.addEventListener('input',renderEstimate);renderEstimate();
</script>
@endpush
@endsection
