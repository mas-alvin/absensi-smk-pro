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
                const messageVal = openBtn.getAttribute('data-row-message');
                const nameTarget = modal.querySelector('[data-modal-name]');
                const metaTarget = modal.querySelector('[data-modal-meta]');
                const actionTarget = modal.querySelector('[data-modal-action]');
                const messageTarget = modal.querySelector('[data-modal-message]');
                if (nameTarget && nameVal) nameTarget.textContent = nameVal;
                if (metaTarget && metaVal) metaTarget.textContent = metaVal;
                if (actionTarget && actionVal) actionTarget.textContent = actionVal;
                if (messageTarget && messageVal) messageTarget.textContent = messageVal;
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
        DELIVERED: { label: 'Terkirim', cls: 'bg-emerald-50 text-emerald-700 border-emerald-200' },
        READ: { label: 'Dibaca Wali', cls: 'bg-blue-50 text-blue-700 border-blue-200' },
        QUEUED: { label: 'Antrean', cls: 'bg-amber-50 text-amber-700 border-amber-200' },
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
    },
    notifikasi(row) {
        const chCls = row.channel === 'WhatsApp'
            ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
            : 'bg-indigo-50 text-indigo-700 border-indigo-200';
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3">
                <div class="font-semibold text-slate-800">${escapeHtml(row.student_name)}</div>
                <div class="text-[11px] text-slate-400">${escapeHtml(row.class_name)} • ${escapeHtml(row.sent_at)}</div>
            </td>
            <td class="px-5 py-3">
                <div class="font-medium text-slate-800">${escapeHtml(row.parent_name)}</div>
                <div class="text-[11px] text-slate-400 font-mono">${escapeHtml(row.parent_contact)}</div>
            </td>
            <td class="px-5 py-3">${badgeStatus(row.event_type)}</td>
            <td class="px-5 py-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border ${chCls}">${escapeHtml(row.channel)}</span>
            </td>
            <td class="px-5 py-3 max-w-xs">
                <p class="text-[11px] text-slate-600 truncate">${escapeHtml(row.message_preview)}</p>
            </td>
            <td class="px-5 py-3">${badgeStatus(row.status)}</td>
            <td class="px-5 py-3 text-right whitespace-nowrap">
                <button type="button"
                        data-modal-open="modal-detail-pesan-wali"
                        data-row-name="${escapeHtml(row.student_name)} (${escapeHtml(row.parent_name)})"
                        data-row-meta="${escapeHtml(row.channel)} • ${escapeHtml(row.parent_contact)} • ${escapeHtml(row.sent_at)}"
                        data-row-message="${escapeHtml(row.message_preview)}"
                        class="text-emerald-600 hover:text-emerald-700 font-semibold text-xs cursor-pointer">
                    Lihat / Kirim Ulang
                </button>
            </td>
        </tr>`;
    },
    mapelList(row) {
        const pct = Math.min(100, Math.round((Number(row.realized_tm || 0) / Math.max(1, Number(row.target_tm || 16))) * 100));
        const tapOk = String(row.teacher_gate_status || '').toLowerCase().includes('sudah');
        const tapCls = tapOk ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-purple-50 text-purple-700 border-purple-200';
        const targetHref = `/mapel/${encodeURIComponent(row.code)}`;
        return `<tr class="hover:bg-slate-50/70 transition-colors">
            <td class="px-5 py-3">
                <a href="${targetHref}" class="font-bold text-emerald-700 hover:text-emerald-800 hover:underline block">${escapeHtml(row.code)} — ${escapeHtml(row.name)}</a>
                <div class="text-[11px] text-slate-400 mt-0.5">${escapeHtml(row.jp)} • ${escapeHtml(row.schedule_time)}</div>
            </td>
            <td class="px-5 py-3">
                <div class="font-semibold text-slate-800">${escapeHtml(row.class_name)}</div>
                <div class="text-[11px] text-slate-400">${escapeHtml(row.room)}</div>
            </td>
            <td class="px-5 py-3">
                <div class="text-slate-700 font-medium">${escapeHtml(row.major)}</div>
                <div class="mt-0.5">${campusBadge(row.campus)}</div>
            </td>
            <td class="px-5 py-3">
                <div class="font-medium text-slate-800">${escapeHtml(row.teacher)}</div>
                <span class="inline-flex items-center px-1.5 py-0.5 mt-0.5 rounded text-[10px] font-semibold border ${tapCls}">${escapeHtml(row.teacher_gate_status)}</span>
            </td>
            <td class="px-5 py-3 text-center">
                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono font-bold text-xs">${escapeHtml(row.target_tm)}</span>
            </td>
            <td class="px-5 py-3 min-w-[140px]">
                <div class="flex items-center justify-between text-[11px] font-semibold text-slate-700 mb-1">
                    <span>${escapeHtml(row.realized_tm)} TM</span>
                    <span class="text-emerald-700">${pct}%</span>
                </div>
                <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                    <div class="bg-emerald-500 h-full rounded-full" style="width: ${pct}%"></div>
                </div>
            </td>
            <td class="px-5 py-3 text-center">
                <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-xs">${escapeHtml(row.students_count)}</span>
            </td>
            <td class="px-5 py-3 text-right whitespace-nowrap">
                <a href="${targetHref}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-semibold shadow-2xs transition-colors">
                    Buka Matriks →
                </a>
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

function initSubjectAttendance() {
    const root = document.getElementById('subject-attendance-root');
    if (!root) return;

    const rawScript = root.querySelector('script[data-mapel-students]');
    if (!rawScript) return;

    let students = [];
    try {
        students = JSON.parse(rawScript.textContent || '[]');
    } catch {
        students = [];
    }

    const tbody = root.querySelector('[data-mapel-tbody]');
    const mobileList = root.querySelector('[data-mapel-mobile]');
    const searchInput = root.querySelector('[data-mapel-search]');
    const filterSelect = root.querySelector('[data-mapel-filter]');
    const scheduleSelect = root.querySelector('[data-mapel-schedule]');
    const syncTimestamp = root.querySelector('[data-sync-timestamp]');
    const kpiPresent = root.querySelector('[data-kpi-present]');
    const kpiLate = root.querySelector('[data-kpi-late]');
    const kpiExcused = root.querySelector('[data-kpi-excused]');
    const kpiAbsent = root.querySelector('[data-kpi-absent]');
    const summaryEl = root.querySelector('[data-mapel-summary]');
    const prevBtn = root.querySelector('[data-mapel-prev]');
    const nextBtn = root.querySelector('[data-mapel-next]');

    let searchQuery = '';
    let filterStatus = 'all';
    let currentPage = 1;
    const perPage = 5;

    const updateKpis = () => {
        const present = students.filter((s) => s.mapel_status === 'PRESENT').length;
        const late = students.filter((s) => s.mapel_status === 'LATE').length;
        const excused = students.filter((s) => ['SICK', 'LEAVE', 'OFFICIAL_DUTY'].includes(s.mapel_status)).length;
        const absent = students.filter((s) => s.mapel_status === 'ABSENT').length;
        if (kpiPresent) kpiPresent.textContent = String(present);
        if (kpiLate) kpiLate.textContent = String(late);
        if (kpiExcused) kpiExcused.textContent = String(excused);
        if (kpiAbsent) kpiAbsent.textContent = String(absent);
    };

    const renderRows = () => {
        if (!tbody) return;
        const filtered = students
            .map((s, idx) => ({ ...s, _idx: idx }))
            .filter((s) => {
                if (filterStatus !== 'all' && s.mapel_status !== filterStatus) return false;
                if (searchQuery.trim() !== '') {
                    const q = searchQuery.trim().toLowerCase();
                    return s.name.toLowerCase().includes(q) || s.nis.toLowerCase().includes(q);
                }
                return true;
            });

        const total = filtered.length;
        const totalPages = Math.max(1, Math.ceil(total / perPage));
        if (currentPage > totalPages) currentPage = totalPages;
        const startIdx = (currentPage - 1) * perPage;
        const pageItems = filtered.slice(startIdx, startIdx + perPage);

        if (summaryEl) {
            summaryEl.textContent = total === 0
                ? 'Tidak ada siswa sesuai filter.'
                : `Menampilkan ${startIdx + 1}-${Math.min(startIdx + perPage, total)} dari ${total} siswa (Hal ${currentPage}/${totalPages}).`;
        }
        if (prevBtn) prevBtn.disabled = currentPage <= 1;
        if (nextBtn) nextBtn.disabled = currentPage >= totalPages;

        const statusOptions = (selected) => `
            <option value="PRESENT" ${selected === 'PRESENT' ? 'selected' : ''}>Hadir</option>
            <option value="LATE" ${selected === 'LATE' ? 'selected' : ''}>Terlambat</option>
            <option value="SICK" ${selected === 'SICK' ? 'selected' : ''}>Sakit</option>
            <option value="LEAVE" ${selected === 'LEAVE' ? 'selected' : ''}>Izin</option>
            <option value="OFFICIAL_DUTY" ${selected === 'OFFICIAL_DUTY' ? 'selected' : ''}>Tugas Luar</option>
            <option value="ABSENT" ${selected === 'ABSENT' ? 'selected' : ''}>Alpa</option>
        `;

        if (tbody) {
            tbody.innerHTML = pageItems.map((s, pageIdx) => `
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-4 py-3 font-mono text-slate-400 text-xs">${startIdx + pageIdx + 1}</td>
                    <td class="px-4 py-3 font-mono text-xs text-slate-700">${escapeHtml(s.nis)}</td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-slate-800">${escapeHtml(s.name)}</div>
                        <div class="mt-0.5 flex items-center gap-1.5">${residenceBadge(s.residence_type || 'Reguler')}</div>
                    </td>
                    <td class="px-4 py-3 text-center font-semibold text-slate-700">${escapeHtml(s.gender || 'L')}</td>
                    <td class="px-4 py-3">
                        <div class="font-mono text-xs ${s.gate_tap_in === '-' ? 'text-rose-500 font-semibold' : 'text-emerald-700 font-semibold'}">${escapeHtml(s.gate_tap_in === '-' ? 'Belum Tap' : s.gate_tap_in + ' WIB')}</div>
                        <div class="text-[10px] text-slate-400">${escapeHtml(s.gate_name)}</div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <select data-mapel-select-idx="${s._idx}"
                                    class="bg-white border border-slate-200 rounded-md px-2.5 py-1.5 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500 cursor-pointer">
                                ${statusOptions(s.mapel_status)}
                            </select>
                            ${badgeStatus(s.mapel_status)}
                        </div>
                    </td>
                    <td class="px-4 py-3 min-w-[180px]">
                        <input type="text"
                               data-mapel-note-idx="${s._idx}"
                               value="${escapeHtml(s.note || '')}"
                               placeholder="Beri keterangan..."
                               class="w-full bg-slate-50 border border-slate-200 rounded-md px-2.5 py-1.5 text-xs text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-emerald-500" />
                    </td>
                </tr>
            `).join('');
        }

        if (mobileList) {
            mobileList.innerHTML = pageItems.map((s, pageIdx) => `
                <div class="p-4 space-y-3">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <span class="text-[11px] font-mono text-slate-400">#${startIdx + pageIdx + 1}</span>
                                <p class="font-semibold text-slate-900 text-xs">${escapeHtml(s.name)}</p>
                            </div>
                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">${escapeHtml(s.nis)} • ${escapeHtml(s.gender || 'L')}</p>
                        </div>
                        <div class="flex flex-col items-end gap-1 shrink-0">
                            ${badgeStatus(s.mapel_status)}
                            ${residenceBadge(s.residence_type || 'Reguler')}
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-[11px] bg-slate-50 border border-slate-200/80 rounded-md px-2.5 py-1.5">
                        <span class="text-slate-500">Tap Gerbang:</span>
                        <span class="font-mono font-semibold ${s.gate_tap_in === '-' ? 'text-rose-600' : 'text-emerald-700'}">${escapeHtml(s.gate_tap_in === '-' ? 'Belum Tap' : s.gate_tap_in + ' WIB')}</span>
                    </div>
                    <div class="grid grid-cols-1 gap-2">
                        <select data-mapel-select-idx="${s._idx}"
                                class="w-full bg-white border border-slate-200 rounded-md px-3 py-2 text-xs font-medium text-slate-700 focus:outline-hidden focus:ring-2 focus:ring-emerald-500">
                            ${statusOptions(s.mapel_status)}
                        </select>
                        <input type="text"
                               data-mapel-note-idx="${s._idx}"
                               value="${escapeHtml(s.note || '')}"
                               placeholder="Beri keterangan..."
                               class="w-full bg-slate-50 border border-slate-200 rounded-md px-3 py-2 text-xs text-slate-700 placeholder:text-slate-400 focus:bg-white focus:outline-hidden focus:ring-2 focus:ring-emerald-500" />
                    </div>
                </div>
            `).join('');
        }

        updateKpis();
    };

    const syncFromGate = (notify = false) => {
        students.forEach((s) => {
            if (s.gate_status === 'UNCONFIRMED') {
                s.mapel_status = 'ABSENT';
                s.source = 'Otomatis Alpa (Belum Tap)';
            } else if (s.gate_status === 'SICK') {
                s.mapel_status = 'SICK';
                s.source = 'Auto-Rule E-Perizinan';
            } else if (s.gate_status === 'LATE') {
                s.mapel_status = 'LATE';
                s.source = 'Sinkron Tap Gerbang';
            } else {
                s.mapel_status = 'PRESENT';
                s.source = 'Sinkron Tap Gerbang';
            }
        });

        const now = new Date().toTimeString().slice(0, 8);
        if (syncTimestamp) {
            syncTimestamp.textContent = `Sinkron gerbang: ${now} WIB`;
        }
        renderRows();

        if (notify) {
            const absentCount = students.filter((s) => s.mapel_status === 'ABSENT').length;
            showToast(`Riwayat tap gerbang hari ini berhasil diambil (${absentCount} belum tap otomatis Alpa).`);
        }
    };

    root.addEventListener('change', (e) => {
        const select = e.target.closest('[data-mapel-select-idx]');
        if (!select) return;
        const idx = Number(select.getAttribute('data-mapel-select-idx'));
        if (!Number.isNaN(idx) && students[idx]) {
            students[idx].mapel_status = select.value;
            students[idx].source = 'Validasi Manual Guru';
            renderRows();
        }
    });

    root.addEventListener('input', (e) => {
        const noteInput = e.target.closest('[data-mapel-note-idx]');
        if (!noteInput) return;
        const idx = Number(noteInput.getAttribute('data-mapel-note-idx'));
        if (!Number.isNaN(idx) && students[idx]) {
            students[idx].note = noteInput.value;
        }
    });

    searchInput?.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        currentPage = 1;
        renderRows();
    });

    filterSelect?.addEventListener('change', (e) => {
        filterStatus = e.target.value;
        currentPage = 1;
        renderRows();
    });

    prevBtn?.addEventListener('click', () => {
        if (currentPage > 1) {
            currentPage--;
            renderRows();
        }
    });

    nextBtn?.addEventListener('click', () => {
        currentPage++;
        renderRows();
    });

    scheduleSelect?.addEventListener('change', () => {
        syncFromGate(true);
    });

    root.addEventListener('click', (e) => {
        if (e.target.closest('[data-sync-gate-btn], [data-action="sync-gate"]')) {
            syncFromGate(true);
            return;
        }
        if (e.target.closest('[data-save-journal-btn], [data-action="save-journal"]')) {
            const hadir = students.filter((s) => s.mapel_status === 'PRESENT').length;
            const telat = students.filter((s) => s.mapel_status === 'LATE').length;
            const alpa = students.filter((s) => s.mapel_status === 'ABSENT').length;
            showToast(`Jurnal & absensi mapel tersimpan (${hadir} Hadir, ${telat} Terlambat, ${alpa} Alpa).`);
        }
    });

    syncFromGate(false);
}

document.addEventListener('DOMContentLoaded', () => {
    initSidebar();
    initDropdowns();
    initSearchPalette();
    initModals();
    initDataTables();
    initDashboardCharts();
    initGateSimulator();
    initSubjectAttendance();
});
