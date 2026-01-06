<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\AcademicPeriod;

class EnsureUserIsUpdated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // 1. BYPASS ADMIN
        // Admin bebas akses ke mana saja
        if ($user->usertype === 'admin') {
            return $next($request);
        }

        // 2. CEK PERIODE AKTIF SISTEM
        $activePeriod = AcademicPeriod::where('is_active', true)->first();

        // Jika Admin belum set periode aktif, anggap sistem normal (loloskan semua)
        if (!$activePeriod) {
            return $next($request);
        }

        // =========================================================
        // SKENARIO A: MAHASISWA BIASA (USER)
        // =========================================================
        // Mahasiswa biasa TIDAK PERLU upload KRS/Pilih Kelas.
        // Jika periode mereka usang, kita update otomatis (Silent Update).
        if ($user->usertype === 'user') {
            
            // Cek apakah user masih memegang ID periode lama
            if ($user->academic_period_id != $activePeriod->id) {
                // Update otomatis ke periode sekarang agar data rapi
                $user->academic_period_id = $activePeriod->id;
                // Jangan ubah status jadi pending, biarkan tetap active
                $user->save;
            }

            // Tapi tetap cek status akun (Barangkali baru daftar & belum diverifikasi admin)
            if ($user->status === 'pending') {
                return redirect()->route('user.pending');
            }
            if ($user->status === 'rejected') {
                return redirect()->route('user.rejected');
            }

            // Jika status active, silakan lewat
            return $next($request);
        }

        // =========================================================
        // SKENARIO B: KOMTI (KETUA KELAS)
        // =========================================================
        // Komti WAJIB validasi ulang setiap ganti semester
        if ($user->usertype === 'komti') {
            
            // 1. Cek Periode: Jika beda, tendang ke form update
            if ($user->academic_period_id != $activePeriod->id) {
                return redirect()->route('user.semester.edit')
                    ->with('warning', 'Periode akademik baru (' . $activePeriod->name . ') telah dimulai. Sebagai Komti, Anda wajib memperbarui data kelas dan KRS.');
            }

            // 2. Cek Status: Jika pending (habis update/daftar), tendang ke ruang tunggu
            if ($user->status === 'pending') {
                return redirect()->route('user.pending');
            }

            // 3. Cek Status: Jika ditolak
            if ($user->status === 'rejected') {
                return redirect()->route('user.rejected');
            }
        }

        return $next($request);
    }
}