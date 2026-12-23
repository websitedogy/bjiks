(function () {
  var form = document.getElementById('submitManuscriptAuthorLogin');
  var toggle = document.getElementById('lcPwToggle');
  var input = document.getElementById('lc-pass');
  var icon = document.getElementById('lcPwIcon');

  if (toggle && input && icon) {
    toggle.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      icon.textContent = show ? 'visibility_off' : 'visibility';
      toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  }

  if (form) {
    form.addEventListener('submit', function (e) {
      var id = form.querySelector('[name="login_identifier"]');
      var pw = form.querySelector('[name="password"]');
      if (!id || !pw || !String(id.value).trim() || !String(pw.value)) {
        e.preventDefault();
        var err = form.parentElement.querySelector('.login-error');
        if (!err) {
          err = document.createElement('div');
          err.className = 'login-error';
          err.setAttribute('role', 'alert');
          form.parentElement.insertBefore(err, form);
        }
        err.textContent = 'Please enter your email and password.';
      }
    });
  }
})();
