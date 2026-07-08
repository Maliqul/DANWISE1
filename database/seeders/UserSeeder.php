<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'approved',
        ]);

        // Buyer dengan status approved (untuk testing)
        User::create([
            'name' => 'Buyer Test',
            'email' => 'buyer77@mail.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'approved',
        ]);

        // Buyer dengan status pending (untuk testing approval)
        User::create([
            'name' => 'Buyer Pending',
            'email' => 'buyer.pending@mail.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'pending',
        ]);

        // KODINGAN INI UNTUK SEEDER USER DENGAN ROLE KOMUNITAS
        User::create([
            'name' => 'Community Officer',
            'email' => 'komunitas@mail.com',
            'password' => Hash::make('password'),
            'role' => 'komunitas',
            'status' => 'approved',
            'komunitas_id' => 1, // Terkait dengan Komunitas Programmer
        ]);
    }
}
