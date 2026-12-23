(function () {
    var MOBILE_MAX = 768;

    function isMobile() {
        return window.innerWidth <= MOBILE_MAX;
    }

    function setOpen(open) {
        var sidebar = document.getElementById('adminSidebar');
        var overlay = document.getElementById('sidebarOverlay');
        var toggle = document.getElementById('navbarMenuToggle');
        var icon = toggle ? toggle.querySelector('.material-icons') : null;

        if (sidebar) sidebar.classList.toggle('sidebar-open', open);
        if (overlay) overlay.classList.toggle('show', open);
        document.body.classList.toggle('admin-sidebar-open', open);

        if (toggle) {
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Close sidebar' : 'Toggle sidebar');
        }
        if (icon) icon.textContent = open ? 'close' : 'menu';
    }

    window.toggleAdminSidebar = function (force) {
        var sidebar = document.getElementById('adminSidebar');
        var willOpen = typeof force === 'boolean'
            ? force
            : !(sidebar && sidebar.classList.contains('sidebar-open'));
        setOpen(willOpen);
    };

    function bind() {
        var overlay = document.getElementById('sidebarOverlay');
        var toggle = document.getElementById('navbarMenuToggle');

        if (toggle && !toggle.dataset.bound) {
            toggle.dataset.bound = '1';
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                window.toggleAdminSidebar();
            });
        }

        if (overlay && !overlay.dataset.bound) {
            overlay.dataset.bound = '1';
            overlay.addEventListener('click', function () {
                window.toggleAdminSidebar(false);
            });
        }

        document.querySelectorAll('.sidebar-menu a').forEach(function (link) {
            if (link.dataset.closeBound) return;
            link.dataset.closeBound = '1';
            link.addEventListener('click', function () {
                if (isMobile()) window.toggleAdminSidebar(false);
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bind);
    } else {
        bind();
    }

    document.addEventListener('click', function (e) {
        var sidebar = document.getElementById('adminSidebar');
        var toggle = document.getElementById('navbarMenuToggle');
        if (!isMobile() || !sidebar || !sidebar.classList.contains('sidebar-open')) return;
        if (sidebar.contains(e.target)) return;
        if (toggle && toggle.contains(e.target)) return;
        window.toggleAdminSidebar(false);
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') window.toggleAdminSidebar(false);
    });

    window.addEventListener('resize', function () {
        if (!isMobile()) window.toggleAdminSidebar(false);
    });

    var currentPath = (window.location.pathname || '').replace(/\/+$/, '');
    document.querySelectorAll('.sidebar-menu a[data-page]').forEach(function (link) {
        var page = link.getAttribute('data-page');
        if (!page) return;
        if (currentPath.indexOf('/' + page) !== -1 || currentPath.indexOf('/' + page + '/') !== -1) {
            link.classList.add('active');
        }
    });
})();
