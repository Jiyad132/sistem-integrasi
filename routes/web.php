<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware(['auth'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class)->except(['show'])->middleware('can:manage-master-data');
    Route::resource('suppliers', SupplierController::class)->except(['show'])->middleware('can:manage-master-data');
    Route::resource('stock-ins', StockInController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('stock-outs', StockOutController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('reports/stock-ins', [ReportController::class, 'stockIns'])->name('reports.stock-ins');
    Route::get('reports/stock-ins/pdf', [ReportController::class, 'stockInsPdf'])->name('reports.stock-ins.pdf');
    Route::get('reports/stock-outs', [ReportController::class, 'stockOuts'])->name('reports.stock-outs');
    Route::get('reports/stock-outs/pdf', [ReportController::class, 'stockOutsPdf'])->name('reports.stock-outs.pdf');
    Route::get('chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('chat/{user}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{user}', [ChatController::class, 'store'])->name('chat.store');
    Route::resource('users', UserController::class)->middleware('can:manage-users');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
