<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $fillable = [
        'nama_barang',
        'harga',
        'toko_id',
        'deskripsi',
        'stok',
        'kategori',
        'gambar',
        'is_published'
    ];

    // RELASI
    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }
}
