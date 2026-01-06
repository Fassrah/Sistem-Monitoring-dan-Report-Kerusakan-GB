<x-app-layout>
    <div class="min-h-screen bg-gray-50 font-sans">
        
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
                        <a href="{{ route('dashboard.report.index') }}" class="px-5 py-2 rounded-full bg-white text-[#001744] font-bold text-xs sm:text-sm shadow-lg transition-transform hover:scale-105">Report</a>
                        @if(Auth::user()->is_komti)
                            <a href="{{ route('dashboard.monitoring') }}" class="px-5 py-2 rounded-full text-gray-100 hover:bg-white/20 hover:text-white text-xs sm:text-sm font-medium transition-all">Monitoring</a>
                        @endif
                        <div class="w-px h-5 bg-white/20 mx-1"></div>
                        <a href="{{ route('profile.edit') }}" title="Edit Profile" class="pr-1 group relative">
                            @if(Auth::user()->photo) 
                                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}" class="w-9 h-9 rounded-full object-cover border-2 border-yellow-400 shadow-lg group-hover:scale-110 transition-transform">
                            @else
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center text-xs font-bold text-[#001744] border-2 border-white/50 shadow-lg group-hover:scale-110 transition-transform">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                            @endif
                        </a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- HEADER SECTION -->
        <div class="relative w-full bg-[#001744] text-white shadow-2xl pb-40 pt-44 md:pt-32 rounded-b-[3.5rem] overflow-hidden">
            <div class="absolute top-0 left-0 -mt-20 -ml-20 w-96 h-96 bg-red-500 opacity-10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
            <div class="absolute bottom-0 right-0 -mb-20 -mr-20 w-80 h-80 bg-blue-400 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- NAVBAR REMOVED -->

                <!-- HERO SECTION FORM -->
                <div class="text-center max-w-3xl mx-auto pb-4">
                    <a href="{{ route('dashboard.report.show', ['location' => $location]) }}" class="inline-flex items-center text-blue-200 hover:text-white transition-colors mb-6 group">
                        <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mr-2 group-hover:bg-white/20 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                        </div>
                        <span class="text-sm font-medium">Batal & Kembali</span>
                    </a>

                    <h1 class="text-3xl md:text-5xl font-bold mb-4 leading-tight tracking-tight">
                        Formulir <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-orange-400">Laporan Kerusakan</span>
                    </h1>
                    <p class="text-blue-100 text-lg opacity-90 leading-relaxed">
                        Isi detail kerusakan fasilitas di <span class="font-bold text-white">{{ $title }}</span> dengan lengkap dan jelas.
                    </p>
                </div>
            </div>
        </div>

        <!-- CONTENT SECTION (FORM CARD) -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 -mt-28 relative z-20 pb-20">
            
            <div class="bg-white rounded-[2.5rem] shadow-2xl p-8 md:p-12 border border-gray-100 relative overflow-hidden">
                
                <!-- Dekorasi Background Card -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-blue-50 rounded-full blur-3xl -mr-20 -mt-20 opacity-60 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-red-50 rounded-full blur-3xl -ml-20 -mb-20 opacity-60 pointer-events-none"></div>

                <form action="{{ route('dashboard.report.store') }}" method="POST" enctype="multipart/form-data" class="relative z-10 space-y-8">
                    @csrf
                    
                    <!-- Hidden Input Lokasi -->
                    <input type="hidden" name="location" value="{{ $location }}">

                    <!-- SECTION 1: LOKASI & BARANG -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Input Ruangan -->
                        <div class="group">
                            <label for="ruangan" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Lokasi / Ruangan</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                </div>
                                <input type="text" name="ruangan" id="ruangan" value="{{ old('ruangan') }}" 
                                    class="pl-12 block w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500 transition-all py-3.5" 
                                    placeholder="Contoh: RK1.01, Lab. Citra, Toilet Lt.3">
                            </div>
                            @error('ruangan')
                                <p class="mt-2 text-sm text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Input Barang Rusak -->
                        <div class="group">
                            <label for="barang" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Nama Barang / Fasilitas</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                </div>
                                <input type="text" name="barang" id="barang" value="{{ old('barang') }}" 
                                    class="pl-12 block w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500 transition-all py-3.5" 
                                    placeholder="Contoh: AC, Proyektor, Keran">
                            </div>
                            @error('barang')
                                <p class="mt-2 text-sm text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- SECTION 2: JUMLAH & FOTO -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Input Jumlah -->
                        <div class="group md:col-span-1">
                            <label for="jumlah" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Jumlah</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400 group-focus-within:text-blue-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path></svg>
                                </div>
                                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', 1) }}" min="1"
                                    class="pl-12 block w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500 transition-all py-3.5">
                            </div>
                            @error('jumlah')
                                <p class="mt-2 text-sm text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Input Foto -->
                        <div class="group md:col-span-2">
                            <label for="foto" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Foto Bukti Kerusakan</label>
                            <input type="file" name="foto" id="foto" required
                                class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-3.5 file:px-6
                                    file:rounded-2xl file:border-0
                                    file:text-sm file:font-bold
                                    file:bg-blue-50 file:text-blue-700
                                    hover:file:bg-blue-100
                                    cursor-pointer border border-gray-200 rounded-2xl bg-gray-50 transition-colors">
                            @error('foto')
                                <p class="mt-2 text-sm text-red-500 ml-1">{{ $message }}</p>
                            @enderror
                            <p class="mt-2 text-xs text-gray-400 ml-1">Format: JPG, JPEG, PNG. Maksimal 5MB.</p>
                        </div>
                    </div>

                    <!-- SECTION 3: KETERANGAN -->
                    <div class="group">
                        <label for="keterangan" class="block text-sm font-bold text-gray-700 mb-2 ml-1">Keterangan Detail</label>
                        <textarea name="keterangan" id="keterangan" rows="4" 
                            class="block w-full rounded-2xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500 transition-all py-3.5 px-4" 
                            placeholder="Jelaskan detail kerusakan yang terjadi agar teknisi lebih mudah memahami masalahnya.">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <p class="mt-2 text-sm text-red-500 ml-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-6 border-t border-gray-100">
                        <button type="submit" 
                            class="group w-full bg-gradient-to-r from-[#001744] to-blue-900 hover:from-blue-900 hover:to-blue-800 text-white font-bold py-4 rounded-2xl transition-all shadow-lg hover:shadow-xl hover:-translate-y-1 flex items-center justify-center gap-3">
                            <span>Kirim Laporan Kerusakan</span>
                            <div class="bg-white/20 rounded-full p-1 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </button>
                        <p class="text-center text-xs text-gray-400 mt-4">
                            Dengan mengirim laporan ini, Anda menyatakan bahwa data yang diisi adalah benar.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>