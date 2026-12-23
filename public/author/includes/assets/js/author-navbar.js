(function () {
  function getEls() {
    return {
      dropdown: document.getElementById('notificationDropdown'),
      btn: document.getElementById('notificationBtn'),
      wrap: document.querySelector('.notification-wrap'),
      badge: document.getElementById('notificationBadge'),
      countLabel: document.getElementById('notificationCountLabel')
    };
  }

  function parseUnreadKeys(wrap) {
    if (!wrap) return [];
    try {
      var raw = wrap.getAttribute('data-unread-keys') || '[]';
      var keys = JSON.parse(raw);
      return Array.isArray(keys) ? keys.filter(Boolean) : [];
    } catch (e) {
      return [];
    }
  }

  function clearBadgeUi() {
    var els = getEls();
    if (els.badge) {
      els.badge.hidden = true;
      els.badge.textContent = '0';
    }
    if (els.countLabel) {
      els.countLabel.textContent = '0 new';
    }
    if (els.wrap) {
      els.wrap.setAttribute('data-unread-keys', '[]');
    }
    document.querySelectorAll('.notification-item.is-unread').forEach(function (el) {
      el.classList.remove('is-unread');
    });
  }

  function markNotificationsRead(keys) {
    var els = getEls();
    if (!els.wrap || !keys || !keys.length) {
      clearBadgeUi();
      return;
    }

    var url = els.wrap.getAttribute('data-mark-read-url');
    if (!url) {
      clearBadgeUi();
      return;
    }

    // Optimistic UI — count drops immediately
    clearBadgeUi();

    fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      credentials: 'same-origin',
      body: JSON.stringify({ keys: keys })
    }).catch(function () {
      // ignore network errors; session mark may retry next open
    });
  }

  window.toggleNotifications = function (e) {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }
    var els = getEls();
    if (!els.dropdown || !els.btn) return;

    var willOpen = !els.dropdown.classList.contains('show');
    els.dropdown.classList.toggle('show', willOpen);
    els.dropdown.hidden = !willOpen;
    els.btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');

    if (willOpen) {
      var keys = parseUnreadKeys(els.wrap);
      if (!keys.length) {
        document.querySelectorAll('.notification-item[data-notif-key]').forEach(function (el) {
          var k = el.getAttribute('data-notif-key');
          if (k) keys.push(k);
        });
      }
      markNotificationsRead(keys);
    }
  };

  document.addEventListener('click', function (e) {
    var els = getEls();
    if (!els.dropdown || !els.btn) return;
    if (!els.dropdown.classList.contains('show')) return;

    var wrap = els.btn.closest('.notification-wrap');
    if (wrap && wrap.contains(e.target)) return;

    els.dropdown.classList.remove('show');
    els.dropdown.hidden = true;
    els.btn.setAttribute('aria-expanded', 'false');
  });

  document.addEventListener('DOMContentLoaded', function () {
    var els = getEls();
    if (els.btn) {
      els.btn.addEventListener('click', window.toggleNotifications);
    }
    if (els.dropdown) {
      els.dropdown.hidden = true;
      els.dropdown.classList.remove('show');
    }

    // Clicking one item marks that key (and clears badge if last)
    document.querySelectorAll('.notification-item[data-notif-key]').forEach(function (el) {
      el.addEventListener('click', function () {
        var key = el.getAttribute('data-notif-key');
        if (key) markNotificationsRead([key]);
      });
    });

    var profileBtn = document.getElementById('authorProfileMenuBtn');
    var profileMenu = document.getElementById('authorProfileMenu');
    if (profileBtn && profileMenu) {
      profileBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var open = profileMenu.hasAttribute('hidden');
        if (open) {
          profileMenu.removeAttribute('hidden');
          profileBtn.setAttribute('aria-expanded', 'true');
        } else {
          profileMenu.setAttribute('hidden', '');
          profileBtn.setAttribute('aria-expanded', 'false');
        }
      });

      document.addEventListener('click', function (e) {
        var wrap = profileBtn.closest('.profile-menu-wrap');
        if (wrap && wrap.contains(e.target)) return;
        profileMenu.setAttribute('hidden', '');
        profileBtn.setAttribute('aria-expanded', 'false');
      });
    }
  });

  window.searchManuscripts = function () {
    var input = document.getElementById('searchInput');
    if (!input) return;
    var searchTerm = input.value.toLowerCase();
    var tableRows = document.querySelectorAll('tbody tr');

    tableRows.forEach(function (row) {
      var text = row.textContent.toLowerCase();
      row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
  };
})();
