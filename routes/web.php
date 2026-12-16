<?php

use App\Http\Controllers\Web\LaporanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Web\UserController;
use App\Http\Controllers\Web\TokoController;
use App\Http\Controllers\Web\BarangController;
use App\Http\Controllers\Web\TransaksiController;
use App\Http\Controllers\Web\KomunitasController;
use App\Http\Controllers\Web\AdminChatController;
use App\Http\Controllers\Web\CommunityChatController;
use App\Http\Controllers\Web\Buyer\BuyerDashboardController;
use App\Http\Controllers\Web\Buyer\BuyerTokoController;
use App\Http\Controllers\Web\Buyer\BuyerProductController;
use App\Http\Controllers\Web\Buyer\BuyerCartController;
use App\Http\Controllers\Web\Buyer\BuyerTransactionController;
use App\Http\Controllers\Web\Buyer\BuyerProfileController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('dashboard.index');
        } elseif (Auth::user()->role === 'komunitas') {
            return redirect()->route('komunitas.overview');
        }
    }
    return redirect()->route('login');
});

// Auth Routes (Session-based)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

use App\Http\Controllers\Auth\RegisterKomunitasController;
Route::get('/register-komunitas', [RegisterKomunitasController::class, 'showRegistrationForm'])->name('register.komunitas');
Route::post('/register-komunitas', [RegisterKomunitasController::class, 'register']);

// Dashboard Routes (Khusus Admin Pusat) - Protected by auth + admin middleware
Route::prefix('dashboard')->name('dashboard.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    
    // CRUD Users - Hanya Admin yang bisa kelola user
    Route::resource('users', UserController::class);
    
    // CRUD Tokos - Admin bisa verifikasi dan kelola semua toko
    Route::resource('tokos', TokoController::class);
    Route::post('tokos/{id}/verifikasi', [TokoController::class, 'verifikasi'])->name('tokos.verifikasi');
    
    // CRUD Barangs - Admin bisa tambah, edit, hapus semua produk
    Route::resource('barangs', BarangController::class);
    
    // Transaksis & Validasi Keuangan Berjenjang
    Route::resource('transaksis', TransaksiController::class);
    Route::post('transaksis/{id}/validasi', [TransaksiController::class, 'validasi'])->name('transaksis.validasi');

    // Laporan Cash Flow & LPJ 30 Hari
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/{id}/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    
    // Manajemen Komunitas - Approve/Reject pendaftaran komunitas baru
    Route::post('komunitas/{userId}/approve', [KomunitasController::class, 'approve'])->name('komunitas.approve');
    Route::post('komunitas/{userId}/reject', [KomunitasController::class, 'reject'])->name('komunitas.reject');
    Route::resource('komunitas', KomunitasController::class);

    // Pesan / Chat - Admin Pusat membalas chat dari Komunitas
    Route::get('chat', [AdminChatController::class, 'index'])->name('chat.index');
    Route::get('chat/{userId}', [AdminChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{userId}', [AdminChatController::class, 'send'])->name('chat.send');
});

use App\Http\Controllers\Web\CommunityDashboardController;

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

// Community Dashboard Routes - Protected by auth & komunitas middleware
Route::prefix('komunitas')->name('komunitas.')->middleware(['auth', 'komunitas'])->group(function () {
    Route::get('/overview', [CommunityDashboardController::class, 'overview'])->name('overview');
    Route::get('/profile', [CommunityDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [CommunityDashboardController::class, 'profileUpdate'])->name('profile.update');
    Route::get('/seller-approval', [CommunityDashboardController::class, 'sellerApproval'])->name('seller_approval');
    Route::post('/seller-approval/{id}/approve', [CommunityDashboardController::class, 'sellerApprove'])->name('seller_approve');
    Route::post('/seller-approval/{id}/reject', [CommunityDashboardController::class, 'sellerReject'])->name('seller_reject');
    Route::get('/product-monitoring', [CommunityDashboardController::class, 'productMonitoring'])->name('product_monitoring');
    Route::get('/help-center', [CommunityDashboardController::class, 'helpCenter'])->name('help_center');
    Route::post('/help-center', [CommunityDashboardController::class, 'sendChat'])->name('send_chat');

    // Chat Komunitas <-> Seller binaannya
    Route::get('/chat', [CommunityChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/{sellerId}', [CommunityChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{sellerId}', [CommunityChatController::class, 'send'])->name('chat.send');
});

