<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;

// =============================================
// 1. HALAMAN UMUM (TANPA LOGIN)
// =============================================
Route::get('/', fn() => redirect()->route('login'));
Route::get('/home', fn() => redirect()->route('dashboard'))->name('home');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Register (kalau butuh)
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// =============================================
// 2. HALAMAN YANG BUTUH LOGIN
// =============================================
Route::middleware('auth')->group(function () {

    // Dashboard Kasir
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // POS & Transaksi (Fokus 100% Jualan Coffee & Minuman)
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [TransactionController::class, 'pos'])->name('index');
        Route::get('/cart', [TransactionController::class, 'cart'])->name('cart');
        Route::get('/checkout', [TransactionController::class, 'showCheckout'])->name('checkout.show');
        Route::get('/checkout/cancel', [TransactionController::class, 'cancelCheckout'])->name('checkout.cancel');
        Route::post('/checkout', [TransactionController::class, 'checkout'])->name('checkout');

        Route::post('/add', [TransactionController::class, 'addToCart'])->name('add');
        Route::post('/remove', [TransactionController::class, 'removeFromCart'])->name('remove');
        Route::post('/clear', [TransactionController::class, 'clearCart'])->name('clear');
    });

    // Riwayat Transaksi Kasir Biasa
    Route::get('/kasir/history', [TransactionController::class, 'history'])->name('kasir.history');
    
    // TAMBAHAN ROUTE UNTUK TOMBOL RIWAYAT DI HEADER POS (kasir biasa)
    Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');

    // Route untuk cetak struk ulang (bisa diakses dari mana saja setelah login)
    Route::get('/receipt/{transaction}', [TransactionController::class, 'receipt'])
         ->name('transactions.receipt');

    // =============================================
    // ADMIN AREA (hanya admin)
    // =============================================
    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        
        // RIWAYAT PENJUALAN KHUSUS ADMIN
        Route::get('/admin/history', [TransactionController::class, 'adminHistory'])
             ->name('admin.history');

        // === TAMBAHAN BARU: LAPORAN PENJUALAN ADMIN ===
        Route::get('/admin/sales-report', [TransactionController::class, 'salesReport'])
             ->name('admin.sales-report');
        
        // === EDIT TRANSAKSI (ADMIN) ===
        Route::get('/admin/transaction/{id}/edit', [TransactionController::class, 'editTransaction'])
             ->name('admin.transaction.edit');
        Route::put('/admin/transaction/{id}', [TransactionController::class, 'updateTransaction'])
             ->name('admin.transaction.update');
        
        // === HAPUS TRANSAKSI (ADMIN) ===
        Route::delete('/admin/transaction/{id}', [TransactionController::class, 'deleteTransaction'])
             ->name('admin.transaction.delete');
        // =============================================
        // Kalau nanti mau tambah fitur lain (misal: kategori, user, laporan, dll)
        // Tambahin di sini aja
    });
});

// =============================================
// ERROR 404 - HALAMAN TIDAK DITEMUKAN (opsional)
// =============================================
Route::fallback(function () {
    return redirect()->route('dashboard');
});