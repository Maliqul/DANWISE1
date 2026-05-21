<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\TokoController;
use App\Http\Controllers\API\BarangController;
use App\Http\Controllers\API\TransaksiController;
use App\Http\Controllers\API\KomunitasController;
use App\Http\Controllers\API\DashboardAdminController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\BuyerProfileController;
use App\Http\Controllers\API\BuyerDashboardController;
use App\Http\Controllers\API\BuyerTokoController;
use App\Http\Controllers\API\BuyerProductController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\BuyerTransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'API OK',
        'data' => []
    ]);
});

// ============================================
// PUBLIC ROUTES (No Authentication Required)
// ============================================

// AUTH - Public endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ============================================
// PROTECTED ROUTES (Authentication + Approval Required)
// ============================================

// ============================================
// BUYER ROUTES - TEMPORARY: No authentication for testing
// ============================================
Route::prefix('buyer')->group(function () {
    // Dashboard
    Route::get('/dashboard', [BuyerDashboardController::class, 'index']);
    
    // Profile
    Route::get('/profile', [BuyerProfileController::class, 'show']);
    Route::put('/profile', [BuyerProfileController::class, 'update']);
    
    // Toko (Location-based)
    Route::get('/tokos', [BuyerTokoController::class, 'index']);
    Route::get('/tokos/nearby', [BuyerTokoController::class, 'nearby']);
    Route::get('/tokos/{id}', [BuyerTokoController::class, 'show']);
    
    // Produk
    Route::get('/products/{id}', [BuyerProductController::class, 'show']);
    Route::get('/products/store/{tokoId}', [BuyerProductController::class, 'byStore']);
    Route::get('/products/search', [BuyerProductController::class, 'search']);
    
    // Keranjang
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);
    Route::delete('/cart', [CartController::class, 'clear']);
    
    // Checkout & Pembayaran
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::post('/checkout/direct', [CheckoutController::class, 'directPurchase']);
    
    // Transaksi
    Route::get('/transactions', [BuyerTransactionController::class, 'index']);
    Route::get('/transactions/{id}', [BuyerTransactionController::class, 'show']);
});

// DASHBOARD (Protected)
 {
    Route::get('/dashboard', [DashboardAdminController::class, 'index']);
};

// RESOURCE (Protected - untuk admin/seller, bisa ditambah middleware role nanti)
 {
    Route::apiResource('users', UserController::class);
    Route::apiResource('tokos', TokoController::class);
    Route::apiResource('barangs', BarangController::class);
    Route::apiResource('transaksis', TransaksiController::class);
    Route::apiResource('komunitas', KomunitasController::class);
};
