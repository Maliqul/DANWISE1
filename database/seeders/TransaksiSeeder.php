<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        // KODINGAN INI UNTUK SEEDER TRANSAKSI UTAMA (MASTER INVOICE)
        $transaksi = Transaksi::create([
            'user_id' => 2, // Buyer Test
            'toko_id' => 1, // Toko Jaya
            'total_harga' => 15000000,
            'status' => 'selesai',
            'bukti_pembayaran' => null
        ]);

        // KODINGAN INI UNTUK SEEDER DETAIL TRANSAKSI
        TransaksiDetail::create([
            'transaksi_id' => $transaksi->id,
            'barang_id' => 1, // Laptop Asus
            'jumlah' => 2,
            'harga_satuan' => 7500000
        ]);
    }
}
