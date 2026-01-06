<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('location'); // 'gb5' atau 'lab'
            $table->string('ruangan');
            $table->string('barang');     // Nama Barang
            $table->text('keterangan');
            $table->integer('jumlah');
            $table->string('foto')->nullable(); // Untuk Bukti
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};