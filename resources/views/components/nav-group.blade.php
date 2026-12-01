@props([
    'title',
    'active' => false,
    'open' => false,
])

<div data-nav-group class="space-y-0.5">
    <button data-nav-group-trigger
            type="button"
            title="{{ $title }}"
            class="desktop-sidebar-nav-item group/grp flex items-center text-xs font-medium cursor-pointer relative shrink-0 transition-all duration-200 w-full justify-between px-3 py-2 rounded-lg {{ $active ? 'bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200/70' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">

        <div class="desktop-sidebar-nav-item-inner flex items-center min-w-0 gap-2.5">
            @if(isset($icon))
                <span class="{{ $active ? 'text-emerald-600' : 'text-slate-500 group-hover/grp:text-slate-800' }} shrink-0 flex items-center justify-center w-5 h-5 transition-colors">
                    {{ $icon }}
                </span>
            @endif
            <div class="desktop-sidebar-hide-collapsed overflow-hidden whitespace-nowrap transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] text-left max-w-[170px] opacity-100 translate-x-0">
                <span class="truncate block">{{ $title }}</span>
            </div>
        </div>

        <div class="desktop-sidebar-hide-collapsed overflow-hidden whitespace-nowrap transition-all duration-300 ease-[cubic-bezier(0.16,1,0.3,1)] ml-auto max-w-6 opacity-100">
            <svg class="w-3.5 h-3.5 sidebar-accordion-chevron {{ $active ? 'text-emerald-600' : 'text-slate-400 group-hover/grp:text-slate-600' }} {{ ($active || $open) ? 'is-open' : '' }}"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </div>
    </button>

    <div class="sidebar-accordion {{ ($active || $open) ? 'is-open' : '' }}">
        <div class="overflow-hidden">
            <div class="pl-6 pr-2 space-y-0.5 pb-1 border-l border-slate-200 ml-5">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
