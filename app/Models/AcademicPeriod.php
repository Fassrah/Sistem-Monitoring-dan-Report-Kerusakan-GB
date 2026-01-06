<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicPeriod extends Model
{
    use HasFactory;

    // IZINKAN KOLOM INI DISIMPAN
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'is_active'
    ];
}
