import L from 'leaflet';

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

const formatRupiah = (value) => `Rp ${Number(value || 0).toLocaleString('id-ID')}`;

const haversineKm = (lat1, lng1, lat2, lng2) => {
    const toRad = (deg) => (deg * Math.PI) / 180;
    const earthRadiusKm = 6371;
    const dLat = toRad(lat2 - lat1);
    const dLng = toRad(lng2 - lng1);
    const a =
        Math.sin(dLat / 2) ** 2 +
        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(Math.max(0, 1 - a)));

    return Math.round(earthRadiusKm * c * 100) / 100;
};

const createPinIcon = (fillColor, strokeColor) =>
    L.divIcon({
        className: 'kopontren-svg-pin',
        html: `<svg width="32" height="42" viewBox="0 0 32 42" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 1C7.716 1 1 7.716 1 16c0 10.667 13.5 24.333 14.074 24.908a1.3 1.3 0 0 0 1.852 0C17.5 40.333 31 26.667 31 16 31 7.716 24.284 1 16 1Z" fill="${fillColor}" stroke="${strokeColor}" stroke-width="2"/><circle cx="16" cy="16" r="6" fill="#FFFFFF"/></svg>`,
        iconSize: [32, 42],
        iconAnchor: [16, 42],
        popupAnchor: [0, -38],
    });

const cartModal = document.querySelector('[data-cart-modal]');
const configScript = document.getElementById('kopontren-config');

