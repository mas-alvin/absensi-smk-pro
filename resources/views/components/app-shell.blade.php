@props([
    'title' => null,
    'systemIssue' => null,
    'breadcrumb' => [],
])

@php
    $pageTitle = $title ? "{$title} — E-Al-Mujtama'" : "SMK Absensi — E-Al-Mujtama'";
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo-pesantren.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <script>
        (function () {
            const saved = localStorage.getItem('absensi_sidebar_collapsed');
            const isTablet = window.innerWidth >= 1024 && window.innerWidth < 1280;
            if (saved === 'true' || (saved === null && isTablet)) {
                document.documentElement.classList.add('sidebar-is-collapsed');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-slate-50">
    <div class="min-h-full flex flex-row">
        <!-- Desktop & Tablet Sidebar (240px expanded, 64px compact) -->
        <div class="desktop-sidebar-container w-[240px] hidden lg:block shrink-0 sticky top-0 h-screen z-30 transition-[width] duration-300 ease-[cubic-bezier(0.16,1,0.3,1)]">
            <x-sidebar />
        </div>

        <!-- Mobile Off-Canvas Sidebar Drawer (< 1024px) -->
        <div data-mobile-drawer class="hidden fixed inset-0 z-50 lg:hidden flex" role="dialog" aria-modal="true">
            <div data-mobile-backdrop data-mobile-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-200"></div>
            <div data-mobile-panel class="relative mr-16 flex w-[240px] max-w-[240px] flex-1 -translate-x-full transition-transform duration-300 ease-in-out">
                <x-sidebar :mobile="true" />
            </div>
        </div>

        <!-- Main Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 min-h-screen">
            <x-top-bar :systemIssue="$systemIssue" :breadcrumb="$breadcrumb" />

            <main class="flex-1">
                <div class="max-w-[1440px] mx-auto w-full px-4 xl:px-6 py-6 space-y-6">
                    {{ $slot }}
                </div>
            </main>

            <x-footer />
        </div>
    </div>

    <!-- Quick Search / Command Palette Modal (Ctrl + K) -->
    <div data-search-modal class="hidden fixed inset-0 z-50 overflow-y-auto p-4 sm:p-6 md:p-20 flex items-start justify-center" role="dialog" aria-modal="true">
        <div data-search-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

        <div class="relative z-10 w-full max-w-xl transform overflow-hidden rounded-xl bg-white shadow-2xl border border-slate-200/90 transition-all divide-y divide-slate-100">
            <div class="relative flex items-center px-4 bg-white">
                <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input id="search-input-modal"
                       type="text"
                       class="h-13 w-full border-0 bg-transparent pl-3 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-hidden"
                       placeholder="Cari siswa, UID kartu RFID, terminal gate, atau izin..." />
                <button type="button" data-search-close class="text-xs text-slate-500 hover:text-slate-700 bg-slate-100 hover:bg-slate-200 px-2 py-1 rounded-md border border-slate-200 font-mono transition-colors cursor-pointer">
                    ESC
                </button>
            </div>

            <div class="max-h-80 overflow-y-auto p-2 text-xs bg-white">
                <p class="px-3 py-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">Navigasi Cepat SMK Absensi</p>
                <a href="{{ route('presensi.siswa') }}" data-search-item data-search-close class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 text-slate-700 transition-colors">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" /></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 text-xs">Presensi Siswa</p>
                        <p class="text-[11px] text-slate-500">Status hadir, terlambat, sakit, izin, dan tugas luar</p>
                    </div>
                </a>
                <a href="{{ route('rfid.gate') }}" data-search-item data-search-close class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 text-slate-700 transition-colors">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01" /></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 text-xs">Terminal Gate &amp; Live Tap</p>
                        <p class="text-[11px] text-slate-500">Monitor reader Putra &amp; Putri serta Tap Manual Darurat</p>
                    </div>
                </a>
                <a href="{{ route('izin.index') }}" data-search-item data-search-close class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 text-slate-700 transition-colors">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586" /></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 text-xs">E-Perizinan &amp; Tugas Luar</p>
                        <p class="text-[11px] text-slate-500">Persetujuan dispensasi yang otomatis mengecualikan alpa</p>
                    </div>
                </a>
                <a href="{{ route('presensi.guru') }}" data-search-item data-search-close class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 text-slate-700 transition-colors">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7" /></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 text-xs">Presensi Guru &amp; Staf</p>
                        <p class="text-[11px] text-slate-500">Evaluasi terpisah penugasan Kampus Putra &amp; Putri</p>
                    </div>
                </a>
                <a href="{{ route('presensi.mapel') }}" data-search-item data-search-close class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 text-slate-700 transition-colors">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" /></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 text-xs">Absensi &amp; Jurnal Mapel</p>
                        <p class="text-[11px] text-slate-500">Validasi guru per mata pelajaran sinkron tap gerbang</p>
                    </div>
                </a>
                <a href="{{ route('notifikasi.index') }}" data-search-item data-search-close class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-50 text-slate-700 transition-colors">
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
                    </span>
                    <div>
                        <p class="font-semibold text-slate-800 text-xs">Notifikasi Wali &amp; Pesan</p>
                        <p class="text-[11px] text-slate-500">Auto-kirim WhatsApp &amp; Aplikasi Pesan Wali Mandiri</p>
                    </div>
                </a>
            </div>

            <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                <span>Tekan <kbd class="font-mono bg-white px-1.5 py-0.5 rounded border border-slate-200 text-[10px]">Ctrl K</kbd> kapan saja</span>
                <span><kbd class="font-mono bg-white px-1.5 py-0.5 rounded border border-slate-200 text-[10px]">ESC</kbd> tutup</span>
            </div>
        </div>
    </div>
</body>
</html>
