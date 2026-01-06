<x-app-layout>
    <div x-data="{ showLogoutModal: false }" class="min-h-screen bg-gray-50 font-sans">
        
        <!-- NAVBAR (FIXED) -->
        <div class="fixed top-0 left-0 w-full z-50 bg-[#001744]/90 backdrop-blur-md shadow-lg border-b border-white/10 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center py-3 md:py-4">
                    <!-- Logo -->
                    <div class="flex items-center gap-4 mb-4 md:mb-0">
                    <x-application-logo class="w-[3.5rem] h-[3.5rem] fill-current mr-3" />
                    <span class="text-white font-serif font-thin">
                        <span class="text-lg sm:text-3xl">SMART-GB</span><br>
                        <span class="text-xs sm:text-[0.77rem]">UNIVERSITAS BENGKULU</span>
                    </span>
                    </div>
                    
                    <!-- Menu -->
                    <nav class="flex items-center gap-2 p-1 bg-white/10 rounded-full backdrop-blur-xl border border-white/20 shadow-2xl">
                        <a href="{{ route('dashboard.home') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">
                            Home
                        </a>
                        <a href="{{ route('dashboard.report.index') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">
                            Report
                        </a>
                        <a href="{{ route('dashboard.monitoring') }}" class="px-5 py-2 rounded-full bg-white text-[#001744] font-bold text-xs sm:text-sm shadow-lg transition-transform hover:scale-105">
                            Monitoring
                        </a>
                        
                        <div class="w-px h-5 bg-white/20 mx-1"></div>

                        <!-- Profile -->
                        <a href="{{ route('profile.edit') }}" title="Edit Profile" class="pr-1 group relative">
                            @if(Auth::user()->photo) 
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border-2 border-yellow-400 shadow-lg group-hover:scale-110 transition-transform">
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
        <div class="relative w-full bg-[#001744] text-white shadow-2xl pb-40 pt-44 md:pt-32 rounded-b-[3.5rem] overflow-hidden">
            
            <!-- Dekorasi Background -->
            <div class="absolute top-0 left-0 -mt-20 -ml-20 w-96 h-96 bg-yellow-500 opacity-10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
            <div class="absolute bottom-0 right-0 -mb-20 -mr-20 w-80 h-80 bg-cyan-400 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- NAVBAR REMOVED FROM HERE -->

                <!-- HERO SECTION MONITORING -->
                <div class="text-center max-w-4xl mx-auto pb-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-yellow-500/20 border border-yellow-400/30 text-yellow-200 text-xs font-bold mb-6 backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-yellow-500"></span>
                        </span>
                        Monitoring Aktifitas
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight tracking-tight">
                        Monitoring <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 to-orange-300">Perkuliahan</span>
                    </h1>
                    <p class="text-blue-100 text-lg opacity-90 leading-relaxed">
                        Pantau dan laporkan kehadiran dosen serta kondisi kelas secara real-time.
                    </p>
                </div>
            </div>
        </div>

        <!-- CONTENT SECTION -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-28 relative z-20 pb-20">
            
            <!-- FLOATING INFO CARD -->
            <div class="bg-white rounded-[2rem] shadow-xl p-8 mb-10 border border-gray-100 flex flex-col md:flex-row justify-between items-center relative overflow-hidden">
                <!-- Dekorasi -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-50 rounded-full blur-3xl -mr-10 -mt-10"></div>
                
                <div class="relative z-10 flex items-center gap-4 mb-4 md:mb-0">
                    <div class="w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center text-yellow-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Jadwal Hari Ini</h3>
                        <p class="text-gray-500 text-sm">
                            Kelas: <span class="font-bold text-[#001744]">{{ $user->studyClass->name ?? '-' }}</span> 
                            <span class="mx-2 text-gray-300 tracking-widest">|</span> 
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                </div>
                
                <!-- JAM DIGITAL REALTIME -->
                <div class="relative z-10 bg-[#001744] text-white px-6 py-2 rounded-xl text-xl font-bold shadow-lg shadow-blue-900/20 min-w-[140px] text-center">
                    <span id="digital-clock">{{ \Carbon\Carbon::now()->format('H:i:s') }}</span> WIB
                </div>
            </div>

            <!-- SCHEDULE GRID -->
            @if($todaysSchedules->isEmpty())
                <!-- EMPTY STATE -->
                <div class="bg-white rounded-[2.5rem] p-16 shadow-xl text-center border border-gray-100 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-b from-white to-gray-50/50"></div>
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-24 h-24 bg-blue-50 text-blue-500 rounded-full flex items-center justify-center mb-6 animate-bounce-slow">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Semua Selesai!</h3>
                        <p class="text-gray-500 max-w-md mx-auto leading-relaxed">
                            Tidak ada jadwal kuliah yang perlu dimonitor saat ini. Semua jadwal hari ini sudah selesai atau belum dimulai.
                        </p>
                    </div>
                </div>
            @else
                <!-- SCHEDULE CARDS -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($todaysSchedules as $schedule)
                        <div class="group bg-white rounded-[2.5rem] p-8 shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 border border-gray-100 relative overflow-hidden flex flex-col h-full">
                            
                            <!-- Status Bar -->
                            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-[#001744] to-blue-600"></div>
                            
                            <!-- Background Decoration -->
                            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50 rounded-full blur-3xl -mr-10 -mt-10 transition-all group-hover:bg-blue-100"></div>

                            <!-- Header Card -->
                            <div class="relative z-10 flex justify-between items-start mb-6">
                                <div class="bg-blue-50 text-blue-700 text-xs font-bold px-3 py-1.5 rounded-lg border border-blue-100 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                </div>
                                <div class="text-[#001744] font-bold flex items-center gap-1.5 bg-gray-50 px-3 py-1.5 rounded-lg border border-gray-100">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    {{ $schedule->room->name }}
                                </div>
                            </div>

                            <!-- Body Card -->
                            <div class="relative z-10 mb-8 flex-grow">
                                <h4 class="text-xl font-bold text-gray-800 mb-2 leading-tight group-hover:text-blue-700 transition-colors">
                                    {{ $schedule->course->name }}
                                </h4>
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-6 h-6 rounded-full bg-gray-100 flex items-center justify-center text-gray-500">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    </div>
                                    <p class="text-sm text-gray-600 font-medium">{{ $schedule->lecturer->name }}</p>
                                </div>
                                <span class="inline-flex items-center text-xs font-semibold bg-gray-50 text-gray-500 px-2.5 py-1 rounded-md border border-gray-100">
                                    {{ $schedule->course->sks }} SKS
                                </span>
                            </div>
                            
                            <!-- Footer Card (Button) -->
                            <div class="relative z-10 mt-auto pt-6 border-t border-gray-100">
                                <a href="{{ route('monitoring.create', $schedule->id) }}" 
                                   class="group/btn w-full flex items-center justify-center bg-[#001744] hover:bg-blue-900 text-white font-bold py-3.5 px-6 rounded-xl transition-all shadow-lg shadow-blue-900/20 hover:shadow-blue-900/40 hover:-translate-y-1">
                                    <span class="mr-2">Isi Laporan</span>
                                    <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- LOGOUT MODAL POP-UP (SAMA DENGAN HOME) -->
        <div x-show="showLogoutModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-[#001744]/80 backdrop-blur-sm"
             style="display: none;">
            
            <div @click.away="showLogoutModal = false" 
                 class="bg-white rounded-[2.5rem] p-8 max-w-md w-full mx-4 shadow-2xl transform transition-all relative overflow-hidden">
                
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