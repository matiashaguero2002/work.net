// ============================================
// Perfil de empresa (empleador): modales, logo y compartir
// ============================================

import {
    setBoundary,
    hasBoundary,
    isWithinEncarnacion,
    boundaryBoundsArray,
    boundaryLatLngs,
} from './encarnacion.js';

function initCompany() {
    const root = document.querySelector('.wn-page-company');
    if (!root) return;

    // ---------- Abrir / cerrar modales ----------
    root.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById(btn.dataset.modalOpen);
            if (!modal) return;

            const form = modal.querySelector('form:not(.wn-confirm-form)');
            if (form) form.reset();

            modal.classList.add('show');
            modal.querySelectorAll('input:not([type=hidden]), select, textarea')[0]?.focus();
        });
    });

    root.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('.wn-modal-backdrop');
            if (modal) modal.classList.remove('show');
        });
    });

    root.querySelectorAll('.wn-modal-backdrop').forEach((modal) => {
        modal.addEventListener('mousedown', (e) => {
            if (e.target === modal) modal.classList.remove('show');
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            root.querySelectorAll('.wn-modal-backdrop.show').forEach((modal) => modal.classList.remove('show'));
        }
    });

    // ---------- Selector de ubicación de la sede ----------
    // Búsqueda de dirección (Nominatim, sin paquetes) + mapa con
    // marcador arrastrable. La sede debe caer dentro del límite de
    // Encarnación (mismo contorno que el mapa de ofertas).
    let uMap = null;
    let uMarker = null;
    let uLastValid = null;

    const numOr = (value, fallback) => {
        const n = parseFloat(value);
        return Number.isFinite(n) ? n : fallback;
    };

    const pintarCoords = (lat, lng) => {
        const latInput = document.getElementById('u-lat');
        const lngInput = document.getElementById('u-lng');
        if (latInput) latInput.value = lat.toFixed(6);
        if (lngInput) lngInput.value = lng.toFixed(6);
    };

    // Contorno municipal disponible desde el arranque (aunque el mapa
    // todavía no se haya inicializado).
    try {
        const mapEl = document.getElementById('u-map');
        setBoundary(mapEl && mapEl.dataset.cityBoundary ? JSON.parse(mapEl.dataset.cityBoundary) : []);
    } catch (e) {
        setBoundary([]);
    }

    const locationWarning = document.getElementById('u-location-warning');

    const showLocationWarning = (message) => {
        if (!locationWarning) return;
        const text = locationWarning.querySelector('span');
        if (text && message) text.textContent = message;
        locationWarning.hidden = false;
    };

    const hideLocationWarning = () => {
        if (locationWarning) locationWarning.hidden = true;
    };

    const reverseGeocode = (lat, lng) => {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=es`, {
            headers: { 'Accept': 'application/json' },
        })
            .then((res) => res.json())
            .then((data) => {
                const addr = data.address || {};
                const dir = [addr.road, addr.house_number].filter(Boolean).join(' ');
                const ciudad = addr.city || addr.town || addr.village || addr.municipality || '';
                const prov = addr.state || addr.department || '';
                if (dir) document.getElementById('u-dir').value = dir;
                if (ciudad) document.getElementById('u-ciudad').value = ciudad;
                if (prov) document.getElementById('u-prov').value = prov;
            })
            .catch(() => { /* Sin conexión: quedan las coordenadas manualmente. */ });
    };

    const ensureUbicacionMap = () => {
        if (uMap) {
            uMap.invalidateSize();
            return;
        }

        if (typeof L === 'undefined') return;

        const el = document.getElementById('u-map');
        if (!el) return;

        const latInput = document.getElementById('u-lat');
        const lngInput = document.getElementById('u-lng');
        const lat = numOr(latInput?.value, -27.3306);
        const lng = numOr(lngInput?.value, -55.8667);
        uLastValid = [lat, lng];

        const cityBoundsArray = boundaryBoundsArray();
        uMap = L.map(el, {
            zoomControl: true,
            attributionControl: false,
            maxBoundsViscosity: 1.0,
        }).setView([lat, lng], 15);

        if (cityBoundsArray) {
            const cityBounds = L.latLngBounds(cityBoundsArray);
            uMap.setMaxBounds(cityBounds);
            const minZoom = Math.ceil(uMap.getBoundsZoom(cityBounds, true));
            if (Number.isFinite(minZoom)) uMap.setMinZoom(minZoom);
            L.polygon(boundaryLatLngs(), {
                className: 'wn-city-boundary',
                interactive: false,
            }).addTo(uMap);
        }

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { subdomains: ['a', 'b', 'c'], maxZoom: 19 }).addTo(uMap);
        uMarker = L.marker([lat, lng], { draggable: true }).addTo(uMap);

        // Aplica una posición solo si está dentro del límite municipal.
        const setPos = (pos) => {
            if (hasBoundary() && !isWithinEncarnacion(pos.lat, pos.lng)) {
                showLocationWarning('La dirección elegida está fuera del límite de Encarnación. Elegí un punto dentro de la ciudad.');
                return false;
            }
            hideLocationWarning();
            uLastValid = [pos.lat, pos.lng];
            pintarCoords(pos.lat, pos.lng);
            reverseGeocode(pos.lat, pos.lng);
            return true;
        };

        uMarker.on('dragend', (e) => {
            const p = e.target.getLatLng();
            if (!setPos({ lat: p.lat, lng: p.lng }) && uLastValid) {
                uMarker.setLatLng(uLastValid);
            }
        });
        uMap.on('click', (e) => {
            if (setPos({ lat: e.latlng.lat, lng: e.latlng.lng })) {
                uMarker.setLatLng(e.latlng);
            }
        });
    };

    // Al abrir el modal de ubicación, inicializa el mapa.
    root.querySelectorAll('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (btn.dataset.modalOpen === 'modal-ubicacion') {
                setTimeout(ensureUbicacionMap, 80);
            }
        });
    });

    // Búsqueda de direcciones (Nominatim) con mini listado.
    const uSearch = document.getElementById('u-search');
    const uResults = document.getElementById('u-search-results');
    let searchTimer = null;

    const cerrarResultados = () => {
        if (uResults) uResults.hidden = true;
    };

    document.addEventListener('click', (e) => {
        if (uResults && !uResults.hidden && !e.target.closest('.wn-location-search')) cerrarResultados();
    });

    if (uSearch && uResults) {
        uSearch.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const q = uSearch.value.trim();
            if (q.length < 3) {
                cerrarResultados();
                return;
            }

            searchTimer = setTimeout(() => {
                const b = boundaryBoundsArray();
                const bounded = b
                    ? `&bounded=1&viewbox=${b[0][1]},${b[1][0]},${b[1][1]},${b[0][0]}`
                    : '';
                fetch(`https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&limit=5&accept-language=es&countrycodes=py&q=${encodeURIComponent(q)}${bounded}`, {
                    headers: { 'Accept': 'application/json' },
                })
                    .then((res) => res.json())
                    .then((items) => {
                        uResults.innerHTML = '';
                        if (!Array.isArray(items) || items.length === 0) {
                            uResults.innerHTML = '<div class="wn-search-item muted">Sin resultados</div>';
                            uResults.hidden = false;
                            return;
                        }

                        items.forEach((item) => {
                            const option = document.createElement('button');
                            option.type = 'button';
                            option.className = 'wn-search-item';
                            option.textContent = item.display_name;
                            option.addEventListener('click', () => {
                                const lat = parseFloat(item.lat);
                                const lng = parseFloat(item.lon);

                                if (hasBoundary() && !isWithinEncarnacion(lat, lng)) {
                                    showLocationWarning('Esa dirección está fuera del límite de Encarnación. Buscá una dentro de la ciudad.');
                                    cerrarResultados();
                                    return;
                                }
                                hideLocationWarning();

                                // Dirección / ciudad / provincia desde el resultado.
                                const addr = item.address || {};
                                const dir = [addr.road, addr.house_number].filter(Boolean).join(' ');
                                const ciudad = addr.city || addr.town || addr.village || addr.municipality || '';
                                const prov = addr.state || addr.department || '';
                                if (dir) document.getElementById('u-dir').value = dir;
                                if (ciudad) document.getElementById('u-ciudad').value = ciudad;
                                if (prov) document.getElementById('u-prov').value = prov;
                                if (!document.getElementById('u-dir').value) {
                                    document.getElementById('u-dir').value = (item.display_name || '').split(',')[0];
                                }

                                pintarCoords(lat, lng);
                                if (uMap && uMarker) {
                                    uMarker.setLatLng([lat, lng]);
                                    uMap.setView([lat, lng], 16);
                                }
                                cerrarResultados();
                            });
                            uResults.appendChild(option);
                        });

                        uResults.hidden = false;
                    })
                    .catch(() => cerrarResultados());
            }, 600);
        });
    }

    // ---------- Validación final: la sede debe estar dentro de Encarnación ----------
    const uForm = document.querySelector('#modal-ubicacion form');
    if (uForm) {
        uForm.addEventListener('submit', (e) => {
            const lat = parseFloat(document.getElementById('u-lat')?.value);
            const lng = parseFloat(document.getElementById('u-lng')?.value);
            if (hasBoundary() && !isWithinEncarnacion(lat, lng)) {
                e.preventDefault();
                showLocationWarning('La ubicación de la sede debe estar dentro del límite de la ciudad de Encarnación.');
            }
        });
    }

    // ---------- Confirmaciones ----------
    // Los formularios .wn-confirm-form los maneja dialogs.js con el
    // modal propio del sistema (window.wnConfirm).

    // ---------- Optimizar imágenes grandes antes de subir ----------
    // El servidor acepta hasta 2 MB y las fotos de banner suelen superarlo.
    // Se redimensionan y comprimen en el navegador para que la subida
    // funcione sin tocar los límites de PHP.
    const comprimirImagen = (file, maxW, maxH) => new Promise((resolve) => {
        const url = URL.createObjectURL(file);
        const img = new Image();

        img.onload = () => {
            URL.revokeObjectURL(url);
            const ratio = Math.min(1, maxW / img.naturalWidth, maxH / img.naturalHeight);
            const ancho = Math.max(1, Math.round(img.naturalWidth * ratio));
            const alto = Math.max(1, Math.round(img.naturalHeight * ratio));

            const canvas = document.createElement('canvas');
            canvas.width = ancho;
            canvas.height = alto;
            const ctx = canvas.getContext('2d');
            if (!ctx) {
                resolve(null);
                return;
            }

            // Fondo blanco para conservar el aspecto de las PNG con transparencia.
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, ancho, alto);
            ctx.drawImage(img, 0, 0, ancho, alto);

            canvas.toBlob((blob) => {
                if (!blob) {
                    resolve(null);
                    return;
                }
                const nombre = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                resolve(new File([blob], nombre, { type: 'image/jpeg' }));
            }, 'image/jpeg', 0.85);
        };

        img.onerror = () => {
            URL.revokeObjectURL(url);
            resolve(null);
        };

        img.src = url;
    });

    const optimizarFormulario = (selector, maxW, maxH) => {
        const form = root.querySelector(selector);
        if (!form) return;

        const input = form.querySelector('input[type=file]');
        if (!input) return;

        form.addEventListener('submit', (e) => {
            const file = input.files && input.files[0];
            // Los archivos que ya entran en el límite se envían tal cual.
            if (!file || file.size <= 1.8 * 1024 * 1024) return;

            e.preventDefault();
            comprimirImagen(file, maxW, maxH).then((comprimida) => {
                if (comprimida) {
                    const dt = new DataTransfer();
                    dt.items.add(comprimida);
                    input.files = dt.files;
                }
                // submit() nativo: evita reentrar en este mismo listener.
                HTMLFormElement.prototype.submit.call(form);
            });
        });
    };

    optimizarFormulario('#modal-banner form[action*="/banner"]', 1920, 1080);
    optimizarFormulario('#modal-logo form[action*="/logo"]', 512, 512);

    // ---------- Compartir (copia el enlace del perfil público) ----------
    root.querySelectorAll('[data-share-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.dataset.shareUrl;
            try {
                await navigator.clipboard.writeText(url);
                const original = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check-lg"></i> Copiado';
                btn.disabled = true;
                setTimeout(() => {
                    btn.innerHTML = original;
                    btn.disabled = false;
                }, 1600);
            } catch {
                await window.wnPrompt({
                    title: 'Copiar enlace',
                    message: 'Copiá el enlace de tu perfil público:',
                    value: url,
                    readOnly: true,
                    showCancel: false,
                    confirmText: 'Cerrar',
                    icon: 'bi-link-45deg',
                });
            }
        });
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCompany);
} else {
    initCompany();
}
