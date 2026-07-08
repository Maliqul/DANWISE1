<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komunitas extends Model
{
    protected $fillable = [
        'nama_komunitas',
        'ketua',
        'deskripsi',
        'logo',
        'banner',
        'sk_organisasi'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function tokos()
    {
        return $this->hasMany(Toko::class);
    }
}
