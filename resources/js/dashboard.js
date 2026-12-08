(function () {
    const dashMain = document.querySelector('.wn-page-dashboard');
    const notifMain = document.querySelector('.wn-page-notifications');

    const profileMain = document.querySelector('.wn-profile-header');

    const employerMain = document.querySelector('.wn-page-employer');
    if (!dashMain && !notifMain && !profileMain && !employerMain) return;

    if (dashMain) {
        document.body.classList.add('wn-page-dashboard');
        document.documentElement.classList.add('wn-page-dashboard');
    }
    if (notifMain) {
        document.body.classList.add('wn-page-notifications');
        document.documentElement.classList.add('wn-page-notifications');
    }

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

    document.querySelectorAll('.wn-tabs').forEach((tabs) => {
        const buttons = tabs.querySelectorAll('.wn-tab');
        buttons.forEach((tab) => {
            tab.addEventListener('click', () => {
                buttons.forEach((t) => t.classList.remove('active'));
                tab.classList.add('active');
            });
        });
    });

    if (dashMain) {
        dashMain.querySelectorAll('.wn-saved-remove').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const item = btn.closest('.wn-saved-item');
                if (item) item.remove();
            });
        });
    }

    if (notifMain) {
        const recount = () => {
            const unread = notifMain.querySelectorAll('.wn-notification.unread').length;
            const headerStrong = document.getElementById('notifUnreadCount');
            if (headerStrong) headerStrong.textContent = `${unread} notificaciones sin leer`;
            const tabCount = document.getElementById('tabUnreadCount');
            if (tabCount) tabCount.textContent = unread;
        };

        notifMain.querySelectorAll('.wn-notification-action.mark-read').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const item = btn.closest('.wn-notification');
                if (!item) return;
                item.classList.remove('unread');
                btn.remove();
                recount();
            });
        });

        notifMain.querySelectorAll('.wn-notification-action.delete').forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const item = btn.closest('.wn-notification');
                if (item) item.remove();
                recount();
            });
        });

        const markAll = document.getElementById('markAllRead');
        if (markAll) {
            markAll.addEventListener('click', () => {
                notifMain.querySelectorAll('.wn-notification.unread').forEach((item) => {
                    item.classList.remove('unread');
                    const btn = item.querySelector('.wn-notification-action.mark-read');
                    if (btn) btn.remove();
                });
                recount();
            });
        }
    }
})();

document.addEventListener('DOMContentLoaded', () => {
    const userInfoTrigger = document.getElementById('userInfoTrigger');
    const userDropdown = document.getElementById('userDropdown');

    if (!userInfoTrigger || !userDropdown) return;

    userInfoTrigger.addEventListener('click', (e) => {
        e.stopPropagation();
        userInfoTrigger.classList.toggle('open');
        userDropdown.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
        if (!userInfoTrigger.contains(e.target) && !userDropdown.contains(e.target)) {
            userInfoTrigger.classList.remove('open');
            userDropdown.classList.remove('show');
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            userInfoTrigger.classList.remove('open');
            userDropdown.classList.remove('show');
        }
    });
});
