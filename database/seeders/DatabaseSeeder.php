<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Memanggil seeder tunggal yang sudah terintegrasi
        $this->call([
            DanwiseSeeder::class,
        ]);
    }
}
