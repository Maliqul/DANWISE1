<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        Barang::create([
            'nama_barang' => 'Laptop Asus',
            'harga' => 7500000,
            'toko_id' => 1
        ]);

        Barang::create([
            'nama_barang' => 'HP Samsung',
            'harga' => 3000000,
            'toko_id' => 1
        ]);
    }
}
