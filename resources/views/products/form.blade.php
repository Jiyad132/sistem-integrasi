@extends('layouts.app')
@section('title', $product->exists ? 'Edit Barang' : 'Tambah Barang')
@section('content')
<div class="card shadow-sm"><div class="card-body">
    <form method="post" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}">
        @csrf @if($product->exists) @method('PUT') @endif
        <div class="row g-3">
            <div class="col-md-3"><label class="form-label">Kode</label><input class="form-control" name="code" value="{{ old('code', $product->code) }}" required></div>
            <div class="col-md-5"><label class="form-label">Nama</label><input class="form-control" name="name" value="{{ old('name', $product->name) }}" required></div>
            <div class="col-md-2"><label class="form-label">Stok</label><input class="form-control" name="stock" type="number" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
            <div class="col-md-2"><label class="form-label">Minimum</label><input class="form-control" name="minimum_stock" type="number" value="{{ old('minimum_stock', $product->minimum_stock ?? 0) }}" required></div>
            <div class="col-md-4"><label class="form-label">Kategori</label><select class="form-select" name="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label">Supplier</label><select class="form-select" name="supplier_id" required>@foreach($suppliers as $supplier)<option value="{{ $supplier->id }}" @selected(old('supplier_id', $product->supplier_id) == $supplier->id)>{{ $supplier->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><label class="form-label">Unit</label><input class="form-control" name="unit" value="{{ old('unit', $product->unit) }}" required></div>
            <div class="col-md-2"><label class="form-label">Harga</label><input class="form-control" name="price" type="number" value="{{ old('price', $product->price ?? 0) }}" required></div>
            <div class="col-12"><label class="form-label">Deskripsi</label><textarea class="form-control" name="description">{{ old('description', $product->description) }}</textarea></div>
        </div>
        <div class="mt-3"><button class="btn btn-dark">Simpan</button><a class="btn btn-outline-secondary" href="{{ route('products.index') }}">Batal</a></div>
    </form>
</div></div>
@endsection
