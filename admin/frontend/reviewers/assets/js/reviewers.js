function openAddReviewerModal() {
    var modal = document.getElementById('addReviewerModal');
    if (modal) modal.classList.add('show');
}

function closeAddReviewerModal() {
    var modal = document.getElementById('addReviewerModal');
    if (modal) modal.classList.remove('show');
}

function togglePw(id, btn) {
    var input = document.getElementById(id);
    if (!input || !btn) return;
    var icon = btn.querySelector('.material-icons');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) icon.textContent = 'visibility_off';
        btn.setAttribute('aria-label', 'Hide password');
    } else {
        input.type = 'password';
        if (icon) icon.textContent = 'visibility';
        btn.setAttribute('aria-label', 'Show password');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('addReviewerModal');
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeAddReviewerModal();
        });
    }

    var params = new URLSearchParams(window.location.search);
    if (params.get('add') === '1') {
        openAddReviewerModal();
    }

    var searchInput = document.getElementById('reviewerSearchInput');
    if (searchInput) {
        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                window.location.href = '?search=' + encodeURIComponent(searchInput.value);
            }
        });
    }

    var form = document.getElementById('addReviewerForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            var pw = document.getElementById('password');
            var cpw = document.getElementById('confirm_password');
            if (pw && cpw && pw.value !== cpw.value) {
                e.preventDefault();
                alert('Passwords do not match.');
            }
        });
    }
});
