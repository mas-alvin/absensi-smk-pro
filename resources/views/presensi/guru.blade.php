<x-app-shell
    title="Presensi Guru & Staf"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Presensi Guru & Staf'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Presensi Guru & Staf"
            description="Evaluasi kehadiran dievaluasi terpisah per penugasan Kampus Putra dan Kampus Putri."
            :primaryAction="['label' => 'E-Perizinan & Tugas Luar', 'href' => route('izin.index')]"
            :secondaryActions="[
                ['label' => 'Presensi Siswa', 'href' => route('presensi.siswa')],
            ]"
        />

        <!-- Highlight Rule Callout -->
        <div class="bg-blue-50/70 border border-blue-200 rounded-lg p-3.5 flex items-start gap-3 text-xs text-blue-900">
            <span class="px-1.5 py-0.5 bg-blue-600 text-white rounded font-bold text-[10px] shrink-0 mt-0.5">ATURAN MULTI-LOKASI</span>
            <p class="leading-relaxed">
                Guru dengan 2 penugasan (contoh: <strong>Ahmad Fauzi, S.Kom</strong> di Kampus Putra dan Putri) memiliki baris evaluasi terpisah. Tap di gerbang Putra memvalidasi tugas Putra, sedangkan penugasan Putri tetap berstatus <code class="font-mono bg-white px-1 rounded border border-blue-200">UNCONFIRMED</code> sampai tap di gerbang Putri atau ada dispensasi resmi.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="TOTAL PENUGASAN HARI INI" value="{{ $stats['total_assignments'] }}" unit="Tugas" subtitle="Putra & Putri digabung" color="blue">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
            </x-stat-card>
            <x-stat-card title="TERKONFIRMASI HADIR" value="{{ $stats['present'] }}" unit="Tugas" subtitle="Tap RFID sesuai lokasi tugas" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </x-stat-card>
            <x-stat-card title="BELUM TAP (PENDING)" value="{{ $stats['unconfirmed'] }}" unit="Tugas" subtitle="Menunggu jadwal masuk lokasi" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </x-stat-card>
            <x-stat-card title="DINAS / TUGAS LUAR" value="{{ $stats['official_duty'] }}" unit="Tugas" subtitle="Disetujui via E-Perizinan" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </x-stat-card>
        </div>

        <x-datatable title="Kehadiran Berdasarkan Penugasan Kampus"
                     subtitle="Setiap baris merepresentasikan 1 penugasan aktif dari Data Center."
                     searchPlaceholder="Cari nama guru, kode tugas..."
                     :items="$records"
                     renderer="guru"
                     :perPage="5"
                     defaultSort="name"
                     exportFilename="presensi-guru-penugasan.csv">
            <x-slot:filters>
                <select data-dt-filter="campus" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Lokasi</option>
                    <option value="Kampus Putra">Kampus Putra</option>
                    <option value="Kampus Putri">Kampus Putri</option>
                </select>
                <select data-dt-filter="status" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="PRESENT">Hadir</option>
                    <option value="LATE">Terlambat</option>
                    <option value="UNCONFIRMED">Belum Tap</option>
                    <option value="OFFICIAL_DUTY">Tugas Luar</option>
                </select>
            </x-slot:filters>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Nama Pendidik & Kode Tugas</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Lokasi Penugasan</th>
                    <th class="px-5 py-3">Jam Kerja Wajib</th>
                    <th class="px-5 py-3">Tap Masuk</th>
                    <th class="px-5 py-3">Tap Keluar</th>
                    <th class="px-5 py-3">Status Evaluasi</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>
</x-app-shell>
