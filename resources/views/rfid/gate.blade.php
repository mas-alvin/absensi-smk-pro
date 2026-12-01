<x-app-shell
    title="Terminal Gate & Live Tap"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Terminal Gate & Live Tap'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Terminal Gate & Live Tap"
            description="Pemantauan kesehatan reader RFID tiap gerbang, deteksi duplikasi tap, serta input tap manual satpam."
        />

        <!-- Device Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($devices as $d)
                <div class="bg-white rounded-lg border border-slate-200/90 p-4 shadow-2xs space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ $d['code'] }}</span>
                            <h3 class="font-bold text-slate-800 text-sm mt-1.5">{{ $d['name'] }}</h3>
                            <p class="text-[11px] text-slate-500">{{ $d['campus'] }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span> Online
                        </span>
                    </div>
                    <div class="pt-2 border-t border-slate-100 text-[11px] text-slate-600 space-y-1">
                        <div class="flex justify-between"><span>Mode Arah:</span><span class="font-mono font-semibold">{{ $d['type'] }}</span></div>
                        <div class="flex justify-between"><span>IP Endpoint:</span><span class="font-mono">{{ $d['ip'] }}</span></div>
                        <div class="flex justify-between"><span>Total Tap Hari Ini:</span><span class="font-bold text-slate-800">{{ $d['taps_today'] }} Event</span></div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Live Event Feed -->
        <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs overflow-hidden">
            <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm md:text-base">Stream Event Mentah (Immutable Log)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Event duplikat dalam rentang &lt; 15 detik otomatis ditolak oleh aturan idempotency &amp; debounce.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-simulate-tap class="px-3 py-1.5 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                        Simulasikan Tap Kartu
                    </button>
                    <button type="button" data-modal-open="modal-device-gate" class="px-3 py-1.5 rounded-md border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition-colors cursor-pointer">
                        + Terminal Gate
                    </button>
                    <button type="button" data-modal-open="modal-manual-tap" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                        + Tap Manual Satpam
                    </button>
                </div>
            </div>

            <div data-live-tap-feed class="divide-y divide-slate-100">
                @foreach($recentEvents as $ev)
                    <div class="p-3.5 flex items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $ev['validation'] === 'VALID' ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            <div class="min-w-0">
                                <p class="font-semibold text-xs text-slate-900 truncate">{{ $ev['name'] }} <span class="font-normal text-slate-400">({{ $ev['role'] }})</span></p>
                                <p class="text-[11px] text-slate-500 font-mono truncate">{{ $ev['uid'] }} • {{ $ev['gate'] }} • {{ $ev['time'] }} WIB</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-semibold border shrink-0 {{ $ev['validation'] === 'VALID' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200' }}">
                            {{ $ev['badge'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Tap Manual Satpam -->
    <div id="modal-manual-tap" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Input Tap Manual Darurat (Satpam)</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Cari Nama / NIS / NIP</label>
                    <input type="text" placeholder="Ketik nama siswa atau guru..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Lokasi Gerbang</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option>Gerbang Utama Putra</option>
                            <option>Gerbang Utama Putri</option>
                            <option>Pos Asrama &amp; Kos Mitra</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Arah Event</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option value="CHECK_IN">CHECK_IN (Masuk)</option>
                            <option value="CHECK_OUT">CHECK_OUT (Pulang)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Alasan (Kartu tertinggal / rusak)</label>
                    <input type="text" placeholder="Tercatat dengan source = MANUAL" class="w-full border border-slate-200 rounded-md px-3 py-2">
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Event tap manual satpam berhasil ditambahkan ke log." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Catat Event Manual</button>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Terminal Gate -->
    <div id="modal-device-gate" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Registrasi Terminal Gate RFID</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kode Terminal</label>
                        <input type="text" placeholder="GATE-ASRAMA-01" class="w-full border border-slate-200 rounded-md px-3 py-2 font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Zona / Kampus</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option>Kampus Putra</option>
                            <option>Kampus Putri</option>
                            <option>Asrama &amp; Kos Mitra</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nama Terminal Gerbang</label>
                    <input type="text" placeholder="Contoh: Reader Pos Asrama Putra" class="w-full border border-slate-200 rounded-md px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">IP Endpoint Reader</label>
                        <input type="text" placeholder="192.168.10.25" class="w-full border border-slate-200 rounded-md px-3 py-2 font-mono">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Mode Arah</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2">
                            <option>CHECK_IN / CHECK_OUT</option>
                            <option>CHECK_IN ONLY</option>
                            <option>CURFEW_CHECK (Jam Malam Kos)</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Terminal gate RFID baru berhasil didaftarkan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan Terminal</button>
            </div>
        </div>
    </div>
</x-app-shell>
