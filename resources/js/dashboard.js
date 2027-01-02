/**
 * Interaktivitas Dashboard Pondok Pesantren Al-Hamdan
 * Mengelola sidebar responsif (mobile), collapse sidebar desktop,
 * tooltip diagram pie, modal detail calon santri, dan modal pengaturan PSB.
 */

document.addEventListener('DOMContentLoaded', () => {
    initMobileSidebar();
    initSidebarCollapse();
    initGenderPieTooltip();
    initSantriDetailModal();
    initSimpleModals();
});

function initMobileSidebar() {
    const sidebar = document.getElementById('dashboard-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const openButtons = document.querySelectorAll('[data-sidebar-open]');
    const closeButtons = document.querySelectorAll('[data-sidebar-close]');

    if (!sidebar || !backdrop) {
        return;
    }

    const openSidebar = () => {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    const closeSidebar = () => {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    openButtons.forEach((btn) => btn.addEventListener('click', openSidebar));
    closeButtons.forEach((btn) => btn.addEventListener('click', closeSidebar));
    backdrop.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !backdrop.classList.contains('hidden')) {
            closeSidebar();
        }
    });
}

function initSidebarCollapse() {
    const toggleBtn = document.querySelector('[data-sidebar-collapse]');

    if (!toggleBtn) {
        return;
    }

    const syncAria = () => {
        const isCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
        toggleBtn.setAttribute('aria-expanded', String(!isCollapsed));
        toggleBtn.setAttribute('aria-label', isCollapsed ? 'Perluas menu samping' : 'Kecilkan menu samping');
        toggleBtn.setAttribute('title', isCollapsed ? 'Perluas menu samping' : 'Kecilkan menu samping');
    };

    syncAria();

    toggleBtn.addEventListener('click', () => {
        const isCollapsed = document.documentElement.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem('sidebar_collapsed', String(isCollapsed));
        } catch {
            // Abaikan jika browser memblokir localStorage
        }
        syncAria();
    });
}

function initGenderPieTooltip() {
    const slices = document.querySelectorAll('[data-pie-label]');
    const tooltip = document.getElementById('gender-pie-tooltip');

    if (!slices.length || !tooltip) {
        return;
    }

    slices.forEach((slice) => {
        const showTooltip = () => {
            const label = slice.dataset.pieLabel || '';
            const value = slice.dataset.pieValue || '0';
            const percent = slice.dataset.piePercent || '0';
            tooltip.textContent = `${label}: ${value} santri (${percent}%)`;
            tooltip.classList.remove('opacity-0');
        };

        const hideTooltip = () => {
            tooltip.classList.add('opacity-0');
        };

        slice.addEventListener('mouseenter', showTooltip);
        slice.addEventListener('focus', showTooltip);
        slice.addEventListener('mouseleave', hideTooltip);
        slice.addEventListener('blur', hideTooltip);
    });
}

function initSantriDetailModal() {
    const modal = document.getElementById('santri-detail-modal');

    if (!modal) {
        return;
    }

    const foto = modal.querySelector('#detail-foto');
    const fallback = modal.querySelector('#detail-foto-fallback');
    const waLink = modal.querySelector('#detail-wa');
    const kkLink = modal.querySelector('#detail-kk');
    const aktaLink = modal.querySelector('#detail-akta');
    const berkasEmpty = modal.querySelector('#detail-berkas-empty');
    const statusBadge = modal.querySelector('#detail-status');
    const closeButton = modal.querySelector('#detail-close-button');
    let lastTrigger = null;

    const formatWaNumber = (raw) => {
        const digits = String(raw || '').replace(/\D+/g, '');

        if (!digits) {
            return '';
        }

        return digits.startsWith('0') ? `62${digits.slice(1)}` : digits;
    };

    const toggleDocLink = (link, url) => {
        if (!link) {
            return;
        }

        if (url) {
            link.href = url;
            link.classList.remove('hidden');
        } else {
            link.removeAttribute('href');
            link.classList.add('hidden');
        }
    };

    const openModal = (trigger) => {
        const data = trigger.dataset;

        modal.querySelectorAll('[data-field]').forEach((node) => {
            node.textContent = data[node.dataset.field] || '—';
        });

        if (data.foto) {
            foto.src = data.foto;
            foto.alt = `Pas foto ${data.nama}`;
            foto.classList.remove('hidden');
            fallback.classList.add('hidden');
        } else {
            foto.removeAttribute('src');
            foto.classList.add('hidden');
            fallback.textContent = data.inisial || '?';
            fallback.classList.remove('hidden');
        }

        const nomorWa = formatWaNumber(data.noHp);
        if (nomorWa) {
            waLink.href = `https://wa.me/${nomorWa}`;
            waLink.querySelector('span').textContent = data.noHp;
        } else {
            waLink.removeAttribute('href');
            waLink.querySelector('span').textContent = '—';
        }

        toggleDocLink(kkLink, data.kk);
        toggleDocLink(aktaLink, data.akta);
        berkasEmpty.classList.toggle('hidden', Boolean(data.kk || data.akta));

        statusBadge.textContent = data.statusLabel || '—';
        statusBadge.className = 'badge ' + ({
            pending: 'bg-amber-100 text-amber-800',
            diterima: 'bg-emerald-100 text-emerald-800',
            ditolak: 'bg-red-100 text-red-700',
        }[data.statusValue] || 'bg-pine-50 text-pine-700');

        lastTrigger = trigger;
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        closeButton?.focus();
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');

        if (lastTrigger) {
            lastTrigger.focus();
            lastTrigger = null;
        }
    };

    document.querySelectorAll('[data-detail-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => openModal(trigger));
    });

    modal.querySelectorAll('[data-detail-close]').forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
        if (modal.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            closeModal();
            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const focusable = modal.querySelectorAll('a[href], button:not([disabled]), [tabindex]:not([tabindex="-1"])');
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last?.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first?.focus();
        }
    });
}

function initSimpleModals() {
    const bindSimpleModal = (modalSelector, openSelector, closeSelector, focusSelector) => {
        const modal = document.querySelector(modalSelector);

        if (!modal) {
            return;
        }

        const openModal = () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            const focusEl = modal.querySelector(focusSelector);
            window.requestAnimationFrame(() => focusEl?.focus());
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        };

        document.querySelectorAll(openSelector).forEach((btn) => {
            btn.addEventListener('click', openModal);
        });

        modal.querySelectorAll(closeSelector).forEach((btn) => {
            btn.addEventListener('click', closeModal);
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        if (modal.dataset.openOnError === 'true') {
            openModal();
        }
    };

    bindSimpleModal('[data-santri-count-modal]', '[data-santri-count-open]', '[data-santri-count-close]', 'input[name="total_santri_pondok"]');
    bindSimpleModal('[data-psb-info-modal]', '[data-psb-info-open]', '[data-psb-info-close]', 'input[name="judul_utama"]');
}
