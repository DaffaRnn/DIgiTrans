<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProductController;

// Halaman utama langsung ke dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

// =====================
// Dashboard
// =====================
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

// =====================
// Transaction / Kasir
// =====================
Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction.index');
Route::post('/transaction', [TransactionController::class, 'store'])->name('transaction.store');

// =====================
// History
// =====================
Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
Route::get('/history/{transaction}', [HistoryController::class, 'show'])->name('history.show');

// =====================
// Product CRUD
// =====================
Route::get('/product', [ProductController::class, 'index'])->name('products.index');
Route::post('/product', [ProductController::class, 'store'])->name('products.store');
Route::put('/product/{product}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::get('/timecheck', function () {
    return [
        'php' => date('Y-m-d H:i:s'),
        'carbon' => \Carbon\Carbon::now()->toDateTimeString(),
        'laravel' => now()->toDateTimeString(),
        'timezone' => config('app.timezone'),
    ];
});
