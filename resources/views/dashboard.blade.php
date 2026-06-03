@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Total Barang', $totalProducts, 'primary'],
        ['Total Kategori', $totalCategories, 'success'],
        ['Total Supplier', $totalSuppliers, 'warning'],
        ['Barang Masuk Bulan Ini', $stockInsThisMonth, 'info'],
        ['Barang Keluar Bulan Ini', $stockOutsThisMonth, 'danger'],
    ] as [$label, $value, $color])
        <div class="col-md-4 col-xl">
            <div class="card shadow-sm"><div class="card-body"><div class="text-muted small">{{ $label }}</div><div class="h3 text-{{ $color }}">{{ $value }}</div></div></div>
        </div>
    @endforeach
</div>
<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Barang dengan stok menipis</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead><tr><th>Kode</th><th>Nama</th><th>Kategori</th><th>Stok</th><th>Minimum</th></tr></thead>
            <tbody>
            @forelse($lowStockProducts as $product)
                <tr><td>{{ $product->code }}</td><td>{{ $product->name }}</td><td>{{ $product->category->name }}</td><td><span class="badge bg-danger">{{ $product->stock }} {{ $product->unit }}</span></td><td>{{ $product->minimum_stock }}</td></tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Semua stok aman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
