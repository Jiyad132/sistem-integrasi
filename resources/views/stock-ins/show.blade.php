@extends('layouts.app')
@section('title', 'Detail Barang Masuk')
@section('content')
<div class="card"><div class="card-body"><p>{{ $stockIn->date->format('d/m/Y') }}</p><h2 class="h5">{{ $stockIn->product->name }}</h2><p>Jumlah: {{ $stockIn->quantity }}</p><p>Petugas: {{ $stockIn->creator->name }}</p><p>{{ $stockIn->note }}</p></div></div>
@endsection
