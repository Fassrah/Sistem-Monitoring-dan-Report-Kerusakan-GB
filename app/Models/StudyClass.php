<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyClass extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'semester_type'];

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class);
    }

    // === BAGIAN PENTING YANG DITAMBAHKAN ===
    // Relasi untuk menghitung jumlah mahasiswa di kelas ini
    public function students()
    {
        // Relasi hasMany ke model User
        // Filter where('usertype', 'user') memastikan hanya menghitung mahasiswa, bukan admin
        return $this->hasMany(User::class, 'study_class_id')->where('usertype', 'user');
    }
    // =======================================

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}