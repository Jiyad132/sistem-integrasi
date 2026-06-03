<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .sidebar { min-height: 100vh; background: #14213d; }
        .sidebar .nav-link, .sidebar .navbar-brand { color: #e5e7eb; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,.12); }
        .card { border-radius: 8px; border: 1px solid #e5e7eb; }
        .chat-box { height: 62vh; overflow-y: auto; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        @auth
            <aside class="col-lg-2 sidebar p-3">
                <a class="navbar-brand fw-semibold d-block mb-4" href="{{ route('dashboard') }}">Inventory</a>
                <nav class="nav flex-column gap-1">
                    <a class="nav-link rounded {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link rounded {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Barang</a>
                    @can('manage-master-data')
                        <a class="nav-link rounded {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Kategori</a>
                        <a class="nav-link rounded {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">Supplier</a>
                    @endcan
                    <a class="nav-link rounded {{ request()->routeIs('stock-ins.*') ? 'active' : '' }}" href="{{ route('stock-ins.index') }}">Barang Masuk</a>
                    <a class="nav-link rounded {{ request()->routeIs('stock-outs.*') ? 'active' : '' }}" href="{{ route('stock-outs.index') }}">Barang Keluar</a>
                    <a class="nav-link rounded {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.stock-ins') }}">Laporan</a>
                    <a class="nav-link rounded {{ request()->routeIs('chat.*') ? 'active' : '' }}" href="{{ route('chat.index') }}">Chat</a>
                    @can('manage-users')
                        <a class="nav-link rounded {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">User</a>
                    @endcan
                </nav>
            </aside>
        @endauth
        <main class="@auth col-lg-10 @else col-12 @endauth px-4 py-3">
            @auth
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h4 mb-0">@yield('title', 'Dashboard')</h1>
                        <small class="text-muted">{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary position-relative dropdown-toggle" data-bs-toggle="dropdown">
                                Notifikasi
                                @if(($lowStockNotificationCount ?? 0) > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $lowStockNotificationCount }}</span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-2" style="min-width: 320px">
                                @forelse(($lowStockNotifications ?? []) as $notification)
                                    <div class="small border-bottom py-2">{{ $notification->message }}</div>
                                @empty
                                    <div class="small text-muted p-2">Tidak ada notifikasi.</div>
                                @endforelse
                            </div>
                        </div>
                        <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-dark">Logout</button></form>
                    </div>
                </div>
            @endauth
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
