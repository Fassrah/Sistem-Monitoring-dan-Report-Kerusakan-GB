<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Jalankan database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Pastikan Anda memiliki kolom 'usertype', 'is_approved' di tabel users
        // Keterangan:
        // is_komti = 0 (Admin bukan Komti)
        // is_approved = 1 (Admin otomatis disetujui)
        // usertype = 'admin' (Hak akses admin)
        
        User::create([
            'username' => 'A01SMART711',
            'name' => 'ADMIN 1',
            'email' => 'a01smart711@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('12341234'), // Password: 12341234
            'usertype' => 'admin',
            'is_approved' => true,
            'is_komti' => false,
            // Kolom lain (npm, ktm_picture) akan menggunakan nilai default
        ]);
    }
}