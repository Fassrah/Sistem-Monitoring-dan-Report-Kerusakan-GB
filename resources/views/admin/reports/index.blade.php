<x-admin-layout>
    {{-- Inisialisasi Alpine.js untuk Modal Hapus --}}
    <div x-data="{ showDeleteModal: false, deleteAction: '' }" class="p-6 md:p-12 min-h-screen bg-gray-50">
        
        <!-- Header & Title -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-[#001744] border-l-4 border-yellow-400 pl-4">
                Manajemen Laporan Masuk
            </h2>
            <p class="text-gray-500 mt-2 pl-5">Kelola status laporan kerusakan dari mahasiswa (Pending, Proses, Selesai).</p>
        </div>

        <!-- Quick Filter Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <a href="{{ route('admin.reports.show', 'gb5') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition flex items-center justify-between group">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 group-hover:text-blue-800">Filter: Gedung Bersama 5</h3>
                    <p class="text-sm text-gray-500">Lihat khusus laporan GB5</p>
                </div>
                <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
            </a>
            <a href="{{ route('admin.reports.show', 'lab') }}" class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition flex items-center justify-between group">
                <div>
                    <h3 class="font-bold text-lg text-gray-800 group-hover:text-blue-800">Filter: Laboratorium</h3>
                    <p class="text-sm text-gray-500">Lihat khusus laporan Lab</p>
                </div>
                <div class="w-10 h-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
            </a>
        </div>

        <!-- Pesan Sukses -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-lg shadow-sm flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Tabel Semua Laporan -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-gray-500 uppercase tracking-wider font-bold border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4">Waktu</th>
                            <th class="px-6 py-4">Pelapor</th>
                            <th class="px-6 py-4">Lokasi & Barang</th>
                            <th class="px-6 py-4">Bukti</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($reports as $report)
                            <tr class="hover:bg-blue-50/30 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="font-medium text-gray-800">{{ $report->created_at->translatedFormat('d M Y') }}</div>
                                    <div class="text-xs text-gray-400">{{ $report->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800">{{ $report->user->name ?? 'User Terhapus' }}</div>
                                    <div class="text-xs text-gray-500">{{ $report->user->email ?? '-' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="mb-1">
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-xs font-bold border border-blue-100 uppercase">
                                            {{ $report->location }}
                                        </span>
                                        <span class="ml-1 font-bold text-gray-700">{{ $report->ruangan }}</span>
                                    </div>
                                    <div class="text-gray-800 font-medium">{{ $report->barang }} <span class="text-gray-500 text-xs">({{ $report->jumlah }} unit)</span></div>
                                    @if($report->keterangan)
                                        <div class="text-xs text-gray-500 mt-1 italic bg-gray-50 p-1 rounded inline-block border border-gray-100">"{{ Str::limit($report->keterangan, 40) }}"</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($report->foto)
                                        <a href="{{ asset('storage/' . $report->foto) }}" target="_blank" class="group relative block w-16 h-12 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition-all border border-gray-200">
                                            <img src="{{ asset('storage/' . $report->foto) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform" alt="Bukti">
                                            <div class="absolute inset-0 bg-black/10 group-hover:bg-transparent transition-colors flex items-center justify-center">
                                                <svg class="w-4 h-4 text-white opacity-0 group-hover:opacity-100 transition-opacity drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                            </div>
                                        </a>
                                    @else
                                        <span class="text-xs text-gray-400 italic">No Image</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @php
                                        $statusStyles = [
                                            'pending' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                            'process' => 'bg-blue-100 text-blue-700 border-blue-200',
                                            'done' => 'bg-green-100 text-green-700 border-green-200',
                                            'rejected' => 'bg-red-100 text-red-700 border-red-200',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusStyles[$report->status] ?? 'bg-gray-100' }} inline-flex items-center gap-1">
                                        @if($report->status == 'pending')
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 animate-pulse"></span>
                                        @endif
                                        {{ ucfirst($report->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        
                                        @if($report->status == 'pending')
                                            <!-- Pending: Bisa Proses atau Tolak -->
                                            <form action="{{ route('admin.reports.update-status', $report->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="process">
                                                <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-xs font-bold rounded-lg hover:bg-blue-700 transition shadow-sm flex items-center gap-1" title="Proses Laporan">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                                    Proses
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.reports.update-status', $report->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition tooltip" title="Tolak Laporan">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                                </button>
                                            </form>

                                        @elseif($report->status == 'process')
                                            <!-- Process: Bisa Selesaikan -->
                                            <form action="{{ route('admin.reports.update-status', $report->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status" value="done">
                                                <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-xs font-bold rounded-lg hover:bg-green-700 transition shadow-sm flex items-center gap-1" title="Tandai Selesai">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                    Selesaikan
                                                </button>
                                            </form>

                                        @elseif($report->status == 'done' || $report->status == 'rejected')
                                            <!-- Selesai/Ditolak: Bisa Hapus (DENGAN MODAL) -->
                                            <!-- Kita tidak pakai Form langsung, tapi panggil fungsi AlpineJS -->
                                            <button type="button" 
                                                    @click="showDeleteModal = true; deleteAction = '{{ route('admin.reports.destroy', $report->id) }}'"
                                                    class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition tooltip" 
                                                    title="Hapus Permanen">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                        </div>
                                        <p class="text-lg font-semibold text-gray-600">Belum ada laporan</p>
                                        <p class="text-sm text-gray-400 mt-1">Daftar laporan yang masuk akan muncul di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL KONFIRMASI HAPUS -->
        <div x-show="showDeleteModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-75 backdrop-blur-sm"
             style="display: none;">
            
            <div @click.away="showDeleteModal = false" class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl transform transition-all">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Laporan?</h3>
                    <p class="text-gray-500 mb-6 text-sm">Tindakan ini tidak dapat dibatalkan. Data laporan akan dihapus permanen dari sistem.</p>
                    
                    <div class="flex gap-3 justify-center">
                        <button @click="showDeleteModal = false" class="px-5 py-2.5 rounded-xl bg-gray-100 text-gray-700 font-bold hover:bg-gray-200 transition-colors text-sm">
                            Batal
                        </button>
                        
                        <form :action="deleteAction" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 text-white font-bold hover:bg-red-700 transition-colors shadow-lg shadow-red-200 text-sm">
                                Ya, Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-admin-layout>