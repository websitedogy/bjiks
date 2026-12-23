document.addEventListener('DOMContentLoaded', function () {
  var externalLinks = document.querySelectorAll('a[target="_blank"]');
  externalLinks.forEach(function (link) {
    var rel = (link.getAttribute('rel') || '').toLowerCase();
    if (!rel.includes('noopener')) {
      link.setAttribute('rel', (rel + ' noopener noreferrer').trim());
    }
  });
});
