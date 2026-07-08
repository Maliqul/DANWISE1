<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Komunitas;
use App\Models\Toko;
use Illuminate\Support\Facades\Hash;

class DanwiseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin Master
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@danwise.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'approved',
            'komunitas_id' => null,
        ]);

        // 2. Buat Entitas Komunitas
        $komunitas = Komunitas::create([
            'nama_komunitas' => 'Komunitas Teknik Informatika',
            'ketua' => 'Ahmad Rifqi',
            'deskripsi' => 'Komunitas resmi mahasiswa IT.',
            'alamat' => 'Kampus Pusat',
        ]);

        // 3. Buat Akun Pengelola Komunitas
        User::create([
            'name' => 'Pengurus Teknik Informatika',
            'email' => 'komunitas@danwise.com',
            'password' => Hash::make('password123'),
            'role' => 'komunitas',
            'status' => 'approved',
            'komunitas_id' => $komunitas->id,
        ]);

        // 4. Buat Seller Komunitas (Tergabung di komunitas IT)
        $sellerKomunitas = User::create([
            'name' => 'Seller IT',
            'email' => 'seller.komunitas@danwise.com',
            'password' => Hash::make('password123'),
            'role' => 'seller',
            'status' => 'approved',
            'komunitas_id' => $komunitas->id,
        ]);

        Toko::create([
            'user_id' => $sellerKomunitas->id,
            'nama_toko' => 'IT Merch & Store',
            'lokasi' => 'Gedung A, Lt 2',
        ]);

        // 5. Buat Seller Independent (Tanpa afiliasi komunitas)
        $sellerIndependent = User::create([
            'name' => 'Seller Umum',
            'email' => 'seller.independent@danwise.com',
            'password' => Hash::make('password123'),
            'role' => 'seller',
            'status' => 'approved',
            'komunitas_id' => null,
        ]);

        Toko::create([
            'user_id' => $sellerIndependent->id,
            'nama_toko' => 'Toko Serba Ada Independent',
            'lokasi' => 'Jalan Raya No. 12',
        ]);

        // 6. Buat Akun Buyer (Pembeli Mobile)
        User::create([
            'name' => 'Pembeli Mobile',
            'email' => 'buyer@danwise.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'status' => 'approved',
            'komunitas_id' => null,
        ]);
    }
}
