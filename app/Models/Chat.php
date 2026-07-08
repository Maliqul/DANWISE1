<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = [
        'pengirim_id',
        'penerima_id',
        'pesan'
    ];

    /**
     * Relasi ke pengirim
     * KODINGAN INI UNTUK MENUNJUKKAN PENGIRIM PESAN CHAT
     */
    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    /**
     * Relasi ke penerima
     * KODINGAN INI UNTUK MENUNJUKKAN PENERIMA PESAN CHAT
     */
    public function penerima()
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }
}
