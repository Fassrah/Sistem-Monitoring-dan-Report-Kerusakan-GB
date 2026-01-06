<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',        // NPM
        'email',
        'password',
        'ktm_picture',
        'profile_photo_path',
        'is_approved',     // Masih kita simpan agar tidak error jika ada kode lama yang pakai ini
        'usertype',        // admin, user, komti
        'study_class_id',
        
        // --- TAMBAHAN BARU (FITUR TRANSISI SEMESTER) ---
        'status',             // enum: 'active', 'pending', 'rejected'
        'academic_period_id', // Untuk menandakan user ini valid di periode mana
        'krs_file',           // File bukti registrasi ulang semester baru
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --- RELATIONS ---

    public function studyClass()
    {
        return $this->belongsTo(StudyClass::class, 'study_class_id');
    }

    /**
     * Relasi ke Periode Akademik.
     * Menjelaskan di periode mana user ini terakhir kali melakukan update data.
     */
    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class, 'academic_period_id');
    }

    // --- HELPER FUNCTIONS ---

    /**
     * Cek apakah user aktif di periode tertentu.
     * Berguna untuk Middleware nanti.
     */
    public function isActiveInPeriod($activePeriodId)
    {
        // User dianggap aktif jika statusnya 'active' DAN ID periodenya cocok
        return $this->status === 'active' && $this->academic_period_id == $activePeriodId;
    }
}