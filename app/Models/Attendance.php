<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // --- PERBAIKAN: Hapus kolom lama dan tambahkan kolom baru yang benar ---
    protected $fillable = [
        'user_id',      // WAJIB ADA
        'schedule_id',  // WAJIB ADA
        'status',       // Hadir/Tidak Hadir/Reschedule
        'proof',        // Foto Bukti
        'notes',        // Catatan
        
        // Kolom opsional dari migrasi (jika digunakan):
        'actual_room_id',
        'actual_start_time',
    ];
    
    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    // Relasi ke Jadwal (Wajib untuk menampilkan Matkul dan Dosen)
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}