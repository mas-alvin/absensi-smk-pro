<x-app-shell
    title="{{ $course['name'] }}"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Absensi & Jurnal Mapel', 'href' => route('presensi.mapel')],
        ['label' => $course['name']],
    ]"
>
    @php
        $realPct = min(100, (int) round(($course['realized_tm'] / max(1, $course['target_tm'])) * 100));
    @endphp

    <div class="space-y-6">
        <x-page-header
            variant="detail"
            :backHref="route('presensi.mapel')"
            backTooltip="Kembali ke daftar mata pelajaran"
            title="{{ $course['code'] }} — {{ $course['name'] }}"
            description="Matriks kehadiran 16 rencana tatap muka. Klik kolom pertemuan (P1, P2, dst.) atau histori tanggal untuk melihat & memvalidasi absensi siswa dari tap gerbang."
        />

        <!-- Top Metadata Card + Histori Tanggal Pertemuan -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <!-- Course Summary Card -->
            <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200/90 shadow-2xs p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div>
                        <h2 class="font-bold text-slate-900 text-sm md:text-base">Absensi Kelas: {{ $course['class_name'] }} ({{ $course['room'] }})</h2>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $course['major'] }} &bull; {{ $course['campus'] }}</p>
                    </div>
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Tersinkron Tap Gerbang
                        </span>
                        <a href="{{ route('presensi.mapel.meeting', ['code' => $course['code'], 'meeting' => $course['realized_tm']]) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors">
                            Buka Pertemuan ke-{{ $course['realized_tm'] }} →
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="space-y-2">
                        <div class="flex justify-between gap-2 py-1 border-b border-slate-50">
                            <span class="text-slate-500">Guru Pengampu</span>
                            <span class="font-semibold text-slate-800 text-right">{{ $course['teacher'] }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-slate-50">
                            <span class="text-slate-500">Status Tap Guru</span>
                            <span class="font-semibold text-emerald-700">{{ $course['teacher_gate_status'] }}</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1">
                            <span class="text-slate-500">Jadwal Mengajar</span>
                            <span class="font-medium text-slate-800 text-right">{{ $course['schedule_time'] }}</span>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between gap-2 py-1 border-b border-slate-50">
                            <span class="text-slate-500">Peserta Rombel</span>
                            <span class="font-semibold text-slate-800">{{ $course['students_count'] }} Siswa</span>
                        </div>
                        <div class="flex justify-between gap-2 py-1 border-b border-slate-50">
                            <span class="text-slate-500">Target Tatap Muka</span>
                            <span class="font-semibold text-slate-800">{{ $course['target_tm'] }} Pertemuan (Min. 80%)</span>
                        </div>
                        <div class="pt-1">
                            <div class="flex items-center justify-between text-[11px] font-semibold mb-1">
                                <span class="text-slate-500">Realisasi Pertemuan</span>
                                <span class="text-emerald-700">{{ $course['realized_tm'] }} dari {{ $course['target_tm'] }} Pertemuan ({{ $realPct }}%)</span>
                            </div>
                            <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                                <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $realPct }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Histori Tanggal Absen (Klik untuk lihat detail pertemuan) -->
            <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs p-4 flex flex-col">
                <div class="flex items-center justify-between pb-2.5 border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-slate-800 text-xs">Histori Tanggal Pertemuan</h3>
                        <p class="text-[11px] text-slate-500">Klik baris untuk buka detail pertemuan</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">
                        {{ $course['realized_tm'] }} Sesi
                    </span>
                </div>

                <div class="mt-2.5 max-h-44 overflow-y-auto divide-y divide-slate-100 text-xs">
                    @foreach($meetings as $m)
                        @if($m['state'] !== 'scheduled')
                            <a href="{{ route('presensi.mapel.meeting', ['code' => $course['code'], 'meeting' => $m['number']]) }}"
                               class="py-2 px-2 -mx-2 rounded flex items-center justify-between gap-2 hover:bg-emerald-50/70 transition-colors group">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-700 group-hover:text-emerald-700 truncate">
                                        ke-{{ $m['number'] }} &bull; {{ $m['full_date'] }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 truncate">{{ $m['mode'] }} &bull; {{ $m['topic'] }}</p>
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-600 shrink-0">Detail →</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Level 2: Matriks Kehadiran 16 Pertemuan -->
        <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm md:text-base">Matriks Kehadiran Siswa (16 Rencana Tatap Muka)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Klik kolom <strong>P1, P2, ... P16</strong> di header tabel untuk masuk ke halaman validasi pertemuan dan ambil data tap gerbang.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-[10px] font-semibold">
                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">✓ Hadir</span>
                    <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 border border-amber-200">T Terlambat</span>
                    <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200">I Izin</span>
                    <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200">S Sakit</span>
                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">A Alpa</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600 border-collapse">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500">
                        <tr>
                            <th rowspan="2" class="px-3 py-2.5 border-r border-slate-200 text-center w-10">No</th>
                            <th rowspan="2" class="px-3 py-2.5 border-r border-slate-200">NIS</th>
                            <th rowspan="2" class="px-4 py-2.5 border-r border-slate-200 min-w-[180px]">Nama Siswa</th>
                            <th colspan="{{ count($meetings) }}" class="px-3 py-1.5 border-r border-slate-200 text-center bg-slate-100/70 text-slate-700 font-bold">
                                Pertemuan (Klik Kolom P1..P{{ count($meetings) }} Untuk Detail Pertemuan)
                            </th>
                            <th colspan="4" class="px-3 py-1.5 border-r border-slate-200 text-center bg-slate-100/70 text-slate-700 font-bold">Rekap</th>
                            <th rowspan="2" class="px-3 py-2.5 text-center">Total</th>
                        </tr>
                        <tr class="border-t border-slate-200">
                            @foreach($meetings as $m)
                                @php
                                    $hdrCls = match ($m['state']) {
                                        'done' => 'bg-emerald-600 hover:bg-emerald-700 text-white',
                                        'active' => 'bg-amber-500 hover:bg-amber-600 text-white',
                                        default => 'bg-slate-200 hover:bg-slate-300 text-slate-700',
                                    };
                                @endphp
                                <th class="p-0.5 border-r border-slate-200 text-center min-w-[44px]">
                                    <a href="{{ route('presensi.mapel.meeting', ['code' => $course['code'], 'meeting' => $m['number']]) }}"
                                       title="Buka Pertemuan ke-{{ $m['number'] }} ({{ $m['full_date'] }})"
                                       class="block rounded px-1 py-1.5 transition-colors {{ $hdrCls }}">
                                        <span class="block font-bold leading-tight">P{{ $m['number'] }}</span>
                                        <span class="block text-[9px] font-normal opacity-90 leading-tight">{{ $m['short_date'] }}</span>
                                    </a>
                                </th>
                            @endforeach
                            <th class="px-2 py-1.5 border-r border-slate-200 text-center bg-emerald-50 text-emerald-700 font-bold">H</th>
                            <th class="px-2 py-1.5 border-r border-slate-200 text-center bg-indigo-50 text-indigo-700 font-bold">I</th>
                            <th class="px-2 py-1.5 border-r border-slate-200 text-center bg-sky-50 text-sky-700 font-bold">S</th>
                            <th class="px-2 py-1.5 border-r border-slate-200 text-center bg-rose-50 text-rose-700 font-bold">A</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($roster as $idx => $student)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-3 py-2.5 border-r border-slate-100 text-center font-mono text-slate-400">{{ $idx + 1 }}</td>
                                <td class="px-3 py-2.5 border-r border-slate-100 font-mono text-[11px] text-slate-600">{{ $student['nis'] }}</td>
                                <td class="px-4 py-2.5 border-r border-slate-100">
                                    <p class="font-semibold text-slate-800 leading-snug">{{ $student['name'] }}</p>
                                    <span class="text-[10px] text-slate-400">{{ $student['residence'] }}</span>
                                </td>
                                @foreach($meetings as $m)
                                    @php
                                        $sym = $student['statuses'][$m['number']] ?? '-';
                                        $cellCls = match ($sym) {
                                            'H' => 'text-emerald-600 font-bold',
                                            'T' => 'text-amber-600 font-bold',
                                            'I' => 'text-indigo-600 font-bold',
                                            'S' => 'text-sky-600 font-bold',
                                            'A' => 'text-rose-600 font-bold bg-rose-50/60',
                                            default => 'text-slate-300',
                                        };
                                    @endphp
                                    <td class="px-1.5 py-2.5 border-r border-slate-100 text-center {{ $cellCls }}">
                                        {{ $sym === 'H' ? '✓' : $sym }}
                                    </td>
                                @endforeach
                                <td class="px-2 py-2.5 border-r border-slate-100 text-center font-bold text-emerald-700 bg-emerald-50/30">{{ $student['summary']['hadir'] }}</td>
                                <td class="px-2 py-2.5 border-r border-slate-100 text-center font-bold text-indigo-700 bg-indigo-50/30">{{ $student['summary']['izin'] }}</td>
                                <td class="px-2 py-2.5 border-r border-slate-100 text-center font-bold text-sky-700 bg-sky-50/30">{{ $student['summary']['sakit'] }}</td>
                                <td class="px-2 py-2.5 border-r border-slate-100 text-center font-bold text-rose-700 bg-rose-50/30">{{ $student['summary']['alpa'] }}</td>
                                <td class="px-3 py-2.5 text-center font-bold {{ $student['summary']['percentage'] >= 80 ? 'text-emerald-700' : 'text-amber-700' }}">
                                    {{ $student['summary']['percentage'] }}%
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                <span>Menampilkan {{ count($roster) }} sampel siswa kelas {{ $course['class_name'] }} (total {{ $course['students_count'] }} siswa).</span>
                <a href="{{ route('presensi.mapel.meeting', ['code' => $course['code'], 'meeting' => $course['realized_tm']]) }}"
                   class="text-emerald-700 hover:text-emerald-800 font-semibold">
                    Validasi Pertemuan ke-{{ $course['realized_tm'] }} Sekarang →
                </a>
            </div>
        </div>
    </div>
</x-app-shell>
