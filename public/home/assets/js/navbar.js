/**
 * BJIKS public navbar — mobile hamburger + submenu toggles.
 */
(function () {
  function initNavbar() {
    var btn = document.getElementById('hamburgerBtn');
    var menu = document.getElementById('mobileMenu');
    if (!btn || !menu) return;

    if (btn.dataset.bjiksNavBound === '1') return;
    btn.dataset.bjiksNavBound = '1';

    function setOpen(open) {
      btn.classList.toggle('open', open);
      menu.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.classList.toggle('bjiks-mobile-nav-open', open);
    }

    function isOpen() {
      return menu.classList.contains('open');
    }

    btn.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      setOpen(!isOpen());
    });

    document.addEventListener('click', function (e) {
      if (!isOpen()) return;
      var t = e.target;
      if (btn.contains(t) || menu.contains(t)) return;
      setOpen(false);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && isOpen()) setOpen(false);
    });

    window.addEventListener('resize', function () {
      if (window.matchMedia('(min-width: 901px)').matches && isOpen()) {
        setOpen(false);
      }
    });

    function bindSubmenu(toggleId, submenuId) {
      var toggle = document.getElementById(toggleId);
      var submenu = document.getElementById(submenuId);
      if (!toggle || !submenu) return;
      toggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var open = !submenu.classList.contains('open');
        submenu.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    bindSubmenu('mobileGuidelinesToggle', 'mobileGuidelinesSubmenu');
    bindSubmenu('mobilePublishedToggle', 'mobilePublishedSubmenu');

    // Desktop dropdowns
    function bindDesktopDropdown(btnId, wrapId) {
      var dBtn = document.getElementById(btnId);
      var wrap = document.getElementById(wrapId);
      if (!dBtn || !wrap) return;
      dBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        var open = !wrap.classList.contains('open');
        document.querySelectorAll('.nav-dropdown.open').forEach(function (el) {
          if (el !== wrap) {
            el.classList.remove('open');
            var b = el.querySelector('.nav-dropdown-toggle');
            if (b) b.setAttribute('aria-expanded', 'false');
          }
        });
        wrap.classList.toggle('open', open);
        dBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    bindDesktopDropdown('guidelinesDropdownBtn', 'guidelinesDropdown');
    bindDesktopDropdown('publishedDropdownBtn', 'publishedDropdown');

    document.addEventListener('click', function (e) {
      document.querySelectorAll('.nav-dropdown.open').forEach(function (el) {
        if (!el.contains(e.target)) {
          el.classList.remove('open');
          var b = el.querySelector('.nav-dropdown-toggle');
          if (b) b.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initNavbar);
  } else {
    initNavbar();
  }
})();
