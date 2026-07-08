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
            'ketua' => 'Andi Wijaya',
            'deskripsi' => 'Belajar Laravel & API',
            'sk_organisasi' => 'sk_organisasi/seeder_placeholder.pdf'
        ]);

        Komunitas::create([
            'nama_komunitas' => 'Komunitas UMKM',
            'ketua' => 'Siti Aminah',
            'deskripsi' => 'Diskusi bisnis dan jual beli',
            'sk_organisasi' => 'sk_organisasi/seeder_placeholder.pdf'
        ]);
    }
}
