<x-app-layout>
    <div class="min-h-screen bg-gray-50 font-sans">
        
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
                        <a href="{{ route('dashboard.report.index') }}" class="px-5 py-2 rounded-full bg-white text-[#001744] font-bold text-xs sm:text-sm shadow-lg transition-transform hover:scale-105">
                            Report
                        </a>
                        @if(Auth::user()->is_komti)
                            <a href="{{ route('dashboard.monitoring') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">
                                Monitoring
                            </a>
                        @endif
                        
                        <div class="w-px h-5 bg-white/20 mx-1"></div>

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
        <div class="relative w-full bg-[#001744] text-white shadow-2xl pb-32 pt-44 md:pt-32 rounded-b-[3.5rem] overflow-hidden">
            
            <!-- Dekorasi Background -->
            <div class="absolute top-0 left-0 -mt-20 -ml-20 w-96 h-96 bg-red-500 opacity-10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
            <div class="absolute bottom-0 right-0 -mb-20 -mr-20 w-80 h-80 bg-blue-400 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- NAVBAR REMOVED -->

                <!-- HERO SECTION REPORT -->
                <div class="text-center max-w-3xl mx-auto pb-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-500/20 border border-red-400/30 text-red-200 text-xs font-bold mb-6 backdrop-blur-sm">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                        </span>
                        Layanan Pengaduan
                    </div>
                    <h1 class="text-4xl md:text-5xl font-bold mb-4 leading-tight tracking-tight">
                        Pilih Area <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-orange-400">Pelaporan</span>
                    </h1>
                    <p class="text-blue-100 text-lg opacity-90 leading-relaxed">
                        Silakan pilih lokasi gedung atau fasilitas yang mengalami kerusakan untuk melanjutkan proses pelaporan.
                    </p>
                </div>
            </div>
        </div>

        <!-- CONTENT CARDS (IMAGE BASED) -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-20 pb-20">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <!-- CARD 1: GB 5 (Image Background) -->
                <!-- Pastikan Anda memiliki file 'gb5.jpg' di folder public/images/ -->
                <a href="{{ route('dashboard.report.show', ['location' => 'gb5']) }}" class="group relative h-96 w-full rounded-[2.5rem] overflow-hidden shadow-2xl hover:shadow-[#001744]/50 transition-all duration-500 hover:-translate-y-2">
                    
                    <!-- Image -->
                    <img src="{{ asset('images/gb5.jpeg') }}" alt="Gedung Bersama 5" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    <!-- Gradient Overlay (Supaya teks terbaca) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#001744] via-[#001744]/60 to-transparent opacity-90 group-hover:opacity-80 transition-opacity duration-500"></div>
                    
                    <!-- Content -->
                    <div class="absolute bottom-0 left-0 w-full p-10 flex flex-col items-start justify-end h-full">
                        <div class="bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full mb-4 shadow-lg transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 delay-100">
                            Gedung Kuliah
                        </div>
                        <h3 class="text-4xl font-bold text-white mb-2 leading-tight group-hover:text-red-400 transition-colors duration-300">
                            Gedung Bersama 5
                        </h3>
                        <p class="text-blue-100 text-sm leading-relaxed max-w-md mb-6 opacity-80 group-hover:opacity-100 transition-opacity">
                            Pelaporan fasilitas umum, ruang kelas, toilet, dan sarana prasarana di lingkungan Gedung Bersama 5.
                        </p>
                        
                        <div class="flex items-center gap-2 text-white font-bold border-b-2 border-red-500 pb-1 group-hover:border-white transition-all duration-300">
                            Pilih Lokasi Ini <svg class="w-5 h-5 ml-1 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>

                <!-- CARD 2: LAB KOMPUTER (Image Background) -->
                <!-- Pastikan Anda memiliki file 'lab.jpg' di folder public/images/ -->
                <a href="{{ route('dashboard.report.show', ['location' => 'lab']) }}" class="group relative h-96 w-full rounded-[2.5rem] overflow-hidden shadow-2xl hover:shadow-[#001744]/50 transition-all duration-500 hover:-translate-y-2">
                    
                    <!-- Image -->
                    <img src="{{ asset('images/lab.jpeg') }}" alt="Laboratorium Informatika" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#001744] via-[#001744]/60 to-transparent opacity-90 group-hover:opacity-80 transition-opacity duration-500"></div>
                    
                    <!-- Content -->
                    <div class="absolute bottom-0 left-0 w-full p-10 flex flex-col items-start justify-end h-full">
                        <div class="bg-blue-500 text-white text-xs font-bold px-3 py-1 rounded-full mb-4 shadow-lg transform translate-y-4 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 delay-100">
                            Laboratorium
                        </div>
                        <h3 class="text-4xl font-bold text-white mb-2 leading-tight group-hover:text-blue-400 transition-colors duration-300">
                            Lab Informatika
                        </h3>
                        <p class="text-blue-100 text-sm leading-relaxed max-w-md mb-6 opacity-80 group-hover:opacity-100 transition-opacity">
                            Pelaporan kerusakan perangkat keras (PC, Monitor), jaringan internet, dan inventaris Laboratorium.
                        </p>
                        
                        <div class="flex items-center gap-2 text-white font-bold border-b-2 border-blue-500 pb-1 group-hover:border-white transition-all duration-300">
                            Pilih Lokasi Ini <svg class="w-5 h-5 ml-1 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </div>
                    </div>
                </a>
                
            </div>

            <!-- Footer -->
            <div class="mt-16 text-center border-t border-gray-200 pt-8">
                <p class="text-sm text-gray-400 font-medium">
                    &copy; {{ date('Y') }} SMART-GB Universitas Bengkulu. All rights reserved.
                </p>
            </div>
            
        </div>
    </div>
</x-app-layout>