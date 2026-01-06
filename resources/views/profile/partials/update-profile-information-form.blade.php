<section>
    <header>
        <h2 class="text-2xl font-bold text-gray-800">
            {{ __('Informasi Profil') }}
        </h2>
        <p class="mt-2 text-sm text-gray-500">
            {{ __("Perbarui foto, nama, dan alamat email akun Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    {{-- FORM UPDATE UTAMA --}}
    <form method="post" action="{{ route('profile.update') }}" class="mt-8 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <!-- FOTO PROFIL -->
        <div class="group">
            <label class="block text-sm font-bold text-gray-700 mb-4 ml-1">{{ __('Foto Profil') }}</label>
            <div class="flex items-start gap-6">
                <!-- Preview Foto -->
                <div class="relative flex-shrink-0">
                    @if($user->photo)
                        <img id="photo-preview" src="{{ asset('storage/' . $user->photo) }}" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg" alt="Foto Profil">
                    @else
                        <div id="photo-placeholder" class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white text-3xl font-bold border-4 border-white shadow-lg">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <img id="photo-preview" class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-lg hidden" alt="Preview">
                    @endif
                </div>

                <!-- Input File & Tombol Hapus -->
                <div class="flex-1 pt-2">
                    <input type="file" name="photo" id="photo" accept="image/*"
                        class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2.5 file:px-6
                        file:rounded-xl file:border-0
                        file:text-sm file:font-bold
                        file:bg-blue-50 file:text-blue-700
                        hover:file:bg-blue-100 cursor-pointer border border-dashed border-gray-300 rounded-xl p-2"
                        onchange="previewImage(event)">
                    
                    <div class="flex justify-between items-center mt-2">
                        <p class="text-xs text-gray-400">JPG, JPEG, PNG (Max. 2MB)</p>
                        
                        {{-- TOMBOL HAPUS FOTO (Hanya muncul jika ada foto) --}}
                        @if($user->photo)
                            <button form="delete-photo-form" type="submit" class="text-xs text-red-500 hover:text-red-700 font-bold flex items-center gap-1 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus Foto
                            </button>
                        @endif
                    </div>
                    
                    <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                </div>
            </div>
        </div>

        <!-- NAMA -->
        <div class="group">
            <label for="name" class="block text-sm font-bold text-gray-700 mb-2 ml-1">{{ __('Nama Lengkap') }}</label>
            <input id="name" name="name" type="text" class="block w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500 transition-all py-3 px-4 text-gray-800" 
                value="{{ old('name', $user->name) }}" required autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <!-- EMAIL -->
        <div class="group">
            <label for="email" class="block text-sm font-bold text-gray-700 mb-2 ml-1">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="block w-full rounded-xl border-gray-200 bg-gray-50 focus:bg-white focus:border-blue-500 focus:ring-blue-500 transition-all py-3 px-4 text-gray-800" 
                value="{{ old('email', $user->email) }}" required autocomplete="username" 
                data-original-email="{{ $user->email }}"
                onkeyup="checkEmailChange(this)" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 p-4 bg-yellow-50 rounded-xl border border-yellow-100">
                    <p class="text-sm text-gray-800">
                        {{ __('Email belum diverifikasi.') }}
                        <button form="send-verification" class="underline text-sm text-yellow-600 hover:text-yellow-800">
                            {{ __('Kirim ulang verifikasi.') }}
                        </button>
                    </p>
                </div>
            @endif
        </div>

        {{-- KONFIRMASI PASSWORD (HANYA MUNCUL JIKA EMAIL BERUBAH) --}}
        <div id="password-confirmation-box" class="group bg-yellow-50 p-4 rounded-xl border border-yellow-200 mt-6 hidden transition-all duration-300">
            <label for="confirm_password_profile" class="block text-sm font-bold text-yellow-800 mb-2 items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                {{ __('Konfirmasi Password Diperlukan') }}
            </label>
            <p class="text-xs text-yellow-700 mb-3">Anda mengubah alamat email. Demi keamanan, masukkan password Anda untuk menyimpan perubahan ini.</p>
            
            <input id="confirm_password_profile" name="password_confirmation_profile" type="password" 
                class="block w-full rounded-xl border-yellow-300 bg-white focus:border-yellow-500 focus:ring-yellow-500 transition-all py-3 px-4 text-gray-800" 
                placeholder="Password Anda saat ini" />
            <x-input-error class="mt-2" :messages="$errors->get('password_confirmation_profile')" />
        </div>

        <!-- Tombol Simpan -->
        <div class="flex items-center gap-4 pt-2">
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-500 border border-transparent rounded-xl font-bold text-xs text-white uppercase tracking-widest hover:from-blue-500 hover:to-blue-400 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg shadow-blue-500/30">
                {{ __('Simpan Perubahan') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 font-bold flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    {{ __('Tersimpan.') }}
                </p>
            @endif
        </div>
    </form>

    {{-- FORM TERSEMBUNYI UNTUK HAPUS FOTO --}}
    <form id="delete-photo-form" action="{{ route('profile.photo.destroy') }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // 1. Preview Foto
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('photo-preview');
                const placeholder = document.getElementById('photo-placeholder');
                
                if(preview) {
                    preview.src = reader.result;
                    preview.classList.remove('hidden');
                }
                if(placeholder) placeholder.classList.add('hidden');
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        // 2. Deteksi Perubahan Email
        function checkEmailChange(input) {
            const originalEmail = input.getAttribute('data-original-email');
            const currentEmail = input.value;
            const passwordBox = document.getElementById('password-confirmation-box');
            const passwordInput = document.getElementById('confirm_password_profile');

            if (currentEmail !== originalEmail) {
                passwordBox.classList.remove('hidden');
                passwordInput.required = true; 
            } else {
                passwordBox.classList.add('hidden');
                passwordInput.required = false; 
                passwordInput.value = ''; 
            }
        }
        
        document.addEventListener("DOMContentLoaded", function() {
            const emailInput = document.getElementById('email');
            if(emailInput) checkEmailChange(emailInput);
        });
    </script>
</section>