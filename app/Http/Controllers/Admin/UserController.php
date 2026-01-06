<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage; // Pastikan ini di-import
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\StudyClass;

class UserController extends Controller
{
    public function pending()
    {
        // HANYA filter berdasarkan status 'pending'.
        // JANGAN filter berdasarkan usertype, is_approved, dll.
        
        $users = User::where('status', 'pending')
                    ->with(['studyClass', 'academicPeriod']) 
                    ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
                    ->get();

        return view('admin.users.pending', compact('users'));
    }
    public function approve(Request $request, User $user)
    {
        // 1. UPDATE STATUS UTAMA
        $user->status = 'active';
        $user->is_approved = true;
        $user->email_verified_at = now();

        // 2. SINKRONISASI ROLE (PERBAIKAN UTAMA DISINI)
        // Jika di database tertulis 'komti', pastikan is_komti jadi 1
        if ($user->usertype === 'komti') {
            $user->is_komti = true; // Force set ke 1
        } 
        // Jaga-jaga: Jika user biasa, pastikan 0
        else {
            $user->is_komti = false;
        }

        // 3. SIMPAN
        $user->save();

        return redirect()->back()->with('success', "User {$user->name} berhasil diverifikasi dan diaktifkan.");
    }

    /**
     * Menolak dan menghapus user dari database (Tolak).
     */
    public function reject(User $user): RedirectResponse
    {
        // PERBAIKAN UTAMA DI SINI
        if ($user->ktm_picture) {
            // Karena kita menyimpan dengan path 'public/ktm-pictures/...' 
            // Kita harus menghapusnya juga dari sana.
            
            // Jika path di database sudah mengandung 'public/', 
            // kita bisa langsung menghapusnya.
            if (Storage::exists($user->ktm_picture)) {
                Storage::delete($user->ktm_picture);
            } 
            // Jika path di database tersimpan tanpa 'public/' tapi di disk public
            // gunakan Storage::disk('public')->delete(...)
        }

        $name = $user->name;

        // Hapus user permanen
        $user->delete();

        return redirect()->route('admin.users.pending')
            ->with('success', "Pendaftaran atas nama {$name} telah ditolak dan data dihapus.");
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'usertype' => ['required', 'in:user,admin'], 
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'usertype' => $request->usertype,
            
            'is_approved' => true, 
            'email_verified_at' => now(),
            
            'ktm_picture' => null, 
        ]);

        return redirect()->route('admin.users.create')
            ->with('success', 'User baru berhasil ditambahkan dan diverifikasi!');
    }
}