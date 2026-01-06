<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Mengubah definisi kolom ENUM pada tabel reports
        // Agar mendukung: pending, process, done, rejected
        DB::statement("ALTER TABLE reports MODIFY COLUMN status ENUM('pending', 'process', 'done', 'rejected') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke definisi lama jika rollback (sesuaikan jika perlu)
        // DB::statement("ALTER TABLE reports MODIFY COLUMN status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
    }
};