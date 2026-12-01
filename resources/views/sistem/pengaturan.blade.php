<x-app-shell
    title="Pengaturan"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Pengaturan'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="form"
            title="Pengaturan"
            description="Konfigurasi identitas aplikasi, jeda anti-duplikat tap RFID, dan worker evaluasi cutoff harian."
            :primaryAction="['label' => 'Simpan Konfigurasi', 'toast' => 'Konfigurasi operasional gate &amp; debounce berhasil disimpan.']"
            :secondaryActions="[
                ['label' => 'Sinkronisasi & API', 'href' => route('integrasi.index')],
            ]"
        />

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200/90 shadow-2xs p-5 space-y-4 text-xs">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Parameter Operasional Gate &amp; Debounce</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Nama Aplikasi Satelit</label>
                        <input type="text" value="SMK Absensi & Gate RFID (Al-Mujtama')" class="w-full border border-slate-200 rounded-md px-3 py-2 bg-slate-50">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Jeda Anti-Duplikat Tap (Debounce)</label>
                        <input type="text" value="15 Detik" class="w-full border border-slate-200 rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Batas Maksimal Kartu Aktif per Orang</label>
                        <input type="text" value="1 Kartu Aktif" class="w-full border border-slate-200 rounded-md px-3 py-2">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Timezone Evaluasi</label>
                        <input type="text" value="Asia/Jakarta (WIB)" class="w-full border border-slate-200 rounded-md px-3 py-2 bg-slate-50" readonly>
                    </div>
                </div>
                <div class="pt-2 flex justify-end">
                    <button type="button" data-toast="Konfigurasi operasional gate &amp; debounce berhasil disimpan." class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md font-semibold cursor-pointer">
                        Simpan Konfigurasi
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-lg border border-slate-200/90 shadow-2xs p-5 space-y-3 text-xs">
                <h3 class="font-bold text-slate-800 text-sm border-b border-slate-100 pb-3">Info Project &amp; Database</h3>
                <div class="space-y-2 text-slate-600">
                    <div class="flex justify-between"><span>Project:</span><span class="font-mono font-semibold text-slate-800">absensi-smk-pro</span></div>
                    <div class="flex justify-between"><span>Target DB:</span><span class="font-mono text-emerald-700">smk_attendance_db</span></div>
                    <div class="flex justify-between"><span>Autentikasi:</span><span class="font-semibold">OAuth2 SSO Data Center</span></div>
                    <div class="flex justify-between"><span>Versi UI:</span><span class="font-mono">Attendance UI 1.0</span></div>
                </div>
            </div>
        </div>
    </div>
</x-app-shell>
