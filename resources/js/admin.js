/**
 * WORK.NET — Módulo Admin
 * Navbar, filtros, tabs rápidos, modales de acción y listados.
 *
 * Dos modos de filtrado:
 *  - server-side (window.WN_SERVER_FILTERS): el formulario GET viaja al
 *    controlador, así el listado y los conteos reflejan la BD.
 *  - client-side: filtra en cliente las filas ya renderizadas (respaldo).
 *
 * Las acciones (reportes, usuarios y ofertas) se envían al backend con
 * CSRF y recargan la página para volver a leer la base de datos.
 */

document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarBrandTrigger = document.getElementById('navbarBrandTrigger');

    /* ===== NAVBAR ===== */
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
    // Nota: el dropdown de usuario (userInfoTrigger / userDropdown) lo
    // maneja dashboard.js, que se carga globalmente vía app.js.

    /* ===== FILTROS + TABS (genérico, según página) ===== */
    const list = document.getElementById('reportsList')
        || document.getElementById('offersGrid')
        || document.getElementById('usersTbody');
    const searchInput = document.getElementById('filterSearch');
    const clearBtn = document.getElementById('filterClear');
    const resultsCount = document.getElementById('resultsCount');
    const emptyState = document.getElementById('emptyState');
    const tabs = document.querySelectorAll('.wn-tab');

    const selects = {
        reports: {
            severity: document.getElementById('filterSeverity'),
            status: document.getElementById('filterStatus'),
            reason: document.getElementById('filterReason'),
        },
        offers: {
            status: document.getElementById('filterStatus'),
            category: document.getElementById('filterCategory'),
            date: document.getElementById('filterDate'),
        },
        users: {
            role: document.getElementById('filterRole'),
            status: document.getElementById('filterStatus'),
            date: document.getElementById('filterDate'),
        },
    };

    let activeTab = '';
    const serverFilters = !!window.WN_SERVER_FILTERS;
    const filterForm = document.getElementById('adminFilters');

    /* ===== FILTROS SERVER-SIDE =====
       Los listados conectados a la BD declaran window.WN_SERVER_FILTERS y
       envían el formulario GET al servidor, de modo que el resultado, los
       conteos de las pestañas y la paginación siempre reflejan el estado
       real de la base de datos (y no sólo la página cargada). */
    if (serverFilters && filterForm) {
        let submitTimer = null;

        const submitNow = () => {
            clearTimeout(submitTimer);
            filterForm.submit();
        };

        // Búsqueda: se envía con debounce para no recargar por cada tecla.
        if (searchInput) {
            searchInput.addEventListener('input', () => {
                clearTimeout(submitTimer);
                submitTimer = setTimeout(() => filterForm.submit(), 450);
            });
            searchInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    submitNow();
                }
            });
        }

        // Selects: se envía apenas cambia la selección.
        filterForm.querySelectorAll('select').forEach((sel) => {
            sel.addEventListener('change', submitNow);
        });

        // "Limpiar": vacía todos los campos y vuelve al listado completo.
        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                clearTimeout(submitTimer);
                filterForm.querySelectorAll('input[type="text"]').forEach((i) => { i.value = ''; });
                filterForm.querySelectorAll('select').forEach((s) => { s.value = ''; });
                filterForm.submit();
            });
        }

        // Pestañas rápidas: escriben su parámetro en el formulario y envían.
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const param = tab.dataset.param;
                if (!param) return;
                const field = filterForm.elements[param];
                if (field) field.value = tab.dataset.value || '';
                submitNow();
            });
        });
    } else if (list && searchInput) {
        const items = Array.from(list.querySelectorAll('tr, .wn-report-card, .wn-offer-card')).filter((el) => el.tagName === 'TR' || el.classList.contains('wn-report-card') || el.classList.contains('wn-offer-card'));
        const selectList = [...Object.values(selects.reports), ...Object.values(selects.offers), ...Object.values(selects.users)].filter(Boolean);

        function applyFilters() {
            const q = (searchInput.value || '').toLowerCase().trim();
            let visible = 0;

            items.forEach((item) => {
                const d = item.dataset;
                let match = true;

                if (item.tagName === 'TR') {
                    // Tabla de usuarios
                    const name = (d.name || '').toLowerCase();
                    const email = (d.email || '').toLowerCase();
                    if (q && !name.includes(q) && !email.includes(q)) match = false;
                    if (selects.users.role && selects.users.role.value && d.role !== selects.users.role.value) match = false;
                    if (selects.users.status && selects.users.status.value && d.status !== selects.users.status.value) match = false;
                    if ((activeTab || (selects.users.status && selects.users.status.value)) && d.status !== (activeTab || (selects.users.status && selects.users.status.value))) match = false;
                    if (selects.users.date && selects.users.date.value) {
                        if (!matchesDate(d.date, selects.users.date.value)) match = false;
                    }
                } else if (item.classList.contains('wn-offer-card')) {
                    // Grid de ofertas
                    const title = (d.title || '').toLowerCase();
                    const company = (d.company || '').toLowerCase();
                    if (q && !title.includes(q) && !company.includes(q)) match = false;
                    if (selects.offers.category && selects.offers.category.value && d.category !== selects.offers.category.value) match = false;
                    const status = activeTab || (selects.offers.status && selects.offers.status.value) || '';
                    if (status && d.status !== status) match = false;
                    if (selects.offers.date && selects.offers.date.value) {
                        if (!matchesDate(d.date, selects.offers.date.value)) match = false;
                    }
                } else {
                    // Reportes
                    const name = (d.name || '').toLowerCase();
                    const offer = (d.offer || '').toLowerCase();
                    if (q && !name.includes(q) && !offer.includes(q)) match = false;
                    if (selects.reports.severity && selects.reports.severity.value && d.severity !== selects.reports.severity.value) match = false;
                    if (selects.reports.reason && selects.reports.reason.value && d.reason !== selects.reports.reason.value) match = false;
                    const status = activeTab || (selects.reports.status && selects.reports.status.value) || '';
                    if (status && d.status !== status) match = false;
                }

                item.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            if (resultsCount) resultsCount.textContent = visible;
            if (emptyState) emptyState.style.display = visible === 0 ? 'flex' : 'none';
        }

        function matchesDate(value, range) {
            if (!value) return !range;
            const d = new Date(value);
            const now = new Date();
            const diffDays = Math.floor((now - d) / 86400000);
            if (range === 'today') return diffDays < 1;
            if (range === 'week') return diffDays <= 7;
            if (range === 'month') return diffDays <= 31;
            return true;
        }

        selectList.forEach((el) => {
            el.addEventListener('input', applyFilters);
            el.addEventListener('change', applyFilters);
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                searchInput.value = '';
                selectList.forEach((el) => { el.value = ''; });
                activeTab = '';
                tabs.forEach((t) => t.classList.remove('active'));
                if (tabs[0]) tabs[0].classList.add('active');
                applyFilters();
            });
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                activeTab = tab.dataset.tab;
                tabs.forEach((t) => t.classList.remove('active'));
                tab.classList.add('active');
                // Si la página tiene select de estado, se anula para que mande el tab
                if (selects.users.status) selects.users.status.value = '';
                if (selects.offers.status) selects.offers.status.value = '';
                if (selects.reports.status) selects.reports.status.value = '';
                applyFilters();
            });
        });

        applyFilters();
    }

    /* ===== MODAL DE SANCIÓN AL RESOLVER REPORTES ===== */
    let openSanctionModal = null;
    const sanctionModal = document.getElementById('sanctionModal');
    if (sanctionModal) {
        const sanctionForm = document.getElementById('sanctionForm');
        const sanctionDaysField = document.getElementById('sanctionDaysField');
        const sanctionDays = document.getElementById('sanctionDays');
        const sanctionTarget = document.getElementById('sanctionModalTarget');
        const sanctionModalNo = document.getElementById('sanctionModalNo');
        const sanctionModalYes = document.getElementById('sanctionModalYes');
        let sanctionItem = null;

        function syncSanctionDays() {
            const tipo = sanctionForm.querySelector('input[name="sancion_tipo"]:checked').value;
            const temporal = tipo === 'temporal';
            sanctionDaysField.style.display = temporal ? 'flex' : 'none';
            sanctionDays.disabled = !temporal;
        }

        sanctionForm.querySelectorAll('input[name="sancion_tipo"]').forEach((radio) => {
            radio.addEventListener('change', syncSanctionDays);
        });

        openSanctionModal = function (btn) {
            sanctionItem = btn;
            const esUsuario = !!window.WN_ADMIN_USERS;
            document.getElementById('sanctionModalTitle').textContent = esUsuario
                ? 'Suspender cuenta'
                : 'Resolver y sancionar cuenta';
            sanctionModalYes.innerHTML = '<i class="bi bi-check-lg"></i> ' + (esUsuario ? 'Suspender' : 'Resolver');

            const card = btn.closest ? btn.closest('.wn-report-card') : null;
            const meta = card ? card.querySelector('.wn-report-meta-item i.bi-building') : null;
            const empresa = meta && meta.parentElement
                ? meta.parentElement.textContent.replace(/\s+/g, ' ').trim().replace(/^Empresa:\s*/, '')
                : '';
            const destino = btn.dataset.name || empresa;
            sanctionTarget.textContent = destino
                ? `Se sancionará la cuenta de ${destino}.`
                : 'Se sancionará la cuenta seleccionada.';
            sanctionForm.querySelector('input[name="sancion_tipo"][value="temporal"]').checked = true;
            syncSanctionDays();
            sanctionModal.classList.add('show');
        };

        function closeSanctionModal() {
            sanctionModal.classList.remove('show');
            sanctionItem = null;
        }

        sanctionModalNo.addEventListener('click', closeSanctionModal);
        sanctionModal.addEventListener('click', (e) => { if (e.target === sanctionModal) closeSanctionModal(); });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && sanctionModal.classList.contains('show')) closeSanctionModal();
        });

        sanctionModalYes.addEventListener('click', () => {
            if (!sanctionItem) return;
            const cfg = window.WN_ADMIN_USERS || window.WN_ADMIN_REPORTS;
            if (!cfg) return;
            const plantilla = cfg.urls ? (cfg.urls.suspend || cfg.urls.resolve) : null;
            const url = plantilla ? plantilla.replace(':id', sanctionItem.dataset.id) : null;
            if (!url) {
                window.wnAlert({
                    title: 'No se pudo resolver el reporte',
                    message: 'No se pudo resolver el reporte.',
                    variant: 'danger',
                });
                return;
            }

            const tipo = sanctionForm.querySelector('input[name="sancion_tipo"]:checked').value;
            const body = { sancion_tipo: tipo };
            if (tipo === 'temporal') body.dias = sanctionDays.value;

            sanctionModalYes.disabled = true;
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': cfg.csrf || '',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                credentials: 'same-origin',
                body: JSON.stringify(body)
            })
            .then((res) => res.json().then((data) => ({ ok: res.ok, data })))
            .then(({ ok, data }) => {
                if (ok && data && data.ok) {
                    window.location.reload();
                } else {
                    window.wnAlert({
                        title: 'No se pudo resolver el reporte',
                        message: (data && data.message) || 'No se pudo resolver el reporte.',
                        variant: 'danger',
                    });
                    sanctionModalYes.disabled = false;
                }
            })
            .catch(() => {
                window.wnAlert({
                    title: 'No se pudo conectar con el servidor',
                    message: 'No se pudo conectar con el servidor.',
                    variant: 'danger',
                });
                sanctionModalYes.disabled = false;
            });
        });
    }

    /* ===== MODAL DE ACCIÓN ===== */
    const actionModal = document.getElementById('actionModal');
    if (actionModal) {
        const actionModalTitle = document.getElementById('actionModalTitle');
        const actionModalText = document.getElementById('actionModalText');
        const actionModalIcon = document.getElementById('actionModalIcon');
        const actionModalNo = document.getElementById('actionModalNo');
        const actionModalYes = document.getElementById('actionModalYes');
        let pendingItem = null;
        let pendingAction = '';

        const actionConfig = {
            // Usuarios
            suspend: { title: '¿Suspender usuario?', text: 'El usuario no podrá iniciar sesión ni postularse a ofertas mientras esté suspendido.', icon: 'bi-slash-circle-fill', color: 'danger' },
            approve: { title: '¿Aprobar usuario?', text: 'El usuario podrá usar todas las funciones de la plataforma.', icon: 'bi-check-circle-fill', color: 'success' },
            reject: { title: '¿Rechazar usuario?', text: 'El usuario no podrá acceder a la plataforma. Se le notificará por email.', icon: 'bi-x-circle-fill', color: 'danger' },
            reactivate: { title: '¿Reactivar usuario?', text: 'El usuario volverá a tener acceso completo a la plataforma.', icon: 'bi-check-circle-fill', color: 'success' },
            delete: { title: '¿Eliminar permanentemente?', text: 'Esta acción no se puede deshacer. Los datos del elemento seleccionado se perderán.', icon: 'bi-trash-fill', color: 'danger' },
            // Ofertas
            pause: { title: '¿Pausar oferta?', text: 'La oferta quedará oculta para los postulantes hasta que el empleador la reactive.', icon: 'bi-pause-circle-fill', color: 'danger' },
            // Reportes
            review: { title: '¿Marcar en revisión?', text: 'El reporte quedará marcado como "en revisión" para su posterior análisis.', icon: 'bi-search', color: 'info' },
            resolve: { title: '¿Resolver reporte?', text: 'El reporte quedará marcado como resuelto. Se notificará al usuario que lo envió.', icon: 'bi-check-circle-fill', color: 'success' },
            revert: { title: '¿Revertir sanción?', text: 'La cuenta del denunciado volverá a estar activa y la sanción se quitará del reporte.', icon: 'bi-arrow-counterclockwise', color: 'success' },
            dismiss: { title: '¿Desestimar reporte?', text: 'El reporte será archivado sin acción adicional. Se notificará al usuario que lo envió.', icon: 'bi-x-circle-fill', color: 'danger' },
        };

        function openActionModal(item, action) {
            pendingItem = item;
            pendingAction = action;
            let cfg = actionConfig[action];
            if (!cfg) return;
            // Si el botón está dentro de una oferta, usar textos de oferta
            if (item && item.closest && item.closest('.wn-offer-card')) {
                const offerConfig = {
                    pause: { title: '¿Pausar oferta?', text: 'La oferta dejará de aceptar postulaciones temporalmente.', icon: 'bi-pause-circle-fill', color: 'danger' },
                    reactivate: { title: '¿Reactivar oferta?', text: 'La oferta volverá a estar activa y aceptará postulaciones.', icon: 'bi-check-circle-fill', color: 'success' },
                    cerrar: { title: '¿Cerrar oferta?', text: 'La oferta se cerrará y no aceptará más postulaciones.', icon: 'bi-x-circle-fill', color: 'danger' },
                    delete: { title: '¿Eliminar oferta?', text: 'Esta acción es permanente. Se eliminarán la oferta y sus datos asociados.', icon: 'bi-trash-fill', color: 'danger' },
                };
                if (offerConfig[action]) cfg = offerConfig[action];
            }
            actionModalTitle.textContent = cfg.title;
            actionModalText.textContent = cfg.text;
            actionModalIcon.innerHTML = `<i class="bi ${cfg.icon}"></i>`;
            if (cfg.color === 'info') {
                actionModalIcon.style.backgroundColor = 'rgba(31, 111, 235, 0.15)';
                actionModalIcon.style.color = 'var(--wn-accent)';
            } else if (cfg.color === 'success') {
                actionModalIcon.style.backgroundColor = 'rgba(35, 134, 54, 0.15)';
                actionModalIcon.style.color = 'var(--wn-success)';
            } else {
                actionModalIcon.style.backgroundColor = 'rgba(218, 54, 51, 0.15)';
                actionModalIcon.style.color = 'var(--wn-danger)';
            }
            actionModal.classList.add('show');
        }

        function closeActionModal() {
            actionModal.classList.remove('show');
            pendingItem = null;
            pendingAction = '';
        }

        // Botones con data-action (fuera del modal)
        document.querySelectorAll('[data-action]').forEach((btn) => {
            if (actionModal.contains(btn)) return;
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const accion = btn.dataset.action;
                if ((accion === 'resolve' || accion === 'suspend') && openSanctionModal) {
                    openSanctionModal(btn);
                    return;
                }
                openActionModal(btn, accion);
            });
        });

        actionModalNo.addEventListener('click', closeActionModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeActionModal();
        });
        actionModal.addEventListener('click', (e) => { if (e.target === actionModal) closeActionModal(); });

        /**
         * Envía una acción al servidor (POST/DELETE con CSRF) y recarga la
         * página para que la vista vuelva a reflejar el estado de la BD.
         * Devuelve false cuando la vista no tiene esa URL configurada.
         */
        function runServerAction(cfg, item, action) {
            const id = item && item.dataset ? item.dataset.id : null;
            const template = cfg && cfg.urls ? cfg.urls[action] : null;
            if (!template || !id) return false;

            const url = template.replace(':id', id);
            const method = action === 'delete' ? 'DELETE' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': (cfg && cfg.csrf) || '',
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                credentials: 'same-origin'
            })
            .then((res) => res.json().then((body) => ({ ok: res.ok, body })))
            .then(({ ok, body }) => {
                if (ok && body && body.ok) {
                    window.location.reload();
                } else {
                    window.wnAlert({
                        title: 'No se pudo completar la acción',
                        message: (body && body.message) || 'No se pudo completar la acción.',
                        variant: 'danger',
                    });
                }
            })
            .catch(() => {
                window.wnAlert({
                    title: 'No se pudo completar la acción',
                    message: 'No se pudo completar la acción. Verificá tu conexión.',
                    variant: 'danger',
                });
            });

            return true;
        }

        actionModalYes.addEventListener('click', () => {
            const item = pendingItem;
            const action = pendingAction;
            closeActionModal();

            if (!item || !action) return;

            const inReport = item.closest ? item.closest('.wn-report-card') : null;
            const inOffer = item.closest ? item.closest('.wn-offer-card') : null;
            const inRow = item.tagName === 'TR';

            /* Cada pantalla admin declara su propia configuración (reportes,
               usuarios u ofertas). Si varias pudieran responder a la acción,
               se desambigua por el elemento del DOM sobre el que se hizo clic. */
            const accionServidor = action === 'revert'
                ? (window.WN_ADMIN_USERS ? 'reactivate' : 'revertir')
                : action;
            const configs = [window.WN_ADMIN_REPORTS, window.WN_ADMIN_USERS, window.WN_ADMIN_OFFERS]
                .filter((c) => c && c.urls && c.urls[accionServidor]);

            let cfg = null;
            if (configs.length === 1) {
                cfg = configs[0];
            } else if (configs.length > 1) {
                const preferido = inReport ? window.WN_ADMIN_REPORTS
                    : inRow ? window.WN_ADMIN_USERS
                        : inOffer ? window.WN_ADMIN_OFFERS
                            : null;
                cfg = configs.includes(preferido) ? preferido : configs[0];
            }

            // Acción → servidor (persiste en la BD y recarga la página)
            if (cfg && runServerAction(cfg, item, accionServidor)) return;

            /* ---- Respaldo: la vista no declaró URLs, sólo se actualiza la
               apariencia en pantalla (no se persiste en la BD). ---- */

            // Reportes
            if (inReport) {
                const badges = inReport.querySelector('.wn-report-badges');
                const statusBadge = badges ? badges.querySelector('[data-role="status-badge"]') : null;
                if (action === 'review') {
                    inReport.dataset.status = 'review';
                    if (statusBadge) {
                        statusBadge.className = 'wn-report-badge review';
                        statusBadge.innerHTML = '<i class="bi bi-search"></i> En revisión';
                    }
                } else if (action === 'resolve') {
                    inReport.dataset.status = 'resolved';
                    inReport.classList.add('resolved');
                    if (statusBadge) {
                        statusBadge.className = 'wn-report-badge resolved';
                        statusBadge.innerHTML = '<i class="bi bi-check-circle-fill"></i> Resuelto';
                    }
                } else if (action === 'dismiss') {
                    inReport.dataset.status = 'archived';
                    inReport.classList.add('archived');
                    if (statusBadge) {
                        statusBadge.className = 'wn-report-badge archived';
                        statusBadge.innerHTML = '<i class="bi bi-archive-fill"></i> Archivado';
                    }
                }
            }

            // Usuarios (tabla)
            const row = item.closest ? item.closest('tr') : null;
            if (row) {
                const badge = row.querySelector('.wn-status-badge');
                const statusMap = {
                    approve: ['activo', 'bi-check-circle-fill', 'Activo'],
                    reactivate: ['activo', 'bi-check-circle-fill', 'Activo'],
                    suspend: ['suspendido', 'bi-x-circle-fill', 'Suspendido'],
                    reject: ['suspendido', 'bi-x-circle-fill', 'Rechazado'],
                };
                if (statusMap[action]) {
                    const [cls, icon, label] = statusMap[action];
                    row.dataset.status = cls;
                    if (badge) {
                        badge.className = `wn-status-badge ${cls}`;
                        badge.innerHTML = `<i class="bi ${icon}"></i> ${label}`;
                    }
                } else if (action === 'delete') {
                    row.remove();
                }
            }

            // Ofertas (grid)
            if (inOffer) {
                const statusMap = {
                    pause: ['paused', 'Pausada'],
                    reactivate: ['active', 'Activa'],
                    cerrar: ['closed', 'Cerrada'],
                };
                if (statusMap[action]) {
                    const [cls, label] = statusMap[action];
                    inOffer.dataset.status = cls;
                    inOffer.classList.remove('status-active', 'status-paused', 'status-closed', 'status-reported');
                    inOffer.classList.add(`status-${cls}`);
                    const badge = inOffer.querySelector('.wn-offer-status');
                    if (badge) {
                        badge.className = `wn-offer-status ${cls}`;
                        badge.textContent = label;
                    }
                } else if (action === 'delete') {
                    inOffer.remove();
                }
            }

            if (searchInput && list) {
                // Recontar tras los cambios
                searchInput.dispatchEvent(new Event('input'));
            }
        });
    }
});
