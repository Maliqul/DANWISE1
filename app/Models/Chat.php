<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Chat extends Model
{
    /**
     * Gabungan kolom dari kedua versi:
     * - Versi lokal (web seller & Help Center komunitas->admin):
     *   pengirim_id, penerima_id, pesan, lampiran, tipe_lampiran, dibaca
     * - Versi remote (aplikasi Flutter pembeli):
     *   sender_id, receiver_id, message, image, is_read
     *
     * Catatan: pada database LOKAL kolom yang benar-benar ada adalah versi
     * Indonesia (sender_id/receiver_id/message/is_read sudah di-rename). Kolom
     * Inggris tetap dicantumkan di $fillable agar kode remote yang memakainya
     * tidak kena MassAssignmentException, tapi penulisan ke kolom tsb hanya
     * berhasil bila kolomnya memang ada di DB.
     */
    protected $fillable = [
        // Versi lokal (Indonesia)
        'pengirim_id',
        'penerima_id',
        'pesan',
        'lampiran',
        'tipe_lampiran',
        'dibaca',
        // Versi remote (Inggris)
        'sender_id',
        'receiver_id',
        'message',
        'image',
        'is_read',
    ];

    /**
     * Field tambahan yang disertakan saat di-serialize ke JSON (API app seller).
     */
    protected $appends = ['lampiran_url'];

    /**
     * Relasi ke pengirim (sender).
     * KODINGAN INI UNTUK MENUNJUKKAN PENGIRIM PESAN CHAT
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Relasi ke penerima (receiver).
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Relasi ke pengirim (versi kolom Indonesia).
     */
    public function pengirim()
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }

    /**
     * Relasi ke penerima (versi kolom Indonesia).
     */
    public function penerima()
    {
        return $this->belongsTo(User::class, 'penerima_id');
    }

    /**
     * Scope pesan yang belum dibaca oleh penerima tertentu.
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
