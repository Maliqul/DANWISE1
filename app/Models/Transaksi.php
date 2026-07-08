<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'user_id',
        'toko_id',
        'total_harga',
        'status',
        'bukti_pembayaran'
    ];

    // RELASI
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }

    public function details()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}
