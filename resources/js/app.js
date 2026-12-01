/**
 * E-Al-Mujtama' Pro - SMK Absensi Interactive UI Runtime
 * Zero-dependency ES module for Sidebar, Command Palette, DataTables, Charts & RFID Gate Simulator
 */

const STORAGE_KEY = 'absensi_sidebar_collapsed';

function isTabletViewport() {
    return window.innerWidth >= 1024 && window.innerWidth < 1280;
}

function setSidebarCollapsed(collapsed) {
    localStorage.setItem(STORAGE_KEY, collapsed ? 'true' : 'false');
    document.documentElement.classList.toggle('sidebar-is-collapsed', collapsed);
}

function initSidebar() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (saved !== null) {
        document.documentElement.classList.toggle('sidebar-is-collapsed', saved === 'true');
    } else {
        document.documentElement.classList.toggle('sidebar-is-collapsed', isTabletViewport());
    }

    window.addEventListener('resize', () => {
        if (localStorage.getItem(STORAGE_KEY) === null) {
            document.documentElement.classList.toggle('sidebar-is-collapsed', isTabletViewport());
        }
    });

    const mobileDrawer = document.querySelector('[data-mobile-drawer]');
    const mobileBackdrop = document.querySelector('[data-mobile-backdrop]');
    const mobilePanel = document.querySelector('[data-mobile-panel]');

    const openMobile = () => {
        if (!mobileDrawer) return;
        mobileDrawer.classList.remove('hidden');
        requestAnimationFrame(() => {
            mobileBackdrop?.classList.remove('opacity-0');
            mobilePanel?.classList.remove('-translate-x-full');
        });
    };

    const closeMobile = () => {
        if (!mobileDrawer) return;
        mobileBackdrop?.classList.add('opacity-0');
        mobilePanel?.classList.add('-translate-x-full');
        setTimeout(() => {
            mobileDrawer.classList.add('hidden');
        }, 250);
    };

    document.querySelectorAll('[data-sidebar-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (window.innerWidth < 1024) {
                openMobile();
            } else {
                const isCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
                setSidebarCollapsed(!isCollapsed);
            }
        });
    });

    document.querySelectorAll('[data-mobile-close]').forEach((el) => {
        el.addEventListener('click', closeMobile);
    });

    // Accordion groups
    document.querySelectorAll('[data-nav-group]').forEach((group) => {
        const trigger = group.querySelector('[data-nav-group-trigger]');
        const panel = group.querySelector('.sidebar-accordion');
        const chevron = group.querySelector('.sidebar-accordion-chevron');

        trigger?.addEventListener('click', () => {
            const isCollapsed = document.documentElement.classList.contains('sidebar-is-collapsed');
            if (isCollapsed && window.innerWidth >= 1024) {
                setSidebarCollapsed(false);
                panel?.classList.add('is-open');
                chevron?.classList.add('is-open');
                return;
            }
            const nextOpen = !panel?.classList.contains('is-open');
            panel?.classList.toggle('is-open', nextOpen);
            chevron?.classList.toggle('is-open', nextOpen);
        });
    });
}

function initDropdowns() {
    const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));

    const closeAll = (except = null) => {
        dropdowns.forEach((dd) => {
            if (dd === except) return;
            dd.querySelector('[data-dropdown-menu]')?.classList.add('hidden');
            dd.querySelector('[data-dropdown-chevron]')?.classList.remove('rotate-180');
        });
    };

    dropdowns.forEach((dd) => {
        const trigger = dd.querySelector('[data-dropdown-trigger]');
        const menu = dd.querySelector('[data-dropdown-menu]');
        const chevron = dd.querySelector('[data-dropdown-chevron]');

        trigger?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = menu?.classList.contains('hidden');
            closeAll(dd);
            menu?.classList.toggle('hidden', !isHidden);
            chevron?.classList.toggle('rotate-180', isHidden);
        });
    });

    document.addEventListener('click', () => closeAll());
}

