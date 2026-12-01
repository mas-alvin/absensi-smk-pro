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
                <select data-dt-filter="residence_type" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 cursor-pointer">
                    <option value="all">Semua Domisili</option>
                    <option value="Asrama">Asrama</option>
                    <option value="Anak Kos">Anak Kos</option>
                    <option value="Reguler">Reguler</option>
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

            <x-slot:actions>
                <button type="button" data-modal-open="modal-absen-kos" class="px-3 py-1.5 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                    Absen Anak Kos &amp; Asrama
                </button>
                <button type="button" data-modal-open="modal-manual-rekap" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    + Koreksi Status Piket
                </button>
            </x-slot:actions>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70 transition-colors">
                        <div class="flex items-center gap-1.5"><span>Siswa & Rombel</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Domisili</th>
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
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kategori Hunian</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                            <option value="Reguler">Siswa Reguler</option>
                            <option value="Anak Kos & Asrama">Anak Kos & Asrama</option>
                        </select>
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
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Siswa / NIS</label>
                    <input type="text" placeholder="Contoh: Fajar Maulana (20260107)" class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Alasan Koreksi (Tercatat di Audit Log)</label>
                    <textarea rows="2" placeholder="Wajib diisi untuk jejak audit..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Koreksi status presensi siswa berhasil disimpan ke log piket." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan & Catat Audit</button>
            </div>
        </div>
    </div>

    <!-- Modal Verifikasi Kehadiran Siswa (Row Action) -->
    <div id="modal-verifikasi-siswa" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800">Verifikasi Kehadiran Siswa</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5"><span data-modal-name class="font-semibold text-slate-700">-</span> &bull; <span data-modal-meta>-</span></p>
                </div>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Status Verifikasi</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option value="PRESENT">Hadir Tepat Waktu (PRESENT)</option>
                        <option value="LATE">Terlambat (LATE)</option>
                        <option value="SICK">Sakit dengan Surat Dokter (SICK)</option>
                        <option value="LEAVE">Izin Orang Tua / Wali Kos (LEAVE)</option>
                        <option value="ABSENT">Tanpa Keterangan (ABSENT)</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Waktu Tap Masuk</label>
                        <input type="time" value="06:45" class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Waktu Tap Pulang / Kos</label>
                        <input type="time" value="15:30" class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Verifikator Piket / Pembina</label>
                    <textarea rows="2" placeholder="Contoh: Sudah konfirmasi dengan wali kelas atau ibu kos..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Status kehadiran siswa berhasil diverifikasi." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan Verifikasi</button>
            </div>
        </div>
    </div>

    <!-- Modal Absen Anak Kos & Asrama -->
    <div id="modal-absen-kos" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-2xl bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800">Checklist Presensi Anak Kos & Asrama</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Monitoring absensi apel malam & jam malam penghuni asrama maupun kos mitra.</p>
                </div>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-slate-50 p-3 rounded-lg border border-slate-200">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Sesi Absen</label>
                        <select class="w-full border border-slate-200 bg-white rounded-md px-2.5 py-1.5 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                            <option>Apel Malam (21:00 WIB)</option>
                            <option>Berangkat Sekolah (06:15 WIB)</option>
                            <option>Sholat Subuh / Diniyah</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kelompok Hunian</label>
                        <select class="w-full border border-slate-200 bg-white rounded-md px-2.5 py-1.5 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                            <option>Semua (Asrama & Anak Kos)</option>
                            <option>Asrama Sekolah</option>
                            <option>Anak Kos Mitra</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Petugas / Pembina</label>
                        <input type="text" value="Ust. Fikri (Pembina)" class="w-full border border-slate-200 bg-white rounded-md px-2.5 py-1.5 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div class="max-h-72 overflow-y-auto border border-slate-200 rounded-lg divide-y divide-slate-100">
                    @foreach($dormResidents ?? [] as $res)
                        <div class="p-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-slate-50/70">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-slate-800">{{ $res['name'] }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $res['type'] }}</span>
                                </div>
                                <p class="text-[11px] text-slate-500">{{ $res['class'] }} &bull; {{ $res['location'] }} &bull; {{ $res['curator'] }}</p>
                            </div>
                            <select class="border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                                <option value="PRESENT" @selected(($res['status'] ?? '') === 'PRESENT')>Hadir di Kamar</option>
                                <option value="LEAVE" @selected(($res['status'] ?? '') === 'LEAVE')>Izin Keluar / Pulang</option>
                                <option value="LATE" @selected(($res['status'] ?? '') === 'LATE')>Terlambat Jam Malam</option>
                                <option value="ABSENT">Belum Kembali (Alpa)</option>
                            </select>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Tutup</button>
                <button type="button" data-modal-close data-toast="Checklist presensi anak kos & asrama berhasil disimpan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan Presensi Hunian</button>
            </div>
        </div>
    </div>
</x-app-shell>
