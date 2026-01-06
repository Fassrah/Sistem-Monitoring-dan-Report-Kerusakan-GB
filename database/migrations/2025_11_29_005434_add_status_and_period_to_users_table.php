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
        // Default pending agar user baru harus diverifikasi admin dulu
        $table->enum('status', ['active', 'pending', 'rejected'])->default('pending')->after('email');
        
        // Relasi ke periode akademik. Nullable karena Admin tidak butuh ini.
        $table->foreignId('academic_period_id')->nullable()->constrained('academic_periods')->onDelete('set null')->after('status');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['academic_period_id']);
        $table->dropColumn(['status', 'academic_period_id']);
    });
}
};
