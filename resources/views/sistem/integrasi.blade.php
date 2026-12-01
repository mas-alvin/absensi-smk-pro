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
            :primaryAction="['label' => 'Sinkronisasi Manual', 'onClick' => '']"
            :secondaryActions="[
                ['label' => 'Audit Log & Koreksi', 'href' => route('audit.index')],
            ]"
        />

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
</x-app-shell>
