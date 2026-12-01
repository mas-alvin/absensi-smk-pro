@php
    $breadcrumbTitle = match (true) {
        request()->routeIs('presensi.siswa') => 'Presensi Siswa',
        request()->routeIs('presensi.guru') => 'Presensi Guru & Staf',
        request()->routeIs('rfid.gate') => 'Terminal Gate & Live Tap',
        request()->routeIs('rfid.kartu') => 'Kartu Pintar RFID',
        request()->routeIs('izin.*') => 'E-Perizinan & Tugas Luar',
        request()->routeIs('aturan.*') => 'Aturan & Jam Masuk',
        request()->routeIs('audit.*') => 'Audit Log & Koreksi',
        request()->routeIs('integrasi.*') => 'Sinkronisasi & API',
        request()->routeIs('pengaturan.*') => 'Pengaturan',
        default => 'Dashboard Kehadiran',
    };
@endphp

<header class="h-16 bg-white border-b border-slate-200/90 px-4 lg:px-6 flex items-center justify-between gap-4 sticky top-0 z-20">
    <!-- Left Section: Toggle & Breadcrumb -->
    <div class="flex items-center gap-3 min-w-0">
        <button data-sidebar-toggle
                type="button"
                class="p-2 rounded-md text-slate-600 hover:text-slate-900 hover:bg-slate-100 transition-colors cursor-pointer"
                title="Collapse / Expand Sidebar">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <nav class="flex items-center gap-2 text-xs font-medium text-slate-500 min-w-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-1.5 hover:text-slate-800 transition-colors shrink-0">
                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>SMK Absensi</span>
            </a>
            <svg class="w-3.5 h-3.5 text-slate-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-slate-800 font-semibold truncate">{{ $breadcrumbTitle }}</span>
        </nav>
    </div>

    <!-- Right Section -->
    <div class="flex items-center gap-3 shrink-0">
        <!-- Quick Search Button -->
        <button data-search-open
                type="button"
                class="hidden md:flex items-center gap-2.5 px-3 py-1.5 bg-slate-50 hover:bg-slate-100/80 border border-slate-200/90 rounded-md text-xs text-slate-400 transition-all duration-150 w-44 lg:w-56 focus:outline-hidden cursor-pointer">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span class="truncate">Cari siswa / UID...</span>
            <span class="ml-auto flex items-center gap-0.5 text-[10px] font-mono text-slate-400 bg-white border border-slate-200 rounded px-1.5 py-0.5 shadow-2xs">
                Ctrl K
            </span>
        </button>

        <!-- Live Gate Status Pill -->
        <div class="hidden sm:flex items-center gap-1.5 px-2.5 py-1 bg-emerald-50/80 border border-emerald-200/90 rounded-md text-emerald-800 text-xs font-medium">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
            </span>
            <span>4 Gate Online</span>
        </div>

        <!-- Connected Satellite Switcher -->
        <div data-dropdown class="relative">
            <button data-dropdown-trigger
                    type="button"
                    class="flex items-center gap-1.5 px-2.5 py-1.5 bg-white hover:bg-slate-50 border border-slate-200 rounded-md text-xs font-medium text-slate-700 transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span class="hidden md:inline">Ekosistem</span>
                <svg data-dropdown-chevron class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div data-dropdown-menu class="hidden absolute right-0 mt-1.5 w-60 bg-white rounded-lg shadow-lg border border-slate-200/90 ring-1 ring-black/5 py-1 z-30">
                <div class="px-3 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                    Arsitektur Multi-Project
                </div>
                <a href="{{ route('integrasi.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs text-slate-700 hover:bg-slate-50 hover:text-emerald-700">
                    <div class="w-2 h-2 rounded-full bg-emerald-500"></div>
                    <div>
                        <p class="font-medium">SMK Data Center (SSO)</p>
                        <p class="text-[10px] text-slate-400">Identitas & Master Civitas</p>
                    </div>
                </a>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs text-emerald-700 bg-emerald-50/50">
                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                    <div>
                        <p class="font-semibold">SMK Absensi (Aktif)</p>
                        <p class="text-[10px] text-slate-500">Gate RFID, Rekap & Perizinan</p>
                    </div>
                </a>
                <a href="{{ route('integrasi.index') }}" class="flex items-center gap-2.5 px-3 py-2 text-xs text-slate-700 hover:bg-slate-50 hover:text-emerald-700">
                    <div class="w-2 h-2 rounded-full bg-purple-500"></div>
                    <div>
                        <p class="font-medium">SMK Akademik</p>
                        <p class="text-[10px] text-slate-400">Sync Kalender & Batch Rapor</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- User Dropdown -->
        <div data-dropdown class="relative">
            <button data-dropdown-trigger
                    type="button"
                    class="flex items-center gap-2 p-1 rounded-md hover:bg-slate-100/70 transition-colors cursor-pointer">
                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs">
                    AP
                </div>
                <div class="hidden xl:block text-left">
                    <p class="text-xs font-semibold text-slate-800 leading-tight">Petugas Piket & Presensi</p>
                    <p class="text-[10px] font-semibold text-emerald-600 leading-tight">ROLE: ATTENDANCE_ADMIN</p>
                </div>
                <svg data-dropdown-chevron class="w-3.5 h-3.5 text-slate-400 hidden sm:block transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div data-dropdown-menu class="hidden absolute right-0 mt-1.5 w-56 bg-white rounded-lg shadow-lg border border-slate-200/90 ring-1 ring-black/5 py-1 z-30">
                <div class="px-3 py-2 border-b border-slate-100">
                    <p class="text-xs font-semibold text-slate-800">Admin Presensi Terpusat</p>
                    <p class="text-[10px] text-slate-500">Login via SSO Data Center</p>
                </div>
                <a href="{{ route('aturan.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">
                    Aturan & Jam Masuk
                </a>
                <a href="{{ route('integrasi.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">
                    Status API & Sync
                </a>
                <div class="border-t border-slate-100 my-1"></div>
                <a href="{{ route('pengaturan.index') }}" class="flex items-center gap-2 px-3 py-2 text-xs text-slate-700 hover:bg-slate-50">
                    Pengaturan Aplikasi
                </a>
            </div>
        </div>
    </div>
</header>
