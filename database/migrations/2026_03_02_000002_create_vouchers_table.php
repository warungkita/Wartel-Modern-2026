<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 10)->unique();
            $table->integer('total_duration_minutes'); // e.g. 15, 30, 60
            $table->integer('used_duration_seconds')->default(0);
            $table->enum('status', ['active', 'depleted', 'disabled'])->default('active');
            $table->integer('price')->default(0); // price in Rupiah
            $table->timestamps();

            $table->index('code');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
