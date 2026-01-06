<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar Akun - SMART-GB</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900">
    
    <div class="min-h-screen flex flex-col items-center justify-center bg-[#001744]  font-sans py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        
        <!-- Dekorasi Latar Belakang -->
        <div class="absolute top-0 left-0 -mt-20 -ml-20 w-64 h-64 bg-yellow-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-64 h-64 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-20 w-64 h-64 bg-purple-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

        <!-- BRANDING -->
        <div class="w-full max-w-4xl mb-8 flex flex-col items-center text-center relative z-10">
            <div class="p-3">
                <img src="{{ asset('images/Logo Universitas Bengkulu.png') }}" alt="Logo" class="w-16 h-16 drop-shadow-lg">
            </div>
            <h1 class="text-3xl md:text-4xl font-serif tracking-wide text-white mb-1 drop-shadow-md">SMART-GB</h1>
            <p class="text-xs md:text-sm font-medium text-blue-200 uppercase tracking-[0.3em] mb-6">Universitas Bengkulu</p>
            <h2 class="text-xl md:text-2xl font-bold text-yellow-400">Pendaftaran Akun Baru</h2>
        </div>

        <!-- KARTU FORMULIR -->
        <div class="w-full max-w-4xl bg-white/95 backdrop-blur-xl shadow-2xl rounded-[2rem] overflow-hidden relative z-10 border border-white/50">
            <div class="p-6 sm:p-10 md:p-12">
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- GRID DATA UTAMA -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                        
                        <!-- Nama -->
                        <div class="group">
                            <x-input-label for="name" :value="__('Nama Lengkap')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <input id="name" class="block w-full pl-12 pr-4 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#001744] focus:ring-[#001744] transition-all text-gray-800 text-sm font-medium placeholder-gray-400" type="text" name="name" :value="old('name')" required autofocus placeholder="Masukkan nama..."/>
                            </div>
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Username/NPM -->
                        <div class="group">
                            <x-input-label for="username" :value="__('Username (NPM)')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                </div>
                                <input id="username" class="block w-full pl-12 pr-4 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#001744] focus:ring-[#001744] transition-all text-gray-800 text-sm font-medium placeholder-gray-400" type="text" name="username" :value="old('username')" required placeholder="Masukkan username..."/>
                            </div>
                            <x-input-error :messages="$errors->get('username')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div class="group">
                            <x-input-label for="email" :value="__('Alamat Email')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                                <input id="email" class="block w-full pl-12 pr-4 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#001744] focus:ring-[#001744] transition-all text-gray-800 text-sm font-medium placeholder-gray-400" type="email" name="email" :value="old('email')" required placeholder="Masukkan email..."/>
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="group">
                            <x-input-label for="password" :value="__('Kata Sandi')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                                </div>
                                <input id="password" class="block w-full pl-12 pr-12 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#001744] focus:ring-[#001744] transition-all text-gray-800 text-sm font-medium placeholder-gray-400" type="password" name="password" required placeholder="Masukkan kata sandi..."/>
                                <button type="button" onclick="togglePassword('password')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-[#001744] focus:outline-none">
                                    <svg id="eye-open-password" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg id="eye-closed-password" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Ulangi Password -->
                        <div class="group">
                            <x-input-label for="password_confirmation" :value="__('Ulangi Kata Sandi')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <input id="password_confirmation" class="block w-full pl-12 pr-12 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-[#001744] focus:ring-[#001744] transition-all text-gray-800 text-sm font-medium placeholder-gray-400" type="password" name="password_confirmation" required placeholder="Masukkan ulang kata sandi..."/>
                                <button type="button" onclick="togglePassword('password_confirmation')" class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400 hover:text-[#001744] focus:outline-none">
                                    <svg id="eye-open-password_confirmation" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg id="eye-closed-password_confirmation" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Foto KTM -->
                        <div class="group">
                            <x-input-label for="ktm_picture" :value="__('Foto KTM')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                            <div class="relative">
                                <input id="ktm_picture" class="block w-full text-sm text-gray-500 border border-gray-200 rounded-xl cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-3.5 file:px-6 file:rounded-l-xl file:border-0 file:text-sm file:font-bold file:bg-[#001744] file:text-white hover:file:bg-blue-900 transition-colors" type="file" name="ktm_picture" accept="image/*" required />
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1.5 ml-1 font-medium">Format: JPG, PNG (Max. 5MB)</p>
                            <x-input-error :messages="$errors->get('ktm_picture')" class="mt-2" />
                        </div>
                    </div> 

                    <!-- SEPARATOR MEWAH -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center" aria-hidden="true">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center">
                            <span class="bg-white px-4 text-xs font-bold text-gray-400 uppercase tracking-wider">Opsi Tambahan</span>
                        </div>
                    </div>

                    <!-- BAGIAN KOMTI -->
                    <div class="p-1 bg-gradient-to-r from-blue-100 via-blue-50 to-blue-100 rounded-2xl mb-8 shadow-inner">
                        <div class="bg-white p-6 rounded-xl border border-blue-50">
                            <div class="flex items-start">
                                <div class="flex items-center h-6">
                                    <input id="is_komti" name="is_komti" type="checkbox" value="1" class="w-5 h-5 border-gray-300 rounded bg-gray-50 focus:ring-3 focus:ring-[#001744]" onchange="toggleKomtiFields()">
                                </div>
                                <label for="is_komti" class="ms-3 cursor-pointer select-none">
                                    <span class="text-base font-bold text-[#001744] block mb-0.5">Daftar sebagai Komti</span>
                                    <span class="text-sm text-gray-500 leading-snug block">Centang ini jika Anda adalah penanggung jawab kelas.</span>
                                </label>
                            </div>

                            <!-- Form Tambahan Komti -->
                            <div id="komti-fields" class="hidden mt-6 pt-6 border-t border-gray-100 transition-all duration-500 ease-in-out">
                                
                                <!-- Info Periode -->
                                <div class="mb-6 p-4 bg-blue-50/80 rounded-xl border border-blue-100 flex items-center gap-4 text-sm text-blue-800">
                                    <div class="p-2 bg-white rounded-full text-blue-600 shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    </div>
                                    <div>
                                        <span class="block text-[10px] text-blue-500 uppercase tracking-wider font-bold mb-0.5">Periode Akademik</span>
                                        <span class="font-bold text-base">Semester {{ $semesterType ?? 'Ganjil' }}</span>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Semester -->
                                    <div>
                                        <x-input-label for="semester" :value="__('Semester')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                                        <div class="relative">
                                            <select id="semester" name="semester" class="block w-full pl-4 pr-10 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white text-gray-700 focus:ring-[#001744] focus:border-[#001744] transition-all appearance-none font-medium">
                                                <option value="" disabled selected>Pilih Semester...</option>
                                                @php
                                                    $type = $semesterType ?? 'Ganjil'; 
                                                    $semesters = ($type == 'Ganjil') ? [1, 3, 5, 7] : [2, 4, 6, 8];
                                                @endphp
                                                @foreach($semesters as $sem)
                                                    <option value="{{ $sem }}" {{ old('semester') == $sem ? 'selected' : '' }}>Semester {{ $sem }}</option>
                                                @endforeach
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        </div>
                                        <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                                    </div>

                                    <!-- Kelas -->
                                    <div>
                                        <x-input-label for="kelas" :value="__('Kelas')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                                        <div class="relative">
                                            <select id="kelas" name="kelas" class="block w-full pl-4 pr-10 py-3.5 rounded-xl border-gray-200 bg-gray-50 focus:bg-white text-gray-700 focus:ring-[#001744] focus:border-[#001744] transition-all appearance-none font-medium">
                                                <option value="" disabled selected>Pilih Kelas...</option>
                                                <option value="A" {{ old('kelas') == 'A' ? 'selected' : '' }}>Kelas A</option>
                                                <option value="B" {{ old('kelas') == 'B' ? 'selected' : '' }}>Kelas B</option>
                                            </select>
                                            <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-500">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                            </div>
                                        </div>
                                        <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
                                    </div>

                                    <!-- Upload KRS -->
                                    <div class="md:col-span-2">
                                        <x-input-label for="krs_file" :value="__('Upload Bukti KRS')" class="!text-gray-700 !font-bold mb-2 text-sm uppercase tracking-wide"/>
                                        <div class="relative">
                                            <input id="krs_file" class="block w-full text-sm text-gray-500 border border-gray-200 rounded-xl cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-3.5 file:px-6 file:rounded-l-xl file:border-0 file:text-sm file:font-bold file:bg-[#001744] file:text-white hover:file:bg-blue-900 transition-colors" type="file" name="krs_file" accept=".pdf,image/*" />
                                        </div>
                                        <p class="text-[10px] text-gray-400 mt-1.5 ml-1 font-medium">*Dokumen PDF/Gambar (Max 2MB) untuk verifikasi.</p>
                                        <x-input-error :messages="$errors->get('krs_file')" class="mt-2" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-4 pt-4 border-t border-gray-100"> 
                        <a href="{{ route('homepage') }}" class="w-full sm:w-auto text-center px-8 py-4 bg-white border-2 border-gray-200 rounded-xl font-bold text-sm text-gray-600 uppercase tracking-widest hover:bg-gray-50 hover:border-gray-300 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-gray-200 focus:ring-offset-2 transition-all duration-200">
                            {{ __('Batal') }}
                        </a>

                        <button type="submit" class="w-full sm:w-auto px-10 py-4 bg-[#001744] border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-widest hover:bg-blue-900 hover:shadow-lg hover:-translate-y-0.5 active:bg-blue-950 focus:outline-none focus:ring-2 focus:ring-[#001744] focus:ring-offset-2 transition-all duration-200 shadow-md shadow-blue-900/20">
                            {{ __('Daftar Sekarang') }}
                        </button>
                    </div>

                </form>
            </div>
            
            <!-- COPYRIGHT FOOTER -->
            <div class="text-center text-blue-200/60 text-xs font-medium mt-8 relative z-10 pb-8">
                &copy; {{ date('Y') }} SMART-GB Universitas Bengkulu
            </div>
        </div>
    </div>

    <!-- SCRIPT LOGIC -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            toggleKomtiFields();
        });

        function togglePassword(fieldId) {
            const input = document.getElementById(fieldId);
            const eyeOpen = document.getElementById('eye-open-' + fieldId);
            const eyeClosed = document.getElementById('eye-closed-' + fieldId);
            
            if (input.type === "password") {
                input.type = "text";
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = "password";
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }

        function toggleKomtiFields() {
            const checkbox = document.getElementById('is_komti');
            const fields = document.getElementById('komti-fields');
            
            // Input fields
            const semester = document.getElementById('semester');
            const kelas = document.getElementById('kelas');
            const krs = document.getElementById('krs_file');

            if (checkbox.checked) {
                fields.classList.remove('hidden');
                
                // Set required attributes
                semester.setAttribute('required', 'required');
                kelas.setAttribute('required', 'required');
                krs.setAttribute('required', 'required');
            } else {
                fields.classList.add('hidden');
                
                // Remove required attributes
                semester.removeAttribute('required');
                kelas.removeAttribute('required');
                krs.removeAttribute('required');
            }
        }
    </script>
</body>
</html>