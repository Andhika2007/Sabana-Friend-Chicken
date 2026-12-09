@extends('layouts.stock')
@section('title', 'Tambah Produk')
@section('content')
<div class="mb-4"><h1 class="page-title mb-1">Tambah Produk</h1><p class="text-muted">Masukkan data menu Sabana Fried Chicken.</p></div>
<div class="soft-card p-4"><form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">@csrf
    @include('products._form', ['product' => null])
</form></div>
@endsection
