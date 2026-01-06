<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
// use App\Http\Requests\Auth\LoginRequest; // Dihapus karena Anda tidak menggunakannya
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException; // Tambahkan ini untuk melempar error validasi
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. VALIDASI INPUT
        $credentials = $request->validate([
            'username' => ['required', 'string'], 
            'password' => ['required', 'string'],
        ]);

        // 2. PROSES LOGIN (Cek Username & Password)
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            // Jika password salah
            throw ValidationException::withMessages([
                'username' => 'NPM atau password yang Anda masukkan salah.',
            ]);
        }

        // =================================================================
        // 3. PENGECEKAN STATUS APPROVAL (LOGIKA TAMBAHAN)
        // =================================================================
        // Saat ini user sudah berhasil login secara kredensial.
        // Kita cek apakah akunnya sudah disetujui admin (is_approved == 1).
        
        if (Auth::user()->is_approved == 0) {
            // Jika belum disetujui (is_approved = 0):
            
            // a. Logout paksa pengguna tersebut
            Auth::guard('web')->logout();

            // b. Bersihkan sesi agar aman
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // c. Lempar error kembali ke halaman login
            throw ValidationException::withMessages([
                'username' => 'Akun Anda belum diverifikasi oleh Admin. Silakan tunggu persetujuan.',
            ]);
        }

                // 4. REGENERATE SESSION
        $request->session()->regenerate();

        // ============================================================
        // PERBAIKAN: CEK TIPE USER UNTUK REDIRECT YANG BENAR
        // ============================================================

        if (Auth::user()->usertype === 'admin') {
            // Jika Admin, arahkan ke Dashboard Admin
            return redirect()->route('admin.home');
        }

        // Jika User Biasa, arahkan ke Dashboard User
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}