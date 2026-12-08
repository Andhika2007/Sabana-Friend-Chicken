@extends('layouts.stock')
@section('title', 'Edit Produk')
@section('content')
<div class="mb-4"><h1 class="page-title mb-1">Edit Produk</h1><p class="text-muted">{{ $product->product_name }}</p></div>
<div class="soft-card p-4"><form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT')
    @include('products._form')
</form></div>
@endsection
