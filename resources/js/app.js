import L from 'leaflet';

const picker = document.querySelector('[data-pondok-picker]');
const mapContainer = document.getElementById('admin-pondok-map');
const toggleSizeBtn = document.querySelector('[data-toggle-map-size]');
const latInput = document.querySelector('input[name="pondok_latitude"]');
const lngInput = document.querySelector('input[name="pondok_longitude"]');
const mapsLink = document.querySelector('[data-pondok-maps-link]');

if (picker && mapContainer && latInput && lngInput) {
    let map = null;
    let marker = null;
    let isExpanded = false;

    const pondokIcon = L.divIcon({
        className: 'kopontren-svg-pin',
        html: '<svg width="32" height="42" viewBox="0 0 32 42" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 1C7.716 1 1 7.716 1 16c0 10.667 13.5 24.333 14.074 24.908a1.3 1.3 0 0 0 1.852 0C17.5 40.333 31 26.667 31 16 31 7.716 24.284 1 16 1Z" fill="#0b3d2e" stroke="#ffffff" stroke-width="2"/><circle cx="16" cy="16" r="6" fill="#c8a24a"/></svg>',
        iconSize: [32, 42],
        iconAnchor: [16, 42],
        popupAnchor: [0, -38],
    });

    const syncMapsLink = (lat, lng) => {
        if (mapsLink) {
            mapsLink.href = `https://www.google.com/maps?q=${lat},${lng}`;
        }
    };

    const parseCoords = () => {
        const lat = Number.parseFloat(latInput.value);
        const lng = Number.parseFloat(lngInput.value);

        if (!Number.isFinite(lat) || !Number.isFinite(lng)) {
            return null;
        }

        if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
            return null;
        }

        return [lat, lng];
    };

    const updateInputs = (lat, lng) => {
        const formattedLat = Number(lat).toFixed(7);
        const formattedLng = Number(lng).toFixed(7);

        latInput.value = formattedLat;
        lngInput.value = formattedLng;
        syncMapsLink(formattedLat, formattedLng);
    };

    const ensureMap = () => {
        const initial = parseCoords() ?? [-6.9215, 106.927];

        if (!map) {
            map = L.map(mapContainer, { zoomControl: true, maxZoom: 20 }).setView(initial, 16);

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

            googleRoadmap.addTo(map);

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
                .addTo(map);

            marker = L.marker(initial, {
                icon: pondokIcon,
                draggable: true,
                title: 'Titik Pusat Pondok Pesantren',
            }).addTo(map);

            marker.on('dragend', () => {
                const coords = marker.getLatLng();
                updateInputs(coords.lat, coords.lng);
            });

            map.on('click', (event) => {
                marker.setLatLng(event.latlng);
                updateInputs(event.latlng.lat, event.latlng.lng);
            });
        }

        window.setTimeout(() => {
            map?.invalidateSize();
        }, 120);
    };

    const syncMapFromInputs = () => {
        const coords = parseCoords();

        if (!coords) {
            return;
        }

        syncMapsLink(coords[0], coords[1]);

        if (map && marker) {
            marker.setLatLng(coords);
            map.setView(coords, map.getZoom());
        }
    };

    toggleSizeBtn?.addEventListener('click', () => {
        isExpanded = !isExpanded;
        mapContainer.style.height = isExpanded ? '560px' : '380px';
        toggleSizeBtn.textContent = isExpanded ? 'Perkecil Peta' : 'Perbesar Peta';

        window.setTimeout(() => {
            map?.invalidateSize();
        }, 220);
    });

    latInput.addEventListener('input', syncMapFromInputs);
    lngInput.addEventListener('input', syncMapFromInputs);

    picker.addEventListener('toggle', () => {
        if (picker.open) {
            ensureMap();
        }
    });

    if (picker.open) {
        ensureMap();
    }
}
