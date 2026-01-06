<x-app-layout>
    <div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden bg-gray-50">
        
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10">
            <div class="absolute top-[20%] left-[20%] w-72 h-72 bg-blue-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
            <div class="absolute top-[20%] right-[20%] w-72 h-72 bg-yellow-300/20 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
        </div>

        <div class="max-w-md w-full bg-white p-8 rounded-2xl shadow-xl border border-gray-100 text-center relative z-10">
            
            <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-yellow-50 mb-6 relative">
                <span class="absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-20 animate-ping"></span>
                <svg class="h-10 w-10 text-yellow-600 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-2">
                Verifikasi Sedang Diproses
            </h2>
            
            <p class="text-gray-500 text-sm mb-6 leading-relaxed">
                Terima kasih telah memperbarui data. Admin kami sedang memvalidasi <strong>KRS</strong> dan <strong>Kelas</strong> yang Anda ajukan.
            </p>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 mb-8 text-left flex items-start">
                <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <div class="text-xs text-blue-800">
                    <span class="font-bold block mb-1">Apa yang harus saya lakukan?</span>
                    Silakan cek kembali secara berkala. Anda akan otomatis masuk ke Dashboard setelah disetujui.
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full inline-flex justify-center items-center py-3 px-4 border border-gray-300 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all group">
                    <svg class="w-4 h-4 mr-2 text-gray-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="group-hover:text-gray-900">Keluar (Logout)</span>
                </button>
            </form>

            <div class="mt-6 border-t border-gray-100 pt-4">
                <p class="text-xs text-gray-400">SMART-GB Universitas Bengkulu</p>
            </div>
        </div>
    </div>
</x-app-layout>