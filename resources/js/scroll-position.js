// ============================================
// Posición de scroll al guardar en modales
// Los formularios hacen POST + redirect back; sin esto
// la página vuelve siempre arriba.
// ============================================

(function () {
    const pathname = window.location.pathname;
    const scrollKey = 'wn-scroll:' + pathname;
    const restoreKey = 'wn-scroll-restore:' + pathname;

    function guardarScroll() {
        try {
            window.sessionStorage.setItem(scrollKey, String(window.scrollY || 0));
        } catch (_) {
            // sessionStorage puede no estar disponible; no es crítico.
        }
    }

    function marcarRestauracion() {
        guardarScroll();
        try {
            window.sessionStorage.setItem(restoreKey, '1');
        } catch (_) {
            // ídem.
        }
    }

    function restaurarScroll() {
        try {
            if (window.sessionStorage.getItem(restoreKey) !== '1') return;
            const guardado = window.sessionStorage.getItem(scrollKey);
            window.sessionStorage.removeItem(restoreKey);
            if (guardado === null || window.location.hash) return;

            const y = Number.parseInt(guardado, 10);
            if (!Number.isFinite(y)) return;

            // El navegador fija el scroll en 0 justo después de load;
            // aplicamos la posición apenas después para que no la sobrescriba.
            window.setTimeout(() => {
                const raiz = document.documentElement;
                const previo = raiz.style.scrollBehavior;
                raiz.style.scrollBehavior = 'auto';
                window.scrollTo(0, y);
                raiz.style.scrollBehavior = previo;
            }, 100);
        } catch (_) {
            // ídem.
        }
    }

    if ('scrollRestoration' in window.history) {
        window.history.scrollRestoration = 'manual';
    }

    // Capture phase: alcanza también formularios dentro de modales.
    document.addEventListener('submit', marcarRestauracion, true);

    if (document.readyState === 'complete') {
        restaurarScroll();
    } else {
        window.addEventListener('load', restaurarScroll, { once: true });
    }

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) restaurarScroll();
    });

    window.addEventListener('pagehide', guardarScroll);
})();
