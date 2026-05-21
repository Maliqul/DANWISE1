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
        'role',
        'status'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    // RELASI
    public function tokos()
    {
        return $this->hasMany(Toko::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * Helper method: Check if user is buyer
     */
    public function isBuyer(): bool
    {
        return $this->role === 'buyer';
    }

    /**
     * Helper method: Check if user is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }
}
