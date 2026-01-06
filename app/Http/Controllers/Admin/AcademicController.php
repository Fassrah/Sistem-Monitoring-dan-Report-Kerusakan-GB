<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AcademicPeriod;
use App\Models\Lecturer;
use App\Models\Course;
use App\Models\Room;
use App\Models\StudyClass;

class AcademicController extends Controller
{
    public function index(Request $request) // UPDATE 1: Tambahkan Request $request
    {
        // --- 1. LOGIKA OTOMATIS: NONAKTIFKAN PERIODE KADALUARSA ---
        $expiredPeriods = AcademicPeriod::where('is_active', true)
                                        ->where('end_date', '<', now()->toDateString()) 
                                        ->get();

        if ($expiredPeriods->count() > 0) {
            foreach ($expiredPeriods as $period) {
                $period->update(['is_active' => false]);
            }
            session()->flash('warning', $expiredPeriods->count() . ' periode akademik telah otomatis dinonaktifkan karena berakhir.');
        }

        // --- 2. AMBIL DATA MASTER UMUM ---
        $periods = AcademicPeriod::orderBy('name', 'desc')->get();
        $lecturers = Lecturer::orderBy('name', 'asc')->get();
        $rooms = Room::orderBy('name', 'asc')->get();
        
        // Mata Kuliah
        $courses = Course::orderBy('semester', 'asc')
                         ->orderBy('name', 'asc')
                         ->get();

        // --- 3. LOGIKA FILTER KELAS (GANJIL/GENAP) ---
        
        $activePeriod = $periods->where('is_active', true)->first();
        
        // A. Tentukan Default View (Berdasarkan Periode Aktif)
        $defaultType = 'ganjil'; // Default jika tidak ada periode aktif
        $allowedSemesters = [1, 2, 3, 4, 5, 6, 7, 8]; // Default muncul semua semester di dropdown

        if ($activePeriod) {
            if (stripos($activePeriod->name, 'Genap') !== false) {
                $defaultType = 'genap';
                $allowedSemesters = [2, 4, 6, 8];
            } else {
                // Asumsi Ganjil
                $allowedSemesters = [1, 3, 5, 7];
            }
        }

        // B. TANGKAP INPUTAN TOMBOL (?view_type=genap)
        // Ini kuncinya: Jika user klik tombol filter, gunakan nilainya. Jika tidak, gunakan default.
        $currentType = $request->query('view_type', $defaultType);

        // C. Ambil Data Kelas Sesuai Filter (Ganjil/Genap)
        $classes = StudyClass::where('semester_type', $currentType)
                             ->withCount('students') 
                             ->orderBy('name', 'asc') 
                             ->get();
        
        return view('admin.academic.index', compact(
            'periods', 'classes', 'lecturers', 'courses', 'rooms', 
            'activePeriod', 'allowedSemesters', 'currentType'
        ));
    }

    // --- LOGIKA PERIODE ---
    public function storePeriod(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        AcademicPeriod::create($validated);
        
        return redirect()->route('admin.academic.index', ['tab' => 'periode'])
            ->with('success', 'Periode akademik baru berhasil ditambahkan.');
    }

    public function togglePeriod($id)
    {
        AcademicPeriod::query()->update(['is_active' => false]);
        $period = AcademicPeriod::find($id);
        $period->is_active = true;
        $period->save();
        return back()->with('success', "Periode {$period->name} sekarang AKTIF.");
    }

    public function deactivatePeriod($id)
    {
        $period = AcademicPeriod::find($id);
        $period->is_active = false;
        $period->save();
        return back()->with('success', "Periode {$period->name} berhasil dinonaktifkan.");
    }

    // --- LOGIKA KELAS ---
    public function storeClass(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'semester_type' => 'required|in:ganjil,genap',
        ]);

        StudyClass::create([
            'name' => $request->name,
            'semester_type' => $request->semester_type,
        ]);

        // UPDATE 2: Redirect pintar
        // Setelah simpan, arahkan ke view_type yang sesuai agar data langsung terlihat
        return redirect()->route('admin.academic.index', ['view_type' => $request->semester_type])
            ->with('success', 'Master Data Kelas berhasil ditambahkan.');
    }

    public function destroyClass($id)
    {
        $class = StudyClass::findOrFail($id);
        $type = $class->semester_type; // Simpan tipe sebelum dihapus
        $class->delete();

        // UPDATE 3: Redirect pintar setelah hapus
        return redirect()->route('admin.academic.index', ['view_type' => $type])
            ->with('success', 'Data kelas berhasil dihapus.');
    }
    
    // --- LOGIKA DOSEN ---
    public function storeLecturer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nip' => 'nullable|string|max:50|unique:lecturers,nip', 
        ], [
            'nip.unique' => 'NIP ini sudah terdaftar atas nama dosen lain.',
            'name.required' => 'Nama Dosen wajib diisi.'
        ]);

        if ($validated['nip'] === '-') {
            $validated['nip'] = null;
        }

        Lecturer::create($validated);

        return redirect()->route('admin.academic.index', ['tab' => 'dosen'])
            ->with('success', 'Dosen berhasil ditambahkan');
    }
    
    // --- LOGIKA MATKUL ---
    public function storeCourse(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required', 
            'code' => 'required|unique:courses', 
            'sks' => 'required|numeric',
            'semester' => 'required|integer'
        ]);
        
        Course::create($validated);

        return redirect()->route('admin.academic.index', ['tab' => 'matkul'])
            ->with('success', 'Matkul berhasil ditambahkan');
    }

    // --- LOGIKA RUANGAN ---
    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'location' => 'nullable',
            'capacity' => 'nullable|numeric' 
        ]);
        
        Room::create($validated);

        return redirect()->route('admin.academic.index', ['tab' => 'ruangan'])
            ->with('success', 'Ruangan berhasil ditambahkan');
    }
}