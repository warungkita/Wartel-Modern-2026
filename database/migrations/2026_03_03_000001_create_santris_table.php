<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('kelas', 50)->nullable(); // class / grade
            $table->string('kamar', 50)->nullable(); // room
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('username');
        });

        // Add santri_id to call_sessions
        Schema::table('call_sessions', function (Blueprint $table) {
            $table->foreignId('santri_id')->nullable()->after('device_id')
                  ->constrained('santris')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('call_sessions', function (Blueprint $table) {
            $table->dropForeign(['santri_id']);
            $table->dropColumn('santri_id');
        });

        Schema::dropIfExists('santris');
    }
};
