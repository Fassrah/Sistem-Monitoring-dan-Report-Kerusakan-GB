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
        Schema::table('users', function (Blueprint $table) {
            // Kolom ini boleh kosong (nullable) karena Admin tidak punya kelas
            // Jika kelas dihapus, status mahasiswa jadi NULL (set null) agar user tidak ikut terhapus
            $table->foreignId('study_class_id')->nullable()->after('usertype')->constrained('study_classes')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['study_class_id']);
            $table->dropColumn('study_class_id');
        });
    }
};
