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
            :primaryAction="['label' => 'Tambah Kebijakan Jam', 'onClick' => '']"
            :secondaryActions="[
                ['label' => 'E-Perizinan & Tugas Luar', 'href' => route('izin.index')],
            ]"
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
</x-app-shell>
