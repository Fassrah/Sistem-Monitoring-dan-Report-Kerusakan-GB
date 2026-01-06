<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\StudyClass;
use App\Models\AcademicPeriod;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman daftar
     */
    public function create(): View
    {
        // Ambil periode aktif untuk ditampilkan di form (Ganjil/Genap)
        $activePeriod = AcademicPeriod::where('is_active', true)->first();
        
        $semesterType = 'Ganjil';
        if ($activePeriod) {
            if (!empty($activePeriod->semester)) {
                $semesterType = $activePeriod->semester;
            } elseif (!empty($activePeriod->name)) {
                if (stripos($activePeriod->name, 'Genap') !== false) {
                    $semesterType = 'Genap';
                }
            }
        }

        return view('auth.register', compact('semesterType', 'activePeriod'));
    }

    /**
     * Memproses pendaftaran
     */
public function store(Request $request): RedirectResponse
    {
        // 1. Validasi Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'ktm_picture' => ['required', 'image', 'max:5120'],
            
            'is_komti' => ['nullable'], 
            'semester' => ['required_if:is_komti,1'], // Pastikan semester divalidasi
            'kelas' => ['required_if:is_komti,1'], 
            'krs_file' => ['required_if:is_komti,1', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        // 2. Upload File
        $ktmPicturePath = $request->file('ktm_picture')->store('ktm-pictures', 'public');
        
        $krsPath = null;
        if ($request->hasFile('krs_file')) {
            $krsPath = $request->file('krs_file')->store('krs-uploads', 'public');
        }

        // 3. LOGIKA UTAMA (Role & Kelas)
        $isKomti = $request->has('is_komti') && ($request->is_komti == '1' || $request->is_komti == 'on');
        $usertype = $isKomti ? 'komti' : 'user';
        
        // --- PERBAIKAN PENCARIAN KELAS DI SINI ---
        $studyClassId = null;
        if ($isKomti && $request->kelas && $request->semester) {
            
            // Kita cari kelas yang namanya mengandung Semester DAN Kelas.
            // Contoh Input: Semester "6", Kelas "B"
            // Target pencarian: "TI-6B" (Asumsi format di database Anda adalah TI-XB)
            
            // Opsi 1: Cari Spesifik (TI-6B)
            $targetName = "TI-" . $request->semester . $request->kelas;
            $classModel = StudyClass::where('name', 'LIKE', '%' . $targetName . '%')->first();

            // Opsi 2 (Cadangan): Jika format TI-6B tidak ketemu, cari yang mengandung angka 6 DAN huruf B
            if (!$classModel) {
                $classModel = StudyClass::where('name', 'LIKE', '%' . $request->semester . '%') // Ada angka '6'
                                        ->where('name', 'LIKE', '%' . $request->kelas . '%')    // Ada huruf 'B'
                                        ->first();
            }
            
            if ($classModel) {
                $studyClassId = $classModel->id;
            }
        }
        // ------------------------------------------

        // 4. Simpan User
        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'ktm_picture' => $ktmPicturePath,
            'usertype' => $usertype,
            'is_komti' => $isKomti,
            'study_class_id' => $studyClassId, // ID hasil pencarian yang benar
            'academic_period_id' => AcademicPeriod::where('is_active', true)->value('id'),
            'krs_file' => $krsPath,
            'status' => 'pending',
            'is_approved' => false,
        ]);

        event(new Registered($user));

        if ($user->status == 'pending') {
            return redirect()->route('user.pending');
        }

        return redirect()->route('homepage');
    }
}