<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('reports', function (Blueprint $table) {
            // Kita tambahkan nullable() agar jika ada data laporan lama, tidak error.
            // Kita letakkan setelah kolom 'id' agar rapi (after('id'))
            $table->foreignId('user_id')
                  ->after('id')
                  ->nullable() // Penting: Boleh kosong dulu untuk data lama
                  ->constrained('users')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('reports', function (Blueprint $table) {
            // Hapus foreign key dulu, baru kolomnya (kebalikan dari up)
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};