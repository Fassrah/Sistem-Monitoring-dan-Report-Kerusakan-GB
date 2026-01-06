<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\AcademicPeriod;
use App\Models\StudyClass;
use App\Models\Course;
use App\Models\Lecturer;
use App\Models\Room;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Semua Periode (Untuk Dropdown Filter)
        // Urutkan Z-A (Terbaru di atas)
        $periods = AcademicPeriod::orderBy('name', 'desc')->get();

        // 2. Tentukan Periode yang Sedang Dipilih
        // Jika user tidak memilih via dropdown, gunakan periode yang sedang aktif (is_active = 1)
        $activePeriod = $periods->where('is_active', true)->first();
        $selectedPeriodId = $request->input('period_id', $activePeriod ? $activePeriod->id : null);
        
        // Ambil objek periode terpilih untuk dicek namanya (Ganjil/Genap)
        $selectedPeriod = $periods->where('id', $selectedPeriodId)->first();

        // 3. LOGIKA BARU: Filter Kelas Berdasarkan Ganjil/Genap
        $classes = collect(); // Default kosong jika belum ada periode dipilih

        if ($selectedPeriod) {
            // Deteksi Ganjil/Genap dari Nama Periode
            // Default ke 'ganjil' jika tidak ada kata 'Genap'
            $type = 'ganjil'; 
            if (stripos($selectedPeriod->name, 'Genap') !== false) {
                $type = 'genap';
            }

            // Ambil kelas yang semester_type-nya sesuai
            $classes = StudyClass::where('semester_type', $type)
                                 ->orderBy('name', 'asc')
                                 ->get();
        }

        // 4. Ambil Jadwal (Schedules)
        // Jadwal ditampilkan jika user sudah memilih Kelas
        $selectedClassId = $request->class_id;
        $schedules = [];

        if ($selectedClassId) {
            // Kita perlu memfilter jadwal berdasarkan Academic Period ID yang tersimpan di tabel schedules
            // (Asumsi: tabel schedules masih punya academic_period_id untuk membedakan tahun)
            $schedules = Schedule::with(['course', 'lecturer', 'room'])
                ->where('academic_period_id', $selectedPeriodId) 
                ->where('study_class_id', $selectedClassId)
                // Urutkan hari Senin s/d Sabtu (MySQL Specific)
                ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
                ->orderBy('start_time', 'asc')
                ->get()
                ->groupBy('day'); // Kelompokkan agar mudah ditampilkan di view
        }

        // 5. Data Pendukung untuk Modal Tambah Jadwal
        $lecturers = Lecturer::orderBy('name')->get();
        $rooms = Room::orderBy('name')->get();
        
        // Opsional: Filter Mata Kuliah juga berdasarkan semester Ganjil/Genap
        $coursesQuery = Course::orderBy('name');
        if (isset($type)) {
            $allowedSemesters = ($type == 'ganjil') ? [1, 3, 5, 7] : [2, 4, 6, 8];
            $coursesQuery->whereIn('semester', $allowedSemesters);
        }
        $courses = $coursesQuery->get();

        return view('admin.schedules.index', compact(
            'periods', 
            'selectedPeriodId', 
            'classes', 
            'selectedClassId',
            'schedules', 
            'lecturers', 
            'courses', 
            'rooms'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'academic_period_id' => 'required|exists:academic_periods,id', // Pastikan dikirim dari form (hidden input)
            'study_class_id' => 'required|exists:study_classes,id',
            'course_id' => 'required|exists:courses,id',
            'lecturer_id' => 'required|exists:lecturers,id',
            'room_id' => 'required|exists:rooms,id',
            'day' => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        // --- VALIDASI BENTROK (CONFLICT DETECTION) ---
        // Cek hanya pada periode yang sama
        
        // 1. Cek Ruangan
        $roomConflict = Schedule::where('academic_period_id', $request->academic_period_id)
            ->where('room_id', $request->room_id)
            ->where('day', $request->day)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })->first();

        if ($roomConflict) {
            return back()->with('error', "Gagal! Ruangan {$roomConflict->room->name} sudah dipakai kelas {$roomConflict->studyClass->name} pada jam tersebut.");
        }

        // 2. Cek Dosen
        $lecturerConflict = Schedule::where('academic_period_id', $request->academic_period_id)
            ->where('lecturer_id', $request->lecturer_id)
            ->where('day', $request->day)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                    ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                    });
            })->first();

        if ($lecturerConflict) {
            return back()->with('error', "Gagal! Dosen {$lecturerConflict->lecturer->name} sedang mengajar di kelas {$lecturerConflict->studyClass->name} pada jam tersebut.");
        }

        // Simpan
        Schedule::create($request->all());

        return back()->with('success', 'Jadwal berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $validated = $request->validate([
            'course_id' => 'required',
            'lecturer_id' => 'required',
            'room_id' => 'required',
            'day' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);
        
        $schedule->update($validated);

        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $schedule->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}