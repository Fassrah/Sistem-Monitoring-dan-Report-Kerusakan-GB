<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',    // <--- BARU (Wajib ada)
        'location',
        'ruangan',
        'barang',
        'keterangan',
        'jumlah',
        'foto',
        'status',     // <--- BARU (Wajib ada untuk dashboard)
    ];

    // Tambahkan fungsi relasi ini agar Dashboard bisa memanggil nama user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}