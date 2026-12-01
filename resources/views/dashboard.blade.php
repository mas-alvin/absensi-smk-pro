<x-app-shell
    title="Dashboard Kehadiran"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Dashboard Kehadiran'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="hub"
            title="Dashboard Kehadiran"
            description="Pusat kendali kehadiran fisik gerbang RFID, evaluasi harian siswa dan guru multi-kampus, serta otomasi izin."
            :primaryAction="['label' => 'Kelola Perizinan (3)', 'href' => route('izin.index')]"
            :secondaryActions="[
                ['label' => 'Terminal Gate & Live Tap', 'href' => route('rfid.gate')],
            ]"
        />

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="TINGKAT KEHADIRAN" value="{{ $stats['attendance_rate'] }}" subtitle="{{ $stats['present_on_time'] }} dari {{ $stats['total_students'] }} Siswa" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-stat-card>

            <x-stat-card title="KEHADIRAN GURU" value="{{ $stats['teachers_present'] }}" unit="/ {{ $stats['teachers_total'] }}" subtitle="Evaluasi per penugasan kampus" color="blue">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </x-stat-card>

            <x-stat-card title="TERLAMBAT (LATE)" value="{{ $stats['late_count'] }}" unit="Siswa" subtitle="Lewat batas 06:45 WIB" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-stat-card>

            <x-stat-card title="IZIN & TUGAS LUAR" value="{{ $stats['excused_or_duty'] }}" unit="Orang" subtitle="Auto-excuse dari Status Alpa" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </x-stat-card>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Bar Chart: Weekly Trend Putra vs Putri -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200/90 p-5 shadow-2xs flex flex-col justify-between">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm md:text-base">Tren Kehadiran Mingguan (Putra vs Putri)</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Persentase ketepatan hadir berdasarkan tap RFID gerbang per kampus.</p>
                    </div>
                    <div class="inline-flex items-center p-1 bg-slate-100 rounded-md self-start">
                        <button type="button" data-bar-filter="all" class="px-2.5 py-1 rounded text-[11px] font-semibold bg-white text-slate-800 shadow-2xs cursor-pointer">Semua</button>
                        <button type="button" data-bar-filter="putra" class="px-2.5 py-1 rounded text-[11px] font-medium text-slate-500 hover:text-slate-700 cursor-pointer">Putra</button>
                        <button type="button" data-bar-filter="putri" class="px-2.5 py-1 rounded text-[11px] font-medium text-slate-500 hover:text-slate-700 cursor-pointer">Putri</button>
                    </div>
                </div>

                <!-- Interactive Bar Grid -->
                <div class="grid grid-cols-6 gap-3 sm:gap-5 items-end h-52 pt-6 pb-2 border-b border-slate-100">
                    @foreach($weeklyTrend as $day)
                        <div data-bar-day class="flex flex-col items-center h-full justify-end gap-2 group">
                            <div class="w-full flex items-end justify-center gap-1.5 h-36">
                                <div data-bar-putra
                                     class="w-4 sm:w-6 bg-blue-600 hover:bg-blue-700 rounded-t transition-all duration-300 relative"
                                     style="height: {{ $day['putra'] }}%"
                                     title="Putra {{ $day['day'] }}: {{ $day['putra'] }}%">
                                </div>
                                <div data-bar-putri
                                     class="w-4 sm:w-6 bg-emerald-600 hover:bg-emerald-700 rounded-t transition-all duration-300 relative"
                                     style="height: {{ $day['putri'] }}%"
                                     title="Putri {{ $day['day'] }}: {{ $day['putri'] }}%">
                                </div>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-600">{{ $day['day'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-5 pt-3 text-xs text-slate-600">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-blue-600"></span> Kampus Putra (Avg 94.5%)</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-xs bg-emerald-600"></span> Kampus Putri (Avg 96.7%)</span>
                </div>
            </div>

            <!-- Donut Composition Card -->
            <div class="bg-white rounded-lg border border-slate-200/90 p-5 shadow-2xs flex flex-col justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm md:text-base">Komposisi Status Hari Ini</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Arahkan kursor pada item untuk rincian jumlah.</p>
                </div>

                <div class="my-4 flex items-center justify-center relative">
                    <svg viewBox="0 0 36 36" class="w-40 h-40 -rotate-90">
                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#f1f5f9" stroke-width="3.2"></circle>
                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#059669" stroke-width="3.2" stroke-dasharray="88.9 11.1" stroke-dashoffset="0"></circle>
                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#f59e0b" stroke-width="3.2" stroke-dasharray="4.4 95.6" stroke-dashoffset="-88.9"></circle>
                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#7c3aed" stroke-width="3.2" stroke-dasharray="3.3 96.7" stroke-dashoffset="-93.3"></circle>
                        <circle cx="18" cy="18" r="15.915" fill="transparent" stroke="#e11d48" stroke-width="3.2" stroke-dasharray="3.4 96.6" stroke-dashoffset="-96.6"></circle>
                    </svg>
                    <div class="absolute text-center px-4">
                        <p data-donut-center-val class="text-2xl font-bold text-slate-900 leading-none">482</p>
                        <p data-donut-center-label class="text-[10px] font-semibold text-slate-500 uppercase mt-1 leading-tight">Hadir Tepat Waktu</p>
                    </div>
                </div>

                <div class="space-y-1.5">
                    @foreach($statusBreakdown as $item)
                        <button type="button"
                                data-donut-item
                                data-val="{{ $item['value'] }}"
                                data-label="{{ $item['label'] }}"
                                class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-md hover:bg-slate-50 text-xs transition-colors cursor-pointer">
                            <span class="flex items-center gap-2 text-slate-700 font-medium">
                                <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $item['color'] }}"></span>
                                <span>{{ $item['label'] }}</span>
                            </span>
                            <span class="font-bold text-slate-800">{{ $item['value'] }} <span class="text-slate-400 font-normal">({{ $item['percent'] }}%)</span></span>
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Bottom Grid: Live RFID Stream & Gate Devices -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- Live Tap Stream -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-sm md:text-base">Aktivitas Gerbang RFID Terbaru</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Rekam tap masuk gerbang Putra/Putri dan penerapan izin otomatis.</p>
                    </div>
                    <a href="{{ route('rfid.gate') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700">Buka Terminal →</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @foreach($liveEvents as $ev)
                        <div class="p-4 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                            <div class="min-w-0">
                                <p class="font-semibold text-xs text-slate-900 truncate">{{ $ev['name'] }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $ev['meta'] }}</p>
                                <p class="text-[10px] font-mono text-slate-400 mt-0.5">{{ $ev['uid'] }} • {{ $ev['gate'] }} • {{ $ev['time'] }}</p>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-semibold border shrink-0 {{ $ev['status'] === 'PRESENT' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($ev['status'] === 'LATE' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-purple-50 text-purple-700 border-purple-200') }}">
                                {{ $ev['status'] === 'PRESENT' ? 'Hadir' : ($ev['status'] === 'LATE' ? 'Terlambat' : 'Tugas Luar') }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Hardware Status -->
            <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="p-4 sm:p-5 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 text-sm md:text-base">Kesehatan Perangkat Gate</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Heartbeat reader RFID di lapangan.</p>
                </div>
                <div class="p-4 space-y-3">
                    @foreach($devices as $dev)
                        <div class="p-3 rounded-lg border border-slate-200/80 bg-slate-50/50 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <p class="font-semibold text-xs text-slate-800 truncate">{{ $dev['name'] }}</p>
                                </div>
                                <p class="text-[10px] font-mono text-slate-500 mt-0.5">{{ $dev['code'] }} • {{ $dev['type'] }}</p>
                            </div>
                            <span class="text-[10px] font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded shrink-0">
                                {{ $dev['last_seen'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-shell>
