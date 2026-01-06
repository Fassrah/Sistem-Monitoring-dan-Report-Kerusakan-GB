<x-app-layout>
    {{-- LOGIKA PHP UNTUK SAPAAN WAKTU --}}
    @php
        $hour = \Carbon\Carbon::now()->format('H');
        $greeting = '';
        if ($hour >= 5 && $hour < 11) {
            $greeting = 'Selamat Pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat Siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat Sore';
        } else {
            $greeting = 'Selamat Malam';
        }
    @endphp

    <div x-data="{ showLogoutModal: false }" class="min-h-screen bg-gray-50 font-sans">
        
        <!-- NAVBAR (FIXED / STICKY) -->
        <div class="fixed top-0 left-0 w-full z-50 bg-[#001744]/90 backdrop-blur-md shadow-lg border-b border-white/10 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center py-3 md:py-4">
                    <!-- Logo & Brand -->
                    <div class="flex items-center gap-4 mb-4 md:mb-0">
                    <x-application-logo class="w-[3.5rem] h-[3.5rem] fill-current mr-3" />
                    <span class="text-white font-serif font-thin">
                        <span class="text-lg sm:text-3xl">SMART-GB</span><br>
                        <span class="text-xs sm:text-[0.77rem]">UNIVERSITAS BENGKULU</span>
                    </span>
                    </div>
                    
                    <!-- Menu Navigasi -->
                    <nav class="flex items-center gap-2 p-1 bg-white/10 rounded-full backdrop-blur-xl border border-white/20 shadow-2xl">
                        <a href="{{ route('dashboard.home') }}" class="px-5 py-2 rounded-full bg-white text-[#001744] font-bold text-xs sm:text-sm shadow-lg transition-transform hover:scale-105">
                            Home
                        </a>
                        <a href="{{ route('dashboard.report.index') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">
                            Report
                        </a>
                        @if(Auth::user()->is_komti)
                            <a href="{{ route('dashboard.monitoring') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">
                                Monitoring
                            </a>
                        @endif
                        
                        <div class="w-px h-5 bg-white/20 mx-1"></div>

                        <!-- Profile -->
                        <a href="{{ route('profile.edit') }}" title="Edit Profile" class="pr-1 group relative">
                            @if(Auth::user()->photo) 
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" 
                                     alt="{{ Auth::user()->name }}" 
                                     class="w-9 h-9 rounded-full object-cover border-2 border-yellow-400 shadow-lg group-hover:scale-110 transition-transform">
                            @else
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center text-xs font-bold text-[#001744] border-2 border-white/50 shadow-lg group-hover:scale-110 transition-transform">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- HEADER SECTION -->
        <!-- Tambahkan pt-32 untuk memberi ruang pada navbar yang fixed -->
        <div class="relative w-full bg-[#001744] text-white shadow-2xl pb-40 pt-44 md:pt-32 rounded-b-[3.5rem] overflow-hidden">
            
            <!-- Dekorasi Background (Lingkaran Abstrak) -->
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 opacity-10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
            <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-yellow-400 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- NAVBAR LAMA DIHAPUS DARI SINI -->

                <!-- HERO SECTION (Sapaan & Waktu) -->
                <div class="flex flex-col md:flex-row justify-between items-end pb-6">
                    <div class="text-center md:text-left w-full md:w-auto">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-400/20 border border-yellow-400/30 text-yellow-300 text-xs font-bold mb-4 backdrop-blur-sm">
                            <span class="relative flex h-2 w-2">
                              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                              <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                            </span>
                            System Online
                        </div>
                        <h1 class="text-4xl md:text-6xl font-bold mb-2 leading-tight tracking-tight">
                            {{ $greeting }}, <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 to-yellow-500">
                                {{ explode(' ', Auth::user()->name)[0] }}!
                            </span> 👋
                        </h1>
                        <p class="text-blue-100 text-sm md:text-base max-w-xl leading-relaxed opacity-90">
                            Selamat datang di Dashboard SMART-GB. Kelola laporan dan monitoring fasilitas dengan mudah dan cepat.
                        </p>
                    </div>

                    <!-- WIDGET JAM DIGITAL -->
                    <div class="mt-8 md:mt-0 p-4 md:p-6 bg-white/5 rounded-3xl backdrop-blur-sm border border-white/10 text-center md:text-right min-w-[200px] mx-auto md:mx-0">
                        <div id="current-date" class="text-blue-200 text-xs md:text-sm font-medium mb-1 uppercase tracking-widest">
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </div>
                        <div id="digital-clock" class="text-4xl md:text-5xl font-bold text-white tabular-nums">
                            {{ \Carbon\Carbon::now()->format('H:i') }}
                        </div>
                        <div class="text-[10px] md:text-xs text-blue-300 mt-2">Waktu Indonesia Barat</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONTENT CARDS (AKSI CEPAT) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-28 relative z-20 pb-20">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                
                <!-- CARD 1: LAPOR KERUSAKAN -->
                <a href="{{ route('dashboard.report.index') }}" class="group relative bg-white rounded-[2.5rem] p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden border border-gray-100">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-red-50 rounded-full blur-3xl -mr-10 -mt-10 transition-all group-hover:bg-red-100/80"></div>
                    
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="w-16 h-16 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-red-500 group-hover:text-white transition-all duration-300 shadow-sm">
                             <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-red-600 transition-colors">Lapor Kerusakan</h4>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8">
                            Laporkan kerusakan fasilitas di GB5 atau Laboratorium untuk penanganan segera.
                        </p>
                        <div class="mt-auto flex items-center text-red-500 font-bold text-sm group-hover:translate-x-2 transition-transform">
                            Buat Laporan <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- CARD 2: MONITORING / PROFILE -->
                @if(Auth::user()->is_komti)
                    <a href="{{ route('dashboard.monitoring') }}" class="group relative bg-white rounded-[2.5rem] p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden border border-gray-100">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-blue-50 rounded-full blur-3xl -mr-10 -mt-10 transition-all group-hover:bg-blue-100/80"></div>
                        
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">Monitoring Jadwal</h4>
                            <p class="text-gray-500 text-sm leading-relaxed mb-8">
                                Isi laporan kehadiran dosen dan monitoring kelas secara real-time.
                            </p>
                            <div class="mt-auto flex items-center text-blue-500 font-bold text-sm group-hover:translate-x-2 transition-transform">
                                Cek Jadwal <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                        </div>
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}" class="group relative bg-white rounded-[2.5rem] p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden border border-gray-100">
                        <div class="absolute top-0 right-0 w-40 h-40 bg-gray-50 rounded-full blur-3xl -mr-10 -mt-10 transition-all group-hover:bg-gray-200"></div>
                        
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-16 h-16 bg-gray-100 text-blue-500 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-blue-500 group-hover:text-white transition-all duration-300 shadow-sm">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <h4 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">Profil Saya</h4>
                            <p class="text-gray-500 text-sm leading-relaxed mb-8">
                                Kelola informasi akun, ubah password, dan perbarui data diri Anda.
                            </p>
                            <div class="mt-auto flex items-center text-blue-500 font-bold text-sm group-hover:translate-x-2 transition-transform">
                                Edit Profil <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                            </div>
                        </div>
                    </a>
                @endif
                
                <!-- CARD 3: LOGOUT (FIX: RATA KIRI) -->
                <div class="h-full w-full group relative bg-white rounded-[2.5rem] p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden border border-gray-100 cursor-pointer text-left"
                     @click="showLogoutModal = true">
                    <div class="absolute top-0 right-0 w-40 h-40 bg-red-50 rounded-full blur-3xl -mr-10 -mt-10 transition-all group-hover:bg-red-100/80"></div>
                    
                    {{-- PERBAIKAN: Menghapus class items-center text-center --}}
                    <div class="relative z-10 flex flex-col h-full">
                        <div class="w-16 h-16 bg-gray-50 text-gray-400 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:scale-110 group-hover:bg-red-500 group-hover:text-white transition-all duration-300 shadow-sm group-hover:shadow-red-200 group-hover:shadow-lg">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-12a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 mb-2 group-hover:text-red-600 transition-colors">Keluar</h4>
                        <p class="text-gray-500 text-sm leading-relaxed mb-8">
                            Akhiri sesi dengan aman di sini. 
                        </p>
                        <div class="mt-auto flex items-center text-gray-400 group-hover:text-red-500 font-bold text-sm group-hover:translate-x-2 transition-transform">
                            Keluar <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <div class="mt-16 text-center border-t border-gray-200 pt-8">
                <p class="text-sm text-gray-400 font-medium">
                    &copy; {{ date('Y') }} SMART-GB Universitas Bengkulu. All rights reserved.
                </p>
            </div>
            
        </div>

        <!-- LOGOUT MODAL POP-UP -->
        <div x-show="showLogoutModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-75 backdrop-blur-sm"
             style="display: none;">
            
            <div @click.away="showLogoutModal = false" 
                 class="bg-white rounded-[2.5rem] p-8 max-w-md w-full mx-4 shadow-2xl transform transition-all relative overflow-hidden">
                
                <!-- Dekorasi Modal -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-full blur-3xl -mr-10 -mt-10"></div>
                <div class="absolute bottom-0 left-0 w-32 h-32 bg-blue-50 rounded-full blur-3xl -ml-10 -mb-10"></div>

                <div class="relative z-10 text-center">
                    <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-12a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi Keluar</h3>
                    <p class="text-gray-500 mb-8 leading-relaxed">
                        Apakah Anda yakin ingin mengakhiri sesi ini dan keluar dari aplikasi?
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                        <button @click="showLogoutModal = false" 
                                class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        
                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                            @csrf
                            <button type="submit" class="w-full px-6 py-3 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition-colors shadow-lg shadow-red-500/30">
                                Ya, Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- SCRIPT JAM DIGITAL -->
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            
            // Update elemen jam
            const clockElement = document.getElementById('digital-clock');
            if(clockElement) {
                clockElement.textContent = `${hours}:${minutes}:${seconds}`;
            }
        }

        // Jalankan setiap detik
        setInterval(updateClock, 1000);
        // Jalankan sekali saat load agar tidak ada delay
        updateClock();
    </script>
</x-app-layout>