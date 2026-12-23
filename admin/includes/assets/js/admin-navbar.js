if (document.body) document.body.classList.add('has-admin-layout');

(function () {
    const notificationToggle = document.getElementById('notificationToggle');
    const notificationDropdown = document.getElementById('notificationDropdown');
    const searchInput = document.getElementById('adminNavbarSearch');
    const adminBackBtn = document.getElementById('adminBackBtn');

    if (notificationToggle && notificationDropdown) {
        notificationToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            notificationDropdown.classList.toggle('show');
        });
    }

    document.addEventListener('click', function (e) {
        if (notificationDropdown && !e.target.closest('.navbar-notifications')) {
            notificationDropdown.classList.remove('show');
        }
    });

    if (adminBackBtn) {
        adminBackBtn.addEventListener('click', function (e) {
            const hasHistory = window.history.length > 1 && document.referrer && document.referrer !== window.location.href;
            if (hasHistory) {
                e.preventDefault();
                window.history.back();
            }
        });
    }

    function runAdminSearch() {
        if (!searchInput) return;
        const q = searchInput.value.trim();
        if (!q) return;
        if (/^BJIKS-/i.test(q)) {
            window.location.href = 'manuscript-detail.php?id=' + encodeURIComponent(q.toUpperCase());
        } else if (q.includes('@')) {
            window.location.href = 'reviewers.php?search=' + encodeURIComponent(q);
        } else {
            window.location.href = 'reviewers.php?search=' + encodeURIComponent(q);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                runAdminSearch();
            }
        });
    }
})();
