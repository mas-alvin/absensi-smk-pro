<x-app-shell
    title="Absensi & Jurnal Mapel"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Absensi & Jurnal Mapel'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Absensi & Jurnal Mapel"
            description="Pilih mata pelajaran dan kelas untuk melihat matriks 16 pertemuan serta mengambil riwayat kehadiran siswa dari tap gerbang hari ini."
        />

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="TOTAL MAPEL AKTIF" value="{{ $stats['total_courses'] }}" unit="Mapel" subtitle="Tersinkron jadwal SMK" color="blue">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            </x-stat-card>
            <x-stat-card title="SESI MAPEL HARI INI" value="{{ $stats['active_today'] }}" unit="Kelas" subtitle="Siap sinkron tap gerbang" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </x-stat-card>
            <x-stat-card title="RATA-RATA REALISASI" value="{{ $stats['avg_realization'] }}" subtitle="Progres dari 16 Rencana TM" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
            </x-stat-card>
            <x-stat-card title="GURU TAP GERBANG" value="{{ $stats['teacher_tapped'] }}" subtitle="Terkonfirmasi hadir mengajar" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </x-stat-card>
        </div>

        <!-- Level 1: Daftar Mata Pelajaran -->
        <x-datatable title="Daftar Mata Pelajaran & Realisasi Pertemuan"
                     subtitle="Klik nama mata pelajaran atau tombol Buka Matriks untuk melihat rincian pertemuan ke-1 s/d ke-16."
                     searchPlaceholder="Cari kode, mapel, kelas, guru..."
                     :items="$courses"
                     renderer="mapelList"
                     :perPage="5"
                     defaultSort="code"
                     exportFilename="daftar-absensi-mapel.csv">
            <x-slot:filters>
                <select data-dt-filter="campus" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Kampus</option>
                    <option value="Kampus Putra">Kampus Putra</option>
                    <option value="Kampus Putri">Kampus Putri</option>
                </select>
                <select data-dt-filter="major" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Jurusan</option>
                    <option value="Rekayasa Perangkat Lunak">RPL</option>
                    <option value="Teknik Komputer & Jaringan">TKJ</option>
                    <option value="Tata Busana">Tata Busana</option>
                    <option value="Muatan Umum">Muatan Umum</option>
                </select>
            </x-slot:filters>

            <x-slot:actions>
                <a href="{{ route('presensi.mapel.meeting', ['code' => 'MKB-RPL-01', 'meeting' => 12]) }}"
                   class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors">
                    Buka Pertemuan Hari Ini →
                </a>
            </x-slot:actions>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Kode &amp; Mata Pelajaran</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th data-dt-sort="class_name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Kelas / Ruang</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Kompetensi Keahlian</th>
                    <th class="px-5 py-3">Guru Pengampu &amp; Tap</th>
                    <th class="px-5 py-3 text-center">Target TM</th>
                    <th class="px-5 py-3">Realisasi</th>
                    <th class="px-5 py-3 text-center">Peserta</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>
</x-app-shell>
