<?php $__env->startSection('content'); ?>
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm"><div class="card-body p-4">
            <h1 class="h4 mb-3">Login Inventory</h1>
            <form method="post" action="<?php echo e(route('login')); ?>"><?php echo csrf_field(); ?>
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control" name="email" type="email" value="<?php echo e(old('email')); ?>" required></div>
                <div class="mb-3"><label class="form-label">Password</label><input class="form-control" name="password" type="password" required></div>
                <button class="btn btn-dark w-100">Login</button>
            </form>
        </div></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /var/www/html/resources/views/auth/login.blade.php ENDPATH**/ ?>