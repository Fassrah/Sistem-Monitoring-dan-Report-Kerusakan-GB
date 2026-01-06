<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {
            // Tambahkan kolom academic_period_id setelah kolom id
            // Default null dulu biar tidak error saat migrasi data lama
            $table->foreignId('academic_period_id')
                ->nullable()
                ->after('id')
                ->constrained('academic_periods')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign(['academic_period_id']);
            $table->dropColumn('academic_period_id');
        });
    }
};
