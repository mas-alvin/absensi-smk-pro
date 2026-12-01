<x-app-shell
    title="Aturan & Jam Masuk"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Aturan & Jam Masuk'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Aturan & Jam Masuk"
            description="Pengaturan batas terlambat, toleransi keterlambatan, cutoff alpa, dan pengecualian hari libur akademik."
        />

        <!-- Rules Interactive DataTable -->
        <x-datatable title="Matriks Aturan Berlaku per Kategori & Kampus"
                     subtitle="Aturan dapat dibedakan untuk Siswa vs Guru/Staf serta Kampus Putra vs Putri."
                     searchPlaceholder="Cari kode aturan, target lokasi..."
                     :items="$rules"
                     renderer="aturan"
                     :perPage="5"
                     defaultSort="code"
                     exportFilename="aturan-jam-masuk-absensi.csv">
            <x-slot:actions>
                <button type="button" data-modal-open="modal-aturan-jam" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    + Tambah Kebijakan Jam
                </button>
            </x-slot:actions>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="code" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Kode Aturan</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Target Lokasi &amp; Kategori</th>
                    <th class="px-5 py-3">Batas Tepat Waktu</th>
                    <th class="px-5 py-3">Toleransi (Grace)</th>
                    <th class="px-5 py-3">Cutoff Evaluasi Alpa</th>
                    <th class="px-5 py-3">Kebijakan Pulang</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </x-slot:head>
        </x-datatable>

        <!-- Synced Calendar Exceptions -->
        <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs p-5 space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Pengecualian Hari Libur &amp; Agenda Ujian</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ditarik otomatis dari API kalender SMK Akademik agar tidak menimbulkan status alpa palsu saat libur.</p>
                </div>
                <span class="text-[11px] font-mono px-2.5 py-1 rounded bg-slate-100 text-slate-600">Synced with Akademik</span>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach($holidays as $h)
                    <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div>
                            <p class="font-semibold text-slate-800">{{ $h['title'] }} <span class="font-mono text-slate-400 ml-1">({{ $h['date'] }})</span></p>
                            <p class="text-[11px] text-slate-500">Sumber: {{ $h['source'] }}</p>
                        </div>
                        <span class="px-2.5 py-1 rounded bg-amber-50 text-amber-800 border border-amber-200 font-semibold text-[11px] self-start sm:self-auto">
                            {{ $h['effect'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Tambah / Edit Kebijakan Jam & Jam Malam Kos -->
    <div id="modal-aturan-jam" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800">Kebijakan Jam Masuk &amp; Jam Malam</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5"><span data-modal-name class="font-semibold text-slate-700">Aturan Baru</span> &bull; <span data-modal-meta>Konfigurasi Rule</span></p>
                </div>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Target Kategori</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                            <option>Siswa Reguler</option>
                            <option>Anak Kos &amp; Asrama (Jam Malam)</option>
                            <option>Guru &amp; Staf</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Kampus / Zona</label>
                        <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                            <option>Semua Kampus</option>
                            <option>Kampus Putra</option>
                            <option>Kampus Putri</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Batas Tepat Waktu</label>
                        <input type="time" value="06:45" class="w-full border border-slate-200 rounded-md px-2.5 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Toleransi (Menit)</label>
                        <input type="number" value="15" class="w-full border border-slate-200 rounded-md px-2.5 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Cutoff Alpa</label>
                        <input type="time" value="09:00" class="w-full border border-slate-200 rounded-md px-2.5 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Kebijakan Tap Pulang / Apel Malam</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option>Wajib Tap Pulang</option>
                        <option>Wajib Apel Malam / Pos Kos (21:00 WIB)</option>
                        <option>Opsional</option>
                    </select>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Kebijakan aturan jam berhasil disimpan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Simpan Kebijakan</button>
            </div>
        </div>
    </div>
</x-app-shell>
