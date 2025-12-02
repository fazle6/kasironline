<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// =============================================
// 1. HALAMAN UMUM (TANPA LOGIN)
// =============================================
Route::get('/', fn() => redirect()->route('login'));

Route::get('/home', fn() => redirect()->route('dashboard'))->name('home');

// Login & Logout
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// =============================================
// 2. HALAMAN YANG BUTUH LOGIN
// =============================================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // =========================================
    // 3. KHUSUS ADMIN SAJA
    // =========================================
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports/generate', [ReportController::class, 'generate'])->name('reports.generate');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
    });

    // =========================================
    // 4. POS — UNTUK KASIR & ADMIN
    // =========================================
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [TransactionController::class, 'pos'])->name('index');
        Route::get('/cart', [TransactionController::class, 'cart'])->name('cart');           // halaman keranjang
        Route::get('/checkout', [TransactionController::class, 'showCheckout'])->name('checkout.show'); // halaman pembayaran

        Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
        Route::post('/scan', [TransactionController::class, 'scanBarcode'])->name('scan');
        Route::post('/add', [TransactionController::class, 'addToCart'])->name('add');
        Route::post('/remove', [TransactionController::class, 'removeFromCart'])->name('remove');
        Route::post('/clear', [TransactionController::class, 'clearCart'])->name('clear');
        Route::post('/checkout', [TransactionController::class, 'checkout'])->name('checkout'); // proses bayar
    });

    // =========================================
    // 5. LAIN-LAIN (KASIR & ADMIN)
    // =========================================
    Route::get('/kasir/history', [TransactionController::class, 'history'])
         ->name('kasir.history');

    Route::get('/receipt/{transaction}', [TransactionController::class, 'receipt'])
         ->name('transactions.receipt');
});