(function () {
    'use strict';

    const sidebar = document.getElementById('adminSidebar');
    const scroller = sidebar?.querySelector('.admin-sidebar-scroll');
    const activeLink = scroller?.querySelector('.admin-sidebar-link.active');
    if (!scroller || !activeLink) {
        document.documentElement.classList.remove('admin-sidebar-pending');
        return;
    }

    const positionKey = 'ziproh.admin.sidebar.scroll:' + window.location.pathname.split('/admin')[0];
    let saveFrame = null;

    function savePosition() {
        try {
            sessionStorage.setItem(positionKey, String(scroller.scrollTop));
        } catch (_) {
            // Navigation must still work when browser storage is unavailable.
        }
    }

    try {
        const savedPosition = sessionStorage.getItem(positionKey);
        const position = Number(savedPosition);
        if (savedPosition !== null && Number.isFinite(position) && position >= 0) {
            scroller.scrollTo({ top: position, behavior: 'instant' });
        }
    } catch (_) {
        // Fall back to revealing the active item without restoring a position.
    }

    document.documentElement.classList.remove('admin-sidebar-pending');

    scroller.addEventListener('scroll', function () {
        if (saveFrame !== null) return;
        saveFrame = requestAnimationFrame(function () {
            saveFrame = null;
            savePosition();
        });
    }, { passive: true });
    sidebar.addEventListener('click', function (event) {
        if (event.target.closest('a[href]')) savePosition();
    });
    window.addEventListener('pagehide', savePosition);

    function revealActiveLink() {
        if (!scroller.clientHeight) return;

        const container = scroller.getBoundingClientRect();
        const link = activeLink.getBoundingClientRect();
        if (link.top < container.top + 12 || link.bottom > container.bottom - 12) {
            // Move only the navigation scroll area; preserve page scroll and keyboard focus.
            scroller.scrollTo({
                top: scroller.scrollTop + link.top - container.top - (scroller.clientHeight - link.height) / 2,
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'
            });
        }
    }

    revealActiveLink();
    sidebar.addEventListener('shown.bs.offcanvas', revealActiveLink);
    window.addEventListener('pageshow', revealActiveLink);
    window.addEventListener('resize', revealActiveLink);
    if (document.fonts) document.fonts.ready.then(revealActiveLink);
})();
