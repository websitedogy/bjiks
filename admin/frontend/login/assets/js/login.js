(function () {
        var pwInput = document.getElementById('password');
        var pwToggle = document.getElementById('pwToggle');
        var pwIcon = document.getElementById('pwIcon');
        var form = document.getElementById('loginForm');
        var btn = document.getElementById('loginBtn');
        var btnText = document.getElementById('loginBtnText');
        var username = document.getElementById('username');

        if (pwToggle && pwInput && pwIcon) {
            pwToggle.addEventListener('click', function () {
                var show = pwInput.type === 'password';
                pwInput.type = show ? 'text' : 'password';
                pwIcon.textContent = show ? 'visibility_off' : 'visibility';
                pwToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        }

        if (form && btn && btnText) {
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.classList.add('is-loading');
                btnText.textContent = 'Signing in…';
                var icon = btn.querySelector('.material-icons');
                if (icon) icon.textContent = 'sync';
                if (icon) icon.classList.add('spin');
            });
        }

        if (username) username.focus();
    })();
