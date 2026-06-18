<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // Kasir yang menjual
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete(); // Santri pembeli
            $table->foreignId('voucher_id')->constrained('vouchers')->cascadeOnDelete(); // Voucher yang dibeli
            $table->decimal('amount', 10, 2); // Harga voucher saat dibeli
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
