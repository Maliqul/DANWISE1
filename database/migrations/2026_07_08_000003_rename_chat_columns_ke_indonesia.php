<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->renameColumn('sender_id', 'pengirim_id');
            $table->renameColumn('receiver_id', 'penerima_id');
            $table->renameColumn('message', 'pesan');
            $table->renameColumn('is_read', 'dibaca');
        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->renameColumn('pengirim_id', 'sender_id');
            $table->renameColumn('penerima_id', 'receiver_id');
            $table->renameColumn('pesan', 'message');
            $table->renameColumn('dibaca', 'is_read');
        });
    }
};
