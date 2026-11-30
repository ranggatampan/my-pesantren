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

window.landingReady = true;
