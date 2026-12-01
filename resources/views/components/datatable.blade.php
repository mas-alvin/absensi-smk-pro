@props([
    'title' => null,
    'subtitle' => null,
    'searchPlaceholder' => 'Cari data...',
    'items' => [],
    'renderer' => 'siswa',
    'perPage' => 5,
    'defaultSort' => '',
    'defaultDirection' => 'asc',
    'exportable' => true,
    'exportFilename' => 'export-absensi.csv',
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-slate-200/90 shadow-2xs overflow-hidden']) }}
     data-datatable
     data-renderer="{{ $renderer }}"
     data-per-page="{{ $perPage }}"
     data-default-sort="{{ $defaultSort }}"
     data-default-direction="{{ $defaultDirection }}">

    <script type="application/json" data-datatable-items>{!! json_encode($items) !!}</script>

    <!-- Header Controls -->
    <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        @if($title)
            <div>
                <h3 class="font-bold text-slate-800 text-sm md:text-base">{{ $title }}</h3>
                @if($subtitle)
                    <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
        @else
            <div></div>
        @endif

        <div class="flex items-center gap-2 sm:gap-2.5 flex-wrap w-full md:w-auto">
            <!-- Search Input -->
            <div class="relative w-full sm:w-56">
                <input type="text"
                       data-dt-search
                       placeholder="{{ $searchPlaceholder }}"
                       class="bg-slate-50 border border-slate-200 rounded-md pl-8 pr-7 py-1.5 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 w-full transition-all" />
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <button type="button" data-dt-clear class="hidden absolute right-2 top-2 text-slate-400 hover:text-slate-600 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Per Page -->
            <select data-dt-per-page class="bg-slate-50 border border-slate-200 rounded-md px-2 py-1.5 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 cursor-pointer">
                <option value="5" @selected($perPage === 5)>5 / hal</option>
                <option value="10" @selected($perPage === 10)>10 / hal</option>
                <option value="25" @selected($perPage === 25)>25 / hal</option>
                <option value="50" @selected($perPage === 50)>50 / hal</option>
            </select>

            @if(isset($filters))
                {{ $filters }}
            @endif

            @if($exportable)
                <button type="button"
                        data-dt-export
                        data-export-filename="{{ $exportFilename }}"
                        class="px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                        title="Download Data sebagai CSV / Excel">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span class="hidden sm:inline">Export</span>
                </button>
            @endif

            @if(isset($actions))
                {{ $actions }}
            @endif
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-slate-600">
            @if(isset($head))
                <thead class="bg-slate-50/80 border-b border-slate-100 text-slate-400 uppercase font-semibold text-[10px] tracking-wider select-none">
                    {{ $head }}
                </thead>
            @endif
            <tbody data-dt-body class="divide-y divide-slate-100"></tbody>
        </table>

        <!-- Empty State -->
        <div data-dt-empty class="hidden p-8 text-center">
            <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h4 class="font-bold text-slate-800 text-sm">Tidak ada data ditemukan</h4>
            <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                Kriteria pencarian <span data-dt-empty-query class="font-mono font-semibold"></span> tidak cocok dengan data mana pun.
            </p>
            <button type="button" data-dt-reset class="mt-3 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-xs font-semibold cursor-pointer transition-colors">
                Reset Filter Pencarian
            </button>
        </div>
    </div>

    <!-- Pagination Footer -->
    <div class="p-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs text-slate-500">
        <div data-dt-summary></div>

        <div data-dt-pagination class="flex items-center gap-1 self-end sm:self-auto">
            <button type="button" data-dt-prev class="px-2.5 py-1 border border-slate-200 rounded-md text-xs font-medium transition-colors">
                Sebelumnya
            </button>
            <div data-dt-pages class="flex items-center gap-1"></div>
            <button type="button" data-dt-next class="px-2.5 py-1 border border-slate-200 rounded-md text-xs font-medium transition-colors">
                Selanjutnya
            </button>
        </div>
    </div>
</div>
