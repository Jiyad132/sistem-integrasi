@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="card shadow-sm"><div class="card-body"><div class="text-end mb-3"><a class="btn btn-dark" href="{{ route('categories.create') }}">Tambah Kategori</a></div><table class="table"><thead><tr><th>Nama</th><th>Deskripsi</th><th></th></tr></thead><tbody>@foreach($categories as $category)<tr><td>{{ $category->name }}</td><td>{{ $category->description }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit', $category) }}">Edit</a><form class="d-inline" method="post" action="{{ route('categories.destroy', $category) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@endforeach</tbody></table>{{ $categories->links() }}</div></div>
@endsection
