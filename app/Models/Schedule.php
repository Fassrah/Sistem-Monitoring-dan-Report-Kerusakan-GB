<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_period_id',
        'study_class_id', 
        'course_id', 
        'lecturer_id', 
        'room_id', 
        'day', 
        'start_time', 
        'end_time'
    ];

    // PERBAIKAN: Ganti 'class' menjadi 'studyClass' (Kata kunci PHP)
    public function studyClass() { 
        return $this->belongsTo(StudyClass::class, 'study_class_id'); 
    }
    
    public function course() { 
        return $this->belongsTo(Course::class); 
    }
    
    public function lecturer() { 
        return $this->belongsTo(Lecturer::class); 
    }
    
    public function room() { 
        return $this->belongsTo(Room::class); 
    }

    public function academicPeriod()
    {
        return $this->belongsTo(AcademicPeriod::class);
    }
}