function initSearchPalette() {
    const modal = document.querySelector('[data-search-modal]');
    if (!modal) return;

    const input = modal.querySelector('#search-input-modal');
    const items = Array.from(modal.querySelectorAll('[data-search-item]'));

    const open = () => {
        modal.classList.remove('hidden');
        requestAnimationFrame(() => input?.focus());
    };

    const close = () => {
        modal.classList.add('hidden');
        if (input) {
            input.value = '';
            items.forEach((item) => item.classList.remove('hidden'));
        }
    };

    document.querySelectorAll('[data-search-open]').forEach((btn) => btn.addEventListener('click', open));
    document.querySelectorAll('[data-search-close]').forEach((btn) => btn.addEventListener('click', close));

    input?.addEventListener('input', () => {
        const q = input.value.trim().toLowerCase();
        items.forEach((item) => {
            const haystack = (item.textContent || '').toLowerCase();
            item.classList.toggle('hidden', q !== '' && !haystack.includes(q));
        });
    });

    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            open();
        } else if (e.key === 'Escape') {
            close();
        }
    });
}

function showToast(message) {
    let container = document.getElementById('absensi-toast');
    if (!container) {
        container = document.createElement('div');
        container.id = 'absensi-toast';
        container.className = 'fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-lg bg-slate-900 text-white text-xs font-semibold shadow-xl flex items-center gap-2 transition-all duration-200';
        document.body.appendChild(container);
    }
    container.innerHTML = `<span class="w-2 h-2 rounded-full bg-emerald-400"></span><span>${escapeHtml(message)}</span>`;
    container.classList.remove('hidden', 'opacity-0');
    clearTimeout(container._timer);
    container._timer = setTimeout(() => {
        container.classList.add('hidden');
    }, 3000);
}

function initModals() {
    document.addEventListener('click', (e) => {
        const openBtn = e.target.closest('[data-modal-open]');
        if (openBtn) {
            const targetId = openBtn.getAttribute('data-modal-open');
            const modal = document.getElementById(targetId);
            if (modal) {
                const nameVal = openBtn.getAttribute('data-row-name');
                const metaVal = openBtn.getAttribute('data-row-meta');
                const actionVal = openBtn.getAttribute('data-row-action');
                const nameTarget = modal.querySelector('[data-modal-name]');
                const metaTarget = modal.querySelector('[data-modal-meta]');
                const actionTarget = modal.querySelector('[data-modal-action]');
                if (nameTarget && nameVal) nameTarget.textContent = nameVal;
                if (metaTarget && metaVal) metaTarget.textContent = metaVal;
                if (actionTarget && actionVal) actionTarget.textContent = actionVal;
                modal.classList.remove('hidden');
            }
            return;
        }

        const toastBtn = e.target.closest('[data-toast]');
        if (toastBtn) {
            showToast(toastBtn.getAttribute('data-toast'));
        }

        const closeBtn = e.target.closest('[data-modal-close]');
        if (closeBtn) {
            const modal = closeBtn.closest('[data-modal]');
            modal?.classList.add('hidden');
        }
    });
}