if (cartModal && configScript) {
    const CART_STORAGE_KEY = 'alhikmah_kopontren_cart';
    const appConfig = JSON.parse(configScript.textContent || '{}');
    const catalogMap = new Map(
        (appConfig.products || []).map((product) => [Number(product.id), product]),
    );
    const setting = appConfig.setting || {};

    if (appConfig.checkoutSuccess) {
        window.localStorage.removeItem(CART_STORAGE_KEY);
    }

    const loadCart = () => {
        try {
            const raw = window.localStorage.getItem(CART_STORAGE_KEY);
            const parsed = raw ? JSON.parse(raw) : [];

            if (!Array.isArray(parsed)) {
                return [];
            }

            return parsed
                .map((entry) => {
                    const product = catalogMap.get(Number(entry.product_id));

                    if (!product || product.stok <= 0) {
                        return null;
                    }

                    const qty = Math.max(1, Math.min(Number(entry.jumlah) || 1, product.stok));

                    return { product_id: product.id, jumlah: qty };
                })
                .filter(Boolean);
        } catch (error) {
            return [];
        }
    };

    let cart = loadCart();

    const saveCart = () => {
        try {
            window.localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
        } catch (error) {
            // Ignore storage quota errors
        }
    };

    const cartEmptyEl = cartModal.querySelector('[data-cart-empty]');
    const cartItemsEl = cartModal.querySelector('[data-cart-items]');
    const cartClearBtn = cartModal.querySelector('[data-cart-clear]');
    const cartHiddenInputsEl = cartModal.querySelector('[data-cart-hidden-inputs]');
    const subtotalEl = cartModal.querySelector('[data-checkout-subtotal]');
    const ongkirEl = cartModal.querySelector('[data-checkout-ongkir]');
    const promoLabelEl = cartModal.querySelector('[data-checkout-promo-label]');
    const totalEl = cartModal.querySelector('[data-checkout-total]');
    const submitBtn = cartModal.querySelector('[data-checkout-submit]');

    const buyerTypeInputs = cartModal.querySelectorAll('input[name="tipe_pembeli"]');
    const pickupInputs = cartModal.querySelectorAll('input[name="metode_pengambilan"]');
    const pickupLabels = cartModal.querySelectorAll('[data-pickup-option]');
    const guestFieldsEl = cartModal.querySelector('[data-buyer-fields="guest"]');
    const titipFieldsEl = cartModal.querySelector('[data-buyer-fields="titip_santri"]');
    const waliFieldsEl = cartModal.querySelector('[data-buyer-fields="wali_santri"]');
    const deliverySectionEl = cartModal.querySelector('[data-delivery-section]');

    const paymentSelect = cartModal.querySelector('[data-checkout-payment-select]');
    const paymentPanels = cartModal.querySelectorAll('[data-checkout-payment-panel]');
    const proofWrapper = cartModal.querySelector('[data-checkout-proof-wrapper]');
    const ewalletOption = cartModal.querySelector('[data-ewallet-option]');

    const latInput = cartModal.querySelector('[data-checkout-lat]');
    const lngInput = cartModal.querySelector('[data-checkout-lng]');
    const mapStatusEl = cartModal.querySelector('[data-map-status]');
    const mapDistanceEl = cartModal.querySelector('[data-map-distance]');
    const mapPromoBadgeEl = cartModal.querySelector('[data-map-promo-badge]');
    const radiusWarningEl = cartModal.querySelector('[data-radius-warning]');
    const geolocateBtn = cartModal.querySelector('[data-map-geolocate]');

    let mapInstance = null;
    let buyerMarker = null;
    let hasAttemptedGeolocation = false;

    const getBuyerType = () =>
        cartModal.querySelector('input[name="tipe_pembeli"]:checked')?.value || 'umum';

    const getPickupMethod = () =>
        cartModal.querySelector('input[name="metode_pengambilan"]:checked')?.value || 'ambil_pondok';

    const computeSubtotal = () =>
        cart.reduce((sum, item) => {
            const product = catalogMap.get(item.product_id);

            return sum + (product ? product.price * item.jumlah : 0);
        }, 0);

    const evaluateShipping = (subtotal) => {
        const pickup = getPickupMethod();

        if (pickup !== 'delivery') {
            return { ongkir: 0, label: pickup === 'asrama' ? '(Antar ke Asrama)' : '(Ambil di Pondok)', outOfRadius: false, distanceKm: null };
        }

        const pondokLat = Number(setting.pondok_latitude || -6.9215);
        const pondokLng = Number(setting.pondok_longitude || 106.927);
        const lat = Number(latInput?.value || pondokLat);
        const lng = Number(lngInput?.value || pondokLng);
        const distanceKm = haversineKm(pondokLat, pondokLng, lat, lng);
        const maxRadius = Number(setting.max_radius_km || 15);
        const outOfRadius = distanceKm > maxRadius;

        if (outOfRadius) {
            return { ongkir: Number(setting.tarif_normal || 0), label: '(Di luar jangkauan)', outOfRadius: true, distanceKm };
        }

        const tarifNormal = Number(setting.tarif_normal || 0);

        if (!setting.promo_aktif || setting.promo_mode === 'normal') {
            return { ongkir: tarifNormal, label: '(Tarif Normal)', outOfRadius: false, distanceKm };
        }

        if (setting.promo_mode === 'gratis_radius') {
            const promoRadius = Number(setting.promo_radius_km || 0);

            return distanceKm <= promoRadius
                ? { ongkir: 0, label: `(Gratis Ongkir ≤ ${promoRadius} km)`, outOfRadius: false, distanceKm }
                : { ongkir: tarifNormal, label: '(Tarif Normal)', outOfRadius: false, distanceKm };
        }

        if (setting.promo_mode === 'gratis_min_belanja') {
            const minBelanja = Number(setting.promo_min_belanja || 0);

            return subtotal >= minBelanja
                ? { ongkir: 0, label: `(Gratis Min. ${formatRupiah(minBelanja)})`, outOfRadius: false, distanceKm }
                : { ongkir: tarifNormal, label: '(Tarif Normal)', outOfRadius: false, distanceKm };
        }

        if (setting.promo_mode === 'flat_promo') {
            return { ongkir: Number(setting.tarif_flat_promo || 0), label: '(Tarif Flat Promo)', outOfRadius: false, distanceKm };
        }

        return { ongkir: tarifNormal, label: '(Tarif Normal)', outOfRadius: false, distanceKm };
    };

    const syncSummary = () => {
        const subtotal = computeSubtotal();
        const shipping = evaluateShipping(subtotal);
        const total = subtotal + shipping.ongkir;

        if (subtotalEl) subtotalEl.textContent = formatRupiah(subtotal);
        if (ongkirEl) ongkirEl.textContent = formatRupiah(shipping.ongkir);
        if (promoLabelEl) promoLabelEl.textContent = shipping.label;
        if (totalEl) totalEl.textContent = formatRupiah(total);

        if (getPickupMethod() === 'delivery' && shipping.distanceKm !== null) {
            if (mapDistanceEl) mapDistanceEl.textContent = `${shipping.distanceKm.toFixed(2)} km`;
            if (mapPromoBadgeEl) mapPromoBadgeEl.textContent = shipping.label.replace(/[()]/g, '');

            if (radiusWarningEl) {
                if (shipping.outOfRadius) {
                    radiusWarningEl.textContent = `Jarak pengantaran ${shipping.distanceKm.toFixed(2)} km melebihi batas maksimal ${setting.max_radius_km} km. Pilih Ambil di Pondok atau geser pin lebih dekat.`;
                    radiusWarningEl.classList.remove('hidden');
                } else {
                    radiusWarningEl.classList.add('hidden');
                }
            }
        } else if (radiusWarningEl) {
            radiusWarningEl.classList.add('hidden');
        }

        if (submitBtn) {
            submitBtn.disabled = cart.length === 0 || shipping.outOfRadius;
        }
    };

    const updatePinPosition = (lat, lng, statusMessage) => {
        if (latInput) latInput.value = Number(lat).toFixed(7);
        if (lngInput) lngInput.value = Number(lng).toFixed(7);
        if (buyerMarker) {
            buyerMarker.setLatLng([lat, lng]);
        }
        if (statusMessage && mapStatusEl) {
            mapStatusEl.textContent = statusMessage;
        }

        syncSummary();
    };

    const requestDeviceLocation = () => {
        const pondokLat = Number(setting.pondok_latitude || -6.9215);
        const pondokLng = Number(setting.pondok_longitude || 106.927);

        if (!('geolocation' in navigator)) {
            if (mapStatusEl) {
                mapStatusEl.textContent = 'Perangkat tidak mendukung GPS. Geser pin dari lokasi Pondok secara manual.';
            }

            return;
        }

        if (mapStatusEl) {
            mapStatusEl.textContent = 'Mendeteksi koordinat perangkat...';
        }

        navigator.geolocation.getCurrentPosition(
            (position) => {
                const { latitude, longitude } = position.coords;

                mapInstance?.setView([latitude, longitude], 14);
                updatePinPosition(latitude, longitude, 'Lokasi perangkat terdeteksi. Geser pin bila perlu menyesuaikan titik.');
            },
            () => {
                mapInstance?.setView([pondokLat, pondokLng], 13);
                updatePinPosition(pondokLat, pondokLng, 'Izin lokasi ditolak/tidak tersedia. Pin berawal di Pondok, silakan geser manual.');
            },
            { enableHighAccuracy: true, timeout: 8000, maximumAge: 60000 },
        );
    };

    const ensureMapInitialized = () => {
        const mapContainer = document.getElementById('kopontren-delivery-map');

        if (!mapContainer) {
            return;
        }

        const pondokLat = Number(setting.pondok_latitude || -6.9215);
        const pondokLng = Number(setting.pondok_longitude || 106.927);
        const initialLat = Number(latInput?.value || pondokLat);
        const initialLng = Number(lngInput?.value || pondokLng);

        if (!mapInstance) {
            mapInstance = L.map(mapContainer, { zoomControl: true, maxZoom: 20 }).setView([initialLat, initialLng], 15);

            const googleRoadmap = L.tileLayer('https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                attribution: '&copy; Google Maps',
                maxZoom: 20,
            });

            const googleHybrid = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                attribution: '&copy; Google Satellite',
                maxZoom: 20,
            });

            const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap',
                maxZoom: 19,
            });

            googleRoadmap.addTo(mapInstance);

            L.control
                .layers(
                    {
                        'Google Maps (Toko & Jalan)': googleRoadmap,
                        'Satelit + Nama Jalan': googleHybrid,
                        OpenStreetMap: osmLayer,
                    },
                    {},
                    { position: 'topright' },
                )
                .addTo(mapInstance);

            L.circle([pondokLat, pondokLng], {
                radius: Number(setting.max_radius_km || 15) * 1000,
                color: '#14684b',
                fillColor: '#16a34a',
                fillOpacity: 0.08,
                weight: 1.5,
            }).addTo(mapInstance);

            L.marker([pondokLat, pondokLng], {
                icon: createPinIcon('#0b3d2e', '#ffffff'),
                title: 'Pondok Pesantren Al-Hamdan',
            })
                .addTo(mapInstance)
                .bindPopup('Pondok Pesantren Al-Hamdan');

            buyerMarker = L.marker([initialLat, initialLng], {
                icon: createPinIcon('#c8a24a', '#06251a'),
                draggable: true,
                title: 'Lokasi Pengantaran Anda',
            }).addTo(mapInstance);

            buyerMarker.on('dragend', () => {
                const coords = buyerMarker.getLatLng();

                updatePinPosition(coords.lat, coords.lng, 'Pin lokasi diperbarui secara manual.');
            });

            mapInstance.on('click', (event) => {
                updatePinPosition(event.latlng.lat, event.latlng.lng, 'Pin dipindahkan ke titik pilihan Anda.');
            });
        }

        window.setTimeout(() => {
            mapInstance?.invalidateSize();
        }, 160);

        const hasCustomOldCoords =
            Math.abs(initialLat - pondokLat) > 0.0001 || Math.abs(initialLng - pondokLng) > 0.0001;

        if (!hasAttemptedGeolocation && !hasCustomOldCoords) {
            hasAttemptedGeolocation = true;
            requestDeviceLocation();
        } else {
            syncSummary();
        }
    };

    const syncPaymentUI = () => {
        const tipe = getBuyerType();

        if (ewalletOption) {
            const allowEwallet = tipe === 'wali_santri';

            ewalletOption.hidden = !allowEwallet;
            ewalletOption.disabled = !allowEwallet;

            if (!allowEwallet && paymentSelect && paymentSelect.value === 'E-Wallet') {
                paymentSelect.value = 'Transfer Bank';
            }
        }

        const selectedPayment = paymentSelect?.value || 'Transfer Bank';

        paymentPanels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.checkoutPaymentPanel !== selectedPayment);
        });

        if (proofWrapper) {
            proofWrapper.classList.toggle('hidden', selectedPayment === 'E-Wallet');
        }
    };

    const syncBuyerAndPickupUI = () => {
        const tipe = getBuyerType();

        guestFieldsEl?.classList.toggle('hidden', tipe === 'wali_santri');
        titipFieldsEl?.classList.toggle('hidden', tipe !== 'titip_santri');
        waliFieldsEl?.classList.toggle('hidden', tipe !== 'wali_santri');

        pickupLabels.forEach((labelEl) => {
            const option = labelEl.dataset.pickupOption;
            let visible = true;

            if (tipe === 'umum') {
                visible = option === 'ambil_pondok' || option === 'delivery';
            } else if (tipe === 'titip_santri') {
                visible = option === 'asrama';
            }

            labelEl.classList.toggle('hidden', !visible);
            labelEl.classList.toggle('flex', visible);
        });

        const currentPickup = getPickupMethod();
        const currentPickupLabel = cartModal.querySelector(`[data-pickup-option="${currentPickup}"]`);

        if (!currentPickupLabel || currentPickupLabel.classList.contains('hidden')) {
            const fallbackPickup = tipe === 'umum' ? 'ambil_pondok' : 'asrama';
            const fallbackRadio = cartModal.querySelector(`input[name="metode_pengambilan"][value="${fallbackPickup}"]`);

            if (fallbackRadio) {
                fallbackRadio.checked = true;
            }
        }

        const isDelivery = getPickupMethod() === 'delivery';

        deliverySectionEl?.classList.toggle('hidden', !isDelivery);

        if (isDelivery && !cartModal.classList.contains('hidden')) {
            ensureMapInitialized();
        }

        syncPaymentUI();
        syncSummary();
    };

    const renderCart = () => {
        saveCart();

        const totalQty = cart.reduce((sum, item) => sum + item.jumlah, 0);

        cartBadges.forEach((badge) => {
            badge.textContent = String(totalQty);
            badge.classList.toggle('hidden', totalQty === 0);
        });

        if (cartEmptyEl) cartEmptyEl.classList.toggle('hidden', cart.length > 0);
        if (cartItemsEl) cartItemsEl.classList.toggle('hidden', cart.length === 0);
        if (cartClearBtn) cartClearBtn.classList.toggle('hidden', cart.length === 0);

        if (cartItemsEl) {
            cartItemsEl.replaceChildren();
        }

        if (cartHiddenInputsEl) {
            cartHiddenInputsEl.replaceChildren();
        }

        cart.forEach((item, index) => {
            const product = catalogMap.get(item.product_id);

            if (!product) {
                return;
            }

            if (cartHiddenInputsEl) {
                const idInput = document.createElement('input');
                idInput.type = 'hidden';
                idInput.name = `items[${index}][product_id]`;
                idInput.value = String(item.product_id);

                const qtyInput = document.createElement('input');
                qtyInput.type = 'hidden';
                qtyInput.name = `items[${index}][jumlah]`;
                qtyInput.value = String(item.jumlah);

                cartHiddenInputsEl.append(idInput, qtyInput);
            }

            if (cartItemsEl) {
                const li = document.createElement('li');
                li.className = 'flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-pine-100 bg-pine-50/40 px-4 py-3';

                const info = document.createElement('div');
                info.className = 'min-w-0 flex-1';

                const title = document.createElement('p');
                title.className = 'truncate text-sm font-semibold text-pine-950';
                title.textContent = product.name;

                const meta = document.createElement('p');
                meta.className = 'mt-0.5 text-xs text-pine-900/55';
                meta.textContent = `${formatRupiah(product.price)} / ${product.unit} · Stok ${product.stok}`;

                info.append(title, meta);

                const controls = document.createElement('div');
                controls.className = 'flex items-center gap-2';

                const minusBtn = document.createElement('button');
                minusBtn.type = 'button';
                minusBtn.className = 'grid h-8 w-8 place-items-center rounded-full border border-pine-200 bg-white text-sm font-semibold text-pine-900 transition hover:bg-pine-50';
                minusBtn.textContent = '−';
                minusBtn.setAttribute('aria-label', `Kurangi jumlah ${product.name}`);
                minusBtn.addEventListener('click', () => {
                    if (item.jumlah <= 1) {
                        cart = cart.filter((entry) => entry.product_id !== item.product_id);
                    } else {
                        item.jumlah -= 1;
                    }
                    renderCart();
                });

                const qtyText = document.createElement('span');
                qtyText.className = 'min-w-6 text-center text-sm font-semibold text-pine-950';
                qtyText.textContent = String(item.jumlah);

                const plusBtn = document.createElement('button');
                plusBtn.type = 'button';
                plusBtn.className = 'grid h-8 w-8 place-items-center rounded-full border border-pine-200 bg-white text-sm font-semibold text-pine-900 transition hover:bg-pine-50 disabled:opacity-40';
                plusBtn.textContent = '+';
                plusBtn.disabled = item.jumlah >= product.stok;
                plusBtn.setAttribute('aria-label', `Tambah jumlah ${product.name}`);
                plusBtn.addEventListener('click', () => {
                    if (item.jumlah < product.stok) {
                        item.jumlah += 1;
                        renderCart();
                    }
                });

                const lineTotal = document.createElement('span');
                lineTotal.className = 'ml-2 min-w-24 text-right text-sm font-semibold text-pine-950';
                lineTotal.textContent = formatRupiah(product.price * item.jumlah);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'ml-1 rounded-full px-2 py-1 text-xs font-semibold text-red-600 transition hover:bg-red-50';
                removeBtn.textContent = 'Hapus';
                removeBtn.addEventListener('click', () => {
                    cart = cart.filter((entry) => entry.product_id !== item.product_id);
                    renderCart();
                });

                controls.append(minusBtn, qtyText, plusBtn, lineTotal, removeBtn);
                li.append(info, controls);
                cartItemsEl.append(li);
            }
        });

        syncSummary();
    };

    const openCartModal = () => {
        cartModal.classList.remove('hidden');
        cartModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        syncBuyerAndPickupUI();
    };

    const closeCartModal = () => {
        cartModal.classList.add('hidden');
        cartModal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-add-to-cart]').forEach((button) => {
        button.addEventListener('click', () => {
            const productId = Number(button.dataset.productId);
            const product = catalogMap.get(productId);

            if (!product) {
                return;
            }

            const existing = cart.find((entry) => entry.product_id === productId);

            if (existing) {
                if (existing.jumlah >= product.stok) {
                    showToast(`Stok ${product.name} tersisa ${product.stok}.`);

                    return;
                }
                existing.jumlah += 1;
            } else {
                cart.push({ product_id: productId, jumlah: 1 });
            }

            renderCart();
            showToast(`${product.name} ditambahkan ke keranjang.`);
        });
    });

    document.querySelectorAll('[data-cart-view]').forEach((button) => {
        button.addEventListener('click', openCartModal);
    });

    cartModal.querySelectorAll('[data-cart-close]').forEach((element) => {
        element.addEventListener('click', closeCartModal);
    });

    cartClearBtn?.addEventListener('click', () => {
        cart = [];
        renderCart();
    });

    buyerTypeInputs.forEach((input) => input.addEventListener('change', syncBuyerAndPickupUI));
    pickupInputs.forEach((input) => input.addEventListener('change', syncBuyerAndPickupUI));
    paymentSelect?.addEventListener('change', syncPaymentUI);
    geolocateBtn?.addEventListener('click', requestDeviceLocation);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !cartModal.classList.contains('hidden')) {
            event.preventDefault();
            closeCartModal();
        }
    });

    renderCart();
    syncBuyerAndPickupUI();

    if (cartModal.dataset.openOnError === 'true') {
        openCartModal();
    }
}

