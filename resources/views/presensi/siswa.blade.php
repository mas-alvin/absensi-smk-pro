<x-app-shell
    title="Presensi Siswa"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Presensi Siswa'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Presensi Siswa"
            description="Evaluasi tap masuk pertama, tap keluar terakhir, aturan batas waktu, dan integrasi izin resmi siswa per kampus."
            :primaryAction="['label' => 'Koreksi Status Piket', 'modal' => 'modal-manual-rekap']"
            :secondaryActions="[
                ['label' => 'Presensi Guru & Staf', 'href' => route('presensi.guru')],
            ]"
        />

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="HADIR TEPAT WAKTU" value="{{ $stats['present'] }}" unit="Siswa" subtitle="Tap sebelum 06:45 WIB" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </x-stat-card>
            <x-stat-card title="TERLAMBAT (LATE)" value="{{ $stats['late'] }}" unit="Siswa" subtitle="Melewati grace period" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-stat-card>
            <x-stat-card title="SAKIT / IZIN / TUGAS" value="{{ $stats['excused'] }}" unit="Siswa" subtitle="Terhubung modul E-Perizinan" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </x-stat-card>
            <x-stat-card title="BELUM TAP / ALPA" value="{{ $stats['absent'] }}" unit="Siswa" subtitle="Evaluasi cutoff jam 09:00 WIB" color="rose">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </x-stat-card>
        </div>

        <!-- Interactive DataTable -->
        <x-datatable title="Daftar Rekap Kehadiran Siswa Harian"
                     subtitle="Gunakan filter kampus dan status atau export rekap ke format CSV."
                     searchPlaceholder="Cari nama, NIS, rombel..."
                     :items="$records"
                     renderer="siswa"
                     :perPage="5"
                     defaultSort="name"
                     exportFilename="rekap-presensi-siswa.csv">
            <x-slot:filters>
                <select data-dt-filter="campus" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 cursor-pointer">
                    <option value="all">Semua Kampus</option>
                    <option value="Kampus Putra">Kampus Putra</option>
                    <option value="Kampus Putri">Kampus Putri</option>
                </select>
                <select data-dt-filter="status" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="PRESENT">Hadir</option>
                    <option value="LATE">Terlambat</option>
                    <option value="SICK">Sakit</option>
                    <option value="OFFICIAL_DUTY">Tugas Luar</option>
                    <option value="UNCONFIRMED">Belum Tap</option>
                </select>
            </x-slot:filters>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70 transition-colors">
                        <div class="flex items-center gap-1.5"><span>Siswa & Rombel</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Lokasi Kampus</th>
                    <th data-dt-sort="tap_in" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70 transition-colors">
                        <div class="flex items-center gap-1.5"><span>Tap Masuk</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Tap Pulang</th>
                    <th class="px-5 py-3">Status Akhir</th>
                    <th class="px-5 py-3">Keterangan / Verifikasi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>

    <!-- Modal Koreksi Piket -->
    <div id="modal-manual-rekap" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Koreksi Status Kehadiran Siswa</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Siswa / NIS</label>
                    <input type="text" placeholder="Contoh: Fajar Maulana (20260107)" class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Baru</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option value="SICK">Sakit (SICK)</option>
                        <option value="LEAVE">Izin Resmi (LEAVE)</option>
                        <option value="PRESENT">Hadir Manual (PRESENT)</option>
                        <option value="ABSENT">Alpa (ABSENT)</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Alasan Koreksi (Tercatat di Audit Log)</label>
                    <textarea rows="2" placeholder="Wajib diisi untuk jejak audit..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan & Catat Audit</button>
            </div>
        </div>
    </div>
</x-app-shell>
