<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reports', function (Blueprint $table) {
            // 1. Tambahkan kolom user_id (Foreign Key)
            // 'after' digunakan agar kolom ini muncul setelah 'id' (agar rapi)
            // 'nullable' agar data lama (jika ada) tidak error karena kosong
            if (!Schema::hasColumn('reports', 'user_id')) {
                $table->foreignId('user_id')
                      ->after('id')
                      ->nullable()
                      ->constrained('users')
                      ->onDelete('cascade');
            }

            // 2. Tambahkan kolom status (Penting untuk Dashboard)
            if (!Schema::hasColumn('reports', 'status')) {
                $table->enum('status', ['pending', 'proses', 'selesai', 'ditolak'])
                      ->default('pending')
                      ->after('foto'); // Letakkan setelah kolom foto (atau kolom terakhir)
            }
        });
    }

    public function down()
    {
        Schema::table('reports', function (Blueprint $table) {
            // Hapus kolom jika kita melakukan rollback
            if (Schema::hasColumn('reports', 'user_id')) {
                $table->dropForeign(['user_id']); // Hapus relasi dulu
                $table->dropColumn('user_id');    // Baru hapus kolom
            }
            
            if (Schema::hasColumn('reports', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};