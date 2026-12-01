<x-app-shell
    title="E-Perizinan & Tugas Luar"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'E-Perizinan & Tugas Luar'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="E-Perizinan & Tugas Luar"
            description="Persetujuan izin sakit, izin keluarga, dispensasi lomba, serta tugas luar guru dan siswa."
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="MENUNGGU PERSETUJUAN" value="{{ $stats['pending'] }}" unit="Berkas" subtitle="Perlu validasi pimpinan/piket" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </x-stat-card>
            <x-stat-card title="DISETUJUI BULAN INI" value="{{ $stats['approved_month'] }}" unit="Izin" subtitle="Sakit, izin keluarga & dispensasi" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </x-stat-card>
            <x-stat-card title="TUGAS LUAR / DINAS" value="{{ $stats['official_duty'] }}" unit="Surat" subtitle="Lomba, PKL & dinas guru" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
            </x-stat-card>
            <x-stat-card title="OTOMASI GATE RULE" value="{{ $stats['auto_excused'] }}" subtitle="Mencegah status ALPA palsu" color="blue">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" /></svg>
            </x-stat-card>
        </div>

        <x-datatable title="Antrean Persetujuan &amp; Riwayat Perizinan"
                     subtitle="Status izin dipisahkan dari status absensi agar histori evaluasi tetap bersih dan dapat diaudit."
                     searchPlaceholder="Cari pemohon, judul izin..."
                     :items="$permissions"
                     renderer="perizinan"
                     :perPage="5"
                     defaultSort="person_name"
                     exportFilename="rekap-perizinan-absensi.csv">
            <x-slot:filters>
                <select data-dt-filter="status" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="SUBMITTED">Menunggu</option>
                    <option value="APPROVED">Disetujui</option>
                    <option value="REJECTED">Ditolak</option>
                </select>
                <select data-dt-filter="permission_type" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Jenis</option>
                    <option value="SICK">Sakit</option>
                    <option value="LEAVE">Izin Keluarga</option>
                    <option value="OFFICIAL_DUTY">Tugas Luar</option>
                    <option value="COMPETITION">Lomba / LKS</option>
                    <option value="DISPENSATION">Dispensasi Guru</option>
                </select>
            </x-slot:filters>

            <x-slot:actions>
                <button type="button" data-modal-open="modal-new-izin" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    + Ajukan Izin
                </button>
            </x-slot:actions>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="person_name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Pemohon</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Judul &amp; Jenis Izin</th>
                    <th class="px-5 py-3">Rentang Berlaku</th>
                    <th class="px-5 py-3">Efek Target</th>
                    <th class="px-5 py-3">Status Izin</th>
                    <th class="px-5 py-3 text-right">Aksi Persetujuan</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>

    <!-- Modal Pengajuan Izin -->
    <div id="modal-new-izin" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Pengajuan Izin / Tugas Luar Resmi</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kategori Pemohon</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option value="Siswa Reguler">Siswa Reguler</option>
                            <option value="Anak Kos & Asrama">Anak Kos &amp; Asrama</option>
                            <option value="Guru / Staf">Guru &amp; Staf</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama / NIS / NIP</label>
                        <input type="text" placeholder="Cari nama..." class="w-full border border-slate-200 rounded-md px-3 py-2">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Jenis Izin</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option value="SICK">Sakit (SICK)</option>
                            <option value="LEAVE">Izin Pribadi / Keluarga</option>
                            <option value="CURFEW_LEAVE">Izin Keluar / Pulang Anak Kos</option>
                            <option value="OFFICIAL_DUTY">Tugas Luar / LKS</option>
                            <option value="DISPENSATION">Dispensasi Kampus</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Efek Target</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option value="EXCUSE_GATE">EXCUSE_GATE (Gerbang Sekolah)</option>
                            <option value="EXCUSE_DORM">EXCUSE_DORM (Jam Malam Kos/Asrama)</option>
                            <option value="EXCUSE_ASSIGNMENT">EXCUSE_ASSIGNMENT (Guru)</option>
                            <option value="REPLACE_ATTENDANCE">REPLACE_ATTENDANCE</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Berlaku Dari</label>
                        <input type="datetime-local" class="w-full border border-slate-200 rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Sampai Dengan</label>
                        <input type="datetime-local" class="w-full border border-slate-200 rounded-md px-3 py-2">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Alasan &amp; Lampiran Bukti (Opsional)</label>
                    <textarea rows="2" placeholder="Lampirkan keterangan resmi atau nomor kontak wali..." class="w-full border border-slate-200 rounded-md px-3 py-2 mb-2"></textarea>
                    <input type="file" class="block w-full text-[11px] text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Pengajuan izin berhasil dikirim ke antrean persetujuan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Kirim Pengajuan</button>
            </div>
        </div>
    </div>

    <!-- Modal Persetujuan / Detail Izin -->
    <div id="modal-approval-izin" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800"><span data-modal-action>Proses</span> Pengajuan E-Perizinan</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5"><span data-modal-name class="font-semibold text-slate-700">-</span> &bull; <span data-modal-meta>-</span></p>
                </div>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Keputusan Verifikator</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option value="APPROVED">Setujui (Otomatis Update Status Kehadiran)</option>
                        <option value="REJECTED">Tolak Pengajuan</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Persetujuan / Penolakan</label>
                    <textarea rows="2" placeholder="Catatan akan dikirimkan kepada pemohon & wali pembina..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Tutup</button>
                <button type="button" data-modal-close data-toast="Keputusan E-Perizinan berhasil disimpan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan Keputusan</button>
            </div>
        </div>
    </div>
</x-app-shell>
