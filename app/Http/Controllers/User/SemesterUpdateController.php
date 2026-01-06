<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AcademicPeriod;
use App\Models\StudyClass;
use App\Models\User; // Pastikan ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SemesterUpdateController extends Controller
{
    /**
     * Tampilkan Form Update (Halaman yang dilihat user)
     */
    public function edit()
    {
        // Kita butuh daftar kelas untuk dropdown pilihan
        $classes = StudyClass::orderBy('name')->get();
        
        // Kita butuh info periode aktif (misal: "Ganjil 2025")
        $activePeriod = AcademicPeriod::where('is_active', true)->first();

        // Tampilkan file view (yang akan kita buat di Langkah 2)
        return view('user.semester-update', compact('classes', 'activePeriod'));
    }

    /**
     * Proses Simpan Data (Saat tombol Submit ditekan)
     */
    public function update(Request $request)
    {
        // 1. Validasi: Pastikan user memilih kelas dan upload file
        $request->validate([
            'study_class_id' => 'required|exists:study_classes,id',
            'krs_file'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ], [
            'krs_file.required' => 'Bukti KRS wajib diupload.',
        ]);

        $user = User::find(auth()->id()); // Ambil user yang login
        $activePeriod = AcademicPeriod::where('is_active', true)->firstOrFail();

        // 2. Upload File KRS Baru
        if ($request->hasFile('krs_file')) {
            // Hapus file lama biar server gak penuh
            if ($user->krs_file && Storage::disk('public')->exists($user->krs_file)) {
                Storage::disk('public')->delete($user->krs_file);
            }
            // Simpan yang baru
            $path = $request->file('krs_file')->store('krs-uploads', 'public');
            $user->krs_file = $path;
        }

        // 3. Update Data User di Database
        $user->study_class_id = $request->study_class_id; // Simpan kelas baru
        $user->academic_period_id = $activePeriod->id;    // Tandai sudah update di periode ini
        $user->status = 'pending';                        // Set jadi pending biar dicek admin
        $user->save();                                    // Simpan perubahan

        // 4. Selesai, lempar user ke halaman "Menunggu Verifikasi"
        return redirect()->route('user.pending')->with('success', 'Data semester berhasil diperbarui.');
    }
}