<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(config('app.name')); ?></title>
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
        <?php if(auth()->guard()->check()): ?>
            <aside class="col-lg-2 sidebar p-3">
                <a class="navbar-brand fw-semibold d-block mb-4" href="<?php echo e(route('dashboard')); ?>">Inventory</a>
                <nav class="nav flex-column gap-1">
                    <a class="nav-link rounded <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a class="nav-link rounded <?php echo e(request()->routeIs('products.*') ? 'active' : ''); ?>" href="<?php echo e(route('products.index')); ?>">Barang</a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-master-data')): ?>
                        <a class="nav-link rounded <?php echo e(request()->routeIs('categories.*') ? 'active' : ''); ?>" href="<?php echo e(route('categories.index')); ?>">Kategori</a>
                        <a class="nav-link rounded <?php echo e(request()->routeIs('suppliers.*') ? 'active' : ''); ?>" href="<?php echo e(route('suppliers.index')); ?>">Supplier</a>
                    <?php endif; ?>
                    <a class="nav-link rounded <?php echo e(request()->routeIs('stock-ins.*') ? 'active' : ''); ?>" href="<?php echo e(route('stock-ins.index')); ?>">Barang Masuk</a>
                    <a class="nav-link rounded <?php echo e(request()->routeIs('stock-outs.*') ? 'active' : ''); ?>" href="<?php echo e(route('stock-outs.index')); ?>">Barang Keluar</a>
                    <a class="nav-link rounded <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.stock-ins')); ?>">Laporan</a>
                    <a class="nav-link rounded <?php echo e(request()->routeIs('chat.*') ? 'active' : ''); ?>" href="<?php echo e(route('chat.index')); ?>">Chat</a>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-users')): ?>
                        <a class="nav-link rounded <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>">User</a>
                    <?php endif; ?>
                </nav>
            </aside>
        <?php endif; ?>
        <main class="<?php if(auth()->guard()->check()): ?> col-lg-10 <?php else: ?> col-12 <?php endif; ?> px-4 py-3">
            <?php if(auth()->guard()->check()): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h4 mb-0"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h1>
                        <small class="text-muted"><?php echo e(auth()->user()->name); ?> · <?php echo e(ucfirst(auth()->user()->role)); ?></small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary position-relative dropdown-toggle" data-bs-toggle="dropdown">
                                Notifikasi
                                <?php if(($lowStockNotificationCount ?? 0) > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo e($lowStockNotificationCount); ?></span>
                                <?php endif; ?>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-2" style="min-width: 320px">
                                <?php $__empty_1 = true; $__currentLoopData = ($lowStockNotifications ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="small border-bottom py-2"><?php echo e($notification->message); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="small text-muted p-2">Tidak ada notifikasi.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <form method="post" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-dark">Logout</button></form>
                    </div>
                </div>
            <?php endif; ?>
            <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
            <?php if($errors->any()): ?><div class="alert alert-danger"><?php echo e($errors->first()); ?></div><?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /var/www/html/resources/views/layouts/app.blade.php ENDPATH**/ ?>