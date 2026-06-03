@extends('layouts.app')
@section('title', 'Barang Masuk')
@section('content')
<div class="card shadow-sm"><div class="card-body"><div class="text-end mb-3"><a class="btn btn-dark" href="{{ route('stock-ins.create') }}">Input Barang Masuk</a></div><table class="table"><thead><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Petugas</th><th>Catatan</th></tr></thead><tbody>@foreach($stockIns as $row)<tr><td>{{ $row->date->format('d/m/Y') }}</td><td>{{ $row->product->name }}</td><td>{{ $row->quantity }}</td><td>{{ $row->creator->name }}</td><td>{{ $row->note }}</td></tr>@endforeach</tbody></table>{{ $stockIns->links() }}</div></div>
@endsection
