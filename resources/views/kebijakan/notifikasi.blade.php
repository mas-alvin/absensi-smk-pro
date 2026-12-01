<x-app-shell
    title="Notifikasi Wali & Pesan"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Notifikasi Wali & Pesan'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Notifikasi Wali & Pesan"
            description="Pengiriman otomatis status kehadiran, keterlambatan, dan alpa siswa ke WhatsApp wali murid serta persiapan Aplikasi Pesan Wali Mandiri."
        />

        <!-- Dual Channel Architecture Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded-lg border border-emerald-200/90 p-5 shadow-2xs space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800">
                            Kanal Aktif Saat Ini
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm md:text-base mt-1.5">WhatsApp Gateway Sekolah</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Mengirim pesan otomatis begitu siswa tap gerbang (Hadir / Terlambat) atau melewati batas cutoff Alpa.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Terhubung
                    </span>
                </div>
                <div class="bg-slate-50 border border-slate-200/80 rounded-md p-3 text-xs text-slate-600 flex items-center justify-between">
                    <span>Trigger otomatis: <strong>Tap Masuk, Terlambat, Izin, Alpa</strong></span>
                    <button type="button" data-modal-open="modal-aturan-notifikasi" class="text-emerald-700 hover:text-emerald-800 font-semibold cursor-pointer">
                        Atur Trigger →
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-indigo-200/90 p-5 shadow-2xs space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-indigo-100 text-indigo-800">
                            Pengembangan Mandiri (Non-WA)
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm md:text-base mt-1.5">Aplikasi Pesan &amp; Portal Wali Murid</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Aplikasi khusus orang tua tanpa bergantung WhatsApp: menerima pesan absensi real-time sekaligus pantau rapor &amp; nilai anak.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200 shrink-0">
                        Siap Integrasi
                    </span>
                </div>
                <div class="bg-indigo-50/50 border border-indigo-200/70 rounded-md p-3 text-xs text-indigo-900 flex items-center justify-between">
                    <span>Inbox orang tua: <strong>Notifikasi Absensi + Portal Rapor</strong></span>
                    <button type="button" data-modal-open="modal-preview-app-wali" class="text-indigo-700 hover:text-indigo-800 font-semibold cursor-pointer">
                        Lihat Preview UI Wali →
                    </button>
                </div>
            </div>
        </div>

        <!-- 4 KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="PESAN TERKIRIM HARI INI" value="{{ $stats['sent_today'] }}" unit="Pesan" subtitle="WhatsApp & Pesan Wali App" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" /></svg>
            </x-stat-card>
            <x-stat-card title="NOTIFIKASI HADIR" value="{{ $stats['present_alerts'] }}" unit="Siswa" subtitle="Konfirmasi tap gerbang pagi" color="blue">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </x-stat-card>
            <x-stat-card title="PERINGATAN TERLAMBAT" value="{{ $stats['late_alerts'] }}" unit="Pesan" subtitle="Otomatis terkirim ke wali" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </x-stat-card>
            <x-stat-card title="PERINGATAN ALPA CUTOFF" value="{{ $stats['absent_alerts'] }}" unit="Pesan" subtitle="Belum tap hingga 09:00 WIB" color="rose">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </x-stat-card>
        </div>

        <!-- DataTable Riwayat Notifikasi Wali -->
        <x-datatable title="Antrean & Riwayat Pesan Absensi ke Orang Tua / Wali"
                     subtitle="Setiap perubahan status kehadiran siswa di gerbang maupun validasi piket tercatat untuk dikirimkan ke wali."
                     searchPlaceholder="Cari nama siswa, wali, nomor..."
                     :items="$logs"
                     renderer="notifikasi"
                     :perPage="5"
                     defaultSort="student_name"
                     exportFilename="log-notifikasi-wali.csv">
            <x-slot:filters>
                <select data-dt-filter="channel" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Kanal</option>
                    <option value="WhatsApp">WhatsApp</option>
                    <option value="Pesan Wali App">Pesan Wali App</option>
                </select>
                <select data-dt-filter="event_type" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Event</option>
                    <option value="PRESENT">Hadir</option>
                    <option value="LATE">Terlambat</option>
                    <option value="SICK">Sakit / Izin</option>
                    <option value="ABSENT">Alpa</option>
                </select>
                <select data-dt-filter="status" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="DELIVERED">Terkirim</option>
                    <option value="READ">Dibaca Wali</option>
                    <option value="QUEUED">Antrean</option>
                </select>
            </x-slot:filters>

            <x-slot:actions>
                <button type="button" data-modal-open="modal-kirim-batch-wali" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    + Kirim Notifikasi Batch
                </button>
            </x-slot:actions>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="student_name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Siswa &amp; Waktu</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Wali / Nomor Tujuan</th>
                    <th class="px-5 py-3">Status Kehadiran</th>
                    <th class="px-5 py-3">Kanal Pengiriman</th>
                    <th class="px-5 py-3">Cuplikan Pesan</th>
                    <th class="px-5 py-3">Status Kirim</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>

    <!-- Modal Detail & Kirim Ulang Pesan Wali -->
    <div id="modal-detail-pesan-wali" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800">Detail Pesan Absensi Wali</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5"><span data-modal-name class="font-semibold text-slate-700">-</span> &bull; <span data-modal-meta>-</span></p>
                </div>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3.5 text-slate-800 leading-relaxed">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 mb-1">Isi Pesan Terkirim</p>
                    <p data-modal-message>-</p>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kirim Ulang Melalui Kanal</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option>WhatsApp Gateway</option>
                        <option>Aplikasi Pesan Wali Mandiri (In-App)</option>
                        <option>Keduanya (WhatsApp + Aplikasi Wali)</option>
                    </select>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Tutup</button>
                <button type="button" data-modal-close data-toast="Notifikasi absensi berhasil dikirim ulang ke wali murid." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Kirim Ulang Sekarang</button>
            </div>
        </div>
    </div>

    <!-- Modal Pengaturan Auto-Kirim Notifikasi -->
    <div id="modal-aturan-notifikasi" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Aturan Auto-Kirim Notifikasi Orang Tua</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-2.5 text-xs">
                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded border-slate-300 text-emerald-600">
                    <div>
                        <p class="font-semibold text-slate-800">Auto-Kirim Saat Siswa Tap Masuk (Hadir)</p>
                        <p class="text-[11px] text-slate-500">Kirim konfirmasi jam hadir begitu kartu RFID ditempel di gerbang.</p>
                    </div>
                </label>
                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded border-slate-300 text-emerald-600">
                    <div>
                        <p class="font-semibold text-slate-800">Auto-Kirim Peringatan Keterlambatan</p>
                        <p class="text-[11px] text-slate-500">Langsung kirim notifikasi jika tap masuk melewati batas 06:45 WIB.</p>
                    </div>
                </label>
                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded border-slate-300 text-emerald-600">
                    <div>
                        <p class="font-semibold text-slate-800">Auto-Kirim Saat Cutoff Alpa (09:00 WIB) &amp; Jam Malam Kos</p>
                        <p class="text-[11px] text-slate-500">Peringatan ke orang tua jika anak belum tap gerbang atau terlambat jam malam kos.</p>
                    </div>
                </label>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1 pt-1">Mode Kanal Utama</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                        <option>WhatsApp Gateway (Default Saat Ini)</option>
                        <option>Aplikasi Pesan Wali Mandiri (Prioritas In-App, Fallback WA)</option>
                        <option>Aplikasi Pesan Wali Mandiri Saja (Full Non-WA)</option>
                    </select>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Pengaturan auto-kirim notifikasi wali murid berhasil disimpan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan Aturan</button>
            </div>
        </div>
    </div>

    <!-- Modal Preview Aplikasi Pesan & Portal Wali Mandiri -->
    <div id="modal-preview-app-wali" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 bg-emerald-700 text-white flex items-center justify-between">
                <div>
                    <p class="text-[10px] uppercase tracking-wider text-emerald-200 font-semibold">Konsep Aplikasi Mandiri Orang Tua</p>
                    <h3 class="font-bold text-sm">Pesan Wali E-Al-Mujtama'</h3>
                </div>
                <button type="button" data-modal-close class="text-emerald-100 hover:text-white cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs bg-slate-50">
                <div class="bg-white rounded-lg border border-slate-200 p-3 flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Ananda: Ahmad Rizky Maulana</p>
                        <p class="text-[11px] text-slate-500">XII RPL 1 &bull; Kampus Putra</p>
                    </div>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold text-[10px]">
                        Aktif Hari Ini
                    </span>
                </div>

                <!-- Navigasi Fokus Absensi + Slot Rapor Masa Depan -->
                <div class="grid grid-cols-3 gap-1.5 bg-slate-200/70 p-1 rounded-lg text-[11px] font-semibold text-center">
                    <span class="bg-white text-emerald-700 rounded-md py-1.5 shadow-2xs">Pesan Absensi</span>
                    <span class="text-slate-500 py-1.5">Rapor (Akademik)</span>
                    <span class="text-slate-500 py-1.5">Nilai (Akademik)</span>
                </div>

                <!-- Feed Chat Absensi di Aplikasi Wali -->
                <div class="space-y-2.5 max-h-60 overflow-y-auto">
                    <div class="bg-white rounded-lg border border-slate-200 p-3 space-y-1 shadow-2xs">
                        <div class="flex items-center justify-between">
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold">HADIR GERBANG</span>
                            <span class="text-[10px] text-slate-400 font-mono">Hari ini, 06:38 WIB</span>
                        </div>
                        <p class="text-slate-700 leading-relaxed">
                            Assalamu'alaikum Bapak/Ibu, ananda <strong>Ahmad Rizky Maulana</strong> telah tiba di sekolah melalui <strong>Gerbang Utama Putra</strong> pukul <strong>06:38 WIB</strong> (Tepat Waktu).
                        </p>
                    </div>

                    <div class="bg-white rounded-lg border border-amber-200 p-3 space-y-1 shadow-2xs">
                        <div class="flex items-center justify-between">
                            <span class="px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] font-bold">TERLAMBAT (KEMARIN)</span>
                            <span class="text-[10px] text-slate-400 font-mono">Kemarin, 07:05 WIB</span>
                        </div>
                        <p class="text-slate-700 leading-relaxed">
                            Ananda <strong>Ahmad</strong> tercatat masuk terlambat pada pukul <strong>07:05 WIB</strong> (+20 menit dari batas 06:45 WIB).
                        </p>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-white border-t border-slate-100 flex justify-end">
                <button type="button" data-modal-close class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Tutup Preview</button>
            </div>
        </div>
    </div>

    <!-- Modal Kirim Notifikasi Batch -->
    <div id="modal-kirim-batch-wali" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Kirim Notifikasi Massal ke Orang Tua</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Target Penerima Hari Ini</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                        <option>Semua Siswa Terlambat &amp; Belum Tap (38 Siswa)</option>
                        <option>Hanya Siswa Belum Tap / Alpa (14 Siswa)</option>
                        <option>Hanya Anak Kos Belum Apel Malam</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kanal Pengiriman</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                        <option>WhatsApp Gateway + Aplikasi Pesan Wali</option>
                        <option>WhatsApp Gateway Saja</option>
                        <option>Aplikasi Pesan Wali Mandiri Saja</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Template Tambahan (Opsional)</label>
                    <textarea rows="2" placeholder="Mohon konfirmasi kepada wali kelas apabila ananda berhalangan hadir..." class="w-full border border-slate-200 rounded-md px-3 py-2"></textarea>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Antrean pengiriman notifikasi massal ke wali murid berhasil dijalankan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Kirim Sekarang</button>
            </div>
        </div>
    </div>
</x-app-shell>
