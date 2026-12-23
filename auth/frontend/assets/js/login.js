(function () {
  var cfg = window.BJIKS_LOGIN || {};
  var activeTab = cfg.initialRole === 'reviewer' ? 'reviewer' : 'author';
  var defaultAuthorRedirect = cfg.authorRedirect || 'public/author/frontend/dashboard/';
  var defaultReviewerNext = cfg.reviewerNext || 'public/peer-reviewer/frontend/dashboard/';

  window.switchTab = function (role) {
    activeTab = role;
    var roleInput = document.getElementById('loginRole');
    var authorRedirect = document.getElementById('authorRedirect');
    var reviewerNext = document.getElementById('reviewerNext');
    var tabAuthor = document.getElementById('tabAuthor');
    var tabReviewer = document.getElementById('tabReviewer');
    var loginBtnText = document.getElementById('loginBtnText');
    var alertError = document.getElementById('alertError');

    if (roleInput) roleInput.value = role;
    if (authorRedirect) authorRedirect.value = defaultAuthorRedirect;
    if (reviewerNext) reviewerNext.value = defaultReviewerNext;
    if (tabAuthor) tabAuthor.classList.toggle('active', role === 'author');
    if (tabReviewer) tabReviewer.classList.toggle('active', role === 'reviewer');
    if (loginBtnText) {
      loginBtnText.textContent = role === 'author' ? 'Sign In as Author' : 'Sign In as Reviewer';
    }
    if (alertError) alertError.style.display = 'none';
  };

  window.togglePw = function () {
    var inp = document.getElementById('password');
    var icon = document.getElementById('pwIcon');
    if (!inp || !icon) return;
    if (inp.type === 'password') {
      inp.type = 'text';
      icon.textContent = 'visibility_off';
    } else {
      inp.type = 'password';
      icon.textContent = 'visibility';
    }
  };

  document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('loginForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        var identifier = (document.getElementById('loginIdentifier') || {}).value || '';
        var pw = (document.getElementById('password') || {}).value || '';
        var alert = document.getElementById('alertError');
        var errorMsg = document.getElementById('errorMsg');

        if (!identifier.trim() || !pw) {
          e.preventDefault();
          if (errorMsg) errorMsg.textContent = 'Please enter both email and password.';
          if (alert) alert.style.display = 'flex';
          return;
        }

        if (alert) alert.style.display = 'none';

        var btn = document.getElementById('loginBtn');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span class="material-icons" style="animation:spin 1s linear infinite">refresh</span><span>Authenticating…</span>';
        }
      });
    }

    if (typeof window.switchTab === 'function') {
      window.switchTab(activeTab);
    }

    if (cfg.showError) {
      var alertError = document.getElementById('alertError');
      if (alertError) alertError.style.display = 'flex';
    }
  });
})();
