<x-admin-layout>
    <div class="p-8 pt-12">

        <!-- HEADER: Judul & Tombol Kembali -->
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-[#001744] border-l-4 border-yellow-400 pl-4">
                Laporan: {{ $title }}
            </h2>

            <a href="{{ route('admin.reports.index') }}" class="text-gray-500 hover:text-[#001744] flex items-center transition font-medium">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali
            </a>
        </div>

        <!-- NOTIFIKASI SUKSES -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center">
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
            <form action="{{ route('admin.reports.show', $location) }}" method="GET" class="w-full md:w-1/2 relative">
                <!-- Pertahankan nilai sort jika user sedang mengurutkan data -->
                @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Cari nama barang atau ruangan..." 
                    class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </form>

            <!-- Dropdown Sortir -->
            <form action="{{ route('admin.reports.show', $location) }}" method="GET" class="w-full md:w-auto">
                @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500 font-medium">Urutkan:</span>
                    <select name="sort" onchange="this.form.submit()" class="border border-gray-300 rounded-lg py-2 pl-3 pr-8 text-sm focus:ring-blue-500 focus:border-blue-500 cursor-pointer bg-white">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                        <option value="a_z" {{ request('sort') == 'a_z' ? 'selected' : '' }}>Nama Barang (A-Z)</option>
                        <option value="z_a" {{ request('sort') == 'z_a' ? 'selected' : '' }}>Nama Barang (Z-A)</option>
                        <option value="jumlah_sedikit" {{ request('sort') == 'jumlah_sedikit' ? 'selected' : '' }}>Jumlah (Sedikit - Banyak)</option>
                        <option value="jumlah_banyak" {{ request('sort') == 'jumlah_banyak' ? 'selected' : '' }}>Jumlah (Banyak - Sedikit)</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- LOGIKA UTAMA: Cek Data -->
        @if($reports->count() > 0)

            <!-- TAMPILAN JIKA ADA DATA (TABEL) -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead>
                            <tr class="bg-[#001744] text-white">
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider w-1/6">Ruangan</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider w-1/6">Nama Barang</th>
                                <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider w-2/6">Keterangan</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider w-1/12">Jumlah</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider w-1/6">Bukti</th>
                                <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider w-1/6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($reports as $item)
                            <tr class="hover:bg-blue-50 transition-colors duration-150 bg-white">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $item->ruangan }}</td>

                                <td class="px-6 py-4 text-sm text-gray-700">{{ $item->barang }}</td>

                                <td class="px-6 py-4 text-sm text-gray-500 italic">"{{ $item->keterangan }}"</td>

                                <td class="px-6 py-4 text-center text-sm font-bold text-gray-900">{{ $item->jumlah }}</td>

                                <td class="px-6 py-4 text-center">
                                    @if($item->foto)
                                        <a href="{{ asset('storage/' . $item->foto) }}" target="_blank" class="text-blue-600 hover:text-blue-900 text-xs font-semibold bg-blue-50 px-3 py-1 rounded-full border border-blue-200 hover:bg-blue-100 transition">
                                            Lihat Foto
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs font-medium italic">
                                            Tidak Ada
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center">
                                    <button type="button" 
                                        onclick="openDeleteModal('{{ route('admin.reports.destroy', $item->id) }}', '{{ $item->barang }}', '{{ $item->ruangan }}')"
                                        class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-4 py-1.5 rounded-md text-xs font-semibold transition duration-200 shadow-sm border border-red-100">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

        @else

            <!-- TAMPILAN JIKA KOSONG (EMPTY STATE) -->
            <div class="bg-white rounded-xl shadow-lg p-12 flex flex-col items-center justify-center text-center border border-gray-100 min-h-[400px]">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Tidak Ada Laporan Ditemukan</h3>
                <p class="text-gray-500 max-w-md mx-auto">
                    @if(request('search'))
                        Tidak ada laporan yang cocok dengan pencarian "<span class="font-bold">{{ request('search') }}</span>".
                    @else
                        Belum ada laporan kerusakan yang masuk untuk lokasi <span class="font-bold text-gray-700">{{ $title }}</span> saat ini.
                    @endif
                </p>
                @if(request('search'))
                    <a href="{{ route('admin.reports.show', $location) }}" class="mt-4 text-blue-600 hover:underline font-semibold">Reset Pencarian</a>
                @endif
            </div>

        @endif
    </div>

    <!-- MODAL HAPUS -->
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
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Hapus Laporan?</h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus laporan kerusakan ini?</p>
                                <div class="mt-4 bg-red-50 p-3 rounded-lg border border-red-100">
                                    <p class="text-sm text-gray-700">Barang: <span id="modalBarang" class="font-bold text-gray-900">...</span></p>
                                    <p class="text-sm text-gray-700 mt-1">Ruangan: <span id="modalRuangan" class="font-bold text-gray-900">...</span></p>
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
        function openDeleteModal(actionUrl, barang, ruangan) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('modalBarang').innerText = barang;
            document.getElementById('modalRuangan').innerText = ruangan;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
        document.addEventListener('keydown', function(e) { if (e.key === "Escape") closeDeleteModal(); });
    </script>
</x-admin-layout>