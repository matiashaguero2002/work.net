/**
 * ============================================================
 * WORK.NET — DIÁLOGOS DEL SISTEMA
 * ------------------------------------------------------------
 * Reemplazan window.confirm(), window.alert() y window.prompt()
 * por modales propios, coherentes con la estética de Work.net.
 *
 * Uso:
 *   const ok = await wnConfirm({ title, message, variant });
 *   await wnAlert({ title, message, variant });
 *   const value = await wnPrompt({ title, message, value });
 *
 * Variantes: primary | danger | warning | success | info.
 * ============================================================
 */
(function () {
    if (window.__wnDialogsReady) return;
    window.__wnDialogsReady = true;

    const ICONS = {
        primary: 'bi-info-circle-fill',
        info: 'bi-info-circle-fill',
        danger: 'bi-exclamation-triangle-fill',
        warning: 'bi-exclamation-circle-fill',
        success: 'bi-check-circle-fill',
    };

    // Pila de diálogos abiertos: solo el superior responde al teclado.
    const stack = [];
    let openCount = 0;

    function normalizarOpciones(tipo, mensaje, opciones) {
        if (mensaje && typeof mensaje === 'object') {
            return Object.assign({ type: tipo }, mensaje);
        }

        return Object.assign({ type: tipo, message: mensaje || '' }, opciones || {});
    }

    function crearDialogo(opciones) {
        return new Promise((resolve) => {
            const opts = opciones || {};
            const tipo = opts.type || 'confirm';
            const esAlerta = tipo === 'alert';
            const esPrompt = tipo === 'prompt';
            const variante = opts.variant || 'primary';
            const mostrarCancelar = opts.showCancel !== undefined ? !!opts.showCancel : !esAlerta;
            const icono = opts.icon || ICONS[variante] || ICONS.primary;

            const backdrop = document.createElement('div');
            backdrop.className = 'wn-dialog-backdrop';

            const dialog = document.createElement('div');
            dialog.className = 'wn-dialog';
            dialog.setAttribute('role', 'dialog');
            dialog.setAttribute('aria-modal', 'true');

            const titleId = 'wn-dialog-title-' + Math.random().toString(36).slice(2);
            const bodyId = 'wn-dialog-body-' + Math.random().toString(36).slice(2);
            dialog.setAttribute('aria-labelledby', titleId);
            dialog.setAttribute('aria-describedby', bodyId);

            // Cabecera: icono + título.
            const header = document.createElement('div');
            header.className = 'wn-dialog-header';

            const iconEl = document.createElement('div');
            iconEl.className = 'wn-dialog-icon ' + variante;
            iconEl.innerHTML = '<i class="bi ' + icono + '" aria-hidden="true"></i>';

            const title = document.createElement('h3');
            title.className = 'wn-dialog-title';
            title.id = titleId;
            title.textContent = opts.title || (esAlerta ? 'Aviso' : 'Confirmar acción');

            header.appendChild(iconEl);
            header.appendChild(title);

            // Cuerpo: mensaje + input opcional (prompt).
            const body = document.createElement('div');
            body.className = 'wn-dialog-body';
            body.id = bodyId;

            const message = document.createElement('p');
            message.textContent = opts.message || '';
            body.appendChild(message);

            let input = null;
            if (esPrompt) {
                input = document.createElement('input');
                input.type = 'text';
                input.className = 'wn-dialog-input';
                input.value = opts.value || '';
                input.readOnly = !!opts.readOnly;
                input.setAttribute('aria-label', opts.inputLabel || 'Valor');
                body.appendChild(input);
            }

            // Pie: Cancelar + confirmar.
            const footer = document.createElement('div');
            footer.className = 'wn-dialog-footer';

            let cancelBtn = null;
            if (mostrarCancelar) {
                cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.className = 'wn-dialog-btn wn-dialog-btn-secondary';
                cancelBtn.textContent = opts.cancelText || 'Cancelar';
                footer.appendChild(cancelBtn);
            }

            const confirmBtn = document.createElement('button');
            confirmBtn.type = 'button';
            confirmBtn.className = 'wn-dialog-btn ' + (variante === 'danger' ? 'wn-dialog-btn-danger' : 'wn-dialog-btn-primary');
            confirmBtn.textContent = opts.confirmText || (esAlerta ? 'Entendido' : 'Aceptar');
            footer.appendChild(confirmBtn);

            dialog.appendChild(header);
            dialog.appendChild(body);
            dialog.appendChild(footer);
            backdrop.appendChild(dialog);

            const focoAnterior = document.activeElement;
            let cerrado = false;

            const limpiar = (resultado) => {
                if (cerrado) return;
                cerrado = true;

                document.removeEventListener('keydown', onKeydown);
                const index = stack.indexOf(backdrop);
                if (index !== -1) stack.splice(index, 1);

                openCount = Math.max(0, openCount - 1);
                if (openCount === 0) {
                    document.body.classList.remove('wn-dialog-open');
                }

                backdrop.classList.remove('show');
                setTimeout(() => {
                    if (backdrop.parentNode) backdrop.parentNode.removeChild(backdrop);
                    if (focoAnterior && typeof focoAnterior.focus === 'function') {
                        try { focoAnterior.focus(); } catch (e) { /* sin foco */ }
                    }
                }, 180);

                resolve(resultado);
            };

            const cancelar = () => limpiar(esAlerta ? undefined : (esPrompt ? null : false));
            const aceptar = () => limpiar(esPrompt ? (input ? input.value : '') : (esAlerta ? undefined : true));

            const onKeydown = (e) => {
                // Solo el diálogo superior atiende el teclado.
                if (stack[stack.length - 1] !== backdrop) return;

                if (e.key === 'Escape') {
                    e.preventDefault();
                    cancelar();
                    return;
                }

                if (e.key === 'Enter' && esPrompt) {
                    e.preventDefault();
                    aceptar();
                    return;
                }

                if (e.key === 'Tab') {
                    const focusables = [input, cancelBtn, confirmBtn].filter(Boolean);
                    if (focusables.length === 0) return;
                    const primero = focusables[0];
                    const ultimo = focusables[focusables.length - 1];

                    if (e.shiftKey && document.activeElement === primero) {
                        e.preventDefault();
                        ultimo.focus();
                    } else if (!e.shiftKey && document.activeElement === ultimo) {
                        e.preventDefault();
                        primero.focus();
                    }
                }
            };

            confirmBtn.addEventListener('click', aceptar);
            if (cancelBtn) cancelBtn.addEventListener('click', cancelar);

            // Clic fuera del panel = cancelar (en alertas, cerrar).
            backdrop.addEventListener('mousedown', (e) => {
                if (e.target === backdrop) cancelar();
            });

            document.body.appendChild(backdrop);
            stack.push(backdrop);
            openCount++;
            document.body.classList.add('wn-dialog-open');
            document.addEventListener('keydown', onKeydown);

            // Fuerza el estado inicial y muestra el diálogo. Se usa
            // requestAnimationFrame + setTimeout para que también se
            // vea en pestañas en segundo plano (rAF puede suspenderse).
            void backdrop.offsetWidth;

            const mostrar = () => {
                backdrop.classList.add('show');
                if (esPrompt && input) {
                    input.focus();
                    if (!opts.readOnly) input.select();
                } else {
                    confirmBtn.focus();
                }
            };

            requestAnimationFrame(mostrar);
            setTimeout(mostrar, 30);
        });
    }

    window.wnConfirm = (mensaje, opciones) => crearDialogo(normalizarOpciones('confirm', mensaje, opciones));
    window.wnAlert = (mensaje, opciones) => crearDialogo(normalizarOpciones('alert', mensaje, opciones));
    window.wnPrompt = (mensaje, opciones) => crearDialogo(normalizarOpciones('prompt', mensaje, opciones));

    /**
     * Confirmación genérica para formularios.
     * Cualquier <form data-confirm="..."> pide confirmación antes de enviarse.
     * También cubre los formularios con la clase .wn-confirm-form.
     */
    function enlazarFormulario(form) {
        if (!form || form.dataset.wnConfirmBound === '1') return;
        form.dataset.wnConfirmBound = '1';

        if (!form.dataset.confirm && form.classList.contains('wn-confirm-form')) {
            form.dataset.confirm = '¿Seguro que querés eliminar esto? Esta acción no se puede deshacer.';
        }

        // Valores por defecto para los formularios de eliminación del perfil.
        if (form.classList.contains('wn-confirm-form')) {
            if (!form.dataset.confirmTitle) form.dataset.confirmTitle = 'Eliminar';
            if (!form.dataset.confirmButton) form.dataset.confirmButton = 'Eliminar';
            if (!form.dataset.confirmVariant) form.dataset.confirmVariant = 'danger';
            if (!form.dataset.confirmIcon) form.dataset.confirmIcon = 'bi-trash-fill';
        }

        form.addEventListener('submit', async (e) => {
            // Segundo submit (requestSubmit): ya se confirmó, se envía.
            if (form.dataset.wnConfirmed === '1') {
                delete form.dataset.wnConfirmed;
                return;
            }

            e.preventDefault();

            const ok = await window.wnConfirm({
                title: form.dataset.confirmTitle || 'Confirmar acción',
                message: form.dataset.confirm || '¿Confirmás esta acción?',
                confirmText: form.dataset.confirmButton || 'Confirmar',
                variant: form.dataset.confirmVariant || 'danger',
                icon: form.dataset.confirmIcon || undefined,
            });

            if (!ok) return;

            form.dataset.wnConfirmed = '1';
            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
                delete form.dataset.wnConfirmed;
            } else {
                form.submit();
            }
        });
    }

    function enlazarFormularios(root) {
        const scope = root || document;

        if (scope.matches && scope.matches('form[data-confirm], form.wn-confirm-form')) {
            enlazarFormulario(scope);
        }

        scope.querySelectorAll('form[data-confirm], form.wn-confirm-form').forEach(enlazarFormulario);
    }

    window.wnBindConfirmForms = enlazarFormularios;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => enlazarFormularios(document));
    } else {
        enlazarFormularios(document);
    }
})();
