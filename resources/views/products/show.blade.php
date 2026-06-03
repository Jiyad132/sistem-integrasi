@extends('layouts.app')
@section('title', 'Detail Barang')
@section('content')
<div class="card shadow-sm mb-3"><div class="card-body">
    <h2 class="h5">{{ $product->name }}</h2>
    <div class="row g-2">
        <div class="col-md-3"><strong>Kode:</strong> {{ $product->code }}</div><div class="col-md-3"><strong>Kategori:</strong> {{ $product->category->name }}</div>
        <div class="col-md-3"><strong>Supplier:</strong> {{ $product->supplier->name }}</div><div class="col-md-3"><strong>Stok:</strong> {{ $product->stock }} {{ $product->unit }}</div>
    </div>
</div></div>
<div class="row g-3">
    <div class="col-lg-6"><div class="card"><div class="card-header bg-white">Histori Masuk</div><table class="table mb-0"><tbody>@foreach($product->stockIns as $row)<tr><td>{{ $row->date->format('d/m/Y') }}</td><td>{{ $row->quantity }}</td><td>{{ $row->creator->name }}</td></tr>@endforeach</tbody></table></div></div>
    <div class="col-lg-6"><div class="card"><div class="card-header bg-white">Histori Keluar</div><table class="table mb-0"><tbody>@foreach($product->stockOuts as $row)<tr><td>{{ $row->date->format('d/m/Y') }}</td><td>{{ $row->quantity }}</td><td>{{ $row->creator->name }}</td></tr>@endforeach</tbody></table></div></div>
</div>
@endsection
