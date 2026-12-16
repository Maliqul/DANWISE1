<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\TokoController;
use App\Http\Controllers\API\BarangController;
use App\Http\Controllers\API\TransaksiController;
use App\Http\Controllers\API\KomunitasController;
use App\Http\Controllers\API\DashboardAdminController;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\UploadController;
use App\Http\Controllers\API\BuyerProfileController;
use App\Http\Controllers\API\BuyerDashboardController;
use App\Http\Controllers\API\BuyerTokoController;
use App\Http\Controllers\API\BuyerProductController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\CheckoutController;
use App\Http\Controllers\API\BuyerTransactionController;
use App\Http\Controllers\API\SellerDashboardController;
use App\Http\Controllers\API\SellerProductController;
use App\Http\Controllers\API\SellerOrderController;
use App\Http\Controllers\API\SellerQrisController;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\ChatMobileController;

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
// AUTHENTICATED ROUTES (Sanctum token + akun approved)
// Dipakai bersama oleh buyer & seller (profile, upload gambar generik).
// ============================================
Route::middleware(['auth:sanctum', 'approved'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/upload', [UploadController::class, 'store']);

    // Chat aplikasi Flutter PEMBELI (versi remote 55fb7a9) — URL & respons
    // dipertahankan persis, dilayani oleh ChatController.
    Route::get('/chat/conversations', [ChatController::class, 'conversations']);
    Route::get('/chat/messages', [ChatController::class, 'messages']);
    Route::post('/chat/send', [ChatController::class, 'send']);
    Route::put('/chat/read', [ChatController::class, 'read']);

    // Endpoint khusus lokal (tidak ada di remote): pencarian user untuk mulai chat.
    Route::get('/chat/users', [ChatMobileController::class, 'searchUsers']);
});

// ============================================
// BUYER ROUTES (Authenticated + Approved)
// ============================================
Route::middleware(['auth:sanctum', 'approved'])->prefix('buyer')->group(function () {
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
    Route::get('/products', [BuyerProductController::class, 'index']);
    Route::get('/products/search', [BuyerProductController::class, 'search']);
    Route::get('/products/store/{tokoId}', [BuyerProductController::class, 'byStore']);
    Route::get('/products/{id}', [BuyerProductController::class, 'show']);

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
    Route::get('/transactions/{id}/payment', [BuyerTransactionController::class, 'payment']);
    Route::post('/transactions/{id}/confirm-payment', [BuyerTransactionController::class, 'confirmPayment']);
    Route::post('/transactions/{id}/upload-bukti', [BuyerTransactionController::class, 'uploadBuktiPembayaran']);
});

// ============================================
// SELLER ROUTES (Authenticated + Approved)
// ============================================
Route::middleware(['auth:sanctum', 'approved'])->prefix('seller')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'index']);

    Route::get('/products', [SellerProductController::class, 'index']);
    Route::post('/products', [SellerProductController::class, 'store']);
    Route::put('/products/{id}', [SellerProductController::class, 'update']);
    Route::delete('/products/{id}', [SellerProductController::class, 'destroy']);

    Route::get('/orders', [SellerOrderController::class, 'index']);
    Route::post('/orders/{id}/accept', [SellerOrderController::class, 'accept']);
    Route::post('/orders/{id}/reject', [SellerOrderController::class, 'reject']);
    Route::post('/orders/{id}/complete', [SellerOrderController::class, 'complete']);

    Route::get('/qris', [SellerQrisController::class, 'show']);
    Route::post('/qris', [SellerQrisController::class, 'store']);
    Route::delete('/qris', [SellerQrisController::class, 'destroy']);

    // Chat seller <-> komunitas penaung / admin
    Route::get('/chat', [ChatController::class, 'index']);
    Route::get('/chat/contacts', [ChatController::class, 'contacts']);
    Route::get('/chat/{userId}', [ChatController::class, 'show']);
    Route::post('/chat/{userId}', [ChatController::class, 'sendToContact']);
});

// ============================================
// ADMIN ROUTES (Authenticated + Admin role)
// ============================================
Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardAdminController::class, 'index']);

    Route::apiResource('users', UserController::class);
    Route::apiResource('tokos', TokoController::class);
    Route::apiResource('barangs', BarangController::class);
    Route::apiResource('transaksis', TransaksiController::class);
    Route::apiResource('komunitas', KomunitasController::class);
});
