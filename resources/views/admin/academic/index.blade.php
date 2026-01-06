<x-admin-layout>
    <div class="p-12" x-data="{ activeTab: 'periode' }">
        
        <h2 class="text-3xl font-bold text-[#001744] mb-6 border-l-4 border-yellow-400 pl-4">
            Manajemen Data Akademik
        </h2>

        <div class="flex space-x-2 border-b border-gray-200 mb-6 overflow-x-auto">
            <button @click="activeTab = 'periode'" :class="{ 'border-b-2 border-[#001744] text-[#001744] font-bold': activeTab === 'periode', 'text-gray-500': activeTab !== 'periode' }" class="py-2 px-4 transition hover:text-[#001744] whitespace-nowrap">Periode Akademik</button>
            <button @click="activeTab = 'kelas'" :class="{ 'border-b-2 border-[#001744] text-[#001744] font-bold': activeTab === 'kelas', 'text-gray-500': activeTab !== 'kelas' }" class="py-2 px-4 transition hover:text-[#001744] whitespace-nowrap">Kelas</button>
            <button @click="activeTab = 'dosen'" :class="{ 'border-b-2 border-[#001744] text-[#001744] font-bold': activeTab === 'dosen', 'text-gray-500': activeTab !== 'dosen' }" class="py-2 px-4 transition hover:text-[#001744] whitespace-nowrap">Dosen</button>
            <button @click="activeTab = 'matkul'" :class="{ 'border-b-2 border-[#001744] text-[#001744] font-bold': activeTab === 'matkul', 'text-gray-500': activeTab !== 'matkul' }" class="py-2 px-4 transition hover:text-[#001744] whitespace-nowrap">Mata Kuliah</button>
            <button @click="activeTab = 'ruangan'" :class="{ 'border-b-2 border-[#001744] text-[#001744] font-bold': activeTab === 'ruangan', 'text-gray-500': activeTab !== 'ruangan' }" class="py-2 px-4 transition hover:text-[#001744] whitespace-nowrap">Ruangan</button>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">{{ session('success') }}</div>
        @endif

        @if (session('warning'))
            <div class="mb-6 p-4 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 rounded shadow-sm flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                {{ session('warning') }}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                <p class="font-bold">Gagal Menyimpan Data:</p>
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div x-show="activeTab === 'periode'" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4 text-[#001744]">Buat Periode Baru</h3>
                <form action="{{ route('admin.academic.period.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Nama Periode</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" placeholder="Contoh: 2025/2026 Ganjil" required>
                    </div>
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <div>
                            <label class="block text-sm text-gray-600">Mulai</label>
                            <input type="date" name="start_date" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-600">Selesai</label>
                            <input type="date" name="end_date" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-[#001744] text-white py-2 rounded-md hover:bg-blue-900 font-semibold">Simpan</button>
                </form>
            </div>
            <div class="md:col-span-2 bg-white rounded-xl shadow overflow-hidden border border-gray-100">
                <table class="min-w-full leading-normal">
                    <thead class="bg-gray-50 border-b">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Nama Periode</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Tanggal</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase">Status</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($periods as $p)
                        <tr>
                            <td class="px-5 py-4 text-sm font-bold text-gray-800">{{ $p->name }}</td>
                            <td class="px-5 py-4 text-sm text-gray-600">{{ $p->start_date }} - {{ $p->end_date }}</td>
                            <td class="px-5 py-4 text-center">
                                @if($p->is_active)
                                    <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 text-xs font-bold border border-green-200">AKTIF</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-500 text-xs border border-gray-200">Non-Aktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if(!$p->is_active)
                                    <form action="{{ route('admin.academic.period.activate', $p->id) }}" method="POST">
                                        @csrf
                                        <button class="text-blue-600 text-xs hover:underline font-bold">Aktifkan</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.academic.period.deactivate', $p->id) }}" method="POST">
                                        @csrf
                                        <button class="text-red-600 text-xs hover:underline font-bold">Non-aktifkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-5 py-4 text-center text-gray-500">Belum ada data periode.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="activeTab === 'kelas'" class="grid grid-cols-1 md:grid-cols-3 gap-6" style="display: none;">
            
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4 text-[#001744]">Tambah Master Kelas</h3>
                <form action="{{ route('admin.academic.class.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Nama Kelas</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" placeholder="Contoh: TI-1A" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700">Tipe Semester</label>
                        <select name="semester_type" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required>
                            <option value="ganjil">Ganjil</option>
                            <option value="genap">Genap</option>
                        </select>
                        <p class="text-[10px] text-gray-500 mt-1.5 leading-tight">
                            Kelas ini akan muncul otomatis setiap semester tipe ini aktif.
                        </p>
                    </div>
                    
                    <button type="submit" class="w-full bg-[#001744] text-white py-2 rounded-md hover:bg-blue-900 font-semibold">Simpan Kelas</button>
                </form>
            </div>

            <div class="md:col-span-2 bg-white rounded-xl shadow overflow-hidden border border-gray-100">
                
                <div class="p-4 border-b border-gray-100 bg-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
                    
                    <div class="flex items-center gap-4">
                        <h3 class="font-bold text-gray-700 text-sm uppercase tracking-wide">
                            Daftar Kelas
                        </h3>
                        
                        <div class="flex bg-white border border-gray-200 rounded-lg p-1 shadow-sm">
                            <a href="{{ route('admin.academic.index', ['view_type' => 'ganjil']) }}" 
                               class="px-4 py-1.5 text-xs font-bold rounded-md transition-all {{ $currentType == 'ganjil' ? 'bg-[#001744] text-white shadow' : 'text-gray-500 hover:bg-gray-100' }}">
                                Ganjil
                            </a>
                            <a href="{{ route('admin.academic.index', ['view_type' => 'genap']) }}" 
                               class="px-4 py-1.5 text-xs font-bold rounded-md transition-all {{ $currentType == 'genap' ? 'bg-[#001744] text-white shadow' : 'text-gray-500 hover:bg-gray-100' }}">
                                Genap
                            </a>
                        </div>
                    </div>

                    @if(isset($activePeriod))
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full border border-blue-200">
                            Periode Aktif: {{ $activePeriod->name }}
                        </span>
                    @endif
                </div>

<div class="overflow-y-auto max-h-[400px]">
                    <table class="min-w-full leading-normal">
                        <thead class="bg-white border-b sticky top-0 z-10 shadow-sm">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase bg-gray-50">Nama Kelas</th>
                                <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase bg-gray-50">Tipe</th>
                                <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase bg-gray-50">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($classes as $c)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-3 text-sm font-bold text-[#001744]">{{ $c->name }}</td>
                                <td class="px-6 py-3">
                                    <span class="px-2 py-1 rounded text-xs font-bold {{ $c->semester_type == 'ganjil' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ ucfirst($c->semester_type) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-right">
                                    <button type="button" 
                                        onclick="openDeleteModal('{{ route('admin.academic.class.destroy', $c->id) }}', '{{ $c->name }}')"
                                        class="text-gray-400 hover:text-red-600 bg-transparent hover:bg-red-50 p-2 rounded-lg transition-all duration-200" 
                                        title="Hapus Kelas">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-gray-500 italic">
                                    Belum ada data kelas.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'dosen'" class="grid grid-cols-1 md:grid-cols-3 gap-6" style="display: none;">
             <div class="bg-white p-6 rounded-xl shadow border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4 text-[#001744]">Tambah Dosen</h3>
                <form action="{{ route('admin.academic.lecturer.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">NIP / NIDN</label>
                        <input type="text" name="nip" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required value="{{ old('nip') }}">
                        @error('nip') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Nama Lengkap (Gelar)</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required value="{{ old('name') }}">
                    </div>
                    <button type="submit" class="w-full bg-[#001744] text-white py-2 rounded-md hover:bg-blue-900 font-semibold">Simpan</button>
                </form>
            </div>
             <div class="md:col-span-2 bg-white rounded-xl shadow overflow-hidden border border-gray-100">
                <div class="overflow-y-auto max-h-96">
                    <table class="min-w-full leading-normal">
                        <thead class="bg-gray-50 border-b sticky top-0">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">NIP</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Nama</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($lecturers as $l)
                            <tr>
                                <td class="px-5 py-3 text-sm font-bold text-gray-600">{{ $l->nip }}</td>
                                <td class="px-5 py-3 text-sm text-gray-800">{{ $l->name }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="2" class="px-5 py-4 text-center text-gray-500">Belum ada data dosen.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'matkul'" class="grid grid-cols-1 md:grid-cols-3 gap-6" style="display: none;">
            
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4 text-[#001744]">Tambah Mata Kuliah</h3>
                
                @if($activePeriod)
                    <div class="mb-4 p-3 bg-blue-50 border border-blue-100 rounded text-sm text-blue-800">
                        Periode Aktif: <strong>{{ $activePeriod->name }}</strong>
                        <br>
                    </div>
                @endif

                <form action="{{ route('admin.academic.course.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Semester</label>
                        <select name="semester" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required>
                            <option value="" disabled selected>-- Pilih Semester --</option>
                            @foreach($allowedSemesters as $sem)
                                <option value="{{ $sem }}">Semester {{ $sem }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Kode Mata Kuliah</label>
                        <input type="text" name="code" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" placeholder="Contoh: MKU-105" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Nama Mata Kuliah</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" placeholder="Contoh: Bahasa Inggris" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">SKS</label>
                        <input type="number" name="sks" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" required>
                    </div>
                    <button type="submit" class="w-full bg-[#001744] text-white py-2 rounded-md hover:bg-blue-900 font-semibold">Simpan</button>
                </form>
            </div>

            <div class="md:col-span-2 bg-white rounded-xl shadow overflow-hidden border border-gray-100 h-fit">
                
                <div class="overflow-y-auto max-h-[600px]"> 
                    
                    <table class="min-w-full leading-normal">
                        <thead class="bg-gray-50 border-b sticky top-0 z-10 shadow-sm">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase bg-gray-50">Smt</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase bg-gray-50">Kode</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase bg-gray-50">Nama Mata Kuliah</th>
                                <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase bg-gray-50">SKS</th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-gray-200">
                            @forelse($courses as $c)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-3">
                                    <span class="px-2 py-1 text-xs font-bold rounded bg-gray-100 text-gray-700 border border-gray-200">
                                        {{ $c->semester }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-sm font-bold text-[#001744]">{{ $c->code }}</td>
                                <td class="px-5 py-3 text-sm text-gray-800">{{ $c->name }}</td>
                                <td class="px-5 py-3 text-center text-sm text-gray-600">{{ $c->sks }}</td>
                            </tr>
                            @empty
                                <tr><td colspan="4" class="p-10 text-center text-gray-500">Belum ada data matkul.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'ruangan'" class="grid grid-cols-1 md:grid-cols-3 gap-6" style="display: none;">
             <div class="bg-white p-6 rounded-xl shadow border border-gray-100 h-fit">
                <h3 class="font-bold text-lg mb-4 text-[#001744]">Tambah Ruangan</h3>
                <form action="{{ route('admin.academic.room.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Nama Ruangan</label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" placeholder="Contoh: RK1.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-bold text-gray-700">Lokasi</label>
                        <input type="text" name="location" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744] focus:border-[#001744]" placeholder="Contoh: GBV, Lantai 1" required>
                    </div>
                    <button type="submit" class="w-full bg-[#001744] text-white py-2 rounded-md hover:bg-blue-900 font-semibold">Simpan</button>
                </form>
            </div>
            <div class="md:col-span-2 bg-white rounded-xl shadow overflow-hidden border border-gray-100">
                <div class="overflow-y-auto max-h-96">
                    <table class="min-w-full leading-normal">
                        <thead class="bg-gray-50 border-b sticky top-0">
                            <tr>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Nama Ruangan</th>
                                <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Lokasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($rooms as $r)
                            <tr>
                                <td class="px-5 py-3 text-sm font-bold text-[#001744]">{{ $r->name }}</td>
                                <td class="px-5 py-3 text-sm text-gray-800">{{ $r->location ?: '-' }}</td>
                            </tr>
                            @empty
                                <tr><td colspan="3" class="p-5 text-center text-gray-500">Belum ada data ruangan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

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
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Hapus Data Kelas?</h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus kelas ini?</p>
                                
                                <div class="mt-4 bg-red-50 p-4 border border-red-100 rounded-lg">
                                    <p class="text-sm text-gray-600">Nama Kelas:</p>
                                    <p class="text-lg font-bold text-gray-900 mt-1" id="modalClassName">...</p>
                                </div>
                                <p class="text-xs text-red-500 mt-3 italic">* Data yang dihapus tidak dapat dikembalikan.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <form id="deleteForm" action="" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition">Ya, Hapus</button>
                    </form>
                    <button type="button" onclick="closeDeleteModal()" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openDeleteModal(actionUrl, className) {
            document.getElementById('deleteForm').action = actionUrl;
            document.getElementById('modalClassName').innerText = className;
            document.getElementById('deleteModal').classList.remove('hidden');
        }
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }
        document.addEventListener('keydown', function(e) { if (e.key === "Escape") closeDeleteModal(); });
    </script>

</x-admin-layout>