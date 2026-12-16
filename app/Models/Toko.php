<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Toko extends Model
{
    protected $fillable = [
        'nama_toko',
        'user_id',
        'lokasi',
        'alamat',
        'status_verifikasi',
        'latitude',
        'longitude',
        'map_active',
        'komunitas_id',
        'qris_image'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function komunitas()
    {
        return $this->belongsTo(Komunitas::class);
    }

    public function barangs()
    {
        return $this->hasMany(Barang::class);
    }
}
