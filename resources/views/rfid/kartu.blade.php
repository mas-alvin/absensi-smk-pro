<x-app-shell
    title="Kartu Pintar RFID"
    :breadcrumb="[
        ['label' => 'Beranda', 'href' => route('dashboard')],
        ['label' => 'Kartu Pintar RFID'],
    ]"
>
    <div class="space-y-6">
        <x-page-header
            variant="list"
            title="Kartu Pintar RFID"
            description="Registrasi UID kartu fisik, pemblokiran kartu hilang, serta pemetaan pemilik dari Data Center."
        />

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card title="TOTAL KARTU TERBIT" value="{{ $stats['total_cards'] }}" unit="Kartu" subtitle="Siswa, Guru & Staf" color="blue">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" /></svg>
            </x-stat-card>
            <x-stat-card title="KARTU AKTIF" value="{{ $stats['active_cards'] }}" unit="Kartu" subtitle="Siap tap di semua gerbang" color="emerald">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
            </x-stat-card>
            <x-stat-card title="HILANG / DIBLOKIR" value="{{ $stats['lost_or_blocked'] }}" unit="Kartu" subtitle="Otomatis ditolak reader" color="rose">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
            </x-stat-card>
            <x-stat-card title="CAKUPAN CIVITAS" value="{{ $stats['coverage'] }}" subtitle="Sudah memiliki kartu aktif" color="purple">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
            </x-stat-card>
        </div>

        <x-datatable title="Registri Kartu Pintar (UID RFID)"
                     subtitle="UID disimpan terpisah di tabel attendance_cards sehingga penggantian kartu tidak memutus histori kehadiran."
                     searchPlaceholder="Cari UID, nama pemilik, NIS/NIP..."
                     :items="$cards"
                     renderer="kartu"
                     :perPage="5"
                     defaultSort="owner_name"
                     exportFilename="daftar-kartu-rfid.csv">
            <x-slot:filters>
                <select data-dt-filter="person_type" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Tipe</option>
                    <option value="STUDENT">Siswa</option>
                    <option value="TEACHER">Guru</option>
                    <option value="STAFF">Staf</option>
                </select>
                <select data-dt-filter="status" class="bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 cursor-pointer">
                    <option value="all">Semua Status</option>
                    <option value="ACTIVE">Aktif</option>
                    <option value="LOST">Hilang</option>
                    <option value="BLOCKED">Diblokir</option>
                </select>
            </x-slot:filters>

            <x-slot:actions>
                <button type="button" data-modal-open="modal-bind-rfid" class="px-3.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-2xs transition-colors cursor-pointer">
                    + Daftarkan Kartu RFID
                </button>
            </x-slot:actions>

            <x-slot:head>
                <tr>
                    <th data-dt-sort="uid" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>UID Kartu RFID</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th data-dt-sort="owner_name" class="px-5 py-3 cursor-pointer hover:bg-slate-100/70">
                        <div class="flex items-center gap-1.5"><span>Pemilik Kartu</span><span data-dt-sort-indicator class="hidden text-slate-400"></span></div>
                    </th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Kampus</th>
                    <th class="px-5 py-3">Tanggal Terbit</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </x-slot:head>
        </x-datatable>
    </div>

    <!-- Modal Register RFID -->
    <div id="modal-bind-rfid" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-bold text-sm text-slate-800">Registrasi &amp; Pairing Kartu RFID</h3>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Scan / Masukkan UID Kartu</label>
                    <input type="text" placeholder="Tempelkan kartu pada USB reader..." class="w-full border border-slate-200 rounded-md px-3 py-2 font-mono focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Pemilik (Proyeksi Data Center)</label>
                    <input type="text" placeholder="Cari NIS / NIP atau Nama..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Kartu RFID berhasil dipasangkan ke data civitas." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Aktifkan Kartu</button>
            </div>
        </div>
    </div>

    <!-- Modal Blokir / Ganti Kartu RFID -->
    <div id="modal-kartu-aksi" data-modal class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">
        <div data-modal-close class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>
        <div class="relative z-10 w-full max-w-md bg-white rounded-xl border border-slate-200 shadow-2xl overflow-hidden">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-slate-800"><span data-modal-action>Kelola Kartu</span> RFID</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5"><span data-modal-name class="font-semibold text-slate-700">-</span> &bull; <span data-modal-meta class="font-mono">-</span></p>
                </div>
                <button type="button" data-modal-close class="text-slate-400 hover:text-slate-600 cursor-pointer">✕</button>
            </div>
            <div class="p-4 space-y-3 text-xs">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tindakan Status Kartu</label>
                    <select class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                        <option value="BLOCKED">Blokir Permanen (Kartu Hilang / Rusak)</option>
                        <option value="REISSUE">Terbitkan UID Pengganti (Pertahankan Histori)</option>
                        <option value="ACTIVE">Aktifkan Kembali Kartu</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">UID Kartu Pengganti (Opsional)</label>
                    <input type="text" placeholder="Scan kartu baru jika langsung diganti..." class="w-full border border-slate-200 rounded-md px-3 py-2 font-mono focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Petugas</label>
                    <textarea rows="2" placeholder="Alasan pemblokiran atau penerbitan ulang..." class="w-full border border-slate-200 rounded-md px-3 py-2 focus:outline-hidden focus:ring-2 focus:ring-emerald-500"></textarea>
                </div>
            </div>
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-2">
                <button type="button" data-modal-close class="px-3 py-1.5 border border-slate-200 bg-white rounded-md text-xs font-semibold text-slate-600 cursor-pointer">Batal</button>
                <button type="button" data-modal-close data-toast="Perubahan status kartu RFID berhasil disimpan." class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-md text-xs font-semibold cursor-pointer">Konfirmasi</button>
            </div>
        </div>
    </div>
</x-app-shell>
