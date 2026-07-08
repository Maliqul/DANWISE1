<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanLpj extends Model
{
    protected $table = 'laporan_lpj';

    protected $fillable = [
        'toko_id',
        'file_lpj',
        'bulan_tahun'
    ];

    protected $casts = [
        'bulan_tahun' => 'date'
    ];

    /**
     * Relasi ke Toko
     */
    public function toko()
    {
        return $this->belongsTo(Toko::class);
    }
}
