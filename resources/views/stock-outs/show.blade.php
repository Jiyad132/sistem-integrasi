@extends('layouts.app')
@section('title', 'Detail Barang Keluar')
@section('content')
<div class="card"><div class="card-body"><p>{{ $stockOut->date->format('d/m/Y') }}</p><h2 class="h5">{{ $stockOut->product->name }}</h2><p>Jumlah: {{ $stockOut->quantity }}</p><p>Petugas: {{ $stockOut->creator->name }}</p><p>{{ $stockOut->note }}</p></div></div>
@endsection
