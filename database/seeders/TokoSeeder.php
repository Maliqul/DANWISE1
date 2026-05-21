<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Toko;

class TokoSeeder extends Seeder
{
    public function run(): void
    {
        Toko::create([
            'nama_toko' => 'Toko Jaya',
            'user_id' => 1, // ADMIN
            'alamat' => 'Makassar',
            'status_verifikasi' => true
        ]);

        Toko::create([
            'nama_toko' => 'Toko Makmur',
            'user_id' => 2, // USER
            'alamat' => 'Jayapura',
            'status_verifikasi' => false
        ]);
    }
}
