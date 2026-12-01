<x-app-shell
    title="Sinkronisasi & API"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Sinkronisasi & API'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Sinkronisasi & API"
            description="Koneksi REST API dan sinkronisasi data antara SMK Absensi, SMK Data Center, dan SMK Akademik."
        />

        <div class="bg-white rounded-lg border border-slate-200/90 p-4 sm:p-5 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-800 text-sm">Status Koneksi Layanan Terhubung</h2>
                <p class="text-xs text-slate-500 mt-0.5">Jalankan sinkronisasi manual kapan saja untuk memperbarui data master dan rekap batch.</p>
            </div>
            <button type="button" data-modal-open="modal-sync-manual" class="px-3.5 py-2 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer shrink-0 self-start sm:self-auto">
                Sinkronisasi Manual
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            @foreach($connections as $conn)
                <div class="bg-white rounded-lg border border-slate-200/90 p-5 shadow-2xs space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-900 text-sm md:text-base">{{ $conn['name'] }}</h3>
                            <p class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $conn['endpoint'] }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> {{ $conn['status'] }}
                        </span>
                    </div>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-md p-3 text-xs space-y-1.5 text-slate-700">
                        <p><span class="font-semibold text-slate-800">Pertukaran Data:</span> {{ $conn['sync_items'] }}</p>
                        <p><span class="font-semibold text-slate-800">Sinkronisasi Terakhir:</span> {{ $conn['last_sync'] }}</p>
                        <p><span class="font-semibold text-slate-800">Latensi API:</span> <span class="font-mono text-emerald-700 font-semibold">{{ $conn['latency'] }}</span></p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Batch Endpoint Preview -->
        <div class="bg-white rounded-lg border border-slate-200/90 p-5 shadow-2xs space-y-3">
            <h3 class="font-bold text-slate-800 text-sm">Endpoint Yang Disediakan Oleh SMK Absensi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-md border border-slate-200 bg-slate-50/70">
                    <p class="font-mono font-bold text-emerald-700">POST /api/v1/rfid/tap</p>
                    <p class="text-slate-600 mt-1">Penerima payload UID dari terminal gate dengan bearer token perangkat &amp; anti-duplicate debounce.</p>
                </div>
                <div class="p-3 rounded-md border border-slate-200 bg-slate-50/70">
                    <p class="font-mono font-bold text-blue-700">GET /api/v1/attendances/summary/batch</p>
                    <p class="text-slate-600 mt-1">Menyuplai ringkasan agregat total Sakit/Izin/Alpa per kelas untuk cetak rapor di SMK Akademik.</p>
                </div>
                <div class="p-3 rounded-md border border-slate-200 bg-slate-50/70">
                    <p class="font-mono font-bold text-purple-700">GET /api/v1/attendances/daily-status</p>
                    <p class="text-slate-600 mt-1">Status hadir/terlambat/izin hari berjalan bagi widget dashboard utama Data Center.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Sinkronisasi Manual -->
    <div id="modal-sync-manual" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Sinkronisasi Manual Layanan Terhubung</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-2.5 text-xs">
                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded border-slate-300 text-emerald-600">
                    <div>
                        <p class="font-semibold text-slate-800">Data Santri, Siswa &amp; Anak Kos (SMK Data Center)</p>
                        <p class="text-[11px] text-slate-500">Perbarui domisili asrama/kos, rombel, dan status civitas aktif.</p>
                    </div>
                </label>
                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded border-slate-300 text-emerald-600">
                    <div>
                        <p class="font-semibold text-slate-800">Jadwal &amp; Kalender Libur (SMK Akademik)</p>
                        <p class="text-[11px] text-slate-500">Tarik hari efektif sekolah dan jadwal KBM guru.</p>
                    </div>
                </label>
                <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50 cursor-pointer">
                    <input type="checkbox" checked class="mt-0.5 rounded border-slate-300 text-emerald-600">
                    <div>
                        <p class="font-semibold text-slate-800">Push Batch Rekap Kehadiran</p>
                        <p class="text-[11px] text-slate-500">Kirim status hadir harian ke dashboard akademik &amp; data center.</p>
                    </div>
                </label>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Sinkronisasi manual ke Data Center &amp; Akademik berhasil dijadwalkan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Jalankan Sinkronisasi</button>
            </div>
        </div>
    </div>
</x-app-shell>
