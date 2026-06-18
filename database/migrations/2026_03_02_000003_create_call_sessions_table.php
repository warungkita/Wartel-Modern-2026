<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('call_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained('vouchers')->onDelete('cascade');
            $table->foreignId('device_id')->constrained('devices')->onDelete('cascade');
            $table->timestamp('started_at');
            $table->timestamp('ended_at')->nullable();
            $table->integer('duration_seconds')->default(0); // actual call duration
            $table->enum('end_reason', ['time_up', 'user_stop', 'admin_stop', 'error'])->nullable();
            $table->timestamps();

            $table->index('voucher_id');
            $table->index('device_id');
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('call_sessions');
    }
};
