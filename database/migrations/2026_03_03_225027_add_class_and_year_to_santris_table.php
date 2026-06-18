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
        if (Schema::hasColumn('santris', 'kamar')) {
            Schema::table('santris', function (Blueprint $table) {
                $table->dropColumn(['kamar', 'kelas']);
            });
        }
        
        Schema::table('santris', function (Blueprint $table) {
            if (!Schema::hasColumn('santris', 'school_class_id')) {
                $table->foreignId('school_class_id')->nullable()->constrained('school_classes')->onDelete('set null');
            }
            if (!Schema::hasColumn('santris', 'academic_year_id')) {
                $table->foreignId('academic_year_id')->nullable()->constrained('academic_years')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->string('kelas', 50)->nullable();
            $table->string('kamar', 50)->nullable();
            $table->dropForeign(['school_class_id']);
            $table->dropColumn('school_class_id');
            $table->dropForeign(['academic_year_id']);
            $table->dropColumn('academic_year_id');
        });
    }
};
