<x-app-layout>
    <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden bg-gray-100">
        
        <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-2xl shadow-xl border border-gray-200">
            
            <div class="text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 mb-4 animate-bounce">
                    <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Update Semester</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Periode Akademik Baru: <span class="font-bold text-blue-600">{{ $activePeriod->name ?? 'Terbaru' }}</span>
                </p>
                <div class="mt-4 bg-yellow-50 border-l-4 border-yellow-400 p-4 text-left rounded-r-lg">
                    <p class="text-sm text-yellow-700">
                        Mohon perbarui <strong>Kelas</strong> dan upload <strong>KRS terbaru</strong> untuk melanjutkan akses.
                    </p>
                </div>
            </div>

            <form class="mt-8 space-y-6" action="{{ route('user.semester.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div>
                    <label for="study_class_id" class="block text-sm font-medium text-gray-700 mb-1">Kelas Saat Ini</label>
                    <div class="relative">
                        <select id="study_class_id" name="study_class_id" required class="block w-full pl-3 pr-10 py-3 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-lg shadow-sm transition">
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ auth()->user()->study_class_id == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Upload KRS Baru</label>
                    
                    <div id="upload-container" class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:bg-gray-50 transition relative overflow-hidden group">
                        
                        <div class="space-y-1 text-center relative z-10">
                            <svg id="icon-default" class="mx-auto h-12 w-12 text-gray-400 group-hover:text-gray-500 transition" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            
                            <svg id="icon-success" class="mx-auto h-12 w-12 text-green-500 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>

                            <div class="flex text-sm text-gray-600 justify-center mt-2">
                                <label for="krs_file" class="relative cursor-pointer rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                    <span id="file-label-text">Pilih File KRS</span>
                                    <input id="krs_file" name="krs_file" type="file" class="sr-only" required accept=".pdf,image/*">
                                </label>
                            </div>
                            <p id="file-instruction" class="text-xs text-gray-500 mt-1">PDF, JPG, PNG (Max 5MB)</p>
                        </div>

                        <div id="bg-success" class="absolute inset-0 bg-green-50 opacity-0 transition duration-300"></div>
                    </div>
                </div>

                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-md text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition transform hover:-translate-y-0.5">
                    Simpan & Ajukan Verifikasi
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('krs_file').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const container = document.getElementById('upload-container');
            const labelText = document.getElementById('file-label-text');
            const instruction = document.getElementById('file-instruction');
            const iconDefault = document.getElementById('icon-default');
            const iconSuccess = document.getElementById('icon-success');
            const bgSuccess = document.getElementById('bg-success');

            if (fileName) {
                // Ubah Teks jadi Nama File
                labelText.textContent = fileName;
                labelText.classList.remove('text-blue-600');
                labelText.classList.add('text-green-700', 'font-bold');
                
                // Ubah Instruksi jadi pesan sukses
                instruction.textContent = "File siap diupload!";
                instruction.classList.add('text-green-600');

                // Ubah Style Kotak
                container.classList.remove('border-gray-300', 'border-dashed');
                container.classList.add('border-green-500', 'border-solid');

                // Ganti Icon
                iconDefault.classList.add('hidden');
                iconSuccess.classList.remove('hidden');

                // Munculkan background hijau tipis
                bgSuccess.classList.remove('opacity-0');
            }
        });
    </script>
</x-app-layout>