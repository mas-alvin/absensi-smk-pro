@props([
    'mobile' => false,
])

<aside class="w-full bg-white border-r border-slate-200/90 flex flex-col h-screen shrink-0 overflow-hidden select-none">
    <!-- Brand Header -->
    <div class="desktop-sidebar-brand-header h-14 flex items-center justify-between border-b border-slate-100 shrink-0 px-4 transition-all duration-300">
        <a href="{{ route('dashboard') }}" class="desktop-sidebar-brand-link flex items-center gap-3 group overflow-hidden transition-all duration-300">
            <img src="{{ asset('images/logo-almujtama.png') }}"
                 alt="Logo E-Al-Mujtama'"
                 class="w-8 h-8 object-contain shrink-0 transition-transform duration-200 group-hover:scale-105" />

            <div class="desktop-sidebar-hide-collapsed overflow-hidden whitespace-nowrap transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] max-w-[165px] opacity-100 translate-x-0">
                <h1 class="font-bold text-slate-900 text-sm tracking-tight truncate flex items-center gap-1 group-hover:text-emerald-700 transition-colors">
                    E-Al-Mujtama' <span class="text-emerald-600 font-semibold text-xs">Pro</span>
                </h1>
                <p class="text-[9px] font-semibold tracking-wider text-emerald-700/80 uppercase truncate">
                    SMK Absensi &amp; Gate RFID
                </p>
            </div>
        </a>

        @if($mobile)
            <button type="button" data-mobile-close aria-label="Tutup Sidebar" class="ml-auto lg:hidden text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        @endif
    </div>

    <!-- Navigation -->
    <div class="desktop-sidebar-nav-container flex-1 overflow-y-auto space-y-1 text-xs px-2.5 py-2 transition-all duration-300">
        <!-- Section 1: UTAMA -->
        <div class="px-2 pt-3 pb-1 overflow-hidden">
            <p class="desktop-sidebar-hide-collapsed text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap transition-all duration-300 max-w-xs max-h-5 opacity-100 translate-x-0">
                UTAMA
            </p>
            <div class="sidebar-divider w-0 opacity-0 h-0 my-0 overflow-hidden pointer-events-none bg-slate-200/80 mx-auto transition-all duration-300"></div>
        </div>
        <x-nav-item href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')" title="Dashboard Kehadiran">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
            </x-slot:icon>
            Dashboard Kehadiran
        </x-nav-item>

        <!-- Section 2: PRESENSI HARIAN -->
        <div class="px-2 pt-3 pb-1 overflow-hidden">
            <p class="desktop-sidebar-hide-collapsed text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap transition-all duration-300 max-w-xs max-h-5 opacity-100 translate-x-0">
                PRESENSI HARIAN
            </p>
            <div class="sidebar-divider w-0 opacity-0 h-0 my-0 overflow-hidden pointer-events-none bg-slate-200/80 mx-auto transition-all duration-300"></div>
        </div>
        <x-nav-item href="{{ route('presensi.siswa') }}" :active="request()->routeIs('presensi.siswa')" title="Presensi Siswa">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
            </x-slot:icon>
            Presensi Siswa
        </x-nav-item>
        <x-nav-item href="{{ route('presensi.guru') }}" :active="request()->routeIs('presensi.guru')" title="Presensi Guru & Staf">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </x-slot:icon>
            Presensi Guru & Staf
        </x-nav-item>
        <x-nav-item href="{{ route('presensi.mapel') }}" :active="request()->routeIs('presensi.mapel')" title="Absensi & Jurnal Mapel">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </x-slot:icon>
            Absensi &amp; Jurnal Mapel
        </x-nav-item>

        <!-- Section 3: PERANGKAT & KARTU RFID -->
        <div class="px-2 pt-3 pb-1 overflow-hidden">
            <p class="desktop-sidebar-hide-collapsed text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap transition-all duration-300 max-w-xs max-h-5 opacity-100 translate-x-0">
                PERANGKAT & KARTU RFID
            </p>
            <div class="sidebar-divider w-0 opacity-0 h-0 my-0 overflow-hidden pointer-events-none bg-slate-200/80 mx-auto transition-all duration-300"></div>
        </div>
        <x-nav-group title="Gate & Kartu Pintar" :active="request()->routeIs('rfid.*')" :open="request()->routeIs('rfid.*')">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                </svg>
            </x-slot:icon>
            <x-nav-sub-item href="{{ route('rfid.gate') }}" :active="request()->routeIs('rfid.gate')">
                Terminal Gate & Live Tap
            </x-nav-sub-item>
            <x-nav-sub-item href="{{ route('rfid.kartu') }}" :active="request()->routeIs('rfid.kartu')">
                Kartu Pintar RFID
            </x-nav-sub-item>
        </x-nav-group>

        <!-- Section 4: PERIZINAN & KEBIJAKAN -->
        <div class="px-2 pt-3 pb-1 overflow-hidden">
            <p class="desktop-sidebar-hide-collapsed text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap transition-all duration-300 max-w-xs max-h-5 opacity-100 translate-x-0">
                PERIZINAN & KEBIJAKAN
            </p>
            <div class="sidebar-divider w-0 opacity-0 h-0 my-0 overflow-hidden pointer-events-none bg-slate-200/80 mx-auto transition-all duration-300"></div>
        </div>
        <x-nav-item href="{{ route('izin.index') }}" :active="request()->routeIs('izin.*')" title="E-Perizinan & Tugas Luar" badge="3">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </x-slot:icon>
            E-Perizinan & Tugas Luar
        </x-nav-item>
        <x-nav-item href="{{ route('aturan.index') }}" :active="request()->routeIs('aturan.*')" title="Aturan & Jam Masuk">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot:icon>
            Aturan & Jam Masuk
        </x-nav-item>
        <x-nav-item href="{{ route('notifikasi.index') }}" :active="request()->routeIs('notifikasi.*')" title="Notifikasi Wali & Pesan">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                </svg>
            </x-slot:icon>
            Notifikasi Wali &amp; Pesan
        </x-nav-item>

        <!-- Section 5: AUDIT & INTEGRASI -->
        <div class="px-2 pt-3 pb-1 overflow-hidden">
            <p class="desktop-sidebar-hide-collapsed text-[10px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap transition-all duration-300 max-w-xs max-h-5 opacity-100 translate-x-0">
                AUDIT & INTEGRASI
            </p>
            <div class="sidebar-divider w-0 opacity-0 h-0 my-0 overflow-hidden pointer-events-none bg-slate-200/80 mx-auto transition-all duration-300"></div>
        </div>
        <x-nav-item href="{{ route('audit.index') }}" :active="request()->routeIs('audit.*')" title="Audit Log & Koreksi">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </x-slot:icon>
            Audit Log & Koreksi
        </x-nav-item>
        <x-nav-item href="{{ route('integrasi.index') }}" :active="request()->routeIs('integrasi.*')" title="Sinkronisasi & API">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                </svg>
            </x-slot:icon>
            Sinkronisasi & API
        </x-nav-item>
        <x-nav-item href="{{ route('pengaturan.index') }}" :active="request()->routeIs('pengaturan.*')" title="Pengaturan Sistem">
            <x-slot:icon>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </x-slot:icon>
            Pengaturan
        </x-nav-item>
    </div>

    <!-- User Profile Bottom Card -->
    <div class="p-3 border-t border-slate-100 shrink-0 bg-slate-50/50 transition-all duration-300">
        <div class="desktop-sidebar-profile-wrap flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="relative shrink-0" title="Admin Presensi & Gate (absensi@almujtama.sch.id)">
                    <div class="w-9 h-9 rounded-full bg-emerald-600 text-white font-bold flex items-center justify-center text-xs shadow-xs ring-2 ring-emerald-500/20">
                        AP
                    </div>
                    <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-emerald-500 border-2 border-white rounded-full"></span>
                </div>

                <div class="desktop-sidebar-hide-collapsed overflow-hidden whitespace-nowrap transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] max-w-[130px] opacity-100 translate-x-0">
                    <p class="font-bold text-xs text-slate-800 truncate leading-tight">Admin Presensi</p>
                    <p class="text-[10px] text-emerald-700 font-semibold truncate leading-tight mt-0.5">SSO Data Center</p>
                </div>
            </div>

            <a href="{{ route('dashboard') }}"
               title="Keluar Sistem"
               aria-label="Keluar Sistem"
               class="desktop-sidebar-hide-collapsed p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-all duration-300 shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </a>
        </div>
    </div>
</aside>
