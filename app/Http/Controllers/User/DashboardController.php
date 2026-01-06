<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Models\Report;
use App\Models\AcademicPeriod;
use App\Models\Attendance;

class DashboardController extends Controller
{
    // 1. HALAMAN HOME (HOME)
    public function index()
    {
        $user = Auth::user();
        
        if ($user->usertype === 'admin') {
            return redirect()->route('admin.home');
        }
        return view('user.home', compact('user'));
    }

    // 2. HALAMAN REPORT (LAPORAN KERUSAKAN & RIWAYAT)
    public function reportIndex() // Ganti dari report()
    {
        $user = Auth::user();
        $myReports = Report::where('user_id', $user->id)
            ->latest()
            ->get();
        return view('user.reports.index', compact('user'));
    }

        public function reportShow(Request $request, $location)
    {
        $user = Auth::user();

        // Judul untuk header
        $title = ($location == 'gb5') ? 'Gedung Bersama 5' : 'Laboratorium Informatika';

        // Filter riwayat laporan user berdasarkan lokasi
        $myReports = Report::where('user_id', $user->id)
                           ->where('location', $location) // Filter berdasarkan lokasi yang dipilih
                           ->latest()
                           ->get();
        
        // Mengarahkan ke view detail/show report
        return view('user.reports.show', compact('user', 'myReports', 'location', 'title'));
    }

    // 3. HALAMAN MONITORING (JADWAL HARI INI & ABSENSI KHUSUS KOMTI)
    public function monitoring()
    {
        $user = Auth::user();

        if (!$user->is_komti) {
            return redirect()->route('dashboard')->with('error', 'Akses ditolak. Anda bukan Ketua Kelas (Komti).');
        }

        $daysMap = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
        ];
        $todayName = $daysMap[Carbon::now()->format('l')];

        $activePeriod = AcademicPeriod::where('is_active', true)->first();
        $todaysSchedules = collect();
        $now = Carbon::now(); 

        if ($activePeriod && $user->study_class_id) {
            $allSchedules = Schedule::with(['course', 'lecturer', 'room'])
                ->where('study_class_id', $user->study_class_id)
                ->where('day', $todayName)
                ->orderBy('start_time', 'asc')
                ->get();

            $filteredSchedules = collect();

            foreach ($allSchedules as $schedule) {
                // 1. Cek Status Pengisian
                $alreadyFilled = Attendance::where('schedule_id', $schedule->id)
                    ->whereDate('created_at', Carbon::today())
                    ->exists();
                $schedule->is_filled = $alreadyFilled;

                // 2. Cek Batas Waktu (Logika Final & Lengkap)
                try {
                    $endTimeString = $schedule->end_time;
                    $startTimeString = $schedule->start_time;
                    
                    // --- A. WAKTU MULAI (Start Time Check) ---
                    // Buat objek waktu mulai
                    $startTimeBase = Carbon::create(
                        $now->year, $now->month, $now->day, 
                        (int) substr($startTimeString, 0, 2),
                        (int) substr($startTimeString, 3, 2),
                        (int) substr($startTimeString, 6, 2),
                        $now->timezone
                    );
                    
                    // Toleransi 5 menit SEBELUM jam mulai
                    $startTimeWithTolerance = $startTimeBase->copy()->subMinutes(5);
                    
                    // Tentukan apakah jadwal sudah aktif untuk dilaporkan
                    $isReadyToReport = $now->timestamp >= $startTimeWithTolerance->timestamp;


                    // --- B. WAKTU SELESAI (End Time Check) ---
                    $finishTimeBase = Carbon::create(
                        $now->year, $now->month, $now->day, 
                        (int) substr($endTimeString, 0, 2),
                        (int) substr($endTimeString, 3, 2),
                        (int) substr($endTimeString, 6, 2),
                        $now->timezone
                    );

                    // Toleransi 30 menit SETELAH jam selesai
                    $finishTimeWithTolerance = $finishTimeBase->copy()->addMinutes(30);

                    // KOREKSI LONCAT TANGGAL (Fix Dini Hari)
                    if ($finishTimeWithTolerance->isFuture() && 
                        $finishTimeWithTolerance->diffInHours($now) > 12 && 
                        (int) substr($endTimeString, 0, 2) < 6
                    ) {
                        $finishTimeWithTolerance->subDay();
                    }

                    $isExpired = $now->timestamp > $finishTimeWithTolerance->timestamp;
                    
                    $schedule->is_expired = $isExpired && !$alreadyFilled;
                    
                } catch (\Exception $e) {
                    $schedule->is_expired = true; 
                    $isReadyToReport = false;
                }
                
                // --- KUNCI FILTER: HANYA MASUKKAN JIKA TIDAK EXPIRED, TIDAK FILLED, DAN SUDAH WAKTUNYA ---
                if (!$schedule->is_expired && !$schedule->is_filled && $isReadyToReport) {
                    $filteredSchedules->push($schedule);
                }
            }
            $todaysSchedules = $filteredSchedules;
        }

        return view('user.monitoring', compact('user', 'todaysSchedules'));
    }
}