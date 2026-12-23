(function () {
  function syncFooterSections() {
    var sections = document.querySelectorAll('.footer .footer-section');
    if (!sections.length) return;
    sections.forEach(function (el) {
      el.setAttribute('open', '');
    });
  }
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', syncFooterSections);
  } else {
    syncFooterSections();
  }
  window.matchMedia('(max-width: 768px)').addEventListener('change', syncFooterSections);
})();
