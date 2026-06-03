@extends('layouts.app')
@section('title', 'Barang')
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form class="row g-2 mb-3">
            <div class="col-md-4"><input class="form-control" name="search" placeholder="Cari kode atau nama" value="{{ request('search') }}"></div>
            <div class="col-md-3"><select class="form-select" name="category_id"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="col-md-2"><button class="btn btn-outline-dark w-100">Filter</button></div>
            @can('admin')<div class="col-md text-md-end"><a class="btn btn-dark" href="{{ route('products.create') }}">Tambah Barang</a></div>@endcan
        </form>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Supplier</th><th>Stok</th><th>Harga</th><th></th></tr></thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->code }}</td><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td>{{ $product->supplier->name }}</td>
                        <td><span class="badge {{ $product->stock <= $product->minimum_stock ? 'bg-danger' : 'bg-success' }}">{{ $product->stock }} {{ $product->unit }}</span></td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('products.show', $product) }}">Detail</a>
                            @can('admin')<a class="btn btn-sm btn-outline-primary" href="{{ route('products.edit', $product) }}">Edit</a>
                            <form class="d-inline" method="post" action="{{ route('products.destroy', $product) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus barang?')">Hapus</button></form>@endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Belum ada barang.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</div>
@endsection
