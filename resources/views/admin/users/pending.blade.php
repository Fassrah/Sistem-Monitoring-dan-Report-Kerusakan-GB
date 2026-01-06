<x-admin-layout>
    <div class="p-12">
        <h2 class="text-3xl font-bold text-[#001744] mb-8 border-l-4 border-yellow-400 pl-4">
            Verifikasi Pendaftar Baru
        </h2>

        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <div><p class="font-bold">Berhasil!</p><p>{{ session('success') }}</p></div>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                <div><p class="font-bold">Gagal!</p><p>{{ session('error') }}</p></div>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
            
            @if($users->isEmpty())
                <div class="text-center py-12 bg-white">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada antrean verifikasi</h3>
                    <p class="mt-1 text-sm text-gray-500">Semua pendaftar telah diproses.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full leading-normal">
                        <thead class="bg-[#001744] text-white">
                            <tr>
                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider">User Info</th>
                                <th class="px-5 py-4 text-left text-xs font-semibold uppercase tracking-wider">Data Pengajuan</th>
                                <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider">Foto KTM</th>
                                <th class="px-5 py-4 text-center text-xs font-semibold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($users as $user)
                            <tr class="hover:bg-blue-50 transition-colors duration-150">
                                <td class="px-5 py-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-800 font-bold">
                                                {{ substr($user->name, 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-bold text-gray-900">{{ $user->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $user->email }}</p>
                                            <p class="text-xs text-gray-500">NPM: {{ $user->username }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4">
                                    
                                    @php
                                        $role_text = $user->usertype === 'komti' ? 'Komti' : 'Mahasiswa/i';
                                        $role_color = $user->usertype === 'komti' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-600';
                                    @endphp
                                    
                                    <div class="mb-2">
                                        <span class="px-2 py-1 rounded-full text-xs font-bold {{ $role_color }}">
                                            {{ $role_text }}
                                        </span>
                                    </div>

                                    @if($user->study_class_id)
                                        <div class="text-sm mt-3 border-t pt-2 border-gray-100">
                                            <p class="text-xs text-gray-500 font-semibold mb-1">DATA PENGAJUAN:</p>
                                            
                                            <div class="mb-1">
                                                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-blue-100 text-blue-800">
                                                    {{ $user->studyClass->name ?? 'Kelas ?' }}
                                                </span>
                                                <span class="text-xs text-gray-500 ml-1">
                                                    ({{ $user->academicPeriod->name ?? '-' }})
                                                </span>
                                            </div>
                                            
                                            @if($user->krs_file)
                                                <a href="{{ Storage::url($user->krs_file) }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-xs flex items-center gap-1 font-medium mt-1">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    Lihat Bukti KRS
                                                </a>
                                            @else
                                                <span class="text-red-500 text-xs italic">File KRS Kosong</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs italic mt-2 block"></span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    @if($user->ktm_picture)
                                        <a href="{{ Storage::url($user->ktm_picture) }}" target="_blank" 
                                           class="inline-flex items-center px-3 py-1 bg-gray-100 text-gray-700 rounded-md text-xs font-medium hover:bg-gray-200 transition border border-gray-300">
                                            Lihat KTM
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs italic">Tidak ada</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <div class="flex justify-center space-x-2">
                                        <button type="button" 
                                            onclick="openApproveModal(
                                                '{{ route('admin.users.approve', $user->id) }}', 
                                                '{{ $user->name }}', 
                                                '{{ $user->username }}',
                                                '{{ $user->studyClass->name ?? 'N/A' }}',
                                                '{{ $role_text }}' // Menggunakan variabel $role_text
                                            )"
                                            class="bg-green-500 hover:bg-green-600 text-white font-bold py-1.5 px-3 rounded shadow hover:shadow-md text-xs transition duration-150 ease-in-out flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            Setuju
                                        </button>

                                        <button type="button" 
                                            onclick="openRejectModal('{{ route('admin.users.reject', $user->id) }}', '{{ $user->name }}', '{{ $user->username }}')"
                                            class="bg-red-500 hover:bg-red-600 text-white font-bold py-1.5 px-3 rounded shadow hover:shadow-md text-xs transition duration-150 ease-in-out flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div id="approveModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeApproveModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-200">
                <form id="approveForm" method="POST" action="">
                    @csrf
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Konfirmasi Verifikasi</h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 mb-4">Pastikan data KTM, KRS dan Kelas sudah sesuai. Anda akan menyetujui user ini:</p>
                                    
                                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm font-semibold text-gray-600">Nama:</span>
                                            <span id="approveName" class="text-sm text-gray-800 font-bold">...</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-semibold text-gray-600">NPM:</span>
                                            <span id="approveNpm" class="text-sm text-gray-800">...</span>
                                        </div>
                                        <div class="border-t border-gray-200 my-2 pt-2 flex justify-between">
                                            <span class="text-sm font-semibold text-gray-600">Peran Diajukan:</span>
                                            <span id="approveRole" class="text-sm font-bold text-yellow-600">...</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm font-semibold text-gray-600">Kelas Diajukan:</span>
                                            <span id="approveClass" class="text-sm text-blue-600 font-bold">...</span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm transition">
                            Ya, Verifikasi & Aktifkan
                        </button>
                        <button type="button" onclick="closeApproveModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="rejectModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeRejectModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-200">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Tolak Pengajuan</h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500">Apakah Anda yakin ingin menolak data pendaftar ini?</p>
                                <div class="mt-4 bg-red-50 p-3 rounded-lg border border-red-100">
                                    <p class="text-sm font-semibold text-red-800">Nama: <span id="modalUserName" class="font-normal text-gray-700">...</span></p>
                                    <p class="text-sm font-semibold text-red-800 mt-1">NPM: <span id="modalUserNpm" class="font-normal text-gray-700">...</span></p>
                                </div>
                                <p class="text-xs text-red-500 mt-3 italic">*User harus melakukan upload ulang data yang valid.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <form id="rejectForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition">Tolak Pengajuan</button>
                    </form>
                    <button type="button" onclick="closeRejectModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">Batal</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // LOGIC MODAL TOLAK
        function openRejectModal(actionUrl, userName, userNpm) {
            document.getElementById('rejectForm').action = actionUrl;
            document.getElementById('modalUserName').innerText = userName;
            document.getElementById('modalUserNpm').innerText = userNpm;
            document.getElementById('rejectModal').classList.remove('hidden');
        }
        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }

        // LOGIC MODAL SETUJU (Disederhanakan, tidak perlu input lagi)
        function openApproveModal(actionUrl, userName, userNpm, className, roleText) {
            document.getElementById('approveForm').action = actionUrl;
            document.getElementById('approveName').innerText = userName;
            document.getElementById('approveNpm').innerText = userNpm;
            document.getElementById('approveClass').innerText = className; 
            document.getElementById('approveRole').innerText = roleText; // New: Menampilkan role
            
            document.getElementById('approveModal').classList.remove('hidden');
        }
        function closeApproveModal() {
            document.getElementById('approveModal').classList.add('hidden');
        }

        // Tutup dengan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeRejectModal();
                closeApproveModal();
            }
        });
    </script>
</x-admin-layout>