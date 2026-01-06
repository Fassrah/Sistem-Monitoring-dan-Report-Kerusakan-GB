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
            <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 opacity-10 rounded-full blur-3xl pointer-events-none animate-pulse"></div>
            <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-80 h-80 bg-purple-500 opacity-10 rounded-full blur-3xl pointer-events-none"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <!-- NAVBAR REMOVED -->

                <!-- HERO SECTION DETAIL -->
                <div class="flex flex-col md:flex-row items-end justify-between pb-4 gap-6">
                    <div class="text-left w-full">
                        <a href="{{ route('dashboard.report.index') }}" class="inline-flex items-center text-blue-200 hover:text-white transition-colors mb-4 group">
                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center mr-2 group-hover:bg-white/20 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                            </div>
                            <span class="text-sm font-medium">Kembali ke Pemilih Lokasi</span>
                        </a>
                        
                        <h1 class="text-3xl md:text-5xl font-bold mb-2 leading-tight tracking-tight">
                            Area <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-cyan-200">{{ $title }}</span>
                        </h1>
                        <p class="text-blue-100 text-base opacity-80 leading-relaxed max-w-2xl">
                            Pantau riwayat laporan Anda atau ajukan laporan kerusakan baru untuk area ini.
                        </p>
                    </div>
                    
                    
                </div>
            </div>
        </div>

        <!-- CONTENT SECTION -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-28 relative z-20 pb-20">
            
            <!-- Pesan Sukses -->
            @if (session('success'))
                <div class="mb-8 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-xl shadow-lg flex items-center gap-3 animate-fade-in-down">
                    <div class="bg-green-100 p-2 rounded-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <p class="font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- KOLOM KIRI: CARD BUAT LAPORAN -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-[2rem] shadow-xl p-8 border border-gray-100 sticky top-6 overflow-hidden group">
                        <!-- Dekorasi background card -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-red-50 rounded-full blur-3xl -mr-10 -mt-10 transition-all group-hover:bg-red-100"></div>

                        <div class="relative z-10 text-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-red-50 to-red-100 text-red-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-sm group-hover:scale-110 transition-transform duration-300">
                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            </div>
                            
                            <h3 class="text-2xl font-bold text-gray-800 mb-2">Lapor Kerusakan</h3>
                            <p class="text-gray-500 text-sm mb-8 leading-relaxed">
                                Temukan fasilitas yang rusak di {{ $title }}? Segera buat laporan baru untuk ditindaklanjuti.
                            </p>
                            
                            <!-- BUTTON CREATE -->
                            <a href="{{ route('dashboard.report.create', ['location' => $location]) }}" 
                               class="group/btn w-full inline-flex items-center justify-center bg-[#001744] hover:bg-blue-900 text-white font-bold py-4 px-6 rounded-xl transition-all shadow-lg shadow-blue-900/20 hover:shadow-blue-900/40 hover:-translate-y-1">
                                <span class="mr-2">Buat Laporan Baru</span>
                                <svg class="w-5 h-5 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: TABEL RIWAYAT -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 overflow-hidden flex flex-col h-full">
                        <div class="px-8 py-6 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg">Riwayat Laporan Saya</h4>
                                    <p class="text-xs text-gray-500">Daftar laporan yang pernah Anda ajukan di area ini</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex-1 overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead class="bg-gray-50 text-gray-500 font-semibold uppercase tracking-wider text-xs border-b border-gray-100">
                                    <tr>
                                        <th class="px-8 py-5">Tanggal</th>
                                        <th class="px-8 py-5">Detail Kerusakan</th>
                                        <th class="px-8 py-5">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @forelse($myReports as $report)
                                        <tr class="hover:bg-blue-50/50 transition-colors group">
                                            <td class="px-8 py-5 text-gray-600 whitespace-nowrap font-medium">
                                                {{ $report->created_at->translatedFormat('d F Y') }}
                                                <span class="block text-xs text-gray-400 font-normal mt-0.5">{{ $report->created_at->format('H:i') }} WIB</span>
                                            </td>
                                            <td class="px-8 py-5">
                                                <div class="font-bold text-gray-800 text-base mb-1 group-hover:text-blue-700 transition-colors">{{ $report->barang }}</div>
                                                <div class="flex items-center gap-2 text-xs text-gray-500">
                                                    <span class="px-2 py-0.5 rounded bg-gray-100 border border-gray-200">
                                                        Ruang: {{ $report->ruangan }}
                                                    </span>
                                                    <span class="px-2 py-0.5 rounded bg-gray-100 border border-gray-200">
                                                        Jml: {{ $report->jumlah }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="px-8 py-5">
                                                @php
                                                    $statusStyles = [
                                                        'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                                        'progress' => 'bg-blue-100 text-blue-700 border-blue-200',
                                                        'done' => 'bg-green-100 text-green-700 border-green-200',
                                                        'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                                    ];
                                                    $style = $statusStyles[$report->status] ?? 'bg-gray-100 text-gray-600 border-gray-200';
                                                @endphp
                                                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $style }} inline-flex items-center gap-1">
                                                    @if($report->status == 'pending')
                                                        <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span>
                                                    @elseif($report->status == 'done')
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    @endif
                                                    {{ ucfirst($report->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="px-8 py-20 text-center">
                                                <div class="flex flex-col items-center justify-center text-gray-400">
                                                    <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                                                        <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                    </div>
                                                    <p class="text-lg font-semibold text-gray-600">Belum ada laporan</p>
                                                    <p class="text-sm text-gray-400 mt-1 max-w-xs">Anda belum pernah membuat laporan kerusakan untuk area {{ $title }} ini.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>