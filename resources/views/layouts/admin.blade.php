<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>SMART-GB</title>
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Scrollbar tipis & rapi */
            ::-webkit-scrollbar { width: 6px; }
            ::-webkit-scrollbar-track { background: #f1f1f1; }
            ::-webkit-scrollbar-thumb { background: #888; border-radius: 3px; }
            ::-webkit-scrollbar-thumb:hover { background: #555; }
            
            /* Utility untuk menyembunyikan text dengan smooth */
            .sidebar-text { transition: opacity 0.2s, width 0.2s; white-space: nowrap; overflow: hidden; }
            .collapsed .sidebar-text { display: none; }
            
            /* Mengatur posisi icon saat collapsed agar tetap di tengah */
            .collapsed .menu-item { justify-content: center; padding-left: 0; padding-right: 0; }
            .collapsed .menu-icon { margin-right: 0; }

            /* Header padding fix */
            #sidebar.collapsed .sidebar-header { padding-left: 0; padding-right: 0; justify-content: center; }

            /* Cegah FOUC */
            .no-transition { transition: none !important; }

/* === LOGIKA BADGE === */
            /* Badge saat Sidebar Terbuka (Inline) */
            .badge-open { display: inline-flex; }
            
            /* Badge saat Sidebar Tertutup (Absolute) */
            .badge-collapsed { display: none; }

            /* Saat Sidebar Tertutup (Collapsed) */
            #sidebar.collapsed .badge-open { display: none; }
            #sidebar.collapsed .badge-collapsed { display: block; }
        </style>

        <!-- SCRIPT PRE-LOAD -->
        <script>
            (function() {
                const savedState = localStorage.getItem('sidebarState');
                if (savedState === 'closed') {
                    document.documentElement.classList.add('sidebar-closed-init');
                }
            })();
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-50">
        
        <div class="flex h-screen overflow-hidden">
            
            <!-- === BAGIAN SIDEBAR (KIRI) === -->
            <div id="sidebar" class="w-64 bg-[#001744] text-white flex-shrink-0 flex flex-col shadow-xl z-20 relative">
                
                <!-- HEADER SIDEBAR -->
                <div class="h-24 flex items-center justify-between px-6 border-b border-gray-700 bg-[#001030] sidebar-header">
                    <div class="flex items-center justify-center w-full overflow-hidden" id="logo-container">
                        <x-application-logo class="w-10 h-10 fill-current text-yellow-400 flex-shrink-0" />
                        <div class="flex flex-col ml-3 sidebar-text overflow-hidden">
                            <span class="text-2xl  font-serif text-white tracking-wide leading-tight">SMART-GB</span>
                            <span class="text-[9.5px] text-gray-400 font-serif uppercase tracking-wider">Universitas Bengkulu</span>
                        </div>
                    </div>
                </div>

                <!-- TOMBOL TOGGLE -->
                <button onclick="toggleSidebar()" id="toggleBtn" class="absolute -right-3 top-28 bg-yellow-400 text-[#001744] p-1.5 rounded-full shadow-lg hover:bg-yellow-300 transition-transform focus:outline-none z-50 transform hover:scale-110 border-2 border-[#001744] flex items-center justify-center">
                    <svg id="toggleIcon" class="w-4 h-4 transition-transform duration-500 ease-in-out" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>

                <!-- MENU NAVIGASI -->
                <nav class="flex-1 px-4 py-10 space-y-3 overflow-y-auto overflow-x-hidden">
                    
                    @php 
                        $pendingCount = \App\Models\User::where('status', 'pending')->count(); 
                    @endphp

                    <!-- Menu 1: Home -->
                    <a href="{{ route('admin.home') }}" 
                       class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.home') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                       title="Home">
                        <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="sidebar-text">Home</span>
                    </a>

                    <!-- Menu 2: Laporan -->
                    <a href="{{ route('admin.reports.index') }}" 
                       class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.reports*') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                       title="Laporan Kerusakan">
                        <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="sidebar-text">Laporan Kerusakan</span>
                    </a>

                    <!-- Menu 3: Monitoring -->
                    <a href="{{ route('admin.monitoring.index') }}" 
                       class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.monitoring.index') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                       title="Monitoring Dosen">
                        <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span class="sidebar-text">Monitoring Dosen</span>
                    </a>

                    <!-- Menu 4: Akademik (DIPERBAIKI) -->
                    <!-- Menggunakan class yang SAMA PERSIS dengan menu Verifikasi User agar sejajar & warnanya konsisten -->
                    <a href="{{ route('admin.academic.index') }}" 
                    class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.academic*') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                    title="Data Akademik">
                        <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="sidebar-text">Data Akademik</span>
                    </a>

                <!-- Menu 5: Jadwal Kuliah (BARU DITAMBAHKAN) -->
                <a href="{{ route('admin.schedules.index') }}" 
                   class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.schedules.*') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                   title="Jadwal Kuliah">
                    <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="sidebar-text">Jadwal Kuliah</span>
                </a>

                    <!-- Menu 5: Verifikasi User -->
                    <a href="{{ route('admin.users.pending') }}" 
                       class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group relative {{ request()->routeIs('admin.users.pending') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                       title="Verifikasi User">
                        
                        <!-- Icon -->
                        <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                        
                        <!-- Teks (Disembunyikan oleh CSS saat collapsed) -->
                        <span class="sidebar-text flex-1 truncate">Verifikasi User</span>
                        
                        <!-- Badge Jumlah -->
                        @if($pendingCount > 0)
                            <span class="badge-collapsed absolute top-1 right-1 bg-red-500 text-white text-[9px] font-extrabold px-1.5 py-0.5 rounded-full shadow-sm animate-pulse">
                                {{ $pendingCount }}
                            </span>
                            
                            <span class="badge-open ml-2 bg-red-500 text-white text-xs font-extrabold px-2 py-0.5 rounded-full shadow-sm animate-pulse">
                                {{ $pendingCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Menu 6: Profile -->
                    <a href="{{ route('admin.profile') }}" 
                       class="menu-item flex items-center pl-8 pr-4 py-3.5 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.profile') ? 'bg-yellow-400 text-[#001744] font-bold shadow-lg transform scale-105' : 'text-gray-300 hover:bg-white/10 hover:text-white hover:shadow-md' }}"
                       title="Profile">
                        <svg class="menu-icon w-6 h-6 mr-4 transition-transform group-hover:scale-110 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span class="sidebar-text">Profile</span>
                    </a>
                </nav>

                <!-- LOGOUT (SIDEBAR) -->
                <div class="p-4 border-t border-gray-700 bg-[#001030]">
                    <button type="button" onclick="openLogoutModal()" class="menu-item w-full flex items-center justify-center px-4 py-3 text-sm text-red-400 hover:text-white hover:bg-red-600 rounded-xl transition duration-200 group shadow-inner bg-[#000a20]" title="Keluar">
                        <svg class="menu-icon w-5 h-5 mr-2 transition-transform group-hover:-translate-x-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span class="sidebar-text font-semibold">Keluar</span>
                    </button>
                </div>
            </div>

            <!-- === BAGIAN KONTEN UTAMA (KANAN) === -->
            <div class="flex-1 flex flex-col overflow-hidden w-full">
                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- MODAL KONFIRMASI LOGOUT (GLOBAL)           -->
        <!-- ========================================== -->
        <div id="logoutModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeLogoutModal()"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md w-full border border-gray-200">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                <h3 class="text-xl leading-6 font-bold text-gray-900" id="modal-title">Konfirmasi Keluar</h3>
                                <div class="mt-4"><p class="text-sm text-gray-500">Apakah Anda yakin ingin keluar dari sesi Admin? Anda harus login kembali untuk mengakses halaman ini.</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto sm:ml-3">
                            @csrf
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:text-sm transition">Ya, Keluar</button>
                        </form>
                        <button type="button" onclick="closeLogoutModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm transition">Batal</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- SCRIPT LOGIC -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const sidebar = document.getElementById('sidebar');
                const toggleIcon = document.getElementById('toggleIcon');
                const savedState = localStorage.getItem('sidebarState');

                if (document.documentElement.classList.contains('sidebar-closed-init') || savedState === 'closed') {
                    sidebar.classList.add('collapsed');
                    sidebar.classList.remove('w-64');
                    sidebar.classList.add('w-20');
                    toggleIcon.classList.add('rotate-180');
                } else {
                    sidebar.classList.remove('collapsed');
                    sidebar.classList.remove('w-20');
                    sidebar.classList.add('w-64');
                    toggleIcon.classList.remove('rotate-180');
                }

                setTimeout(() => {
                    sidebar.classList.add('transition-all', 'duration-300', 'ease-in-out');
                }, 100);
            });

            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                const toggleIcon = document.getElementById('toggleIcon');
                sidebar.classList.toggle('collapsed');
                if (sidebar.classList.contains('w-64')) {
                    sidebar.classList.replace('w-64', 'w-20');
                    toggleIcon.classList.add('rotate-180');
                    localStorage.setItem('sidebarState', 'closed');
                } else {
                    sidebar.classList.replace('w-20', 'w-64');
                    toggleIcon.classList.remove('rotate-180');
                    localStorage.setItem('sidebarState', 'open');
                }
            }

            function openLogoutModal() { document.getElementById('logoutModal').classList.remove('hidden'); }
            function closeLogoutModal() { document.getElementById('logoutModal').classList.add('hidden'); }
            document.addEventListener('keydown', function(event) { if (event.key === "Escape") { closeLogoutModal(); } });
        </script>

    </body>
</html>