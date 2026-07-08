<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Added for system balance payouts, refunds, and admin fees (From Mobile)
        Schema::create('system_transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['payment_in', 'payout_to_seller', 'refund', 'admin_fee']);
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->bigInteger('amount');
            $table->string('reference_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_transactions');
    }
};
