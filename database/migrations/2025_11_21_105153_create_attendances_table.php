<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            
            // RELASI WAJIB
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Komti
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade'); // Jadwal
            
            // DATA REALISASI
            $table->string('status'); // Hadir / Tidak Hadir / Reschedule
            $table->string('proof')->nullable(); // Foto bukti
            $table->text('notes')->nullable(); // Catatan
            
            // Kolom untuk perubahan jadwal insidental (opsional, tapi baik untuk ada)
            $table->foreignId('actual_room_id')->nullable()->constrained('rooms')->onDelete('set null'); 
            $table->time('actual_start_time')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};