<x-app-layout>
    {{-- Logika x-data untuk mengontrol modal logout --}}
    <div x-data="{ showLogoutModal: false }" class="min-h-screen bg-gray-50 font-sans">
        
        <!-- NAVBAR (FIXED) -->
        <div class="fixed top-0 left-0 w-full z-50 bg-[#001744]/90 backdrop-blur-md shadow-lg border-b border-white/10 transition-all duration-300">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center py-3 md:py-4">
                    <div class="flex items-center gap-4 mb-4 md:mb-0">
                    <x-application-logo class="w-[3.5rem] h-[3.5rem] fill-current mr-3" />
                    <span class="text-white font-serif font-thin">
                        <span class="text-lg sm:text-3xl">SMART-GB</span><br>
                        <span class="text-xs sm:text-[0.77rem]">UNIVERSITAS BENGKULU</span>
                    </span>
                    </div>
                    
                    <nav class="flex items-center gap-2 p-1 bg-white/10 rounded-full backdrop-blur-xl border border-white/20 shadow-2xl">
                        <a href="{{ route('dashboard.home') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">Home</a>
                        <a href="{{ route('dashboard.report.index') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">Report</a>
                        @if(Auth::user()->is_komti)
                            <a href="{{ route('dashboard.monitoring') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">Monitoring</a>
                        @endif
                        <div class="w-px h-5 bg-white/20 mx-1"></div>
                        <!-- Profile Active -->
                        <a href="{{ route('profile.edit') }}" title="Edit Profile" class="pr-1 group relative">
                            @if(Auth::user()->photo) 
                                <div class="p-0.5 rounded-full bg-white border border-white/20 shadow-lg"><img src="{{ asset('storage/' . Auth::user()->photo) }}" class="w-9 h-9 rounded-full object-cover"></div>
                            @else
                                <div class="p-0.5 rounded-full bg-white border border-white/20 shadow-lg"><div class="w-9 h-9 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center text-xs font-bold text-[#001744]">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div></div>
                            @endif
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- HEADER SECTION -->
        <div class="relative w-full bg-[#001744] text-white shadow-2xl pb-40 pt-44 md:pt-32 rounded-b-[3.5rem] overflow-hidden">
            <div class="absolute top-0 left-0 -mt-20 -ml-20 w-96 h-96 bg-purple-500 opacity-10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
            <div class="absolute bottom-0 right-0 -mb-20 -mr-20 w-80 h-80 bg-blue-400 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- NAVBAR REMOVED -->

                <!-- HERO SECTION -->
                <div class="text-center max-w-3xl mx-auto pb-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/20 border border-purple-400/30 text-purple-200 text-xs font-bold mb-6 backdrop-blur-sm">
                        <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-purple-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-purple-500"></span></span>
                        Akun Pengguna
                    </div>
                    <h1 class="text-3xl md:text-5xl font-bold mb-4 leading-tight tracking-tight">
                        Pengaturan <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-300 to-blue-300">Profil</span>
                    </h1>
                    <p class="text-blue-100 text-lg opacity-90 leading-relaxed">
                        Kelola informasi pribadi, ganti password, dan preferensi Anda di sini.
                    </p>
                </div>
            </div>
        </div>

        <!-- CONTENT SECTION (FORMS) -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-28 relative z-20 pb-20 space-y-8">
            
            <!-- 1. Update Profile Information -->
            <div class="bg-white rounded-[2.5rem] shadow-xl p-8 md:p-12 border border-gray-100 relative overflow-hidden">
                <!-- Dekorasi -->
                <div class="absolute top-0 right-0 w-40 h-40 bg-blue-50 rounded-full blur-3xl -mr-10 -mt-10 opacity-60"></div>
                
                <div class="relative z-10">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- 2. Update Password -->
            <div class="bg-white rounded-[2.5rem] shadow-xl p-8 md:p-12 border border-gray-100 relative overflow-hidden">
                <!-- Dekorasi -->
                <div class="absolute top-0 left-0 w-40 h-40 bg-purple-50 rounded-full blur-3xl -ml-10 -mt-10 opacity-60"></div>
                
                <div class="relative z-10">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- 3. LOGOUT CARD (NEW) -->
            <div class="bg-white rounded-[2.5rem] shadow-xl p-8 md:p-12 border border-red-100 relative overflow-hidden group cursor-pointer"
                 @click="showLogoutModal = true">
                
                <!-- Dekorasi -->
                <div class="absolute top-0 left-0 w-40 h-40 bg-red-50 rounded-full blur-3xl -ml-10 -mt-10 opacity-60 transition-all group-hover:scale-110"></div>
                
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-red-600">
                            {{ __('Keluar Akun') }}
                        </h2>
                        <p class="mt-2 text-sm text-gray-500">
                            {{ __('Akhiri sesi dan keluar dengan aman.') }}
                        </p>
                    </div>

                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center text-red-500 shadow-md group-hover:bg-red-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-12a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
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

        <!-- LOGOUT MODAL POP-UP (REUSABLE COMPONENT) -->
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
</x-app-layout>