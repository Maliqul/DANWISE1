<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambah dukungan lampiran (gambar/file) pada chat.
     * - lampiran        : path file yang disimpan di storage/app/public
     * - tipe_lampiran   : 'image' atau 'file' untuk menentukan cara menampilkan
     * - pesan dibuat nullable agar user bisa mengirim lampiran tanpa teks
     */
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->string('lampiran')->nullable()->after('pesan');
            $table->string('tipe_lampiran')->nullable()->after('lampiran');
            $table->text('pesan')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropColumn(['lampiran', 'tipe_lampiran']);
            $table->text('pesan')->nullable(false)->change();
        });
    }
};
