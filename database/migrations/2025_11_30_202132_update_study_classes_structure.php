<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Cek apakah kolom lama 'academic_period_id' MASIH ADA?
        if (Schema::hasColumn('study_classes', 'academic_period_id')) {
            Schema::table('study_classes', function (Blueprint $table) {
                // Hapus Foreign Key dulu (Wajib)
                $table->dropForeign(['academic_period_id']);
                // Baru hapus kolomnya
                $table->dropColumn('academic_period_id');
            });
        }

        // 2. Cek apakah kolom baru 'semester_type' BELUM ADA?
        if (!Schema::hasColumn('study_classes', 'semester_type')) {
            Schema::table('study_classes', function (Blueprint $table) {
                $table->enum('semester_type', ['ganjil', 'genap'])->after('name');
            });
        }
    }

    public function down()
    {
        // Rollback logic
        if (Schema::hasColumn('study_classes', 'semester_type')) {
            Schema::table('study_classes', function (Blueprint $table) {
                $table->dropColumn('semester_type');
            });
        }

        if (!Schema::hasColumn('study_classes', 'academic_period_id')) {
            Schema::table('study_classes', function (Blueprint $table) {
                $table->foreignId('academic_period_id')->nullable()->constrained();
            });
        }
    }
};