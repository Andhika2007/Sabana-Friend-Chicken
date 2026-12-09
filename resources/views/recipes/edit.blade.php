@extends('layouts.stock')
@section('title','Atur Resep')
@section('content')
<a href="{{ route('recipes.index') }}" class="small text-muted"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
<div class="row justify-content-center"><div class="col-xl-9"><h1 class="page-title mt-3">Resep: {{ $product->product_name }}</h1><p class="text-muted">Isikan kebutuhan untuk <strong>1 produk</strong> (bukan untuk 10). Satuan mengikuti data Ingredients.</p>
@if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<div class="soft-card p-4"><form method="POST" action="{{ route('recipes.update',$product) }}">@csrf @method('PUT')
<div id="recipeRows">
@php $rows=old('ingredients', $product->recipes->map(fn($r)=>['ingredient_id'=>$r->ingredient_id,'quantity'=>$r->quantity])->toArray()); @endphp
@foreach($rows as $i=>$row)
<div class="row g-2 mb-2 recipe-row"><div class="col-md-6"><select name="ingredients[{{ $i }}][ingredient_id]" class="form-select" required><option value="">Pilih bahan baku</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}" @selected((string)$row['ingredient_id']===(string)$ingredient->id)>{{ $ingredient->ingredient_name }} ({{ $ingredient->unit }})</option>@endforeach</select></div><div class="col-md-4"><input type="number" class="form-control" name="ingredients[{{ $i }}][quantity]" min="0.001" step="0.001" required value="{{ $row['quantity'] }}" placeholder="Jumlah per porsi"></div><div class="col-md-2"><button type="button" class="btn btn-outline-danger remove-row w-100"><i class="bi bi-trash"></i></button></div></div>
@endforeach
</div>
<button type="button" class="btn btn-outline-sabana mt-2" id="addRow"><i class="bi bi-plus-circle me-1"></i>Tambah bahan</button>
<hr><button class="btn btn-sabana px-4" type="submit">Simpan Resep</button></form></div></div></div>
<template id="recipeRowTemplate"><div class="row g-2 mb-2 recipe-row"><div class="col-md-6"><select class="form-select recipe-ingredient" required><option value="">Pilih bahan baku</option>@foreach($ingredients as $ingredient)<option value="{{ $ingredient->id }}">{{ $ingredient->ingredient_name }} ({{ $ingredient->unit }})</option>@endforeach</select></div><div class="col-md-4"><input class="form-control recipe-quantity" type="number" min="0.001" step="0.001" placeholder="Jumlah per porsi" required></div><div class="col-md-2"><button type="button" class="btn btn-outline-danger remove-row w-100"><i class="bi bi-trash"></i></button></div></div></template>
@push('scripts')<script>
const rows=document.getElementById('recipeRows');const template=document.getElementById('recipeRowTemplate');
let nextIndex=rows.children.length;
document.getElementById('addRow').addEventListener('click',()=>{const node=template.content.firstElementChild.cloneNode(true);node.querySelector('.recipe-ingredient').name=`ingredients[${nextIndex}][ingredient_id]`;node.querySelector('.recipe-quantity').name=`ingredients[${nextIndex}][quantity]`;nextIndex++;rows.appendChild(node);});
rows.addEventListener('click',e=>{if(e.target.closest('.remove-row'))e.target.closest('.recipe-row').remove();});
</script>@endpush
@endsection
