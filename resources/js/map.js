import {
    setBoundary,
    hasBoundary,
    isWithinEncarnacion,
    boundaryBoundsArray,
    boundaryLatLngs,
} from './encarnacion.js';

const mapEl = document.getElementById('map');

if (mapEl && typeof L !== 'undefined') {

        try {
            setBoundary(mapEl.dataset.cityBoundary ? JSON.parse(mapEl.dataset.cityBoundary) : []);
        } catch (e) {
            setBoundary([]);
        }

        const cityBoundsArray = boundaryBoundsArray();

        const map = L.map('map', {
            zoomControl: false,
            attributionControl: true,
            maxBoundsViscosity: 1.0,
        }).setView([-27.3306, -55.8667], 14);

        if (cityBoundsArray) {
            map.setMaxBounds(L.latLngBounds(cityBoundsArray));
            L.polygon(boundaryLatLngs(), {
                className: 'wn-city-boundary',
                interactive: false,
            }).addTo(map);
        }

        L.control.zoom({ position: 'topright' }).addTo(map);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            subdomains: ['a', 'b', 'c'],
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19
        }).addTo(map);

        function createMarker(offer) {
            const pulseHTML = offer.isPrimary
                ? '<div class="wn-marker-pulse"></div>'
                : '';

            const thumbContent = offer.logoUrl
                ? `<img src="${offer.logoUrl}" alt="${offer.company}" onerror="this.parentElement.innerHTML='<span class=wn-marker-thumb-text>${offer.companyInitials}</span>'">`
                : `<span class="wn-marker-thumb-text">${offer.companyInitials}</span>`;

            const countBadge = (offer.companyOfferCount > 1)
                ? `<div class="wn-marker-count">${offer.companyOfferCount}</div>`
                : '';

            return L.divIcon({
                html: `
                    <div class="wn-marker-wrapper">
                        ${pulseHTML}
                        <div class="wn-marker-pin">
                            <div class="wn-marker-thumb">
                                ${thumbContent}
                            </div>
                        </div>
                        ${countBadge}
                    </div>
                `,
                className: '',
                iconSize: [48, 58],
                iconAnchor: [24, 58],
                popupAnchor: [0, -58]
            });
        }

        function createPopupHTML(offer) {
            const logoContent = offer.logoUrl
                ? `<img src="${offer.logoUrl}" alt="${offer.company}" onerror="this.parentElement.textContent='${offer.companyInitials}'">`
                : offer.companyInitials;

            return `
                <div class="wn-popup-mini">
                    <img src="${offer.image}" alt="${offer.company}" class="wn-popup-image" 
                         onerror="this.style.display='none'">
                    
                    <div class="wn-popup-body">
                        <div class="wn-popup-header">
                            <div class="wn-popup-logo">${logoContent}</div>
                            <div>
                                <h3 class="wn-popup-title">${offer.title}</h3>
                                <p class="wn-popup-company">${offer.company}</p>
                            </div>
                        </div>

                        <div class="wn-popup-badges">
                            <span class="wn-popup-badge">
                                <i class="bi bi-geo-alt-fill"></i> ${offer.location}
                            </span>
                            <span class="wn-popup-badge">
                                <i class="bi bi-laptop"></i> ${offer.modality}
                            </span>
                            <span class="wn-popup-badge">
                                <i class="bi bi-clock"></i> ${offer.contractType}
                            </span>
                        </div>

                        <p class="wn-popup-description">${offer.shortDescription}</p>

                        <div class="wn-popup-actions">
                            <button class="wn-popup-btn wn-popup-btn-secondary" 
                                    onclick="openModal(${offer.id})">
                                <i class="bi bi-arrows-angle-expand"></i> Ver más
                            </button>
                            <button class="wn-popup-btn wn-popup-btn-primary${postulatedOffers.has(String(offer.id)) ? ' applied' : ''}" 
                                    data-apply-offer="${offer.id}"
                                    onclick="window.toggleApplyOffer(${offer.id}, event)">
                                ${postulatedOffers.has(String(offer.id))
                                    ? '<i class="bi bi-box-arrow-right"></i> Retirar'
                                    : '<i class="bi bi-send"></i> Postularme'}
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }

        let offers = [];
        try {
            offers = mapEl.dataset.offers ? JSON.parse(mapEl.dataset.offers) : (window.__OFFERS__ || []);
        } catch (e) {
            offers = window.__OFFERS__ || [];
        }

        offers = offers.filter((offer) => Array.isArray(offer.coords)
            && (!hasBoundary() || isWithinEncarnacion(offer.coords[0], offer.coords[1])));

        let postulatedOffers = new Set();
        try {
            const postIds = mapEl.dataset.postulated ? JSON.parse(mapEl.dataset.postulated) : [];
            postulatedOffers = new Set(postIds.map(String));
        } catch (e) {
            postulatedOffers = new Set();
        }
        const postUrlTemplate = mapEl.dataset.postUrl || '';
        const withdrawUrlTemplate = mapEl.dataset.withdrawUrl || '';

        function refreshApplyButtons(offerId) {
            const isPost = postulatedOffers.has(String(offerId));
            document.querySelectorAll('[data-apply-offer="' + offerId + '"]').forEach((btn) => {
                btn.innerHTML = isPost
                    ? '<i class="bi bi-box-arrow-right"></i> Retirar'
                    : '<i class="bi bi-send"></i> Postularme';
                btn.classList.toggle('applied', isPost);
            });
        }

        function renderModalApplyState() {
            const btn = document.getElementById('modalApply');
            if (!btn || currentModalOfferId === null) return;
            btn.dataset.applyOffer = String(currentModalOfferId);
            refreshApplyButtons(String(currentModalOfferId));
        }

        function toggleApplyOffer(offerId, event) {
            if (event) event.stopPropagation();

            const id = String(offerId);
            const wasPost = postulatedOffers.has(id);

            const postUrl = postUrlTemplate ? postUrlTemplate.replace(':idOferta', id) : null;
            const withdrawUrl = withdrawUrlTemplate ? withdrawUrlTemplate.replace(':idOferta', id) : null;
            const url = wasPost ? withdrawUrl : postUrl;
            if (!url) {
                showGeoAlert('Necesitás una cuenta de candidato para postularte.');
                return;
            }

            if (wasPost) postulatedOffers.delete(id); else postulatedOffers.add(id);
            refreshApplyButtons(id);

            fetch(url, {
                method: wasPost ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            })
                .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
                .then(({ ok, body }) => {
                    if (ok) return;

                    if (wasPost) postulatedOffers.add(id); else postulatedOffers.delete(id);
                    refreshApplyButtons(id);

                    showGeoAlert((body && body.message) ||
                        'No se pudo enviar la postulación. Probá de nuevo.');
                })
                .catch(() => {
                    if (wasPost) postulatedOffers.add(id); else postulatedOffers.delete(id);
                    refreshApplyButtons(id);
                    showGeoAlert('No se pudo enviar la postulación. Verificá tu conexión e intentá de nuevo.');
                });
        }
        window.toggleApplyOffer = toggleApplyOffer;

        const markers = [];

        offers.forEach(offer => {
            const marker = L.marker(offer.coords, {
                icon: createMarker(offer)
            }).addTo(map);

            marker.bindPopup(createPopupHTML(offer), {
                maxWidth: 320,
                minWidth: 280,
                closeButton: true,
                autoPan: true,
                autoPanPadding: [80, 80]
            });

            marker.offerId = offer.id;
            markers.push(marker);
        });

        (function applyMapFocus() {
            let focus = null;
            try {
                focus = mapEl.dataset.focus ? JSON.parse(mapEl.dataset.focus) : null;
            } catch (e) {
                focus = null;
            }
            if (!focus) return;

            let target = null;
            if (focus.offerId !== null && focus.offerId !== undefined) {
                const found = markers.find((m) => String(m.offerId) === String(focus.offerId));
                if (found) target = found;
            }

            const zoom = Number.isInteger(focus.zoom) ? focus.zoom : null;

            if (target) {
                const ll = target.getLatLng();
                map.setView(ll, zoom || 17);
                setTimeout(() => target.openPopup(), 350);
            } else if (Number.isFinite(focus.lat) && Number.isFinite(focus.lng)) {
                map.setView([focus.lat, focus.lng], zoom || 15);
            }
        })();

        let savedOffers = new Set();
        try {
            const savedIds = mapEl.dataset.saved ? JSON.parse(mapEl.dataset.saved) : [];
            savedOffers = new Set(savedIds.map(String));
        } catch (e) {
            savedOffers = new Set();
        }
        const saveUrlTemplate = mapEl.dataset.saveUrl || '';
        const destroyUrlTemplate = mapEl.dataset.destroyUrl || '';
        let currentModalOfferId = null;
const openedForViews = new Set();

        function csrfToken() {
            const meta = document.querySelector('meta[name="csrf-token"]');
            return meta ? meta.getAttribute('content') : '';
        }

        function renderModalSaveState() {
            const btn = document.getElementById('modalSave');
            if (!btn || currentModalOfferId === null) return;
            const saved = savedOffers.has(String(currentModalOfferId));
            btn.classList.toggle('saved', saved);
            btn.querySelector('i').className = saved ? 'bi bi-bookmark-fill' : 'bi bi-bookmark';
            btn.querySelector('span').textContent = saved ? 'Guardada' : 'Guardar';
        }

        function openModal(offerId) {
            const offer = offers.find(o => o.id === offerId);
            if (!offer) return;

            currentModalOfferId = offerId;
            renderModalSaveState();
            renderModalApplyState();

            document.getElementById('modalImage').src = offer.image;
            document.getElementById('modalImage').alt = offer.company;

            const logoEl = document.getElementById('modalLogo');
            if (offer.logoUrl) {
                logoEl.innerHTML = `<img src="${offer.logoUrl}" alt="${offer.company}" onerror="this.parentElement.textContent='${offer.companyInitials}'">`;
            } else {
                logoEl.textContent = offer.companyInitials;
            }

            document.getElementById('modalTitle').textContent = offer.title;
            document.getElementById('modalCompany').querySelector('span').textContent = offer.company;

            const showNav = (offer.companyOfferCount || 0) > 1;
            document.getElementById('modalNav').style.display = showNav ? 'flex' : 'none';

            const badgesEl = document.getElementById('modalBadges');
            badgesEl.innerHTML = `
                <span class="wn-modal-badge"><i class="bi bi-geo-alt-fill"></i> ${offer.location}</span>
                <span class="wn-modal-badge"><i class="bi bi-laptop"></i> ${offer.modality}</span>
                <span class="wn-modal-badge"><i class="bi bi-clock"></i> ${offer.contractType}</span>
            `;

            document.getElementById('modalDescription').textContent = offer.fullDescription;

            const reqEl = document.getElementById('modalRequirements');
            reqEl.innerHTML = offer.requirements.map(r =>
                `<span class="wn-modal-tag"><i class="bi bi-check-circle-fill"></i> ${r}</span>`
            ).join('');

            document.getElementById('modalSalary').textContent = offer.salary;
            document.getElementById('modalPublished').textContent = offer.publishedAt;
            document.getElementById('modalModality').textContent = offer.modality;
            document.getElementById('modalContract').textContent = offer.contractType;

            document.getElementById('modalBenefits').textContent = offer.benefits;
            document.getElementById('modalContact').textContent = offer.contact;

            document.getElementById('offerModal').classList.add('active');
            document.body.style.overflow = 'hidden';

            const viewUrl = (mapEl.dataset.viewUrl || '').replace(':idOferta', String(offerId));
            if (viewUrl && !openedForViews.has(offerId)) {
                openedForViews.add(offerId);
                fetch(viewUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content || '', 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin',
                }).catch(() => {});
            }
        }

        function closeModal(event) {
            if (event) event.stopPropagation();
            document.getElementById('offerModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        function navigateOffer(direction) {
            if (!currentModalOfferId || offers.length === 0) return;

            const current = offers.find(o => o.id === currentModalOfferId);
            if (!current) return;

            const sameCompany = offers.filter(o => o.employerId === current.employerId);
            if (sameCompany.length <= 1) return;

            const idx = sameCompany.findIndex(o => o.id === currentModalOfferId);
            if (idx === -1) return;

            const nextIdx = (idx + direction + sameCompany.length) % sameCompany.length;
            const nextOffer = sameCompany[nextIdx];

            document.getElementById('offerModal').classList.remove('active');
            setTimeout(() => {
                openModal(nextOffer.id);
            }, 150);
        }

        window.navigateOffer = navigateOffer;

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        window.openModal = openModal;
        window.closeModal = closeModal;

        function openModalReport(event) {
            if (event) event.stopPropagation();
            if (currentModalOfferId === null) return;

            const offer = offers.find((o) => o.id === currentModalOfferId);
            openReportModal(
                currentModalOfferId,
                offer ? offer.title : 'Reportar oferta',
                offer ? offer.company : 'Empresa'
            );
        }

        function openReportModal(offerId, title, company) {
            const reportTitleEl = document.getElementById('reportModalTitle');
            const reportCompanyEl = document.getElementById('reportCompany');
            if (reportTitleEl) reportTitleEl.textContent = title || 'Reportar oferta';
            if (reportCompanyEl) reportCompanyEl.textContent = company || 'Empresa';
            currentModalOfferId = offerId;

            const reportOfertaId = document.getElementById('reportOfertaId');
            if (reportOfertaId) reportOfertaId.value = String(offerId);

            const reportTypeSelect = document.getElementById('reportType');
            if (reportTypeSelect && reportTypeSelect.options.length <= 1) {
                const reportTypes = [
                    { value: 'fraud', label: 'Estafa o fraude' },
                    { value: 'inappropriate', label: 'Contenido inapropiado' },
                    { value: 'misleading', label: 'Información engañosa' },
                    { value: 'spam', label: 'Spam o duplicado' },
                    { value: 'other', label: 'Otro' }
                ];
                reportTypeSelect.innerHTML = '<option value="">Seleccioná un tipo</option>' +
                    reportTypes.map(t => `<option value="${t.value}">${t.label}</option>`).join('');
            }

            const reportModal = document.getElementById('reportModal');
            if (reportModal) reportModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeReportModal(event) {
            if (event) event.stopPropagation();
            const reportModal = document.getElementById('reportModal');
            if (reportModal) reportModal.classList.remove('active');

            const offerModal = document.getElementById('offerModal');
            const offerStillOpen = offerModal && offerModal.classList.contains('active');
            document.body.style.overflow = offerStillOpen ? 'hidden' : '';
        }

        function submitReport(event) {
            if (event) event.preventDefault();
            const offerId = String(currentModalOfferId || '');
            const tipo = document.getElementById('reportType') ? document.getElementById('reportType').value : '';
            const motivo = document.getElementById('reportMotivo') ? document.getElementById('reportMotivo').value.trim() : '';

            if (!tipo || !motivo) {
                showGeoAlert('Por favor completá todos los campos del reporte.');
                return;
            }

            const reportUrl = mapEl.dataset.reportUrl || '';
            if (!reportUrl) {
                showGeoAlert('No se pudo enviar el reporte. Intentá más tarde.');
                return;
            }

            fetch(reportUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ oferta_id: offerId, tipo: tipo, motivo: motivo })
            })
            .then(res => res.json().then(body => ({ ok: res.ok, body })))
            .then(({ ok, body }) => {
                if (ok && body && body.ok) {
                    showGeoAlert('Gracias. Tu reporte fue enviado correctamente.');
                    const motivoEl = document.getElementById('reportMotivo');
                    if (motivoEl) motivoEl.value = '';
                    const reportBtn = document.getElementById('modalReport');
                    if (reportBtn) reportBtn.classList.add('reported');
                    closeReportModal();
                } else {
                    showGeoAlert((body && body.message) || 'No se pudo enviar el reporte. Probá de nuevo.');
                }
            })
            .catch(() => showGeoAlert('No se pudo enviar el reporte. Verificá tu conexión e intentá de nuevo.'));
        }

        window.openModalReport = openModalReport;
        window.openReportModal = openReportModal;
        window.closeReportModal = closeReportModal;
        window.submitReport = submitReport;

        const reportFormEl = document.getElementById('reportForm');
        if (reportFormEl) reportFormEl.addEventListener('submit', submitReport);

        const modalApplyBtn = document.getElementById('modalApply');
        if (modalApplyBtn) {
            modalApplyBtn.addEventListener('click', (e) => {
                if (currentModalOfferId !== null) toggleApplyOffer(currentModalOfferId, e);
            });
        }

        function toggleSaveOffer(event) {
            if (event) event.stopPropagation();
            if (currentModalOfferId === null) return;

            const offerId = String(currentModalOfferId);
            const wasSaved = savedOffers.has(offerId);
            const template = wasSaved ? destroyUrlTemplate : saveUrlTemplate;
            const url = template ? template.replace(':idOferta', offerId) : null;

            if (wasSaved) savedOffers.delete(offerId); else savedOffers.add(offerId);
            currentModalOfferId = Number(offerId);
            renderModalSaveState();

            if (!url) {
                if (wasSaved) savedOffers.add(offerId); else savedOffers.delete(offerId);
                renderModalSaveState();
                showGeoAlert('No se pudo actualizar la oferta. Probá de nuevo.');
                return;
            }

            fetch(url, {
                method: wasSaved ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            })
                .then((res) => res.json().then((body) => ({ ok: res.ok, status: res.status, body })))
                .then(({ ok, status, body }) => {
                    if (ok) return;

                    if (wasSaved) savedOffers.add(offerId); else savedOffers.delete(offerId);
                    renderModalSaveState();

                    const accion = wasSaved ? 'quitar' : 'guardar';
                    const msg = (body && body.message) ||
                        `No se pudo ${accion} la oferta. Probá de nuevo.`;
                    showGeoAlert(msg);
                })
                .catch(() => {

                    if (wasSaved) savedOffers.add(offerId); else savedOffers.delete(offerId);
                    renderModalSaveState();
                    const accion = wasSaved ? 'quitar' : 'guardar';
                    showGeoAlert(`No se pudo ${accion} la oferta. Verificá tu conexión e intentá de nuevo.`);
                });
        }
        window.toggleSaveOffer = toggleSaveOffer;

        const filtersPanel = document.getElementById('filtersPanel');
        const filtersHeader = document.getElementById('filtersHeader');

        function toggleFilters() {
            if (!filtersPanel) return;
            filtersPanel.classList.toggle('open');
            document.body.classList.toggle('filters-open');
            setTimeout(updateResultsBadgePosition, 350);
        }
        window.toggleFilters = toggleFilters;

        if (filtersHeader && filtersPanel) {
            filtersHeader.addEventListener('click', toggleFilters);
        }

        const distanceRange = document.getElementById('distanceRange');
        const distanceValue = document.getElementById('distanceValue');
        const formatKm = (value) => String(value).replace('.', ',') + ' km';
        if (distanceRange && distanceValue) {
            distanceRange.addEventListener('input', (e) => {
                distanceValue.textContent = formatKm(e.target.value);

                userState.radiusKm = parseFloat(e.target.value);
                if (userState.circle) {
                    userState.circle.setRadius(userState.radiusKm * 1000);
                }
            });
        }

        document.querySelectorAll('.wn-filter-chip').forEach(chip => {
            chip.addEventListener('click', () => {
                const input = chip.querySelector('input');
                if (input) {
                    input.checked = !input.checked;
                    chip.classList.toggle('active', input.checked);
                }
            });

            const input = chip.querySelector('input');
            if (input && input.checked) {
                chip.classList.add('active');
            }
        });

        const initialKm = distanceRange ? parseFloat(distanceRange.value) : 5;

        const userState = {
            lat: null,
            lng: null,
            radiusKm: initialKm,
            marker: null,
            circle: null,
            outsideCity: false,

            manual: false,
            watchId: null,
        };

        const userIcon = L.divIcon({
            html: '<div class="wn-user-marker">' +
                      '<div class="wn-user-marker-pulse"></div>' +
                      '<div class="wn-user-marker-dot"><i class="bi bi-person-fill"></i></div>' +
                  '</div>',
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 18],
        });

        function bindManualMarkerDrag(marker) {
            marker.on('dragend', () => {
                const pos = marker.getLatLng();

                if (hasBoundary() && !isWithinEncarnacion(pos.lat, pos.lng)) {
                    showGeoAlert(GEO_OUTSIDE_MSG);
                    marker.setLatLng([userState.lat, userState.lng]);
                    return;
                }

                userState.lat = pos.lat;
                userState.lng = pos.lng;
                if (userState.circle) userState.circle.setLatLng(pos);
                applyAllFilters();
                showGeoAlert('Ubicación actualizada. Ajustá la distancia máxima si querés acotar los resultados.', {
                    persistent: false,
                    icon: 'bi-geo-alt-fill',
                    kind: 'info',
                });
            });
        }

        function updateUserLocation(lat, lng, options = {}) {
            const manual = options.manual === true;

            if (manual) {
                userState.manual = true;

                if (userState.watchId !== null && 'geolocation' in navigator) {
                    navigator.geolocation.clearWatch(userState.watchId);
                    userState.watchId = null;
                }
            }

            if (hasBoundary() && !isWithinEncarnacion(lat, lng)) {
                userState.lat = null;
                userState.lng = null;
                userState.outsideCity = true;
                if (userState.marker) {
                    map.removeLayer(userState.marker);
                    userState.marker = null;
                }
                if (userState.circle) {
                    map.removeLayer(userState.circle);
                    userState.circle = null;
                }
                showGeoAlert(GEO_OUTSIDE_MSG);
                applyAllFilters();
                return;
            }

            userState.outsideCity = false;
            const firstFix = userState.lat === null;
            userState.lat = lat;
            userState.lng = lng;

            hideGeoAlert();

            if (manual && userState.marker && !userState.marker.options.draggable) {
                map.removeLayer(userState.marker);
                userState.marker = null;
                if (userState.circle) {
                    map.removeLayer(userState.circle);
                    userState.circle = null;
                }
            }

            const draggable = manual || userState.manual;

            if (!userState.marker) {
                userState.marker = L.marker([lat, lng], {
                    icon: userIcon,
                    zIndexOffset: 1000,
                    keyboard: false,
                    interactive: draggable,
                    draggable,
                    title: draggable ? 'Tu ubicación (manual)' : 'Tu ubicación actual',
                }).addTo(map);

                if (draggable) {
                    bindManualMarkerDrag(userState.marker);
                }

                userState.circle = L.circle([lat, lng], {
                    radius: userState.radiusKm * 1000,
                    className: 'wn-user-radius',
                    color: 'rgba(13, 110, 253, 0.9)',
                    weight: 2,
                    dashArray: '6 6',
                    fillColor: 'rgba(13, 110, 253, 1)',
                    fillOpacity: 0.08,
                    interactive: false,
                }).addTo(map);

                if (!mapEl.dataset.focus) {
                    map.setView([lat, lng], Math.max(map.getZoom(), 14));
                }
            } else {
                userState.marker.setLatLng([lat, lng]);
                if (userState.circle) userState.circle.setLatLng([lat, lng]);
            }

            applyAllFilters();
        }

        function getOffersWithinRadius() {
            if (userState.lat === null) return null;
            const center = L.latLng(userState.lat, userState.lng);
            const radiusMeters = userState.radiusKm * 1000;

            const within = new Set();
            markers.forEach((marker) => {

                const distance = center.distanceTo(marker.getLatLng());
                if (distance <= radiusMeters) within.add(String(marker.offerId));
            });
            return within;
        }

        function updateResultsCount(count) {
            const el = document.getElementById('resultsCount');
            if (el) el.textContent = String(count);
        }

        const filterSearch = document.getElementById('filterSearch');
        const filterContract = document.getElementById('filterContract');
        const filterSalary = document.getElementById('filterSalary');
        const modalityInputs = Array.from(document.querySelectorAll('input[name="modality"]'));

        function normalizeText(value) {
            return String(value || '')
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '');
        }

        const CONTRACT_LABELS = {
            'tiempo-completo': 'tiempo completo',
            'medio-tiempo': 'medio tiempo',
            'pasantia': 'pasantia',
            'contrato': 'por contrato',
            'freelance': 'freelance',
        };

        function parseSalary(value) {
            const digits = String(value || '').replace(/[^\d]/g, '');
            return digits ? parseInt(digits, 10) : null;
        }

        function getOfferByMarker(marker) {
            return offers.find((o) => String(o.id) === String(marker.offerId));
        }

        function offerMatchesFilters(offer, userWithin) {

            const query = normalizeText(filterSearch ? filterSearch.value : '').trim();
            if (query) {
                const haystack = normalizeText([
                    offer.title,
                    offer.company,
                    offer.shortDescription,
                    offer.location,
                ].join(' '));
                if (!haystack.includes(query)) return false;
            }

            const selectedModalities = modalityInputs
                .filter((input) => input.checked)
                .map((input) => input.value);
            if (selectedModalities.length > 0) {
                if (!selectedModalities.includes(normalizeText(offer.modality))) {
                    return false;
                }
            }

            if (filterContract && filterContract.value) {
                const expected = CONTRACT_LABELS[filterContract.value];
                if (normalizeText(offer.contractType) !== expected) return false;
            }

            if (filterSalary) {
                const min = parseSalary(filterSalary.value);
                if (min !== null &&
                    (offer.salaryMin === null || offer.salaryMin === undefined ||
                     offer.salaryMin < min)) {
                    return false;
                }
            }

            if (userWithin === false) return false;

            return true;
        }

        function applyAllFilters() {
            const withoutLocation = userState.lat === null;

            const withinIds = withoutLocation ? null : getOffersWithinRadius();

            let visible = 0;
            markers.forEach((marker) => {
                const offer = getOfferByMarker(marker);
                const userWithin = withoutLocation
                    ? 'unknown'
                    : withinIds.has(String(marker.offerId));

                const insideCity = offer && Array.isArray(offer.coords)
                    && (!hasBoundary() || isWithinEncarnacion(offer.coords[0], offer.coords[1]));
                const shouldShow = insideCity && offerMatchesFilters(offer, userWithin);
                if (shouldShow) {
                    if (!map.hasLayer(marker)) marker.addTo(map);
                    visible++;
                } else if (map.hasLayer(marker)) {
                    marker.closePopup();
                    map.removeLayer(marker);
                }
            });

            updateResultsCount(visible);
        }

        const filtersApply = document.getElementById('filtersApply');
        if (filtersApply) {
            filtersApply.addEventListener('click', () => {
                if (userState.lat === null) {
                    showGeoAlert(userState.outsideCity ? GEO_OUTSIDE_MSG : GEO_ERROR_MSG);
                }
                applyAllFilters();
            });
        }

        if (filterSearch) {
            filterSearch.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (filtersApply) filtersApply.click();
                }
            });
        }

        const filtersClear = document.getElementById('filtersClear');
        if (filtersClear) {
            filtersClear.addEventListener('click', () => {
                if (filterSearch) filterSearch.value = '';
                if (filterContract) filterContract.value = '';
                if (filterSalary) filterSalary.value = '';
                modalityInputs.forEach((input) => { input.checked = false; });
                document.querySelectorAll('.wn-filter-chip').forEach((chip) => {
                    chip.classList.remove('active');
                });

                if (distanceRange && distanceValue) {
                    distanceRange.value = '5';
                    distanceValue.textContent = '5 km';
                }
                userState.radiusKm = 5;
                if (userState.circle) userState.circle.setRadius(5000);

                applyAllFilters();
            });
        }

        const manualLocationToggle = document.getElementById('manualLocationToggle');
        let manualPickMode = false;

        function setManualPickMode(active) {
            manualPickMode = active;

            if (manualLocationToggle) {
                manualLocationToggle.classList.toggle('active', active);
                manualLocationToggle.setAttribute('aria-pressed', active ? 'true' : 'false');
            }

            document.body.classList.toggle('wn-manual-picking', active);

            if (active) {
                showGeoAlert('Tocá el mapa para colocar tu ubicación. Después podés arrastrar el marcador para ajustarla.', {
                    persistent: true,
                    icon: 'bi-cursor-fill',
                    kind: 'info',
                });
            } else {
                hideGeoAlert();
            }
        }

        if (manualLocationToggle) {
            manualLocationToggle.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                setManualPickMode(!manualPickMode);
            });
        }

        map.on('click', (e) => {
            if (!manualPickMode) return;

            const { lat, lng } = e.latlng;

            if (hasBoundary() && !isWithinEncarnacion(lat, lng)) {
                showGeoAlert('Ese punto está fuera del límite de Encarnación. Tocá dentro de la ciudad para colocar tu ubicación.', {
                    persistent: true,
                    icon: 'bi-geo-alt',
                });
                return;
            }

            updateUserLocation(lat, lng, { manual: true });
            setManualPickMode(false);
            showGeoAlert('Ubicación establecida. Podés arrastrar el marcador o ajustar la distancia máxima.', {
                persistent: false,
                icon: 'bi-geo-alt-fill',
                kind: 'info',
            });
        });

        let geoAlertTimeout = null;

        function showGeoAlert(message, options = {}) {
            const {
                persistent = true,
                dismissible = true,
                icon = 'bi-geo-alt',
                kind = 'warning',
            } = options;

            let alertEl = document.querySelector('.wn-geo-alert');
            if (!alertEl) {
                alertEl = document.createElement('div');
                alertEl.className = 'wn-geo-alert';
                alertEl.innerHTML =
                    '<i class="bi bi-geo-alt"></i>' +
                    '<span></span>' +
                    '<button class="wn-geo-alert-close" type="button" aria-label="Cerrar aviso">' +
                    '<i class="bi bi-x-lg"></i></button>';
                document.body.appendChild(alertEl);
                alertEl.querySelector('.wn-geo-alert-close')
                    .addEventListener('click', hideGeoAlert);
            }

            alertEl.classList.toggle('info', kind === 'info');
            alertEl.querySelector('i').className = 'bi ' + icon;
            alertEl.querySelector('span').textContent = message;
            alertEl.classList.add('shown');

            clearTimeout(geoAlertTimeout);
            if (!persistent) {
                geoAlertTimeout = setTimeout(hideGeoAlert, 6000);
            }
        }

        function hideGeoAlert() {
            const alertEl = document.querySelector('.wn-geo-alert');
            if (alertEl) alertEl.classList.remove('shown');
            clearTimeout(geoAlertTimeout);
        }

        const GEO_ERROR_MSG =
            'No se pudo obtener tu ubicación. El filtro de distancia está deshabilitado.';
        const GEO_OUTSIDE_MSG =
            'Tu ubicación está fuera del límite de Encarnación. La búsqueda se limita a las ofertas dentro de la ciudad.';
        const GEO_DENIED_MSG =
            'Ubicación bloqueada: en la barra de direcciones (ícono 📍) elegí "Permitir" y recargá la página. El filtro de distancia está deshabilitado.';
        let geoDeniedReported = false;

        const geoSeguro = window.isSecureContext
            || ['localhost', '127.0.0.1'].includes(window.location.hostname);

        if ('geolocation' in navigator && geoSeguro) {
            showGeoAlert('Obteniendo tu ubicación…', {
                persistent: true,
                dismissible: false,
                icon: 'bi-geo-alt-fill',
                kind: 'info',
            });

            if (navigator.permissions && navigator.permissions.query) {
                navigator.permissions.query({ name: 'geolocation' }).then((status) => {
                    if (status.state === 'denied' && userState.lat === null
                        && !manualPickMode && !userState.manual) {
                        geoDeniedReported = true;
                        showGeoAlert(GEO_DENIED_MSG);
                    }
                    status.addEventListener('change', () => {
                        if (status.state === 'denied' && userState.lat === null
                            && !manualPickMode && !userState.manual) {
                            geoDeniedReported = true;
                            showGeoAlert(GEO_DENIED_MSG);
                        }
                    });
                }).catch(() => {});
            }

            const onGeoSuccess = (position) => {

                if (userState.manual) return;
                geoDeniedReported = false;
                updateUserLocation(position.coords.latitude, position.coords.longitude);
            };

            const onGeoFinalError = (err) => {

                if (geoDeniedReported || userState.lat !== null
                    || manualPickMode || userState.manual) return;
                geoDeniedReported = true;
                console.warn('[Work.net] Geolocalización:', err.code, err.message);
                showGeoAlert(err.code === err.PERMISSION_DENIED ? GEO_DENIED_MSG : GEO_ERROR_MSG);
            };

            let lowAccuracyRetry = false;
            let watchId = navigator.geolocation.watchPosition(
                onGeoSuccess,
                (err) => {
                    if (userState.lat !== null || manualPickMode || userState.manual) return;
                    console.warn('[Work.net] Geolocalización (1er intento):', err.code, err.message);

                    if (!lowAccuracyRetry &&
                        (err.code === err.TIMEOUT || err.code === err.POSITION_UNAVAILABLE)) {
                        lowAccuracyRetry = true;
                        navigator.geolocation.clearWatch(watchId);
                        showGeoAlert('Se está tardando en obtener tu ubicación… Reintentando por red.', {
                            persistent: true,
                            dismissible: false,
                            icon: 'bi-geo-alt-fill',
                            kind: 'info',
                        });
                        watchId = navigator.geolocation.watchPosition(
                            onGeoSuccess,
                            onGeoFinalError,
                            { enableHighAccuracy: false, timeout: 25000, maximumAge: 60000 }
                        );
                        userState.watchId = watchId;
                        return;
                    }

                    onGeoFinalError(err);
                },
                { enableHighAccuracy: true, maximumAge: 0, timeout: 10000 }
            );
            userState.watchId = watchId;
        } else if (!('geolocation' in navigator)) {
            showGeoAlert('Tu navegador no soporta geolocalización. El filtro de distancia está deshabilitado.');
        }

        window.setUserLocation = (lat, lng) => updateUserLocation(lat, lng);

        function adjustMapView() {

            if (cityBoundsArray) {
                const cityBounds = L.latLngBounds(cityBoundsArray);
                map.setMaxBounds(cityBounds);
                const minZoom = Math.ceil(map.getBoundsZoom(cityBounds, true));
                if (Number.isFinite(minZoom)) map.setMinZoom(minZoom);
            }

            if (window.innerWidth <= 768) {
                map.setView([-27.3306, -55.8667], 13);
            }
        }

        window.addEventListener('resize', adjustMapView);
        adjustMapView();

        const navbar = document.getElementById('navbar');
        const navbarToggle = document.getElementById('navbarToggle');
        const navbarBrandTrigger = document.getElementById('navbarBrandTrigger');

        if (navbarToggle) {
            navbarToggle.addEventListener('click', () => {
                navbar.classList.add('collapsed');
                document.body.classList.add('navbar-collapsed');
                setTimeout(updateResultsBadgePosition, 350);
            });
        }

        if (navbarBrandTrigger) {
            navbarBrandTrigger.addEventListener('click', () => {
                if (navbar.classList.contains('collapsed')) {
                    navbar.classList.remove('collapsed');
                    document.body.classList.remove('navbar-collapsed');
                    setTimeout(updateResultsBadgePosition, 350);
                }
            });
        }

        const resultsBadge = document.getElementById('resultsBadge');

        function updateResultsBadgePosition() {
            if (!resultsBadge) return;

            if (window.innerWidth <= 992) {
                resultsBadge.style.left = '';
                return;
            }

            const filtersOpen = filtersPanel && filtersPanel.classList.contains('open');
            const navbarCollapsed = navbar && navbar.classList.contains('collapsed');

            const navbarWidth = navbarCollapsed ? 72 : 240;
            const filtersLeft = navbarWidth + 32;
            const filtersRight = filtersOpen ? (filtersLeft + 320) : filtersLeft;

            const badgeWidth = resultsBadge.offsetWidth || 200;
            const defaultLeft = filtersRight + 16;

            const viewportWidth = window.innerWidth;
            const availableSpace = viewportWidth - filtersRight;

            if (badgeWidth + 32 > availableSpace) {
                resultsBadge.style.left = (filtersLeft + 16) + 'px';
            } else {
                resultsBadge.style.left = defaultLeft + 'px';
            }
        }

        window.addEventListener('resize', updateResultsBadgePosition);
        setTimeout(updateResultsBadgePosition, 100);

        let lastTouchEnd = 0;
        document.addEventListener('touchend', (e) => {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                e.preventDefault();
            }
            lastTouchEnd = now;
        }, { passive: false });

}
