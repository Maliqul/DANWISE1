<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TokoSeeder::class,
            BarangSeeder::class,
            KomunitasSeeder::class,
            TransaksiSeeder::class,
        ]);
    }
}
