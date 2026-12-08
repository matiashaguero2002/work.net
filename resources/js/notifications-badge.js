const pollLink = document.querySelector('[data-unread-poll]');

if (pollLink) {
    const badge = () => pollLink.querySelector('[data-unread-badge]');

    const refrescar = async () => {

        if (document.hidden) return;
        try {
            const res = await fetch(pollLink.dataset.unreadPoll, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                credentials: 'same-origin',
            });
            if (!res.ok) return;
            const body = await res.json();
            const el = badge();
            if (!el) return;
            const n = Number(body.unread) || 0;
            el.textContent = n;
            el.style.display = n > 0 ? '' : 'none';
        } catch (e) {

        }
    };

    setInterval(refrescar, 30000);
    document.addEventListener('visibilitychange', () => {
        if (!document.hidden) refrescar();
    });
}
