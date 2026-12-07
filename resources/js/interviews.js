// Work.net — entrevistas del candidato (datos reales + acciones en BD).
// Se ejecuta solo si existe .wn-interviews. El modal de negociar
// envía la propuesta por AJAX (estado "negociando" + notas).
// NOTA: el toggle del navbar vive aquí porque map.js solo lo registra
// cuando existe #map (página del mapa). En esta página no hay #map.

(function () {
    const root = document.querySelector('.wn-interviews');
    if (!root) return;

    // Clase de respaldo para el CSS de la página (por si :has() no aplica).
    document.body.classList.add('wn-page-interviews');
    document.documentElement.classList.add('wn-page-interviews');

    // ============================================
    // TOGGLE DEL NAVBAR
    // ============================================
    const navbar = document.getElementById('navbar');
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarBrandTrigger = document.getElementById('navbarBrandTrigger');

    if (navbar && navbarToggle) {
        navbarToggle.addEventListener('click', () => {
            navbar.classList.add('collapsed');
            document.body.classList.add('navbar-collapsed');
        });
    }

    if (navbar && navbarBrandTrigger) {
        navbarBrandTrigger.addEventListener('click', () => {
            if (navbar.classList.contains('collapsed')) {
                navbar.classList.remove('collapsed');
                document.body.classList.remove('navbar-collapsed');
            }
        });
    }

    // CSRF nativo de Laravel para las peticiones AJAX.
    function csrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    // ============================================
    // TABS FUNCIONALES (Próximas / Realizadas / Canceladas)
    // ============================================
    const tabs = document.querySelectorAll('.wn-page-interviews .wn-tab');
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            tabs.forEach((t) => t.classList.remove('active'));
            tab.classList.add('active');

            const filter = tab.dataset.filter;
            let visibles = 0;
            document.querySelectorAll('.wn-page-interviews .wn-interview-card').forEach((card) => {
                const match = filter === 'all' || card.dataset.status === filter;
                card.style.display = match ? '' : 'none';
                if (match) visibles++;
            });

            const empty = document.getElementById('interviewsEmptyFilter');
            if (empty) empty.hidden = visibles !== 0;
        });
    });

    // ============================================
    // CANCELAR ENTREVISTA (AJAX → estado "cancelada" en la BD)
    // ============================================
    const cancelUrlTemplate = root.dataset.cancelUrl || '';

    document.querySelectorAll('.wn-page-interviews .wn-interview-cancel-form').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = form.dataset.id;
            const url = cancelUrlTemplate ? cancelUrlTemplate.replace(':idEntrevista', id) : null;
            if (!url) return;

            const ok = await window.wnConfirm({
                title: 'Cancelar entrevista',
                message: '¿Querés cancelar esta entrevista? El empleador recibirá una notificación.',
                confirmText: 'Sí, cancelar',
                cancelText: 'Volver',
                variant: 'danger',
                icon: 'bi-calendar-x-fill',
            });
            if (!ok) return;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
            })
                .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
                .then(({ ok, body }) => {
                    if (!ok) {
                        window.wnAlert({
                            title: 'No se pudo cancelar la entrevista',
                            message: (body && body.message) || 'No se pudo cancelar la entrevista.',
                            variant: 'danger',
                        });
                        return;
                    }
                    // Recarga para reflejar el estado real desde la BD.
                    window.location.reload();
                })
                .catch(() => window.wnAlert({
                    title: 'No se pudo cancelar la entrevista',
                    message: 'No se pudo cancelar la entrevista. Verificá tu conexión.',
                    variant: 'danger',
                }));
        });
    });

    // ============================================
    // MODAL REAGENDAR / NEGOCIAR HORARIO (RN-19)
    // Propuesta → POST /candidato/entrevistas/{id}/negociar.
    // ============================================
    const negotiateModal = document.getElementById('negotiateModal');

    if (negotiateModal) {
        const negotiateCompany = document.getElementById('negotiateCompany');
        const negotiatePosition = document.getElementById('negotiatePosition');
        const negotiateSend = document.getElementById('negotiateSend');
        const negotiateDateInput = document.getElementById('negotiateDate');
        const negotiateTimeInput = document.getElementById('negotiateTime');
        const negotiateMessageInput = document.getElementById('negotiateMessage');
        const negotiateChat = document.getElementById('negotiateChat');
        const negotiateChatItems = document.getElementById('negotiateChatItems');
        const negotiateUrlTemplate = root.dataset.negotiateUrl || '';

        let currentInterviewId = null;

        const openNegotiate = (btn) => {
            currentInterviewId = btn.dataset.id || null;
            negotiateCompany.textContent = btn.dataset.company || '';
            negotiatePosition.textContent = btn.dataset.position || '';

            // Los campos empiezan vacíos: es una propuesta nueva.
            negotiateDateInput.value = '';
            negotiateTimeInput.value = '';
            negotiateMessageInput.value = '';

            // Historial real: notas de la entrevista.
            //   [Propuesta del X]: … (enviado …)  → burbuja
            //   [Visto por X] …                    → recibo en la burbuja previa
            //   [Aceptada por X] / [Rechazada por X] → chip de estado
            negotiateChatItems.innerHTML = '';
            const notes = btn.dataset.notes || '';
            let ultimaPropuestaAjena = false;

            if (notes.trim() !== '') {
                negotiateChat.hidden = false;
                let ultimaBurbuja = null;

                notes.trim().split('\n').forEach((line) => {
                    const limpia = line.trim();
                    if (limpia === '') return;

                    const esPropuesta = limpia.startsWith('[Propuesta del candidato]');
                    const esVisto = limpia.startsWith('[Visto por ');
                    const esAceptada = limpia.startsWith('[Aceptada por ');
                    const esRechazada = limpia.startsWith('[Rechazada por ');

                    // Recibo de lectura / estado: chip sobre la última burbuja.
                    if (esVisto || esAceptada || esRechazada) {
                        if (ultimaBurbuja) {
                            const chip = document.createElement('span');
                            chip.className = 'wn-chat-receipt';
                            const cuando = limpia.match(/\d{2}\/\d{2}\/\d{4} \d{2}:\d{2}/);
                            const hora = cuando ? ' · ' + cuando[0] : '';
                            chip.textContent = esVisto
                                ? 'Visto ✓' + hora
                                : (esAceptada ? 'Aceptada por el candidato' + hora : 'Rechazada por el candidato' + hora);
                            ultimaBurbuja.appendChild(chip);
                        }
                        return;
                    }

                    if (!limpia.startsWith('[Propuesta del ')) return;

                    // Cuerpo: sin el prefijo ni el timestamp de envío.
                    const enviadoMatch = limpia.match(/\(enviado (\d{2}\/\d{2}\/\d{4} \d{2}:\d{2})\)/);
                    const cuerpo = limpia
                        .replace(/^\[Propuesta del (candidato|empleador)\]:\s*/, '')
                        .replace(/\s*\(enviado \d{2}\/\d{2}\/\d{4} \d{2}:\d{2}\)$/, '');

                    const bubble = document.createElement('div');
                    bubble.className = 'wn-chat-bubble ' + (esPropuesta ? 'sent' : 'received');

                    const meta = document.createElement('div');
                    meta.className = 'wn-chat-meta';
                    const author = document.createElement('strong');
                    author.textContent = esPropuesta ? 'Vos (Candidato)' : (btn.dataset.company || 'Empleador');
                    meta.appendChild(author);
                    // Fecha PROPUESTA (a la derecha).
                    const fechaMatch = cuerpo.match(/\d{2}\/\d{2}\/\d{4} a las \d{2}:\d{2}/);
                    if (fechaMatch) {
                        const cuando = document.createElement('span');
                        cuando.textContent = fechaMatch[0];
                        meta.appendChild(cuando);
                    }

                    const text = document.createElement('p');
                    text.style.margin = '0';
                    text.textContent = cuerpo;

                    bubble.appendChild(meta);
                    bubble.appendChild(text);

                    // Timestamp real de envío (punto 4).
                    if (enviadoMatch) {
                        const pie = document.createElement('span');
                        pie.className = 'wn-chat-time';
                        pie.textContent = 'Enviado el ' + enviadoMatch[1];
                        bubble.appendChild(pie);
                    }

                    negotiateChatItems.appendChild(bubble);
                    ultimaBurbuja = bubble;
                    ultimaPropuestaAjena = !esPropuesta;
                });
            } else {
                negotiateChat.hidden = true;
                ultimaPropuestaAjena = false;
            }

            // Acciones: si el último mensaje es una propuesta del EMPLEADOR
            // y la entrevista sigue "negociando", puedo aceptarla o rechazarla.
            const responderUrl = (btn.dataset.responderUrl || '').replace(':idEntrevista', btn.dataset.id || '');
            const hayAcciones = btn.dataset.estado === 'negotiating' && ultimaPropuestaAjena && responderUrl;
            renderAcciones(hayAcciones ? responderUrl : null);

            negotiateModal.classList.add('show');

            // Recibo de lectura: aviso al servidor que vi la propuesta (punto 4).
            const vistoUrl = (btn.dataset.vistoUrl || '').replace(':idEntrevista', btn.dataset.id || '');
            if (vistoUrl && ultimaPropuestaAjena) {
                fetch(vistoUrl, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin',
                }).catch(() => {});
            }
        };

        // Barra Aceptar / Rechazar propuesta (RN-19).
        const renderAcciones = (url) => {
            document.getElementById('negotiateActions')?.remove();
            if (!url) return;

            const bar = document.createElement('div');
            bar.className = 'wn-chat-actions';
            bar.id = 'negotiateActions';

            const aceptar = document.createElement('button');
            aceptar.className = 'btn-wn-primary';
            aceptar.type = 'button';
            aceptar.innerHTML = '<i class="bi bi-check-lg"></i> Aceptar propuesta';
            aceptar.addEventListener('click', () => responder(url, 'aceptar'));

            const rechazar = document.createElement('button');
            rechazar.className = 'btn-wn-secondary';
            rechazar.type = 'button';
            rechazar.textContent = 'Rechazar';
            rechazar.addEventListener('click', async () => {
                const ok = await window.wnConfirm({
                    title: 'Rechazar propuesta',
                    message: '¿Rechazás la propuesta? La entrevista mantiene su fecha original.',
                    confirmText: 'Rechazar',
                    cancelText: 'Cancelar',
                    variant: 'danger',
                    icon: 'bi-x-circle-fill',
                });
                if (ok) {
                    responder(url, 'rechazar');
                }
            });

            bar.appendChild(rechazar);
            bar.appendChild(aceptar);
            negotiateChatItems.after(bar);
        };

        const responder = (url, accion) => {
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                },
                body: new URLSearchParams({ accion: accion }).toString(),
                credentials: 'same-origin',
            })
                .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
                .then(({ ok, body }) => {
                    if (!ok) {
                        window.wnAlert({
                            title: 'No se pudo responder la propuesta',
                            message: (body && body.message) || 'No se pudo responder la propuesta.',
                            variant: 'danger',
                        });
                        return;
                    }
                    window.location.reload();
                })
                .catch(() => window.wnAlert({
                    title: 'No se pudo responder la propuesta',
                    message: 'No se pudo responder la propuesta. Verificá tu conexión.',
                    variant: 'danger',
                }));
        };

        const closeNegotiate = () => negotiateModal.classList.remove('show');

        document.querySelectorAll('[data-negotiate]').forEach((btn) => {
            btn.addEventListener('click', () => openNegotiate(btn));
        });

        negotiateModal.querySelectorAll('[data-negotiate-close]').forEach((el) => {
            el.addEventListener('click', closeNegotiate);
        });

        negotiateModal.addEventListener('click', (e) => {
            if (e.target === negotiateModal) closeNegotiate();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && negotiateModal.classList.contains('show')) closeNegotiate();
        });

        // Si se llega desde una notificación de reagendamiento
        // (?reprogramar={id}), abrir el modal de esa entrevista.
        const reprogramarId = parseInt(new URLSearchParams(window.location.search).get('reprogramar') || '', 10);
        if (Number.isInteger(reprogramarId) && reprogramarId > 0) {
            const target = document.querySelector(`[data-negotiate][data-id="${reprogramarId}"]`);
            if (target) {
                openNegotiate(target);
                const clean = new URL(window.location.href);
                clean.searchParams.delete('reprogramar');
                window.history.replaceState({}, '', clean.pathname + clean.search + clean.hash);
            }
        }

        // "Enviar Propuesta" (AJAX a la BD).
        if (negotiateSend) {
            negotiateSend.addEventListener('click', () => {
                if (!currentInterviewId) return;

                const fecha = negotiateDateInput.value;
                const hora = negotiateTimeInput.value;

                if (!fecha || !hora) {
                    window.wnAlert({
                        title: 'Faltan datos',
                        message: 'Elegí la nueva fecha y hora de la entrevista.',
                        variant: 'warning',
                        icon: 'bi-calendar-event',
                    });
                    return;
                }

                const url = negotiateUrlTemplate.replace(':idEntrevista', currentInterviewId);
                if (!url) return;

                const payload = new URLSearchParams({
                    fecha: fecha,
                    hora: hora,
                    mensaje: negotiateMessageInput.value.trim(),
                });

                negotiateSend.disabled = true;

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken(),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'Accept': 'application/json',
                    },
                    body: payload.toString(),
                    credentials: 'same-origin',
                })
                    .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
                    .then(({ ok, body }) => {
                        negotiateSend.disabled = false;
                        if (!ok) {
                            window.wnAlert({
                                title: 'No se pudo enviar la propuesta',
                                message: (body && body.message) || 'No se pudo enviar la propuesta.',
                                variant: 'danger',
                            });
                            return;
                        }
                        // Recarga para mostrar el estado "Reagendando" real.
                        window.location.reload();
                    })
                    .catch(() => {
                        negotiateSend.disabled = false;
                        window.wnAlert({
                            title: 'No se pudo enviar la propuesta',
                            message: 'No se pudo enviar la propuesta. Verificá tu conexión.',
                            variant: 'danger',
                        });
                    });
            });
        }
    }

    // ============================================
    // MINI MAPAS (Leaflet no interactivo).
    // ============================================
    if (typeof L === 'undefined') return;

    document.querySelectorAll('.wn-mini-map').forEach((mapEl) => {
        const lat = parseFloat(mapEl.dataset.lat);
        const lng = parseFloat(mapEl.dataset.lng);
        if (Number.isNaN(lat) || Number.isNaN(lng)) return;

        const map = L.map(mapEl, {
            zoomControl: false,
            attributionControl: true,
            dragging: false,
            scrollWheelZoom: false,
            doubleClickZoom: false,
            touchZoom: false,
            boxZoom: false,
            keyboard: false,
        }).setView([lat, lng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            subdomains: ['a', 'b', 'c'],
            attribution: '© OSM',
            maxZoom: 19,
        }).addTo(map);

        L.marker([lat, lng], {
            icon: L.divIcon({
                html: `
                    <div style="position: relative;">
                        <div style="
                            width: 32px; height: 32px;
                            background: #1F6FEB;
                            border-radius: 50% 50% 50% 0;
                            transform: rotate(-45deg);
                            border: 3px solid white;
                            box-shadow: 0 4px 12px rgba(31, 111, 235, 0.5);
                            display: flex; align-items: center; justify-content: center;
                        ">
                            <i class="bi bi-geo-alt-fill" style="
                                transform: rotate(45deg);
                                color: white; font-size: 14px;
                            "></i>
                        </div>
                    </div>
                `,
                className: '',
                iconSize: [32, 32],
                iconAnchor: [16, 32],
            }),
        }).addTo(map);

        // Click en el mini mapa → mapa principal centrado en la entrevista.
        mapEl.addEventListener('click', () => {
            const base = root.dataset.mapUrl || '/mapa';
            const offerId = mapEl.dataset.offerId || '';
            let url = `${base}?lat=${lat}&lng=${lng}&zoom=17`;
            if (offerId) url += `&offer=${encodeURIComponent(offerId)}`;
            window.location.href = url;
        });
    });
})();
