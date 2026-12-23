function togglePw(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('.material-icons');
        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
            btn.setAttribute('aria-label', 'Hide password');
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
            btn.setAttribute('aria-label', 'Show password');
        }
    }