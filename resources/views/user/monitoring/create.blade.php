<x-app-layout>
    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Header / Back Button -->
            <div class="mb-6 flex items-center justify-between">
                <a href="{{ route('dashboard.monitoring') }}" class="flex items-center text-gray-500 hover:text-[#001744] transition font-medium">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Jadwal Monitoring
                </a>
                <h2 class="text-xl font-bold text-[#001744]">Form Monitoring Dosen</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- KOLOM KIRI: INFO MATKUL (READ ONLY) -->
                <div class="md:col-span-1 space-y-6">
                    <div class="bg-[#001744] rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-6 -mr-6 w-24 h-24 bg-blue-500 rounded-full opacity-20 blur-xl"></div>
                        
                        <h3 class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-4">Detail Jadwal</h3>
                        
                        <div class="mb-4">
                            <p class="text-xs text-blue-300">Mata Kuliah</p>
                            <p class="text-lg font-bold leading-tight">{{ $schedule->course->name }}</p>
                        </div>

                        <div class="mb-4">
                            <p class="text-xs text-blue-300">Dosen Pengampu</p>
                            <p class="font-medium">{{ $schedule->lecturer->name }}</p>
                        </div>

                        <div class="flex justify-between border-t border-blue-800 pt-4 mt-2">
                            <div>
                                <p class="text-xs text-blue-300">Ruangan</p>
                                <p class="font-bold text-lg">{{ $schedule->room->name }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-blue-300">Jam</p>
                                <p class="font-bold text-lg">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg text-yellow-800 text-sm">
                        <p class="font-bold">Petunjuk Foto Bukti:</p>
                        <ul class="list-disc list-inside mt-1 text-xs space-y-1">
                            <li>Jika Dosen Hadir: Foto dosen mengajar atau papan tulis/slide.</li>
                            <li>Jika Dosen Tidak Hadir: Foto kondisi ruangan kelas yang kosong (untuk bukti tunggu).</li>
                        </ul>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORM INPUT -->
                <div class="md:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                        <form action="{{ route('monitoring.store', $schedule->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <!-- 1. Status Kehadiran (UI Diperbaiki Tanpa Emoji) -->
                            <div class="mb-6">
                                <label class="block text-sm font-bold text-gray-700 mb-3">Status Kehadiran Dosen</label>
                                <div class="grid grid-cols-3 gap-4">
                                    <!-- Hadir (Warna Hijau) -->
                                    <label class="cursor-pointer h-full">
                                        <input type="radio" name="status" value="Hadir" class="peer sr-only" checked>
                                        <!-- Menambahkan h-24 untuk tinggi seragam dan flex/items-center/justify-center -->
                                        <div class="rounded-xl border-2 border-gray-300 p-4 text-center hover:bg-green-50 peer-checked:border-green-500 peer-checked:bg-green-100 transition h-24 flex flex-col items-center justify-center">
                                            <span class="text-xl font-bold text-green-700">Hadir</span>
                                            <p class="text-xs text-gray-500 mt-1">Sesuai rencana</p>
                                        </div>
                                    </label>

                                    <!-- Tidak Hadir (Warna Merah) -->
                                    <label class="cursor-pointer h-full">
                                        <input type="radio" name="status" value="Tidak Hadir" class="peer sr-only">
                                        <!-- Menambahkan h-24 untuk tinggi seragam dan flex/items-center/justify-center -->
                                        <div class="rounded-xl border-2 border-gray-300 p-4 text-center hover:bg-red-50 peer-checked:border-red-500 peer-checked:bg-red-100 transition h-24 flex flex-col items-center justify-center">
                                            <span class="text-xl font-bold text-red-700">Tidak Hadir</span>
                                            <p class="text-xs text-gray-500 mt-1">Dibatalkan</p>
                                        </div>
                                    </label>

                                    <!-- Reschedule (Warna Biru/Kuning) -->
                                    <label class="cursor-pointer h-full">
                                        <input type="radio" name="status" value="Reschedule" class="peer sr-only">
                                        <!-- Menambahkan h-24 untuk tinggi seragam dan flex/items-center/justify-center -->
                                        <div class="rounded-xl border-2 border-gray-300 p-4 text-center hover:bg-blue-50 peer-checked:border-blue-500 peer-checked:bg-blue-100 transition h-24 flex flex-col items-center justify-center">
                                            <span class="text-xl font-bold text-blue-700">Ganti Jadwal</span>
                                            <p class="text-xs text-gray-500 mt-1">Pindah ruang/jam</p>
                                        </div>
                                    </label>
                                </div>
                                @error('status') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- 2. Bukti Foto (DENGAN FEEDBACK UPLOAD) -->
                            <div class="mb-6" x-data="{ fileName: '' }">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Bukti Foto (Wajib)</label>
                                
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 transition"
                                     :class="{ 'border-green-500 bg-green-50': fileName }"
                                >
                                    <div class="space-y-1 text-center">
                                        
                                        <!-- ICON / NAMA FILE -->
                                        <div x-show="!fileName" class="mx-auto">
                                            <svg class="h-12 w-12 text-gray-400 mx-auto" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>

                                        <!-- FEEDBACK FILE UPLOADED -->
                                        <div x-show="fileName" class="mx-auto">
                                            <svg class="mx-auto h-12 w-12 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            <p class="text-sm font-bold text-green-700">Foto Sudah Terpilih</p>
                                        </div>
                                        
                                        <div class="flex text-sm text-gray-600 justify-center">
                                            <label for="proof" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                <span x-text="fileName ? 'Ganti Foto' : 'Upload file'"></span>
                                                <input id="proof" name="proof" type="file" class="sr-only" accept="image/*" required
                                                    x-on:change="fileName = $event.target.files[0].name"
                                                >
                                            </label>
                                            <p class="pl-1">atau ambil foto</p>
                                        </div>
                                        <p x-text="fileName ? fileName : 'PNG, JPG, GIF up to 5MB'" 
                                           :class="fileName ? 'text-xs text-green-600 font-semibold' : 'text-xs text-gray-500'">
                                        </p>
                                    </div>
                                </div>
                                @error('proof') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <!-- 3. Catatan (Berita Acara) -->
                            <div class="mb-6">
                                <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Tambahan</label>
                                <textarea name="notes" rows="3" class="shadow-sm focus:ring-[#001744] focus:border-[#001744] mt-1 block w-full sm:text-sm border border-gray-300 rounded-xl" placeholder="Contoh: Dosen hadir, materi kuliah sampai Bab 4. Atau: Dosen tidak hadir tanpa konfirmasi, kelas menunggu 15 menit."></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-bold text-white bg-[#001744] hover:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-900 transition transform hover:scale-[1.02]">
                                Kirim Laporan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>