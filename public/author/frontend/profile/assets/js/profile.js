(function () {
  var form = document.getElementById('authorProfileForm');
  if (!form) return;

  form.addEventListener('submit', function () {
    var btn = form.querySelector('.btn-primary');
    if (btn) {
      btn.disabled = true;
      btn.innerHTML = '<span class="material-icons" style="font-size:18px;">hourglass_empty</span> Saving…';
    }
  });

  var menuToggle = document.getElementById('menuToggle');
  var sidebar = document.getElementById('sidebar');
  if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', function () {
      sidebar.classList.toggle('open');
    });
  }
})();
