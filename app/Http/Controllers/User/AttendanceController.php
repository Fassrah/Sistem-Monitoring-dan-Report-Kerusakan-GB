<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    // Menampilkan Form
    public function create($scheduleId)
    {
        $schedule = Schedule::with(['course', 'lecturer', 'room'])->findOrFail($scheduleId);
        
        // Cek apakah sudah pernah ngisi?
        $existing = Attendance::where('schedule_id', $scheduleId)
            ->whereDate('created_at', now())
            ->first();

        if ($existing) {
            return redirect()->route('dashboard.monitoring')->with('error', 'Anda sudah mengisi monitoring untuk jadwal ini.');
        }

        return view('user.monitoring.create', compact('schedule'));
    }

    // Menyimpan Data
    public function store(Request $request, $scheduleId)
    {
        // 1. Validasi Input Form
        $request->validate([
            'status' => 'required|in:Hadir,Tidak Hadir,Reschedule',
            'proof' => 'required|image|max:5120', // Max 5MB
            'notes' => 'nullable|string',
        ]);

        // 2. Upload Foto Bukti
        $path = null;
        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('monitoring', 'public');
        }

        // 3. Simpan ke Database
        // PERBAIKAN UTAMA: Memastikan user_id dan schedule_id ada di array create
        Attendance::create([
            'user_id' => Auth::id(),        // Mengambil ID User yang sedang login (Komti)
            'schedule_id' => $scheduleId,   // Mengambil ID Jadwal dari URL
            'status' => $request->status,
            'proof' => $path,
            'notes' => $request->notes,
        ]);

        return redirect()->route('dashboard.monitoring')->with('success', 'Laporan monitoring berhasil dikirim! Terima kasih.');
    }
}