<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Komunitas;

class KomunitasSeeder extends Seeder
{
    public function run(): void
    {
        Komunitas::create([
            'nama_komunitas' => 'Komunitas Programmer',
            'deskripsi' => 'Belajar Laravel & API'
        ]);

        Komunitas::create([
            'nama_komunitas' => 'Komunitas UMKM',
            'deskripsi' => 'Diskusi bisnis dan jual beli'
        ]);
    }
}
