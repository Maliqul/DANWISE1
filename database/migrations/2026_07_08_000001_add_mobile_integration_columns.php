<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('password');
            $table->string('profile_picture')->nullable()->after('phone');
        });

        Schema::table('tokos', function (Blueprint $table) {
            $table->string('alamat')->nullable()->after('lokasi');
            $table->decimal('latitude', 10, 7)->nullable()->after('alamat');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->boolean('status_verifikasi')->default(false)->after('longitude');
            $table->foreignId('komunitas_id')->nullable()->after('status_verifikasi')
                ->constrained('komunitas')->nullOnDelete();
            $table->string('qris_image')->nullable()->after('komunitas_id');
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->boolean('is_published')->default(true)->after('gambar');
        });

        // Perluas enum status transaksi: tambah 'menunggu_verifikasi' untuk alur
        // upload bukti pembayaran manual (BuyerTransactionController::uploadBuktiPembayaran).
        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status
            ENUM('pending','menunggu_verifikasi','paid','proses','selesai','cancelled')
            NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'profile_picture']);
        });

        Schema::table('tokos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('komunitas_id');
            $table->dropColumn(['alamat', 'latitude', 'longitude', 'status_verifikasi', 'qris_image']);
        });

        Schema::table('barangs', function (Blueprint $table) {
            $table->dropColumn('is_published');
        });

        DB::statement("ALTER TABLE transaksis MODIFY COLUMN status
            ENUM('pending','paid','proses','selesai','cancelled')
            NOT NULL DEFAULT 'pending'");
    }
};
