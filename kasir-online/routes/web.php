<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GamePlayController;

// =============================================
// 1. HALAMAN UMUM (TANPA LOGIN)
// =============================================
Route::get('/', fn() => redirect()->route('login'));
Route::get('/home', fn() => redirect()->route('dashboard'))->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// TAMBAHKAN 4 BARIS INI — REGISTER LANGSUNG JALAN!
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);
// SAMPE SINI

Route::get('/play/{id}', [GamePlayController::class, 'show'])->name('game.play');
Route::get('/games', [GameController::class, 'userStore'])->name('games.user');
Route::get('/games/{slug}', [GameController::class, 'userShow'])->name('games.show');
Route::get('/store', fn() => redirect()->route('games.user'))->name('store');

// =============================================
// 2. HALAMAN YANG BUTUH LOGIN — SEMUA DI DALAM AUTH!
// =============================================
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::resource('products', ProductController::class)->except(['show']);
        Route::prefix('admin')->group(function () {
            Route::resource('games', GameController::class)->except(['show']);
        });
    });

    // POS & CHECKOUT — DIPINDAH KE ATAS SUPAYA GAK DITIMPA!
    Route::prefix('pos')->name('pos.')->group(function () {
        Route::get('/', [TransactionController::class, 'pos'])->name('index');
        Route::get('/cart', [TransactionController::class, 'cart'])->name('cart');
        Route::get('/checkout', [TransactionController::class, 'showCheckout'])->name('checkout.show');
        Route::post('/checkout', [TransactionController::class, 'checkout'])->name('checkout'); // INI YANG WAJIB JALAN!

        Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');
        Route::post('/scan', [TransactionController::class, 'scanBarcode'])->name('scan');
        Route::post('/add', [TransactionController::class, 'addToCart'])->name('add');
        Route::post('/remove', [TransactionController::class, 'removeFromCart'])->name('remove');
        Route::post('/clear', [TransactionController::class, 'clearCart'])->name('clear');
    });

    Route::get('/kasir/history', [TransactionController::class, 'history'])->name('kasir.history');
    Route::get('/receipt/{transaction}', [TransactionController::class, 'receipt'])->name('transactions.receipt');
});