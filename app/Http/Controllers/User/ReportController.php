<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Report;
use App\Models\Room; // Digunakan jika ingin menampilkan opsi ruangan spesifik (optional)

class ReportController extends Controller
{
    /**
     * Menampilkan Form Lapor Kerusakan dan Riwayat Laporan berdasarkan Lokasi (GB5/Lab).
     * Lokasi diambil dari URL slug ($location).
     *
     * @param string $location
     * @return \Illuminate\View\View
     */
    public function show(string $location)
    {
        // 1. Validasi Lokasi
        $location = strtolower($location);
        $title = '';
        
        if ($location === 'gb5') {
            $title = 'Gedung Bersama 5 (GB 5)';
        } elseif ($location === 'lab') {
            $title = 'Laboratorium Informatika';
        } else {
            // Jika lokasi tidak valid, redirect ke halaman index report
            return redirect()->route('dashboard.report.index')->with('error', 'Lokasi pelaporan tidak valid.');
        }

        // 2. Ambil Riwayat Laporan User
        // Mengambil semua laporan yang dibuat oleh user yang sedang login, di lokasi yang dipilih.
        $myReports = Report::where('user_id', Auth::id())
                           ->where('location', $location)
                           ->orderBy('created_at', 'desc')
                           ->get();

        // 3. Kembalikan View dengan data
        return view('user.reports.show', compact('myReports', 'title', 'location'));
    }

    /**
     * Menampilkan form input laporan terpisah (untuk tautan "Buat Laporan Baru").
     *
     * @param string $location
     * @return \Illuminate\View\View
     */
    public function create(string $location)
    {
        $location = strtolower($location);
        $title = ($location === 'gb5') ? 'Gedung Bersama 5 (GB 5)' : 'Laboratorium Informatika';

        // Jika Anda memiliki Model Room, Anda bisa memuat daftar ruangan di sini.
        // Contoh: $rooms = Room::where('location', $location)->get();
        // Untuk saat ini, kita akan mengirim $title dan $location saja.

        return view('user.reports.create', compact('title', 'location'));
    }

    /**
     * Memproses dan menyimpan Laporan Kerusakan baru.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validasi Input (WAJIB ADA)
        $request->validate([
            'location' => 'required|in:gb5,lab',
            'ruangan' => 'required|string|max:255',
            'barang' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:5048', // Maks 5MB
        ], [
            'ruangan.required' => 'Nomor ruangan tidak boleh kosong.',
            'barang.required' => 'Detail barang yang rusak harus diisi.',
            'jumlah.required' => 'Jumlah barang rusak harus diisi.',
            'jumlah.min' => 'Jumlah minimal 1 buah.',
            'foto.required' => 'Foto bukti kerusakan wajib diunggah.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $path = null;
        
        // 2. Upload Foto Bukti (Storage)
        if ($request->hasFile('foto')) {
            // Menyimpan file di storage/app/public/reports/
            $path = $request->file('foto')->store('reports', 'public');
        }

        // 3. Simpan Data ke Database
        Report::create([
            'user_id' => Auth::id(),
            'location' => $request->location,
            'ruangan' => $request->ruangan,
            'barang' => $request->barang,
            'keterangan' => $request->keterangan,
            'jumlah' => $request->jumlah,
            'foto' => $path, // Simpan path file di database
            'status' => 'pending', // Status default saat laporan baru dibuat
        ]);

        // 4. Redirect dengan pesan sukses
        $locationName = ($request->location === 'gb5') ? 'Gedung Bersama 5' : 'Laboratorium Informatika';

        return redirect()->route('dashboard.report.show', ['location' => $request->location])
                         ->with('success', "Laporan kerusakan di {$locationName} berhasil dikirim dan menunggu verifikasi.");
    }
}