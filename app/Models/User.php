<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'profile_picture',
        'role',
        'status',
        'komunitas_id'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    /**
     * Field tambahan yang selalu disertakan saat User di-serialize ke JSON.
     * Dibutuhkan agar response API konsisten untuk client mobile (Flutter),
     * terlepas dari role user: seller mengambil dari relasi toko pertamanya.
     */
    protected $appends = ['store_name', 'qris_image', 'map_active', 'latitude', 'longitude'];

    // ===================================
    // RELASI
    // ===================================

    /**
     * Relasi ke Komunitas (jika user ini berafiliasi dengan komunitas)
     */
    public function komunitas()
    {
        return $this->belongsTo(Komunitas::class);
    }

    /**
     * Relasi ke Toko-toko milik user ini
     */
    public function tokos()
    {
        return $this->hasMany(Toko::class);
    }

    /**
     * Relasi ke transaksi (sebagai buyer)
     */
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    /**
     * Relasi ke keranjang belanja
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    // ===================================
    // HELPER METHODS — CEK ROLE
    // ===================================

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isKomunitas(): bool
    {
        return $this->role === 'komunitas';
    }

    // ===================================
    // HELPER METHODS — CEK JENIS SELLER
    // ===================================

    /**
     * Seller Independent = role seller TANPA komunitas_id
     */
    public function isSellerIndependent(): bool
    {
        return $this->role === 'seller' && empty($this->komunitas_id);
    }

    /**
     * Seller Komunitas = role seller DENGAN komunitas_id
     */
    public function isSellerKomunitas(): bool
    {
        return $this->role === 'seller' && !empty($this->komunitas_id);
    }

    // ===================================
    // HELPER METHODS — CEK STATUS APPROVAL
    // ===================================

    /**
     * Cek apakah user sudah disetujui (bisa login)
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Cek apakah user masih menunggu persetujuan
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Cek apakah user ditolak
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Label untuk jenis seller (untuk tampilan di UI)
     */
    public function getSellerTypeLabel(): string
    {
        if (!$this->isSeller()) return '-';
        if ($this->isSellerIndependent()) return 'Independent';
        return 'Komunitas: ' . ($this->komunitas->nama_komunitas ?? 'Unknown');
    }

    // ===================================
    // ACCESSORS — KOMPATIBILITAS MOBILE APP
    // ===================================

    /**
     * Nama toko dari toko utama milik user ini (khusus seller).
     */
    public function getStoreNameAttribute(): ?string
    {
        return $this->toko?->nama_toko;
    }

    /**
     * URL gambar QRIS dari toko utama milik user ini (khusus seller).
     */
    public function getQrisImageAttribute(): ?string
    {
        $path = $this->toko?->qris_image;
        return $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
    }

    /**
     * Status keaktifan peta (khusus seller).
     */
    public function getMapActiveAttribute(): int
    {
        return $this->toko ? (int)$this->toko->map_active : 1;
    }

    /**
     * Latitude toko (khusus seller).
     */
    public function getLatitudeAttribute(): ?float
    {
        return $this->toko && !is_null($this->toko->latitude) ? (float)$this->toko->latitude : null;
    }

    /**
     * Longitude toko (khusus seller).
     */
    public function getLongitudeAttribute(): ?float
    {
        return $this->toko && !is_null($this->toko->longitude) ? (float)$this->toko->longitude : null;
    }

    /**
     * Toko utama milik seller ini (setiap seller diasumsikan punya 1 toko).
     */
    public function toko()
    {
        return $this->hasOne(Toko::class);
    }
}
