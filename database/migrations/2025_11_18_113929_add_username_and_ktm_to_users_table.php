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
        Schema::table('users', function (Blueprint $table) {
            // KITA HANYA MENAMBAHKAN USERNAME DI SINI
            // Karena ktm_picture sudah ditambahkan oleh migrasi sebelumnya
            
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->after('name')->nullable();
            }
            
            // HAPUS ATAU KOMENTARI BARIS INI:
            // $table->string('ktm_picture')->nullable()->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hanya drop username, biarkan ktm_picture (karena milik migrasi lain)
            $table->dropColumn(['username']);
        });
    }
};