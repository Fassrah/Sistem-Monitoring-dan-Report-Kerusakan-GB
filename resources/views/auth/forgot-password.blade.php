<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMART-GB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#001744] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        
        <!-- HEADER LOGO -->
        <div class="text-center mb-8">
            <div class="flex justify-center items-center gap-3 mb-2">
                <!-- Ganti src dengan logo Anda -->
                <img src="{{ asset('images/Logo Universitas Bengkulu.png') }}" alt="Logo UNIB" class="w-[4rem] h-[4rem] object-contain"> 
                <div class="text-left">
                    <h1 class="text-4xl  font-serif text-white tracking-wide">SMART-GB</h1>
                    <p class="text-white text-[0.89rem]  font-serif tracking-wider">UNIVERSITAS BENGKULU</p>
                </div>
            </div>
        </div>

        <!-- KARTU PUTIH -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-8">
                
                <h2 class="text-2xl font-bold text-[#001744] mb-2 text-center">Lupa Kata Sandi?</h2>
                <p class="text-gray-500 text-sm text-center mb-6">
                    Masukkan alamat email yang Anda gunakan saat mendaftar, dan kami akan mengirimkan tautan untuk mereset kata sandi Anda.
                </p>

                <!-- Session Status (Pesan Sukses jika email terkirim) -->
                @if (session('status'))
                    <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 text-sm rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#001744] focus:border-transparent transition placeholder-gray-400 text-gray-900" 
                                placeholder="contoh@gmail.com">
                        </div>
                    </div>

                    <!-- Tombol Kirim -->
                    <button type="submit" class="w-full bg-[#001744] hover:bg-blue-900 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl transition duration-300 transform hover:-translate-y-1 flex justify-center items-center">
                        Kirim Tautan Reset
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                    </button>
                </form>
            </div>
            
            <!-- Footer Kembali ke Login -->
            <div class="bg-gray-50 px-8 py-4 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-600">
                    Ingat kata sandi? 
                    <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-900 transition">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center mt-8 text-white/50 text-xs">
            &copy; {{ date('Y') }} Universitas Bengkulu. All rights reserved.
        </div>

    </div>
</body>
</html>