function escapeHtml(val) {
    return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function badgeStatus(status) {
    const map = {
        PRESENT: { label: 'Hadir', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        LATE: { label: 'Terlambat', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
        SICK: { label: 'Sakit', cls: 'bg-sky-50 text-sky-700 border-sky-200' },
        LEAVE: { label: 'Izin', cls: 'bg-indigo-50 text-indigo-700 border-indigo-200' },
        OFFICIAL_DUTY: { label: 'Tugas Luar', cls: 'bg-purple-50 text-purple-700 border-purple-200' },
        ABSENT: { label: 'Alpa', cls: 'bg-rose-50 text-rose-700 border-rose-200' },
        UNCONFIRMED: { label: 'Belum Tap', cls: 'bg-slate-100 text-slate-600 border-slate-200' },
        ACTIVE: { label: 'Aktif', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        LOST: { label: 'Hilang', cls: 'bg-rose-50 text-rose-700 border-rose-200' },
        BLOCKED: { label: 'Diblokir', cls: 'bg-slate-200 text-slate-700 border-slate-300' },
        EXPIRED: { label: 'Kedaluwarsa', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
        APPROVED: { label: 'Disetujui', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        SUBMITTED: { label: 'Menunggu', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
        REJECTED: { label: 'Ditolak', cls: 'bg-rose-50 text-rose-700 border-rose-200' },
        VALID: { label: 'Valid', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        REVIEW: { label: 'Perlu Review', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
        MAINTENANCE: { label: 'Maintenance', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
    };
    const item = map[status] || { label: status, cls: 'bg-slate-100 text-slate-700 border-slate-200' };
    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border ${item.cls}">${escapeHtml(item.label)}</span>`;
}

function campusBadge(campus) {
    const isPutra = String(campus).toLowerCase().includes('putra');
    const cls = isPutra
        ? 'bg-blue-50 text-blue-700 border-blue-200'
        : 'bg-purple-50 text-purple-700 border-purple-200';
    return `<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border ${cls}">${escapeHtml(campus)}</span>`;
}

function residenceBadge(type) {
    if (type === 'Anak Kos') {
        return '<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">Anak Kos</span>';
    }
    if (type === 'Asrama') {
        return '<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Asrama</span>';
    }
    return '<span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">Reguler</span>';
}

const rowRenderers = {
    siswa(row) {
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3">
                <div class="font-semibold text-slate-800">${escapeHtml(row.name)}</div>
                <div class="text-[11px] text-slate-400 font-mono">${escapeHtml(row.nis)} • ${escapeHtml(row.class_name)}</div>
            </td>
            <td class="px-5 py-3">${campusBadge(row.campus)}</td>
            <td class="px-5 py-3">
                <div>${residenceBadge(row.residence_type || 'Reguler')}</div>
                <div class="text-[11px] text-slate-500 mt-0.5">${escapeHtml(row.residence_detail || '-')}</div>
            </td>
            <td class="px-5 py-3 font-mono text-slate-700">${escapeHtml(row.tap_in)}</td>
            <td class="px-5 py-3 font-mono text-slate-500">${escapeHtml(row.tap_out)}</td>
            <td class="px-5 py-3">${badgeStatus(row.status)}</td>
            <td class="px-5 py-3 text-[11px] text-slate-500">${escapeHtml(row.verification)}</td>
            <td class="px-5 py-3 text-right">
                <button type="button"
                        data-modal-open="modal-verifikasi-siswa"
                        data-row-name="${escapeHtml(row.name)}"
                        data-row-meta="${escapeHtml(row.nis)} • ${escapeHtml(row.class_name)} • ${escapeHtml(row.residence_detail || '')}"
                        class="text-emerald-600 hover:text-emerald-700 font-semibold text-xs cursor-pointer">
                    Verifikasi
                </button>
            </td>
        </tr>`;
    },
    guru(row) {
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3">
                <div class="font-semibold text-slate-800">${escapeHtml(row.name)}</div>
                <div class="text-[11px] text-slate-400">${escapeHtml(row.position)} • ${escapeHtml(row.assignment_code)}</div>
            </td>
            <td class="px-5 py-3">${campusBadge(row.campus)}</td>
            <td class="px-5 py-3 font-mono text-slate-700">${escapeHtml(row.schedule_window)}</td>
            <td class="px-5 py-3 font-mono text-slate-700">${escapeHtml(row.tap_in)}</td>
            <td class="px-5 py-3 font-mono text-slate-500">${escapeHtml(row.tap_out)}</td>
            <td class="px-5 py-3">${badgeStatus(row.status)}</td>
            <td class="px-5 py-3 text-right">
                <button type="button"
                        data-modal-open="modal-koreksi-guru"
                        data-row-name="${escapeHtml(row.name)}"
                        data-row-meta="${escapeHtml(row.assignment_code)} • ${escapeHtml(row.campus)}"
                        class="text-emerald-600 hover:text-emerald-700 font-semibold text-xs cursor-pointer">
                    Koreksi
                </button>
            </td>
        </tr>`;
    },
    kartu(row) {
        const typeCls = row.person_type === 'STUDENT' ? 'bg-emerald-50 text-emerald-700' : (row.person_type === 'TEACHER' ? 'bg-blue-50 text-blue-700' : 'bg-slate-100 text-slate-700');
        const typeLabel = row.person_type === 'STUDENT' ? 'Siswa' : (row.person_type === 'TEACHER' ? 'Guru' : 'Staf');
        const actionText = row.status === 'ACTIVE' ? 'Blokir Kartu' : 'Terbitkan Baru';
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3 font-mono font-bold text-slate-800">${escapeHtml(row.uid)}</td>
            <td class="px-5 py-3">
                <div class="font-semibold text-slate-800">${escapeHtml(row.owner_name)}</div>
                <div class="text-[11px] text-slate-400 font-mono">${escapeHtml(row.person_number)}</div>
            </td>
            <td class="px-5 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-semibold ${typeCls}">${typeLabel}</span></td>
            <td class="px-5 py-3">${campusBadge(row.campus)}</td>
            <td class="px-5 py-3 text-slate-600">${escapeHtml(row.issued_at)}</td>
            <td class="px-5 py-3">${badgeStatus(row.status)}</td>
            <td class="px-5 py-3 text-right">
                <button type="button"
                        data-modal-open="modal-kartu-aksi"
                        data-row-name="${escapeHtml(row.owner_name)}"
                        data-row-meta="UID: ${escapeHtml(row.uid)} (${escapeHtml(row.person_number)})"
                        data-row-action="${escapeHtml(actionText)}"
                        class="text-xs font-semibold ${row.status === 'ACTIVE' ? 'text-rose-600 hover:text-rose-700' : 'text-emerald-600 hover:text-emerald-700'} cursor-pointer">
                    ${actionText}
                </button>
            </td>
        </tr>`;
    },
    perizinan(row) {
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3">
                <div class="font-semibold text-slate-800">${escapeHtml(row.person_name)}</div>
                <div class="text-[11px] text-slate-400">${escapeHtml(row.person_role)} • ${escapeHtml(row.campus)}</div>
            </td>
            <td class="px-5 py-3">
                <div class="font-medium text-slate-800">${escapeHtml(row.title)}</div>
                <div class="text-[11px] text-slate-400">${escapeHtml(row.permission_type)}</div>
            </td>
            <td class="px-5 py-3 text-slate-600">${escapeHtml(row.date_range)}</td>
            <td class="px-5 py-3">
                <span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-slate-100 text-slate-700">${escapeHtml(row.effect)}</span>
            </td>
            <td class="px-5 py-3">${badgeStatus(row.status)}</td>
            <td class="px-5 py-3 text-right whitespace-nowrap">
                ${row.status === 'SUBMITTED'
                    ? `<button type="button" data-modal-open="modal-approval-izin" data-row-name="${escapeHtml(row.person_name)}" data-row-meta="${escapeHtml(row.title)}" data-row-action="Setujui Izin" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded text-[11px] font-semibold mr-1 cursor-pointer">Setujui</button><button type="button" data-modal-open="modal-approval-izin" data-row-name="${escapeHtml(row.person_name)}" data-row-meta="${escapeHtml(row.title)}" data-row-action="Tolak Izin" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded text-[11px] font-semibold cursor-pointer">Tolak</button>`
                    : `<button type="button" data-modal-open="modal-approval-izin" data-row-name="${escapeHtml(row.person_name)}" data-row-meta="${escapeHtml(row.title)}" data-row-action="Detail Izin" class="text-xs font-semibold text-slate-500 hover:text-slate-700 cursor-pointer">Detail</button>`}
            </td>
        </tr>`;
    },
    audit(row) {
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3 font-mono text-[11px] text-slate-500">${escapeHtml(row.timestamp)}</td>
            <td class="px-5 py-3 font-semibold text-slate-800">${escapeHtml(row.actor)}</td>
            <td class="px-5 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-slate-100 text-slate-700">${escapeHtml(row.entity_type)}</span></td>
            <td class="px-5 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700">${escapeHtml(row.action)}</span></td>
            <td class="px-5 py-3 text-[11px]">
                <span class="line-through text-rose-500 mr-1">${escapeHtml(row.before)}</span>
                <span class="text-slate-400">→</span>
                <span class="font-semibold text-emerald-700 ml-1">${escapeHtml(row.after)}</span>
            </td>
            <td class="px-5 py-3 text-slate-600">${escapeHtml(row.reason)}</td>
        </tr>`;
    },
    aturan(row) {
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3 font-mono font-bold text-slate-800">${escapeHtml(row.code)}</td>
            <td class="px-5 py-3 font-semibold text-slate-800">${escapeHtml(row.target)}</td>
            <td class="px-5 py-3 font-mono text-emerald-700 font-semibold">${escapeHtml(row.late_after)}</td>
            <td class="px-5 py-3">${escapeHtml(row.grace)}</td>
            <td class="px-5 py-3 font-mono text-rose-600 font-semibold">${escapeHtml(row.absent_after)}</td>
            <td class="px-5 py-3">${escapeHtml(row.checkout)}</td>
            <td class="px-5 py-3">${badgeStatus(row.status)}</td>
            <td class="px-5 py-3 text-right">
                <button type="button"
                        data-modal-open="modal-aturan-jam"
                        data-row-name="${escapeHtml(row.code)}"
                        data-row-meta="${escapeHtml(row.target)}"
                        class="text-emerald-600 hover:text-emerald-700 font-semibold text-xs cursor-pointer">
                    Edit
                </button>
            </td>
        </tr>`;
    }
};

function initDataTables() {
    document.querySelectorAll('[data-datatable]').forEach((root) => {
        const rawScript = root.querySelector('script[data-datatable-items]');
        if (!rawScript) return;

        let items = [];
        try {
            items = JSON.parse(rawScript.textContent || '[]');
        } catch {
            items = [];
        }

        const rendererName = root.getAttribute('data-renderer') || 'siswa';
        const renderer = rowRenderers[rendererName];
        if (!renderer) return;

        const state = {
            items,
            searchQuery: '',
            perPage: Number(root.getAttribute('data-per-page') || 5),
            currentPage: 1,
            sortColumn: root.getAttribute('data-default-sort') || '',
            sortDirection: root.getAttribute('data-default-direction') || 'asc',
            filters: {},
        };

        const tbody = root.querySelector('[data-dt-body]');
        const emptyState = root.querySelector('[data-dt-empty]');
        const emptyQuery = root.querySelector('[data-dt-empty-query]');
        const searchInput = root.querySelector('[data-dt-search]');
        const clearBtn = root.querySelector('[data-dt-clear]');
        const perPageSelect = root.querySelector('[data-dt-per-page]');
        const filterSelects = Array.from(root.querySelectorAll('[data-dt-filter]'));
        const sortHeaders = Array.from(root.querySelectorAll('[data-dt-sort]'));
        const summaryEl = root.querySelector('[data-dt-summary]');
        const paginationWrap = root.querySelector('[data-dt-pagination]');
        const pageButtonsWrap = root.querySelector('[data-dt-pages]');
        const prevBtn = root.querySelector('[data-dt-prev]');
        const nextBtn = root.querySelector('[data-dt-next]');
        const exportBtn = root.querySelector('[data-dt-export]');
        const resetBtn = root.querySelector('[data-dt-reset]');

        const getFiltered = () => {
            let data = [...state.items];

            for (const [k, v] of Object.entries(state.filters)) {
                if (v && v !== 'all') {
                    data = data.filter((item) => String(item[k] ?? '').toLowerCase() === String(v).toLowerCase());
                }
            }

            if (state.searchQuery.trim() !== '') {
                const q = state.searchQuery.trim().toLowerCase();
                data = data.filter((item) =>
                    Object.values(item).some((val) => val !== null && val !== undefined && String(val).toLowerCase().includes(q))
                );
            }

            if (state.sortColumn) {
                data.sort((a, b) => {
                    let av = a[state.sortColumn] ?? '';
                    let bv = b[state.sortColumn] ?? '';
                    if (typeof av === 'string') av = av.toLowerCase();
                    if (typeof bv === 'string') bv = bv.toLowerCase();
                    if (av < bv) return state.sortDirection === 'asc' ? -1 : 1;
                    if (av > bv) return state.sortDirection === 'asc' ? 1 : -1;
                    return 0;
                });
            }

            return data;
        };

        const render = () => {
            const filtered = getFiltered();
            const total = filtered.length;
            const totalPages = Math.max(1, Math.ceil(total / state.perPage));
            if (state.currentPage > totalPages) state.currentPage = totalPages;

            const startIdx = (state.currentPage - 1) * state.perPage;
            const pageItems = filtered.slice(startIdx, startIdx + state.perPage);

            if (tbody) {
                tbody.innerHTML = pageItems.map(renderer).join('');
            }

            if (emptyState) {
                emptyState.classList.toggle('hidden', total > 0);
                if (emptyQuery) emptyQuery.textContent = `"${state.searchQuery}"`;
            }

            if (clearBtn) {
                clearBtn.classList.toggle('hidden', state.searchQuery.length === 0);
            }

            sortHeaders.forEach((th) => {
                const col = th.getAttribute('data-dt-sort');
                const indicator = th.querySelector('[data-dt-sort-indicator]');
                if (!indicator) return;
                if (state.sortColumn === col) {
                    indicator.textContent = state.sortDirection === 'asc' ? '↑' : '↓';
                    indicator.classList.remove('hidden');
                } else {
                    indicator.classList.add('hidden');
                }
            });

            if (summaryEl) {
                if (total === 0) {
                    summaryEl.textContent = '0 entri ditemukan';
                } else {
                    const from = startIdx + 1;
                    const to = Math.min(startIdx + state.perPage, total);
                    const suffix = state.searchQuery.trim() ? ' (hasil filter)' : '';
                    summaryEl.innerHTML = `Menampilkan <span class="font-semibold text-slate-700">${from}</span> sampai <span class="font-semibold text-slate-700">${to}</span> dari <span class="font-semibold text-slate-700">${total}</span> total entri${suffix}`;
                }
            }

            if (paginationWrap && pageButtonsWrap) {
                paginationWrap.classList.toggle('hidden', total === 0);
                if (prevBtn) {
                    prevBtn.disabled = state.currentPage === 1;
                    prevBtn.className = `px-2.5 py-1 border border-slate-200 rounded-md text-xs font-medium transition-colors ${state.currentPage === 1 ? 'opacity-40 cursor-not-allowed bg-slate-50 text-slate-400' : 'hover:bg-slate-100 text-slate-700 cursor-pointer'}`;
                }
                if (nextBtn) {
                    nextBtn.disabled = state.currentPage === totalPages;
                    nextBtn.className = `px-2.5 py-1 border border-slate-200 rounded-md text-xs font-medium transition-colors ${state.currentPage === totalPages ? 'opacity-40 cursor-not-allowed bg-slate-50 text-slate-400' : 'hover:bg-slate-100 text-slate-700 cursor-pointer'}`;
                }

                const pages = [];
                for (let p = 1; p <= totalPages; p++) pages.push(p);
                pageButtonsWrap.innerHTML = pages.map((p) => {
                    const activeCls = p === state.currentPage
                        ? 'bg-emerald-600 text-white font-semibold shadow-xs'
                        : 'border border-slate-200 hover:bg-slate-50 text-slate-700';
                    return `<button type="button" data-page-num="${p}" class="px-2.5 py-1 rounded-md text-xs font-medium transition-colors cursor-pointer ${activeCls}">${p}</button>`;
                }).join('');

                pageButtonsWrap.querySelectorAll('[data-page-num]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        state.currentPage = Number(btn.getAttribute('data-page-num'));
                        render();
                    });
                });
            }
        };

        searchInput?.addEventListener('input', () => {
            state.searchQuery = searchInput.value;
            state.currentPage = 1;
            render();
        });

        clearBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            state.searchQuery = '';
            state.currentPage = 1;
            render();
        });

        resetBtn?.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            state.searchQuery = '';
            filterSelects.forEach((sel) => {
                sel.value = 'all';
                state.filters[sel.getAttribute('data-dt-filter')] = 'all';
            });
            state.currentPage = 1;
            render();
        });

        perPageSelect?.addEventListener('change', () => {
            state.perPage = Number(perPageSelect.value);
            state.currentPage = 1;
            render();
        });

        filterSelects.forEach((sel) => {
            const key = sel.getAttribute('data-dt-filter');
            state.filters[key] = sel.value;
            sel.addEventListener('change', () => {
                state.filters[key] = sel.value;
                state.currentPage = 1;
                render();
            });
        });

        sortHeaders.forEach((th) => {
            th.addEventListener('click', () => {
                const col = th.getAttribute('data-dt-sort');
                if (state.sortColumn === col) {
                    state.sortDirection = state.sortDirection === 'asc' ? 'desc' : 'asc';
                } else {
                    state.sortColumn = col;
                    state.sortDirection = 'asc';
                }
                render();
            });
        });

        prevBtn?.addEventListener('click', () => {
            if (state.currentPage > 1) {
                state.currentPage--;
                render();
            }
        });

        nextBtn?.addEventListener('click', () => {
            const totalPages = Math.max(1, Math.ceil(getFiltered().length / state.perPage));
            if (state.currentPage < totalPages) {
                state.currentPage++;
                render();
            }
        });

        exportBtn?.addEventListener('click', () => {
            const rows = getFiltered();
            if (!rows.length) return;
            const filename = exportBtn.getAttribute('data-export-filename') || 'export-absensi.csv';
            const headers = Object.keys(rows[0]);
            const csv = [headers.join(',')];
            rows.forEach((r) => {
                csv.push(headers.map((h) => `"${String(r[h] ?? '').replace(/"/g, '""')}"`).join(','));
            });
            const blob = new Blob([csv.join('\n')], { type: 'text/csv' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = filename;
            document.body.appendChild(a);
            a.click();
            a.remove();
        });

        render();
    });
}

function initDashboardCharts() {
    const donutButtons = Array.from(document.querySelectorAll('[data-donut-item]'));
    const centerVal = document.querySelector('[data-donut-center-val]');
    const centerLabel = document.querySelector('[data-donut-center-label]');

    donutButtons.forEach((btn) => {
        btn.addEventListener('mouseenter', () => {
            if (centerVal) centerVal.textContent = btn.getAttribute('data-val') || '';
            if (centerLabel) centerLabel.textContent = btn.getAttribute('data-label') || '';
        });
    });

    const barTabs = Array.from(document.querySelectorAll('[data-bar-filter]'));
    const barGroups = Array.from(document.querySelectorAll('[data-bar-day]'));

    barTabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const mode = tab.getAttribute('data-bar-filter');
            barTabs.forEach((t) => {
                const active = t === tab;
                t.className = active
                    ? 'px-2.5 py-1 rounded text-[11px] font-semibold bg-white text-slate-800 shadow-2xs cursor-pointer'
                    : 'px-2.5 py-1 rounded text-[11px] font-medium text-slate-500 hover:text-slate-700 cursor-pointer';
            });

            barGroups.forEach((grp) => {
                const putraBar = grp.querySelector('[data-bar-putra]');
                const putriBar = grp.querySelector('[data-bar-putri]');
                if (mode === 'putra') {
                    putraBar?.classList.remove('hidden');
                    putriBar?.classList.add('hidden');
                } else if (mode === 'putri') {
                    putraBar?.classList.add('hidden');
                    putriBar?.classList.remove('hidden');
                } else {
                    putraBar?.classList.remove('hidden');
                    putriBar?.classList.remove('hidden');
                }
            });
        });
    });
}

function initGateSimulator() {
    const simBtn = document.querySelector('[data-simulate-tap]');
    const feed = document.querySelector('[data-live-tap-feed]');
    if (!simBtn || !feed) return;

    const samples = [
        { name: 'Randi Pratama', role: 'XII RPL 1', uid: 'RF-8841209A', gate: 'GATE-PUTRA-01 (IN)', status: 'VALID', badge: 'Hadir Tepat Waktu', badgeCls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        { name: 'Siti Nurhaliza', role: 'XI Tata Busana 1', uid: 'RF-7731942C', gate: 'GATE-PUTRI-01 (IN)', status: 'VALID', badge: 'Terlambat 4 mnt', badgeCls: 'bg-amber-50 text-amber-700 border-amber-200' },
        { name: 'Ahmad Fauzi, S.Kom', role: 'Guru Produktif RPL', uid: 'RF-1029384F', gate: 'GATE-PUTRA-02 (IN)', status: 'REJECTED', badge: 'Debounce 15s (Duplikat)', badgeCls: 'bg-rose-50 text-rose-700 border-rose-200' },
    ];
    let idx = 0;

    simBtn.addEventListener('click', () => {
        const s = samples[idx % samples.length];
        idx++;
        const now = new Date().toTimeString().slice(0, 8);
        const item = document.createElement('div');
        item.className = 'p-3.5 flex items-center justify-between gap-4 bg-emerald-50/40 hover:bg-slate-50/70 transition-all';
        item.innerHTML = `
            <div class="flex items-center gap-3 min-w-0">
                <span class="w-2.5 h-2.5 rounded-full shrink-0 ${s.status === 'VALID' ? 'bg-emerald-500 animate-pulse' : 'bg-rose-500'}"></span>
                <div class="min-w-0">
                    <p class="font-semibold text-xs text-slate-900 truncate">${escapeHtml(s.name)} <span class="font-normal text-slate-400">(${escapeHtml(s.role)})</span></p>
                    <p class="text-[11px] text-slate-500 font-mono truncate">${escapeHtml(s.uid)} • ${escapeHtml(s.gate)} • ${now} WIB</p>
                </div>
            </div>
            <span class="px-2 py-0.5 rounded text-[10px] font-semibold border shrink-0 ${s.badgeCls}">${escapeHtml(s.badge)}</span>
        `;
        feed.prepend(item);
        if (feed.children.length > 8) {
            feed.lastElementChild?.remove();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initDropdowns();
    initSearchPalette();
    initModals();
    initDataTables();
    initDashboardCharts();
    initGateSimulator();
});
