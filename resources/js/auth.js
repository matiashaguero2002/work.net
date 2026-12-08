function showView(viewId) {
    document.querySelectorAll('.wn-view').forEach((v) => v.classList.remove('active'));
    const target = document.getElementById(viewId);
    if (target) {
        target.classList.add('active');

        const card = target.querySelector('.wn-card');
        if (card) card.scrollTop = 0;
    }
}

window.showView = showView;

if (document.getElementById('view-role') || document.querySelector('.wn-view')) {

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {

            if (window.WN_ROUTES && window.WN_ROUTES.role) {
                window.location.href = window.WN_ROUTES.role;
            } else {
                showView('view-role');
            }
        }
    });

    let lastTouchEnd = 0;
    document.addEventListener(
        'touchend',
        (e) => {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                e.preventDefault();
            }
            lastTouchEnd = now;
        },
        { passive: false },
    );
}
