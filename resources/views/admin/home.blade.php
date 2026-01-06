<x-admin-layout>
    <div class="w-full h-screen flex items-center bg-[#001744]">
        <!-- KIRI: Teks Sambutan -->
        <div class="w-1/2 h-full flex flex-col justify-center px-16 text-white">
            <h1 class="text-5xl font-bold mb-4 leading-tight">
                Selamat Datang,<br>
                <!-- PERUBAHAN: Menampilkan Nama Admin yang Login -->
                <span class="text-yellow-400">{{ Auth::user()->name }}!</span>
            </h1>
            <p class="text-xl text-gray-300 mb-8">
                Sistem Monitoring dan Laporan Kerusakan<br>Gedung Bersama 5 & Lab Informatika
            </p>
            <div class="h-1 w-32 bg-yellow-400 rounded"></div>
        </div>

        <!-- KANAN: Gambar Ilustrasi (Foto Profil Aktif) -->
        <div class="w-1/2 h-full bg-white flex items-center justify-center relative overflow-hidden">
            <!-- Hiasan background miring (Menggunakan CSS Polygon) -->
            <div class="absolute top-0 right-0 w-full h-full bg-gray-100" style="clip-path: polygon(20% 0%, 100% 0, 100% 100%, 0% 100%);"></div>
            
            <div class="relative z-10 p-10">
                <!-- Container Gambar Bulat Besar -->
                <div class="w-96 h-96 rounded-full border-8 border-white shadow-2xl overflow-hidden flex items-center justify-center bg-gray-200 relative group">
                    
                    @if(Auth::user()->profile_photo_path)
                        <!-- Tampilkan Foto Profil -->
                        <img src="{{ Storage::url(Auth::user()->profile_photo_path) }}" 
                             alt="Admin Profile" 
                             class="w-full h-full object-cover transform transition duration-700 group-hover:scale-110">
                    @else
                        <!-- Fallback: Inisial Nama jika belum ada foto -->
                        <span class="text-9xl font-bold text-gray-400 select-none">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                    @endif
                    
                </div>
                
                <!-- Label Nama Mengambang -->
                <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2 translate-y-1/2">
                    <div class="bg-[#001744] text-white px-8 py-3 rounded-full shadow-lg border-4 border-white whitespace-nowrap">
                        <span class="font-bold text-lg">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>