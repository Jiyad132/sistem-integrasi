@extends('layouts.app')
@section('title', 'Supplier')
@section('content')
<div class="card shadow-sm"><div class="card-body"><div class="text-end mb-3"><a class="btn btn-dark" href="{{ route('suppliers.create') }}">Tambah Supplier</a></div><table class="table"><thead><tr><th>Nama</th><th>Telepon</th><th>Email</th><th></th></tr></thead><tbody>@foreach($suppliers as $supplier)<tr><td>{{ $supplier->name }}</td><td>{{ $supplier->phone }}</td><td>{{ $supplier->email }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('suppliers.edit', $supplier) }}">Edit</a><form class="d-inline" method="post" action="{{ route('suppliers.destroy', $supplier) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@endforeach</tbody></table>{{ $suppliers->links() }}</div></div>
@endsection
