<x-app-shell
    title="Pertemuan ke-{{ $meetingNumber }} — {{ $course['name'] }}"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Absensi & Jurnal Mapel', 'href' => route('presensi.mapel')],
        ['label' => $course['name'], 'href' => route('presensi.mapel.show', $course['code'])],
        ['label' => 'Pertemuan ke-' . $meetingNumber],
    ]"
>
    <div id="subject-attendance-root" class="space-y-6">
        <script type="application/json" data-mapel-students>{!! json_encode($students) !!}</script>

        <x-page-header
            variant="detail"
            :backHref="route('presensi.mapel.show', $course['code'])"
            backTooltip="Kembali ke matriks pertemuan"
            title="Pertemuan ke-{{ $meetingNumber }} • {{ $course['name'] }}"
            description="Validasi kehadiran siswa kelas {{ $course['class_name'] }} berdasarkan tap gerbang hari ini ({{ $meetingMeta['full_date'] }}). Siswa yang belum tap otomatis Alpa."
        />

        <!-- Banner Status Tap Gerbang Guru + Sinkronisasi -->
        <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs p-4 sm:p-5 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs shrink-0">
                        {{ substr($teacherGateLog['name'], 0, 2) }}
                    </div>
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="font-bold text-slate-900 text-sm">{{ $teacherGateLog['name'] }}</h2>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Guru Sudah Tap Gerbang • {{ $teacherGateLog['tap_in'] }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500">
                            {{ $course['class_name'] }} ({{ $course['room'] }}) &bull; {{ $teacherGateLog['gate'] }} &bull; Pertemuan ke-{{ $meetingNumber }} ({{ $meetingMeta['mode'] }})
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button"
                            data-sync-gate-btn
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Ambil Data Tap Gerbang Hari Ini</span>
                    </button>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[11px] text-slate-500">
                <p>
                    <strong>Sinkronisasi Otomatis:</strong> Siswa yang tap gerbang langsung terisi <em>Hadir / Terlambat</em>, yang memiliki surat disetujui terisi <em>Sakit / Izin</em>, sedangkan yang <strong>belum tap gerbang otomatis menjadi Alpa</strong> sampai divalidasi guru.
                </p>
                <span data-sync-timestamp class="font-mono text-emerald-700 font-semibold shrink-0">Sinkron gerbang: Aktif</span>
            </div>
        </div>

        <!-- 4 Real-Time KPI Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="HADIR (TAP GERBANG)" value="0" valueSelector="present" unit="Siswa" subtitle="Tercatat hadir di kelas" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </x-stat-card>
            <x-stat-card title="TERLAMBAT MASUK" value="0" valueSelector="late" unit="Siswa" subtitle="Tap melewati batas 06:45 WIB" color="orange">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </x-stat-card>
            <x-stat-card title="SAKIT / IZIN RESMI" value="0" valueSelector="excused" unit="Siswa" subtitle="Sinkron dari E-Perizinan" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            </x-stat-card>
            <x-stat-card title="OTOMATIS ALPA (BELUM TAP)" value="0" valueSelector="absent" unit="Siswa" subtitle="Tidak ada tap gerbang hari ini" color="rose">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </x-stat-card>
        </div>

        <!-- Level 3: Daftar Validasi Kehadiran Siswa per Pertemuan (Responsive Cards on Mobile + Table on Desktop) -->
        <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm md:text-base">Daftar Hadir Siswa — Pertemuan ke-{{ $meetingNumber }}</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ubah status atau isi keterangan apabila siswa lupa membawa kartu RFID atau izin keluar di jam pelajaran.</p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 w-full md:w-auto">
                    <div class="relative w-full sm:w-56">
                        <input type="text"
                               data-mapel-search
                               placeholder="Cari nama atau NIS..."
                               class="bg-slate-50 border border-slate-200 rounded-md pl-8 pr-3 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 w-full" />
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>

                    <select data-mapel-filter class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 cursor-pointer w-full sm:w-auto">
                        <option value="all">Semua Status</option>
                        <option value="PRESENT">Hadir</option>
                        <option value="LATE">Terlambat</option>
                        <option value="SICK">Sakit</option>
                        <option value="LEAVE">Izin</option>
                        <option value="ABSENT">Alpa</option>
                    </select>
                </div>
            </div>

            <!-- Mobile Cards View (< 768px) -->
            <div data-mapel-mobile class="md:hidden divide-y divide-slate-100"></div>

            <!-- Desktop Table View (>= 768px) -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 border-b border-slate-100 text-slate-400 uppercase font-semibold text-[10px] tracking-wider">
                        <tr>
                            <th class="px-4 py-3 w-12">No.</th>
                            <th class="px-4 py-3">NIS</th>
                            <th class="px-4 py-3">Siswa &amp; Domisili</th>
                            <th class="px-4 py-3 text-center">L/P</th>
                            <th class="px-4 py-3">Log Tap Gerbang</th>
                            <th class="px-4 py-3">Status Kehadiran</th>
                            <th class="px-4 py-3">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody data-mapel-tbody class="divide-y divide-slate-100"></tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                <p data-mapel-summary class="text-slate-500">Menampilkan semua siswa tersinkronisasi tap gerbang.</p>
                <div class="flex items-center gap-1.5 w-full sm:w-auto justify-end">
                    <button type="button" data-mapel-prev class="px-3 py-1.5 rounded border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40 cursor-pointer">Sebelumnya</button>
                    <button type="button" data-mapel-next class="px-3 py-1.5 rounded border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 disabled:opacity-40 cursor-pointer">Selanjutnya</button>
                </div>
            </div>
        </div>

        <!-- Jurnal Mengajar Guru -->
        <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Jurnal Pertemuan Mata Pelajaran</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Diisi oleh guru pengampu sebagai berita acara pertemuan ke-{{ $meetingNumber }}.</p>
                </div>
                <span class="px-2.5 py-1 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 self-start sm:self-auto">
                    Validasi Siswa + Jurnal Guru
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Materi / Topik Pertemuan</label>
                    <input type="text" value="{{ $meetingMeta['topic'] }}" class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Mode Pertemuan</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option @selected($meetingMeta['mode'] === 'Tatap Muka')>Tatap Muka</option>
                        <option @selected($meetingMeta['mode'] === 'PTS')>Penilaian Tengah Semester (PTS)</option>
                        <option @selected($meetingMeta['mode'] === 'PAS')>Penilaian Akhir Semester (PAS)</option>
                        <option>Praktikum Lab / Bengkel</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Kelas / Tindak Lanjut</label>
                    <input type="text" placeholder="Contoh: Siswa tanpa tap dikonfirmasi dengan wali kelas..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="pt-2 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2">
                <button type="button" data-sync-gate-btn class="px-3.5 py-2 border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 rounded-md text-xs font-semibold cursor-pointer text-center">
                    Sinkron Ulang Tap Gerbang
                </button>
                <button type="button" data-save-journal-btn class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold shadow-xs cursor-pointer text-center">
                    Simpan Validasi &amp; Jurnal
                </button>
            </div>
        </div>
    </div>
</x-app-shell>
