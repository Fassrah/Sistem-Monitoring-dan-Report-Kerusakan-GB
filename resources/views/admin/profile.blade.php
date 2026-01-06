<x-admin-layout>
    <div class="p-12">
        
        <h2 class="text-3xl font-bold text-[#001744] mb-8 border-l-4 border-yellow-400 pl-4">
            Profile Saya
        </h2>

        <!-- Notifikasi Sukses -->
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                <div>
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- GRID LAYOUT -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- KOLOM KIRI: KARTU PROFIL -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden sticky top-8">
                    <!-- Header Biru -->
                    <div class="h-32 bg-[#001744] relative">
                        <div class="absolute -bottom-16 left-1/2 transform -translate-x-1/2">
                            <div class="w-32 h-32 rounded-full border-4 border-white bg-gray-200 flex items-center justify-center overflow-hidden shadow-lg group relative">
                                @if($user->profile_photo_path)
                                    <img src="{{ Storage::url($user->profile_photo_path) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-4xl font-bold text-gray-500">{{ substr($user->name, 0, 1) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-20 pb-8 px-6 text-center">
                        <h3 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                        <p class="text-[#001744] font-medium mb-4">Administrator</p>
                        
                        <div class="flex justify-center space-x-3 mb-6">
                            <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold">Aktif</span>
                            <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-semibold">Terverifikasi</span>
                        </div>

                        <div class="border-t border-gray-100 pt-6 text-left">
                            <div class="mb-4">
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Username/NPM</p>
                                <p class="text-gray-800  rounded mt-1">{{ $user->username }}</p>
                            </div>
                            
                            <div>
                                <p class="text-xs text-gray-400 uppercase font-bold tracking-wider">Alamat Email</p>
                                <p class="text-gray-800 mt-1 break-words">{{ $user->email }}</p>
                            </div>
                        </div>

                        <div class="mt-8">
                            <!-- Tombol Logout -->
                            <button type="button" onclick="openLogoutModal()" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow transition flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Keluar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: FORM GANTI FOTO -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 border-b pb-4">Pengaturan Profil</h3>
                    
                    <div class="mb-8 bg-blue-50 p-6 rounded-xl border border-blue-100">
                        <label class="block text-sm font-bold text-[#001744] mb-3">Ganti Foto Profil</label>
                        
                        <div class="flex items-center space-x-4">
                            <div class="shrink-0 relative group">
                                <!-- Preview Foto -->
                                @if($user->profile_photo_path)
                                    <img class="h-16 w-16 object-cover rounded-full border-2 border-white shadow-sm" src="{{ Storage::url($user->profile_photo_path) }}" alt="Foto saat ini" />
                                    
                                    <!-- TOMBOL HAPUS FOTO (Memicu Modal) -->
                                    <!-- PERBAIKAN: Tidak pakai form langsung, tapi panggil openDeleteModal() -->
                                    <button type="button" onclick="openDeleteModal()" class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 shadow-md transition transform hover:scale-110 focus:outline-none" title="Hapus Foto Profil">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                @else
                                    <div class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold text-xl border-2 border-white shadow-sm">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>

                            <!-- Form Upload Foto -->
                            <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <label class="block w-full">
                                    <span class="sr-only">Pilih foto profil</span>
                                    <input type="file" name="profile_photo" class="block w-full text-sm text-slate-500
                                      file:mr-4 file:py-2.5 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-bold
                                      file:bg-[#001744] file:text-white
                                      hover:file:bg-[#002266]
                                      file:cursor-pointer cursor-pointer
                                      bg-white rounded-lg border border-gray-200
                                    " required/>
                                </label>
                                
                                <div class="flex justify-between items-center mt-3">
                                    <p class="text-xs text-gray-500">* Format: JPG, PNG. Maksimal 2MB.</p>
                                    <button type="submit" class="px-4 py-2 bg-yellow-400 hover:bg-yellow-500 text-[#001744] font-bold rounded-lg shadow-sm transition text-xs transform hover:scale-105">
                                        Simpan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Info Data Diri (Readonly) -->
                    <div class="space-y-6 opacity-75">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Nama Lengkap</label>
                            <input type="text" value="{{ $user->name }}" disabled class="w-full rounded-lg border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Alamat Email</label>
                            <input type="text" value="{{ $user->email }}" disabled class="w-full rounded-lg border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-1">Username/NPM</label>
                            <input type="text" value="{{ $user->username }}" disabled class="w-full rounded-lg border-gray-200 bg-gray-100 text-gray-500 cursor-not-allowed shadow-sm">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL KONFIRMASI HAPUS FOTO                -->
    <!-- ========================================== -->
    <div id="deletePhotoModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            
            <!-- Overlay Background -->
            <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeDeleteModal()"></div>

            <!-- Spacer -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Konten Modal -->
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg w-full border border-gray-200">
                
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        
                        <!-- Icon Sampah Merah -->
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </div>
                        
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">
                                Hapus Foto Profil?
                            </h3>
                            <div class="mt-4">
                                <p class="text-sm text-gray-500">
                                    Apakah Anda yakin ingin menghapus foto profil Anda? Foto akan dihapus permanen dan kembali ke avatar inisial default.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <!-- Form Submit Penghapusan -->
                    <form action="{{ route('admin.profile.photo.delete') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm transition">
                            Ya, Hapus Foto
                        </button>
                    </form>

                    <button type="button" onclick="closeDeleteModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm transition">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT MODAL -->
    <script>
        function openDeleteModal() {
            document.getElementById('deletePhotoModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deletePhotoModal').classList.add('hidden');
        }

        // Tutup dengan tombol ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeDeleteModal();
            }
        });
    </script>

</x-admin-layout>