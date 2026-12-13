const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const header = document.getElementById('site-header');

if (header) {
    const syncHeader = () => {
        header.dataset.scrolled = window.scrollY > 8 ? 'true' : 'false';
    };

    syncHeader();
    window.addEventListener('scroll', syncHeader, { passive: true });
}

const menuToggle = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');

if (menuToggle && mobileMenu) {
    const setMenuState = (open) => {
        mobileMenu.classList.toggle('hidden', !open);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        menuToggle.querySelector('[data-menu-icon="open"]')?.classList.toggle('hidden', open);
        menuToggle.querySelector('[data-menu-icon="close"]')?.classList.toggle('hidden', !open);
    };

    setMenuState(false);

    menuToggle.addEventListener('click', () => {
        setMenuState(mobileMenu.classList.contains('hidden'));
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setMenuState(false));
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
            setMenuState(false);
            menuToggle.focus();
        }
    });

    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
        if (event.matches) {
            setMenuState(false);
        }
    });
}

const revealItems = document.querySelectorAll('.reveal');

if (revealItems.length > 0) {
    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -40px 0px' },
        );

        revealItems.forEach((item) => revealObserver.observe(item));
    }
}

const counters = document.querySelectorAll('[data-count]');

if (counters.length > 0) {
    const formatNumber = (value) => value.toLocaleString('id-ID');

    const runCounter = (element) => {
        const target = Number(element.dataset.count);
        const suffix = element.dataset.suffix ?? '';

        if (!Number.isFinite(target)) {
            return;
        }

        if (prefersReducedMotion) {
            element.textContent = `${formatNumber(target)}${suffix}`;
            return;
        }

        const duration = 1400;
        const startTime = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);

            element.textContent = `${formatNumber(Math.round(target * eased))}${suffix}`;

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    };

    if ('IntersectionObserver' in window) {
        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        runCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.6 },
        );

        counters.forEach((counter) => counterObserver.observe(counter));
    } else {
        counters.forEach(runCounter);
    }
}

let cartCount = 0;

const cartBadges = document.querySelectorAll('[data-cart-count]');
const toast = document.getElementById('toast');
let toastTimer;

const showToast = (message) => {
    if (!toast) {
        return;
    }

    toast.textContent = message;
    toast.dataset.visible = 'true';

    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => {
        toast.dataset.visible = 'false';
    }, 2600);
};

document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
    button.addEventListener('click', () => {
        cartCount += 1;

        cartBadges.forEach((badge) => {
            badge.textContent = String(cartCount);
            badge.classList.remove('hidden');
        });

        showToast(`${button.dataset.name} ditambahkan ke keranjang.`);
    });
});

document.querySelectorAll('[data-cart-view]').forEach((button) => {
    button.addEventListener('click', () => {
        showToast(
            cartCount === 0
                ? 'Keranjang masih kosong. Yuk, jelajahi Kopontren!'
                : `Keranjang berisi ${cartCount} item.`,
        );
    });
});

const donateModal = document.querySelector('[data-donate-modal]');

if (donateModal) {
    const campaignInput = donateModal.querySelector('[data-donate-campaign-input]');
    const campaignTitle = donateModal.querySelector('[data-donate-campaign-title]');
    const namaInput = donateModal.querySelector('input[name="nama_donatur"]');
    let lastTrigger = null;

    const focusableSelector =
        'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

    const focusables = () =>
        Array.from(donateModal.querySelectorAll(focusableSelector)).filter(
            (element) => element.offsetParent !== null,
        );

    const openModal = (campaignId, title) => {
        if (campaignInput && campaignId) {
            campaignInput.value = String(campaignId);
        }

        if (campaignTitle) {
            campaignTitle.textContent = title || 'campaign pilihan Anda';
        }

        donateModal.classList.remove('hidden');
        donateModal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        window.requestAnimationFrame(() => namaInput?.focus());
    };

    const closeModal = () => {
        donateModal.classList.add('hidden');
        donateModal.classList.remove('flex');
        document.body.style.overflow = '';

        lastTrigger?.focus();
        lastTrigger = null;
    };

    document.querySelectorAll('[data-donate-open]').forEach((button) => {
        button.addEventListener('click', () => {
            lastTrigger = button;
            openModal(button.dataset.campaignId, button.dataset.campaignTitle);
        });
    });

    donateModal.querySelectorAll('[data-donate-close]').forEach((element) => {
        element.addEventListener('click', closeModal);
    });

    document.addEventListener('keydown', (event) => {
        if (donateModal.classList.contains('hidden')) {
            return;
        }

        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();

            return;
        }

        if (event.key !== 'Tab') {
            return;
        }

        const items = focusables();

        if (items.length === 0) {
            return;
        }

        const first = items[0];
        const last = items[items.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    });

    const initialCampaign = donateModal.dataset.openCampaign;

    if (initialCampaign) {
        const initialButton = document.querySelector(
            `[data-donate-open][data-campaign-id="${initialCampaign}"]`,
        );

        openModal(initialCampaign, initialButton?.dataset.campaignTitle);

        if (initialButton) {
            initialButton.scrollIntoView({ block: 'center', behavior: 'instant' });
        }
    }

    const proofInput = donateModal.querySelector('input[name="bukti_transfer"]');
    const proofLabel = donateModal.querySelector('[data-donate-file-name]');

    if (proofInput && proofLabel) {
        proofInput.addEventListener('change', () => {
            const file = proofInput.files?.[0];

            if (!file) {
                proofLabel.classList.add('hidden');
                proofLabel.textContent = '';

                return;
            }

            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
            proofLabel.textContent = `${file.name} · ${sizeMb} MB`;
            proofLabel.classList.remove('hidden');
        });
    }

    const paymentSelect = donateModal.querySelector('select[name="metode_pembayaran"]');
    const paymentPanels = donateModal.querySelectorAll('[data-donate-method-panel]');

    if (paymentSelect && paymentPanels.length > 0) {
        const syncPaymentPanels = () => {
            const activeMethod = paymentSelect.value === 'QRIS' ? 'QRIS' : 'Transfer Bank';

            paymentPanels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.donateMethodPanel !== activeMethod);
            });
        };

        syncPaymentPanels();
        paymentSelect.addEventListener('change', syncPaymentPanels);
    }
}

document.querySelectorAll('[data-copy-text]').forEach((button) => {
    const label = button.querySelector('[data-copy-label]');
    const original = label?.textContent ?? 'Salin';
    let resetTimer;

    button.addEventListener('click', async () => {
        const value = button.dataset.copyText ?? '';

        try {
            await navigator.clipboard.writeText(value);

            if (label) {
                label.textContent = 'Tersalin!';
                window.clearTimeout(resetTimer);
                resetTimer = window.setTimeout(() => {
                    label.textContent = original;
                }, 1800);
            }

            showToast(`${value} disalin ke clipboard.`);
        } catch (error) {
            showToast(`Salin manual: ${value}`);
        }
    });
});

window.landingReady = true;
