@extends('layouts.app')
@section('title', 'User')
@section('content')
<div class="card shadow-sm"><div class="card-body"><div class="text-end mb-3"><a class="btn btn-dark" href="{{ route('users.create') }}">Tambah User</a></div><table class="table"><thead><tr><th>Nama</th><th>Email</th><th>Role</th><th></th></tr></thead><tbody>@foreach($users as $user)<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ ucfirst($user->role) }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $user) }}">Edit</a><form class="d-inline" method="post" action="{{ route('users.destroy', $user) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>@endforeach</tbody></table>{{ $users->links() }}</div></div>
@endsection