const kopontrenTrack = document.querySelector('[data-kopontren-track]');
const kopontrenPrev = document.querySelector('[data-kopontren-prev]');
const kopontrenNext = document.querySelector('[data-kopontren-next]');

if (kopontrenTrack && kopontrenPrev && kopontrenNext) {
    const getScrollStep = () => {
        const firstCard = kopontrenTrack.querySelector('article');

        return firstCard ? firstCard.getBoundingClientRect().width + 24 : 314;
    };

    const syncCarouselButtons = () => {
        const maxScrollLeft = Math.max(0, kopontrenTrack.scrollWidth - kopontrenTrack.clientWidth);
        const atStart = kopontrenTrack.scrollLeft <= 4;
        const atEnd = kopontrenTrack.scrollLeft >= maxScrollLeft - 4;

        kopontrenPrev.disabled = atStart;
        kopontrenPrev.classList.toggle('opacity-0', atStart);
        kopontrenPrev.classList.toggle('pointer-events-none', atStart);

        kopontrenNext.disabled = atEnd;
        kopontrenNext.classList.toggle('opacity-0', atEnd);
        kopontrenNext.classList.toggle('pointer-events-none', atEnd);
    };

    kopontrenPrev.addEventListener('click', () => {
        kopontrenTrack.scrollBy({ left: -getScrollStep(), behavior: 'smooth' });
    });

    kopontrenNext.addEventListener('click', () => {
        kopontrenTrack.scrollBy({ left: getScrollStep(), behavior: 'smooth' });
    });

    kopontrenTrack.addEventListener('scroll', syncCarouselButtons, { passive: true });
    window.addEventListener('resize', syncCarouselButtons, { passive: true });
    syncCarouselButtons();
}

