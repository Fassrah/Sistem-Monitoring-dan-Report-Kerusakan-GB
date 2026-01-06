<x-admin-layout>
    <div class="p-12">
        <h2 class="text-3xl font-bold text-[#001744] mb-6 border-l-4 border-yellow-400 pl-4">
            Plotting Jadwal Kuliah
        </h2>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm font-bold">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                <ul class="list-disc list-inside text-sm">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
            </div>
        @endif

        <div class="bg-white p-6 rounded-xl shadow border border-gray-100 mb-8">
            <form action="{{ route('admin.schedules.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">1. Pilih Periode</label>
                    <select name="period_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744]" onchange="this.form.submit()">
                        <option value="">-- Pilih Periode --</option>
                        @foreach($periods as $p)
                            <option value="{{ $p->id }}" {{ $selectedPeriodId == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} {{ $p->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">2. Pilih Kelas</label>
                    <select name="class_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-[#001744]" onchange="this.form.submit()" {{ !$selectedPeriodId ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $selectedClassId == $c->id ? 'selected' : '' }}>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if($selectedClassId)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-1">
                    <div class="bg-white p-6 rounded-xl shadow border border-gray-100 sticky top-6">
                        <h3 class="font-bold text-lg mb-4 text-[#001744] border-b pb-2">Tambah Jadwal Baru</h3>
                        
                        <form action="{{ route('admin.schedules.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="academic_period_id" value="{{ $selectedPeriodId }}">
                            <input type="hidden" name="study_class_id" value="{{ $selectedClassId }}">

                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Mata Kuliah</label>
                                    <select name="course_id" class="w-full border-gray-300 rounded-md text-sm" required>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}">{{ $course->name }} ({{ $course->sks }} SKS)</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Dosen Pengampu</label>
                                    <select name="lecturer_id" class="w-full border-gray-300 rounded-md text-sm" required>
                                        @foreach($lecturers as $lecturer)
                                            <option value="{{ $lecturer->id }}">{{ $lecturer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Ruangan</label>
                                    <select name="room_id" class="w-full border-gray-300 rounded-md text-sm" required>
                                        @foreach($rooms as $room)
                                            <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->location }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="grid grid-cols-2 gap-2">
                                    <div class="col-span-2">
                                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Hari</label>
                                        <select name="day" class="w-full border-gray-300 rounded-md text-sm" required>
                                            <option value="Senin">Senin</option>
                                            <option value="Selasa">Selasa</option>
                                            <option value="Rabu">Rabu</option>
                                            <option value="Kamis">Kamis</option>
                                            <option value="Jumat">Jumat</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jam Mulai</label>
                                        <input type="time" name="start_time" class="w-full border-gray-300 rounded-md text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jam Selesai</label>
                                        <input type="time" name="end_time" class="w-full border-gray-300 rounded-md text-sm" required>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="w-full mt-6 bg-[#001744] hover:bg-blue-900 text-white font-bold py-2 px-4 rounded shadow transition transform hover:scale-[1.02]">
                                + Simpan Jadwal
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="lg:col-span-2" x-data="{ 
                    showEditModal: false,
                    showDeleteModal: false,
                    deleteId: null,
                    editData: { id: null, course_id: '', lecturer_id: '', room_id: '', day: '', start_time: '', end_time: '' },
                    
                    openEdit(schedule) {
                        this.editData = schedule;
                        // Format waktu agar sesuai input type=time (HH:mm)
                        this.editData.start_time = schedule.start_time.substring(0, 5); 
                        this.editData.end_time = schedule.end_time.substring(0, 5);
                        this.showEditModal = true;
                    },
                    
                    openDelete(id) {
                        this.deleteId = id;
                        this.showDeleteModal = true;
                    }
                }">
                    <div class="space-y-6">
                        @forelse($schedules as $day => $dailySchedules)
                            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-6 py-3 border-b border-gray-200 font-bold text-[#001744] flex justify-between items-center">
                                    <span>{{ $day }}</span>
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $dailySchedules->count() }} Matkul</span>
                                </div>
                                <div class="divide-y divide-gray-100">
                                    @foreach($dailySchedules as $s)
                                        <div class="p-4 hover:bg-blue-50 transition flex flex-col md:flex-row justify-between items-start md:items-center gap-4 group">
                                            
                                            <div class="flex items-center gap-4 min-w-[180px]">
                                                <div class="text-center bg-blue-50 p-2 rounded-lg border border-blue-100">
                                                    <div class="text-sm font-bold text-[#001744]">{{ \Carbon\Carbon::parse($s->start_time)->format('H:i') }}</div>
                                                    <div class="text-xs text-gray-500">-</div>
                                                    <div class="text-sm font-bold text-[#001744]">{{ \Carbon\Carbon::parse($s->end_time)->format('H:i') }}</div>
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800">{{ $s->room->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $s->room->location }}</div>
                                                </div>
                                            </div>

                                            <div class="flex-1">
                                                <h4 class="font-bold text-[#001744]">{{ $s->course->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ $s->lecturer->name }}</p>
                                                <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-0.5 rounded mt-1 inline-block">{{ $s->course->sks }} SKS</span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <button type="button" @click="openEdit({{ $s }})" class="p-2 bg-blue-50 text-blue-600 rounded hover:bg-blue-600 hover:text-white transition shadow-sm" title="Edit Jadwal">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                                </button>

                                                <button type="button" @click="openDelete({{ $s->id }})" class="p-2 bg-red-50 text-red-600 rounded hover:bg-red-600 hover:text-white transition shadow-sm" title="Hapus Jadwal">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="bg-white rounded-xl shadow p-8 text-center">
                                <h3 class="text-lg font-bold text-gray-800">Jadwal Masih Kosong</h3>
                                <p class="text-gray-500">Belum ada jadwal yang di-plotting untuk kelas ini.</p>
                            </div>
                        @endforelse
                    </div>

                    <div x-show="showEditModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        <div class="flex min-h-screen items-center justify-center px-4 pt-4 pb-20 text-center sm:p-0">
                            <div class="fixed inset-0 bg-gray-900 bg-opacity-80 transition-opacity" @click="showEditModal = false"></div>

                            <div class="relative inline-block transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg">
                                <form method="POST" :action="'{{ route('admin.schedules.index') }}/' + editData.id">
                                    @csrf @method('PUT')
                                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                        <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Edit Jadwal</h3>
                                        <div class="space-y-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Mata Kuliah</label>
                                                <select name="course_id" x-model="editData.course_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    @foreach($courses as $course) <option value="{{ $course->id }}">{{ $course->name }}</option> @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Dosen</label>
                                                <select name="lecturer_id" x-model="editData.lecturer_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    @foreach($lecturers as $lecturer) <option value="{{ $lecturer->id }}">{{ $lecturer->name }}</option> @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700">Ruangan</label>
                                                <select name="room_id" x-model="editData.room_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                                    @foreach($rooms as $room) <option value="{{ $room->id }}">{{ $room->name }}</option> @endforeach
                                                </select>
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700">Hari</label>
                                                    <select name="day" x-model="editData.day" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm">
                                                        <option value="Senin">Senin</option><option value="Selasa">Selasa</option><option value="Rabu">Rabu</option>
                                                        <option value="Kamis">Kamis</option><option value="Jumat">Jumat</option>
                                                    </select>
                                                </div>
                                                <div><label class="block text-sm font-medium text-gray-700">Mulai</label><input type="time" name="start_time" x-model="editData.start_time" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm"></div>
                                                <div><label class="block text-sm font-medium text-gray-700">Selesai</label><input type="time" name="end_time" x-model="editData.end_time" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm sm:text-sm"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#001744] text-base font-medium text-white hover:bg-blue-900 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">Simpan Perubahan</button>
                                        <button type="button" @click="showEditModal = false" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Batal</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div x-show="showDeleteModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" @click="showDeleteModal = false"></div>
                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-200">
                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                    <div class="sm:flex sm:items-start">
                                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </div>
                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Hapus Jadwal?</h3>
                                            <div class="mt-4">
                                                <p class="text-sm text-gray-500 mb-4">Apakah Anda yakin ingin menghapus jadwal ini?</p>
                                                <div class="bg-red-50 border border-red-100 rounded-lg p-4 text-left">
                                                    <p class="text-xs text-red-500 italic">* Data yang dihapus tidak dapat dikembalikan.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                                    <form method="POST" :action="'{{ route('admin.schedules.index') }}/' + deleteId">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-full inline-flex justify-center rounded-lg border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm transition">Ya, Hapus</button>
                                    </form>
                                    <button type="button" @click="showDeleteModal = false" class="mt-3 w-full inline-flex justify-center rounded-lg border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">Batal</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center border border-dashed border-gray-300">
                <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-[#001744]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800">Mulai Plotting Jadwal</h3>
                <p class="text-gray-500 max-w-md mx-auto mt-2">
                    Silakan pilih <strong>Periode Akademik</strong> dan <strong>Kelas/Rombel</strong> pada filter di atas untuk mulai menyusun jadwal kuliah.
                </p>
            </div>
        @endif

    </div>
</x-admin-layout>