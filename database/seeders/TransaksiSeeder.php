<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        Transaksi::create([
            'user_id' => 2,
            'barang_id' => 1,
            'jumlah' => 2,
            'total_harga' => 15000000,
            'status' => 'selesai'
        ]);
    }
}