const receiptModal = document.querySelector('[data-receipt-modal]');
const trackModal = document.querySelector('[data-track-modal]');

if (trackModal) {
    const trackForm = trackModal.querySelector('[data-track-form]');
    const trackUrl = trackModal.dataset.trackUrl;
    const invoiceInput = trackModal.querySelector('input[name="kode_invoice"]');
    const phoneInput = trackModal.querySelector('input[name="no_hp_pemesan"]');
    const submitBtn = trackModal.querySelector('[data-track-submit]');
    const errorEl = trackModal.querySelector('[data-track-error]');
    const resultEl = trackModal.querySelector('[data-track-result]');
    const invoiceOut = trackModal.querySelector('[data-track-invoice]');
    const metaOut = trackModal.querySelector('[data-track-meta]');
    const badgeOut = trackModal.querySelector('[data-track-status-badge]');
    const noteBox = trackModal.querySelector('[data-track-note-box]');
    const noteText = trackModal.querySelector('[data-track-note-text]');
    const timelineOut = trackModal.querySelector('[data-track-timeline]');
    const deliveryOut = trackModal.querySelector('[data-track-delivery-info]');
    const itemsOut = trackModal.querySelector('[data-track-items]');
    const subtotalOut = trackModal.querySelector('[data-track-subtotal]');
    const promoOut = trackModal.querySelector('[data-track-promo]');
    const ongkirOut = trackModal.querySelector('[data-track-ongkir]');
    const totalOut = trackModal.querySelector('[data-track-total]');

    const openTrackModal = () => {
        trackModal.classList.remove('hidden');
        trackModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        window.requestAnimationFrame(() => invoiceInput?.focus());
    };

    const closeTrackModal = () => {
        trackModal.classList.add('hidden');
        trackModal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    const formatTrackTime = (iso) => {
        if (!iso) {
            return '';
        }
        const date = new Date(iso);
        if (Number.isNaN(date.getTime())) {
            return '';
        }

        return date.toLocaleString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    };

    const renderTrackingResult = (data) => {
        if (invoiceOut) invoiceOut.textContent = data.kode_invoice;
        if (metaOut) metaOut.textContent = `${data.nama_pemesan} (${data.tipe_pembeli_label}) · ${data.created_at_formatted}`;
        if (badgeOut) {
            badgeOut.textContent = data.status_label;
            badgeOut.className = 'badge';
            if (data.status_pengiriman === 'ditolak') {
                badgeOut.classList.add('bg-red-100', 'text-red-700');
            } else if (data.status_pengiriman === 'selesai') {
                badgeOut.classList.add('bg-pine-100', 'text-pine-800');
            } else {
                badgeOut.classList.add('bg-sand-100', 'text-sand-600');
            }
        }

        if (noteBox && noteText) {
            if (data.catatan_admin) {
                noteText.textContent = data.catatan_admin;
                noteBox.classList.remove('hidden');
            } else {
                noteBox.classList.add('hidden');
            }
        }

        if (timelineOut) {
            timelineOut.replaceChildren();
            (data.timeline || []).forEach((step) => {
                const li = document.createElement('li');
                li.className = 'flex items-start gap-3 rounded-xl border px-3.5 py-2.5 text-xs';
                if (step.rejected) {
                    li.classList.add('border-red-200', 'bg-red-50/70');
                } else if (step.current) {
                    li.classList.add('border-pine-500', 'bg-pine-50');
                } else if (step.completed) {
                    li.classList.add('border-pine-200', 'bg-white');
                } else {
                    li.classList.add('border-pine-100', 'bg-pine-50/30', 'opacity-60');
                }

                const dot = document.createElement('span');
                dot.className = 'mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full text-[10px] font-bold';
                if (step.rejected) {
                    dot.classList.add('bg-red-600', 'text-white');
                    dot.textContent = '!';
                } else if (step.completed) {
                    dot.classList.add('bg-pine-700', 'text-white');
                    dot.textContent = '✓';
                } else {
                    dot.classList.add('border', 'border-pine-300', 'bg-white', 'text-pine-500');
                    dot.textContent = '•';
                }

                const body = document.createElement('div');
                body.className = 'min-w-0 flex-1';

                const labelEl = document.createElement('p');
                labelEl.className = 'font-semibold text-pine-950';
                labelEl.textContent = step.label;
                body.appendChild(labelEl);

                const timeText = formatTrackTime(step.timestamp);
                if (timeText) {
                    const timeEl = document.createElement('p');
                    timeEl.className = 'mt-0.5 text-[11px] text-pine-900/50';
                    timeEl.textContent = timeText;
                    body.appendChild(timeEl);
                }

                if (step.catatan) {
                    const noteEl = document.createElement('p');
                    noteEl.className = 'mt-1 text-[11px] text-pine-900/70';
                    noteEl.textContent = step.catatan;
                    body.appendChild(noteEl);
                }

                li.append(dot, body);
                timelineOut.appendChild(li);
            });
        }

        if (deliveryOut) {
            const parts = [`Pengambilan: ${data.pengambilan_label}`];
            if (data.jarak_km !== null && data.jarak_km !== undefined) {
                parts.push(`Jarak: ${Number(data.jarak_km).toFixed(2)} km`);
            }
            if (data.nama_santri_tujuan) {
                parts.push(`Santri: ${data.nama_santri_tujuan}`);
            }
            if (data.alamat_pengiriman) {
                parts.push(`Alamat: ${data.alamat_pengiriman}`);
            }
            deliveryOut.textContent = parts.join(' · ');
        }

        if (itemsOut) {
            itemsOut.replaceChildren();
            (data.items || []).forEach((item) => {
                const li = document.createElement('li');
                li.className = 'flex items-center justify-between gap-3 text-pine-950';
                const left = document.createElement('span');
                left.textContent = `${item.nama} x${item.jumlah}`;
                const right = document.createElement('span');
                right.className = 'font-semibold';
                right.textContent = formatRupiah(item.subtotal);
                li.append(left, right);
                itemsOut.appendChild(li);
            });
        }

        if (subtotalOut) subtotalOut.textContent = formatRupiah(data.subtotal);
        if (promoOut) promoOut.textContent = data.promo_ongkir_label ? `(${data.promo_ongkir_label})` : '';
        if (ongkirOut) ongkirOut.textContent = formatRupiah(data.ongkir);
        if (totalOut) totalOut.textContent = formatRupiah(data.total_harga);

        errorEl?.classList.add('hidden');
        resultEl?.classList.remove('hidden');
    };

    const runTrackingLookup = async () => {
        if (!trackUrl || !invoiceInput || !phoneInput) {
            return;
        }

        const params = new URLSearchParams({
            kode_invoice: invoiceInput.value.trim(),
            no_hp_pemesan: phoneInput.value.trim(),
        });

        if (submitBtn) submitBtn.disabled = true;
        errorEl?.classList.add('hidden');

        try {
            const response = await fetch(`${trackUrl}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const payload = await response.json();

            if (!response.ok) {
                resultEl?.classList.add('hidden');
                if (errorEl) {
                    errorEl.textContent = payload.message || 'Pesanan tidak ditemukan.';
                    errorEl.classList.remove('hidden');
                }

                return;
            }

            renderTrackingResult(payload);
        } catch (error) {
            resultEl?.classList.add('hidden');
            if (errorEl) {
                errorEl.textContent = 'Gagal memeriksa status pesanan. Silakan coba lagi.';
                errorEl.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    };

    document.querySelectorAll('[data-track-open]').forEach((button) => {
        button.addEventListener('click', openTrackModal);
    });

    trackModal.querySelectorAll('[data-track-close]').forEach((el) => {
        el.addEventListener('click', closeTrackModal);
    });

    trackForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        runTrackingLookup();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !trackModal.classList.contains('hidden')) {
            event.preventDefault();
            closeTrackModal();
        }
    });

    window.kopontrenOpenTracking = (invoice, phone) => {
        if (invoiceInput && invoice) invoiceInput.value = invoice;
        if (phoneInput && phone) phoneInput.value = phone;
        openTrackModal();
        if (invoice && phone) {
            runTrackingLookup();
        }
    };
}

if (receiptModal) {
    const openReceiptModal = () => {
        receiptModal.classList.remove('hidden');
        receiptModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeReceiptModal = () => {
        receiptModal.classList.add('hidden');
        receiptModal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    receiptModal.querySelectorAll('[data-receipt-close]').forEach((el) => {
        el.addEventListener('click', closeReceiptModal);
    });

    receiptModal.querySelector('[data-track-receipt]')?.addEventListener('click', (event) => {
        const btn = event.currentTarget;
        const invoice = btn.dataset.invoice || '';
        const phone = btn.dataset.phone || '';
        closeReceiptModal();
        window.kopontrenOpenTracking?.(invoice, phone);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !receiptModal.classList.contains('hidden')) {
            event.preventDefault();
            closeReceiptModal();
        }
    });

    if (receiptModal.dataset.openOnLoad === 'true') {
        openReceiptModal();
    }
}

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
