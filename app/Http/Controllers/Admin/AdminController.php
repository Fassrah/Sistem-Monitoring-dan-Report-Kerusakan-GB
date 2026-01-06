<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Attendance;
use App\Models\Report;
use App\Models\Schedule; 
use App\Models\Course;   
use App\Models\Lecturer; 
use App\Models\User;     

class AdminController extends Controller
{
    // 1. Halaman Home
    public function index()
    {
        return view('admin.home');
    }

    // =================================================================
    // MANAJEMEN REPORT (LAPORAN KERUSAKAN)
    // =================================================================

    /**
     * Halaman Utama Laporan (Menampilkan Semua Laporan)
     * Digunakan untuk memantau status Pending/Progress/Done secara global.
     */
    public function reportIndex()
    {
        // Ambil semua laporan dengan relasi user, urutkan dari terbaru
        $reports = Report::with('user')->orderBy('created_at', 'desc')->get();

        // Pastikan view ini ada (admin/reports/index.blade.php)
        return view('admin.reports.index', compact('reports'));
    }

    /**
     * Halaman Laporan Spesifik per Lokasi (GB5 / Lab)
     * Dengan Fitur Search & Sort
     */
    public function reportShow(Request $request, $location)
    {
        $title = ($location == 'gb5') ? 'Gedung Bersama 5' : 'Laboratorium Informatika';

        $query = Report::with('user')->where('location', $location);

        // Filter Pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('barang', 'LIKE', "%{$search}%")
                  ->orWhere('ruangan', 'LIKE', "%{$search}%");
            });
        }

        // Filter Pengurutan
        if ($request->has('sort')) {
            if ($request->sort == 'oldest') {
                $query->oldest(); 
            } elseif ($request->sort == 'a_z') {
                $query->orderBy('barang', 'asc');
            } elseif ($request->sort == 'z_a') {
                $query->orderBy('barang', 'desc');
            } elseif ($request->sort == 'jumlah_sedikit') {
                $query->orderBy('jumlah', 'asc'); 
            } elseif ($request->sort == 'jumlah_banyak') {
                $query->orderBy('jumlah', 'desc'); 
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $reports = $query->get();

        // View ini menampilkan tabel spesifik per lokasi
        return view('admin.reports.show', compact('title', 'location', 'reports'));
    }

    /**
     * FITUR BARU: Update Status Laporan
     * Menangani aksi Admin: Proses, Selesai, atau Tolak
     */
    public function updateReportStatus(Request $request, $id)
    {
        $report = Report::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,process,done,rejected',
        ]);

        $report->update([
            'status' => $request->status,
        ]);

        $messages = [
            'process' => 'Laporan sedang diproses.',
            'done' => 'Laporan telah diselesaikan.',
            'rejected' => 'Laporan ditolak.',
            'pending' => 'Status dikembalikan ke pending.'
        ];

        return back()->with('success', $messages[$request->status] ?? 'Status laporan diperbarui.');
    }

    /**
     * Menghapus Laporan
     */
    public function reportDestroy($id)
    {
        $report = Report::find($id);

        if ($report) {
            // Hapus file foto dari storage jika ada
            if ($report->foto && Storage::disk('public')->exists($report->foto)) {
                Storage::disk('public')->delete($report->foto);
            }

            $report->delete();
            return back()->with('success', 'Data laporan berhasil dihapus.');
        }

        return back()->with('error', 'Data tidak ditemukan.');
    }

    // =================================================================
    // 3. HALAMAN MONITORING DOSEN
    // =================================================================
    public function monitoringIndex(Request $request)
    {
        $query = Attendance::with([
            'schedule.course', 
            'schedule.lecturer',
            'schedule.studyClass', 
            'user' 
        ]);

        // Logika Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('schedule.course', function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('schedule.lecturer', function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('user', function($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%");
                });
            });
        }

        // Logika Sort
        if ($request->has('sort')) {
            if ($request->sort == 'oldest') {
                $query->oldest(); 
            } elseif ($request->sort == 'tgl_desc') {
                 $query->orderBy('created_at', 'desc'); 
            } elseif ($request->sort == 'tgl_asc') {
                 $query->orderBy('created_at', 'asc');
            } elseif ($request->sort == 'hadir') {
                $query->where('status', 'Hadir')->latest();
            } elseif ($request->sort == 'tidak_hadir') {
                $query->where('status', '!=', 'Hadir')->latest();
            } else {
                $query->latest(); 
            }
        } else {
            $query->latest();
        }

        $attendances = $query->paginate(20);

        return view('admin.monitoring.index', compact('attendances'));
    }

    public function monitoringDestroy($id)
    {
        $attendance = Attendance::find($id);

        if ($attendance) {
            // Hapus bukti foto jika ada
            if ($attendance->proof && Storage::disk('public')->exists($attendance->proof)) {
                Storage::disk('public')->delete($attendance->proof);
            }
            
            $attendance->delete();
            return back()->with('success', 'Data kehadiran berhasil dihapus.');
        }

        return back()->with('error', 'Data tidak ditemukan.');
    }

    // =================================================================
    // 4. PROFIL ADMIN
    // =================================================================
    public function profile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'profile_photo' => ['required', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::delete($user->profile_photo_path);
            }
            $path = $request->file('profile_photo')->store('public/profile-photos');
            $user->profile_photo_path = $path;
            $user->save();

            return back()->with('success', 'Foto profil berhasil diperbarui!');
        }

        return back()->with('warning', 'Tidak ada foto yang dipilih.');
    }

    public function deleteProfilePhoto()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->profile_photo_path) {
            Storage::delete($user->profile_photo_path);
            $user->profile_photo_path = null;
            $user->save();
            return back()->with('success', 'Foto profil berhasil dihapus.');
        }

        return back();
    }
}