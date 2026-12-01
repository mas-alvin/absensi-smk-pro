<x-app-shell
    title="Audit Log & Koreksi"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Audit Log & Koreksi'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Audit Log & Koreksi"
            description="Rekaman permanen perubahan status harian, persetujuan izin, kartu RFID, dan perangkat gerbang."
            :secondaryActions="[
                ['label' => 'Presensi Siswa', 'href' => route('presensi.siswa')],
            ]"
        />

        <x-datatable title="Riwayat Audit Sistem Presensi"
                     subtitle="Event tap mentah tidak pernah dihapus; setiap revisi tercatat pelaku, nilai sebelum, sesudah, dan alasannya."
                     searchPlaceholder="Cari aktor, entitas, alasan..."
                     :items="$logs"
                     renderer="audit"
                     :perPage="5"
                     defaultSort="timestamp"
                     defaultDirection="desc"
                     exportFilename="audit-log-presensi.csv">
            <x-slot:filters>
                <select data-dt-filter="entity_type" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Entitas</option>
                    <option value="DAILY_ATTENDANCE">Daily Attendance</option>
                    <option value="PERMISSION">Permission</option>
                    <option value="CARD">RFID Card</option>
                    <option value="DEVICE">Gate Device</option>
                </select>
            </x-slot:filters>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="timestamp" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Waktu Tindakan</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Pelaku (Actor)</th>
                    <th class="px-5 py-3">Entitas</th>
                    <th class="px-5 py-3">Aksi</th>
                    <th class="px-5 py-3">Perubahan (Before → After)</th>
                    <th class="px-5 py-3">Alasan / Catatan</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>
</x-app-shell>
