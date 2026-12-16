<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Chat extends Model
{
    protected $fillable = [
        'pengirim_id',
        'penerima_id',
        'pesan',
        'lampiran',
        'tipe_lampiran',
        'dibaca'
    ];

    /**
     * Field tambahan yang disertakan saat di-serialize ke JSON (API app seller).
     */
    protected $appends = ['lampiran_url'];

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

    /**
     * Scope pesan yang belum dibaca oleh penerima tertentu
     */
    public function scopeBelumDibaca($query, $penerimaId)
    {
        return $query->where('penerima_id', $penerimaId)->where('dibaca', false);
    }

    /**
     * Scope percakapan antara dua user (dua arah).
     */
    public function scopeAntara($query, $userA, $userB)
    {
        return $query->where(function ($q) use ($userA, $userB) {
            $q->where('pengirim_id', $userA)->where('penerima_id', $userB);
        })->orWhere(function ($q) use ($userA, $userB) {
            $q->where('pengirim_id', $userB)->where('penerima_id', $userA);
        });
    }

    /**
     * URL publik lampiran (null jika tidak ada lampiran).
     */
    public function getLampiranUrlAttribute(): ?string
    {
        return $this->lampiran ? Storage::disk('public')->url($this->lampiran) : null;
    }

    /**
     * Apakah lampiran berupa gambar.
     */
    public function isGambar(): bool
    {
        return $this->tipe_lampiran === 'image';
    }
}
