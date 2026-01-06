<x-admin-layout>
    <div class="p-12">
        
        <!-- JUDUL HALAMAN -->
        <h2 class="text-3xl font-bold text-[#001744] mb-8 border-l-4 border-yellow-400 pl-4">
            Kehadiran Dosen
        </h2>

        <!-- NOTIFIKASI SUKSES -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center transition-all duration-500">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <div>
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- FITUR SEARCH & FILTER (BARU) -->
        <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
            
            <!-- Form Pencarian -->
            <form action="{{ route('admin.monitoring.index') }}" method="GET" class="w-full md:w-1/2 relative">
                <!-- Pertahankan nilai sort jika user sedang mengurutkan data -->
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif

                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Cari mata kuliah atau dosen..." 
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </form>

            <!-- Dropdown Sortir -->
            <form action="{{ route('admin.monitoring.index') }}" method="GET" class="w-full md:w-auto">
                @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif

                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500 font-medium">Filter:</span>
                    <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-lg py-2 pl-3 pr-8 text-sm focus:ring-blue-500 focus:border-blue-500 cursor-pointer bg-white">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="tgl_desc" {{ request('sort') == 'tgl_desc' ? 'selected' : '' }}>Tgl Mengajar (Terbaru)</option>
                        <option value="tgl_asc" {{ request('sort') == 'tgl_asc' ? 'selected' : '' }}>Tgl Mengajar (Terlama)</option>
                        <option value="hadir" {{ request('sort') == 'hadir' ? 'selected' : '' }}>Hanya Yang Hadir</option>
                        <option value="tidak_hadir" {{ request('sort') == 'tidak_hadir' ? 'selected' : '' }}>Hanya Yang Tidak Hadir</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- LOGIKA UTAMA: Cek Data -->
        @if($attendances->count() > 0)
        
            <!-- TAMPILAN JIKA ADA DATA (TABEL) -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-[#001744] text-white">
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Mata Kuliah</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Nama Dosen</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Tanggal Lapor</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Status Kehadiran</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($attendances as $data)
                            <tr class="hover:bg-blue-50 transition-colors duration-150 bg-white">
                                <!-- FIX: Mengakses melalui relasi schedule->course->name -->
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $data->schedule->course->name ?? 'N/A' }}
                                    <div class="text-xs text-gray-500 mt-1">Kelas: {{ $data->schedule->studyClass->name ?? '-' }}</div>
                                </td>
                                <!-- FIX: Mengakses melalui relasi schedule->lecturer->name -->
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $data->schedule->lecturer->name ?? 'N/A' }}
                                    <div class="text-xs text-gray-500 mt-1">Oleh Komti: {{ $data->user->name ?? 'N/A' }}</div>
                                </td>
                                <!-- FIX: Menggunakan created_at (Tanggal Lapor) -->
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $data->created_at->translatedFormat('d F Y') }}
                                    <div class="text-xs text-gray-400 mt-1">{{ $data->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @php
                                        $statusClass = [
                                            'Hadir' => 'bg-green-100 text-green-800',
                                            'Tidak Hadir' => 'bg-red-100 text-red-800',
                                            'Reschedule' => 'bg-yellow-100 text-yellow-800',
                                        ][$data->status] ?? 'bg-gray-100 text-gray-800';
                                    @endphp
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                        {{ $data->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <button type="button" 
                                        onclick="openDeleteModal('{{ route('admin.monitoring.destroy', $data->id) }}', '{{ $data->schedule->course->name ?? '' }}', '{{ $data->schedule->lecturer->name ?? '' }}')"
                                        class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-4 py-1.5 rounded-md text-xs font-semibold transition duration-200 shadow-sm border border-red-100">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination (Jika Anda menggunakan paginate(20) di Controller) -->
                <div class="p-4 border-t border-gray-100 bg-gray-50">
                    {{ $attendances->links() }}
                </div>
            </div>

        @else

            <!-- TAMPILAN JIKA KOSONG / TIDAK ADA HASIL SEARCH -->
            <div class="bg-white rounded-xl shadow-lg p-12 flex flex-col items-center justify-center text-center border border-gray-100 min-h-[400px]">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                
                <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Data Ditemukan</h3>
                <p class="text-gray-500 max-w-md mx-auto">
                    @if(request('search'))
                        Tidak ada data kehadiran yang cocok dengan pencarian "<span class="font-bold">{{ request('search') }}</span>".
                    @else
                        Saat ini belum ada data kehadiran dosen yang tercatat di sistem. Data akan muncul di sini setelah dosen mengisi kehadiran.
                    @endif
                </p>
                @if(request('search'))
                    <a href="{{ route('admin.monitoring.index') }}" class="mt-4 text-blue-600 hover:underline font-semibold">Reset Pencarian</a>
                @endif
            </div>

        @endif
    </div>

    <!-- MODAL HAPUS (Pastikan sudah terintegrasi) -->
    <div id="deleteModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeDeleteModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-200">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Hapus Data Monitoring?</h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus data ini?</p>
                                <div class="mt-4 bg-red-50 p-3 rounded-lg border border-red-100">
                                    <p class="text-sm text-gray-700">Mata Kuliah: <span id="modalMatkul" class="font-bold text-gray-900">...</span></p>
                                    <p class="text-sm text-gray-700 mt-1">Dosen: <span id="modalDosen" class="font-bold text-gray-900">...</span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <form id="deleteForm" action="" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition">Ya, Hapus</button>
                    </form>
                    <button type="button" onclick="closeDeleteModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(actionUrl, matkul, dosen) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('modalMatkul').innerText = matkul;
            document.getElementById('modalDosen').innerText = dosen;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
        document.addEventListener('keydown', function(e) { if (e.key === "Escape") closeDeleteModal(); });
    </script>
</x-admin-layout>