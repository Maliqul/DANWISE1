<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\TokoController;
use App\Http\Controllers\Web\BarangController;
use App\Http\Controllers\Web\TransaksiController;
use App\Http\Controllers\Web\KomunitasController;
use App\Http\Controllers\Web\Buyer\BuyerDashboardController;
use App\Http\Controllers\Web\Buyer\BuyerTokoController;
use App\Http\Controllers\Web\Buyer\BuyerProductController;
use App\Http\Controllers\Web\Buyer\BuyerCartController;
use App\Http\Controllers\Web\Buyer\BuyerTransactionController;
use App\Http\Controllers\Web\Buyer\BuyerProfileController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('dashboard.index');
    }
    return redirect()->route('login');
});

// Auth Routes (Session-based)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Routes (Admin) - Protected by auth middleware
Route::prefix('dashboard')->name('dashboard.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    
    Route::resource('users', UserController::class);
    Route::resource('tokos', TokoController::class);
    Route::post('tokos/{id}/verifikasi', [TokoController::class, 'verifikasi'])->name('tokos.verifikasi');
    Route::resource('barangs', BarangController::class);
    Route::resource('transaksis', TransaksiController::class);
    Route::resource('komunitas', KomunitasController::class);
});

// Buyer Routes (Web Interface) - TEMPORARY: No authentication for testing
Route::prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [BuyerDashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [BuyerProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [BuyerProfileController::class, 'update'])->name('profile.update');
    
    // Tokos
    Route::get('/tokos', [BuyerTokoController::class, 'index'])->name('tokos.index');
    Route::get('/tokos/{id}', [BuyerTokoController::class, 'show'])->name('tokos.show');
    
    // Products
    Route::get('/products', [BuyerProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [BuyerProductController::class, 'show'])->name('products.show');
    
    // Cart
    Route::get('/cart', [BuyerCartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [BuyerCartController::class, 'store'])->name('cart.store');
    Route::put('/cart/{id}', [BuyerCartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [BuyerCartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/cart', [BuyerCartController::class, 'clear'])->name('cart.clear');
    
    // Transactions
    Route::get('/transactions', [BuyerTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [BuyerTransactionController::class, 'show'])->name('transactions.show');
    Route::post('/checkout', [BuyerTransactionController::class, 'checkout'])->name('checkout');
});

