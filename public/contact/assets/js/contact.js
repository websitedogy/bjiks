(function () {
  var form = document.getElementById('contactForm');
  if (!form) return;

  form.addEventListener('submit', function () {
    var btn = form.querySelector('.submit-btn');
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Sending…';
    }
  });
})();
