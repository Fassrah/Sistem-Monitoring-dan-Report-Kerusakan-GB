<x-guest-layout>

    <!-- Header -->
    <div class="absolute top-0 left-0 right-0 w-full flex justify-between items-center p-6 sm:p-8 z-10">
        
        <div class="flex items-center">
            <x-application-logo class="w-[3.5rem] h-[3.5rem] fill-current mr-3" />
            <span class="text-white font-serif font-thin leading-tight">
                <span class="text-lg sm:text-3xl">SMART-GB</span><br>
                <span class="text-xs sm:text-[0.77rem]">UNIVERSITAS BENGKULU</span>
            </span>
        </div>

        @if (Route::is('homepage'))
            <div class="flex items-center space-x-2">
                <span class="text-xl text-white font-normal hidden sm:inline">
                    {{ __('Belum memiliki akun?') }}
                </span>
                <a href="{{ route('register') }}" 
                    class="inline-flex items-center px-6 py-3 sm:py-4 bg-[#FAED26] border border-transparent rounded-[3rem] font-semibold text-sm sm:text-base text-black uppercase tracking-widest hover:bg-yellow-400 focus:bg-yellow-400 active:bg-yellow-400 focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:ring-offset-2 transition ease-in-out duration-150">
                    {{ __('Daftar') }}
                </a>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 w-full overflow-hidden">

        <!-- Kolom Kiri (Teks) -->
        <div class="p-6 sm:p-12 flex flex-col justify-center items-start text-white text-center sm:text-left">
            <h1 class="text-white text-2xl sm:text-[46px] font-serif font-thin leading-snug">
                Laporan Kerusakan GB 5 <br> dan Laboratorium <br> Informatika serta <br> Monitoring Ruangan
            </h1>
        </div>

        <!-- Kolom Kanan (Form) -->
        <div class="flex items-center justify-center p-6 sm:p-16">

            <div class="w-full max-w-sm sm:max-w-xs relative">

                <!-- Dekorasi hanya muncul di desktop -->
                <div class="hidden sm:block absolute top-2 left-2 w-full h-full bg-[#ffffff] opacity-[70%] shadow-xl z-10"></div>
                <div class="hidden sm:block absolute top-[60px] left-[-770px] w-[0.7%] h-[70%] bg-[#FAED26] shadow-xl z-10"></div>
                <div class="hidden sm:block absolute top-[-30px] right-[450px] w-[0.5%] h-[120%] bg-[#FAED26] shadow-xl z-10"></div>
                
                <div class="w-full bg-white p-6 sm:p-8 text-black relative z-20 rounded-lg shadow">

                    <h2 class="text-3xl sm:text-5xl font-serif font-thin mb-6 sm:mb-8 text-center border-b pb-4 sm:pb-[50px]">
                        Login
                    </h2>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 shadow-sm">
                            <div class="flex">
                                <div class="py-1">
                                    <svg class="fill-current h-6 w-6 text-green-500 mr-4" viewBox="0 0 20 20">
                                        <path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM6.7 9.29L9 11.6l4.3-4.3 1.4 1.41L9 14.41l-3.7-3.7 1.4-1.42z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-bold">Berhasil!</p>
                                    <p class="text-sm">{{ session('status') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="w-full">
                        @csrf

                        <!-- Username -->
                        <div class="mb-4">
                            <label for="username" class="block text-sm font-bold text-gray-700 mb-2">
                                Username (NPM)
                            </label>
                            <x-text-input id="username"
                                class="block w-full text-sm placeholder-gray-300 border-gray-700 !bg-white !text-black rounded-md shadow-sm" 
                                type="text" 
                                name="username" 
                                :value="old('username')" 
                                placeholder="Masukkan NPM..." 
                                required 
                                autofocus 
                                autocomplete="username" />
                            <x-input-error :messages="$errors->get('username')" class="mt-2" />
                        </div>

                        <!-- Password -->
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                                Kata Sandi
                            </label>

                            <div class="relative">
                                <x-text-input id="password" 
                                    class="block w-full text-sm placeholder-gray-300 border-gray-700 !bg-white !text-black rounded-md shadow-sm pr-12" 
                                    type="password" 
                                    name="password" 
                                    placeholder="Masukkan kata sandi..." 
                                    required 
                                    autocomplete="current-password" />
                                
                                <!-- Tombol Mata -->
                                <button type="button" onclick="togglePassword('password')" 
                                    class="absolute inset-y-0 right-0 flex items-center justify-center w-1 px-5 cursor-pointer text-gray-400 hover:text-black transition focus:outline-none">

                                    <svg id="eye-open-password" class="h-6 w-6 shrink-0" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>

                                    <svg id="eye-closed-password" class="h-6 w-6 shrink-0 hidden" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l3.59 3.59m7.532 7.532l3.29 3.29" />
                                    </svg>

                                </button>

                            </div>

                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <!-- Tombol Masuk -->
                        <x-primary-button 
                            class="!bg-[#001744] !text-white hover:bg-[#232346] w-full justify-center py-3">
                            {{ __('Masuk') }}
                        </x-primary-button>

                        <!-- Lupa Password -->
                        <div class="mt-2 text-left">
                            @if (Route::has('password.request'))
                                <a class="text-xs text-indigo-600 hover:text-indigo-900 underline" 
                                    href="{{ route('password.request') }}">
                                    {{ __('Lupa password?') }}
                                </a>
                            @endif
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT -->
    <script>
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
    </script>

</x-guest-layout>
