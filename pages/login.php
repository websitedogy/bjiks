<?php
// login.php – BJIKS Portal Login
// session_start();
// require_once '../pages/db.php';

// PHP login logic:
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
//   $userid   = trim($_POST['userid']);
//   $password = $_POST['password'];
//   $role     = $_POST['role'];
//   // Query DB, verify password_hash, set session, redirect to dashboard
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign In – BJIKS Portal | RASA</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  /* ── BJIKS Color Scheme (matches register.php exactly) ── */
  :root {
    --navy:       #002147;
    --navy-dark:  #001630;
    --navy-mid:   #003070;
    --gold:       #D4AF37;
    --gold-light: #F0D078;
    --gold-pale:  #FAF3D3;
    --gold-dark:  #A8880F;
    --off-white:  #F8F6F0;
    --light-grey: #F2F0EA;
    --border:     #E4DFC8;
    --text-dark:  #1A1A1A;
    --text-mid:   #555;
    --text-light: #888;
    --white:      #fff;
    --serif:      'Playfair Display', Georgia, serif;
    --sans:       'DM Sans', system-ui, sans-serif;
    --error:      #b83232;
    --radius:     10px;
    --shadow:     0 4px 24px rgba(0,33,71,.10);
    --trans:      0.22s cubic-bezier(.4,0,.2,1);
  }

  /* ── Header (same as register.php) ── */
  .top-bar{
    background:var(--navy);
    padding:12px 40px;
    display:flex;align-items:center;justify-content:space-between;
    border-bottom:3px solid var(--gold);
    box-shadow:0 2px 20px rgba(0,0,0,.35);
  }
  .brand-left{display:flex;align-items:center;gap:14px;}
  .owl-wrap{width:40px;height:40px;flex-shrink:0;}
  .org-name{font-size:11px;color:var(--gold);letter-spacing:.3px;line-height:1.5;}
  .org-name strong{font-size:12.5px;letter-spacing:1.4px;font-weight:500;display:block;color:#E8C84A;}
  .top-right{display:flex;align-items:center;gap:14px;}
  .social-row{display:flex;gap:10px;}
  .si{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .2s;}
  .si:hover{background:rgba(212,175,55,.2);}
  .search-pill{
    background:rgba(255,255,255,.08);border:.5px solid rgba(212,175,55,.3);
    border-radius:20px;padding:6px 16px;font-size:12px;color:rgba(255,255,255,.6);
    display:flex;align-items:center;gap:7px;cursor:pointer;font-family:var(--sans);
    transition:background .2s;
  }
  .search-pill:hover{background:rgba(255,255,255,.12);color:rgba(255,255,255,.8);}

  /* ── Journal Bar (same as register.php) ── */
  .journal-bar{
    background:var(--white);
    border-bottom:2.5px solid var(--gold);
    padding:16px 28px 0;
    text-align:center;
    position:sticky;top:0;z-index:100;
  }
  .journal-title{font-family:var(--serif);font-size:20px;font-weight:700;color:var(--navy);letter-spacing:-.5px;}
  .journal-meta{font-size:10.5px;color:var(--text-mid);letter-spacing:.4px;margin-bottom:12px;}
  .main-nav{display:flex;justify-content:flex-start;gap:0;border-top:.5px solid var(--border);flex-wrap:wrap;padding-left:200px;}
  .nav-btn{
    padding:9px 16px;font-size:11px;font-weight:500;letter-spacing:.9px;
    color:var(--navy);cursor:pointer;border-bottom:2.5px solid transparent;
    transition:all .2s;text-transform:uppercase;background:none;
    border-left:none;border-right:none;border-top:none;
    font-family:var(--sans);text-decoration:none;display:inline-block;
  }
  .nav-btn:hover{border-bottom-color:var(--gold);color:var(--gold-dark);}
  .nav-btn.active{border-bottom-color:var(--navy);color:var(--navy);font-weight:500;}
  .nav-right{margin-left:auto;display:flex;gap:8px;align-items:center;padding:6px 0;}
  .register-btn{
    background:var(--gold)!important;color:var(--navy)!important;
    border:1px solid var(--gold)!important;border-radius:3px;
    padding:6px 14px!important;font-weight:600;text-decoration:none;font-size:11px;
  }
  .register-btn:hover{background:var(--gold-light)!important;transform:translateY(-1px);}
  .login-btn-nav{
    background:transparent!important;color:var(--gold)!important;
    border:1px solid var(--gold)!important;border-radius:3px;
    padding:6px 14px!important;font-weight:600;text-decoration:none;font-size:11px;
  }
  .login-btn-nav:hover{background:var(--gold)!important;color:var(--navy)!important;transform:translateY(-1px);}

  /* ── Container (needed by footer.php) ── */
  .container{max-width:1060px;margin:0 auto;padding:0 24px;}

  /* ── Body & Layout ── */
  body {
    font-family: var(--sans);
    background: var(--off-white);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }

  .main-content {
    flex: 1;
    padding: 48px 20px;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  /* ── Login Card (matches register.php card style) ── */
  .login-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: var(--shadow);
    width: 100%;
    max-width: 460px;
    padding: clamp(28px, 6vw, 48px);
    animation: fadeUp 0.55s ease 0.1s both;
  }

  /* ── Card Header ── */
  .card-header {
    text-align: center;
    margin-bottom: 32px;
    animation: fadeDown 0.55s ease both;
  }
  .card-title {
    font-family: var(--serif);
    font-size: 30px;
    font-weight: 700;
    color: var(--navy);
    margin-bottom: 6px;
  }
  .card-subtitle {
    font-size: 13px;
    color: var(--text-mid);
    margin-bottom: 0;
  }
  .header-divider {
    width: 50px; height: 3px;
    background: linear-gradient(90deg, var(--gold), var(--gold-dark));
    border-radius: 99px;
    margin: 14px auto 0;
  }

  /* ── Role Tabs (matches register.php role-selector style) ── */
  .role-tabs {
    display: flex;
    gap: 12px;
    margin-bottom: 28px;
  }
  .role-tab {
    flex: 1;
    padding: 13px 10px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    background: var(--off-white);
    cursor: pointer;
    text-align: center;
    transition: all 0.22s ease;
    outline: none;
    font-family: var(--sans);
  }
  .role-tab .tab-icon {
    font-size: 24px;
    display: block;
    margin-bottom: 5px;
  }
  .role-tab .tab-label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-mid);
    display: block;
  }
  .role-tab .tab-desc {
    font-size: 11px;
    color: var(--text-light);
    margin-top: 2px;
    display: block;
  }
  .role-tab:hover { border-color: var(--gold); background: var(--gold-pale); }
  .role-tab.active {
    border-color: var(--navy);
    background: #edf4ef;
    box-shadow: 0 0 0 3px rgba(0,33,71,0.08);
  }
  .role-tab.active .tab-label { color: var(--navy); }

  /* ── Section Label (same as register.php) ── */
  .section-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--gold-dark);
    margin: 0 0 18px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--border);
  }

  /* ── Fields (same as register.php) ── */
  .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 16px; }
  .field label {
    font-size: 12px;
    font-weight: 600;
    color: var(--text-mid);
    text-transform: uppercase;
    letter-spacing: 0.6px;
  }
  .field input {
    padding: 11px 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    font-family: var(--sans);
    font-size: 14.5px;
    color: var(--text-dark);
    background: #fafaf8;
    transition: border-color 0.18s, box-shadow 0.18s;
    outline: none;
    width: 100%;
  }
  .field input:focus {
    border-color: var(--navy);
    box-shadow: 0 0 0 3px rgba(0,33,71,0.08);
    background: #fff;
  }
  .field input.invalid { border-color: var(--error); }

  /* password row */
  .pw-wrap { position: relative; }
  .pw-wrap input { padding-right: 44px; }
  .pw-toggle {
    position: absolute; right: 11px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    color: var(--text-light); line-height: 1; padding: 2px;
    display: flex; align-items: center;
  }
  .pw-toggle .material-icons { font-size: 18px; }

  /* ── Forgot Password ── */
  .forgot-row {
    text-align: right;
    margin-top: -8px;
    margin-bottom: 22px;
  }
  .forgot-row a {
    font-size: 12px;
    color: var(--gold-dark);
    text-decoration: none;
    border-bottom: 1px dashed var(--gold-dark);
    transition: color var(--trans);
  }
  .forgot-row a:hover { color: var(--navy); border-bottom-color: var(--navy); }

  /* ── Error Banner ── */
  .alert-error {
    display: none;
    background: #fdf0f0;
    border: 1.5px solid #e8a0a0;
    border-radius: var(--radius);
    padding: 12px 16px;
    font-size: 13px;
    color: var(--error);
    margin-bottom: 18px;
    align-items: center;
    gap: 8px;
  }

  /* ── Submit Button (same as register.php) ── */
  .btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, var(--navy) 0%, #1a5276 100%);
    color: #fff;
    font-family: var(--sans);
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.5px;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 18px rgba(0,33,71,0.22);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin-top: 4px;
  }
  .btn-submit:hover { opacity: 0.92; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(0,33,71,0.28); }
  .btn-submit:active { transform: translateY(0); }
  .btn-submit .material-icons { font-size: 18px; }

  /* ── Divider ── */
  .divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 24px 0;
    color: var(--border);
  }
  .divider::before, .divider::after {
    content: ''; flex: 1;
    height: 1px; background: var(--border);
  }
  .divider span { font-size: 11px; color: var(--text-light); white-space: nowrap; }

  /* ── Register Link ── */
  .register-link {
    text-align: center;
    font-size: 13px;
    color: var(--text-mid);
  }
  .register-link a {
    color: var(--navy);
    font-weight: 600;
    text-decoration: none;
    border-bottom: 1.5px solid var(--gold);
    padding-bottom: 1px;
    transition: color var(--trans);
  }
  .register-link a:hover { color: var(--gold-dark); }

  /* ── Animations ── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-14px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(14px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* ── Responsive ── */
  @media (max-width: 768px) {
    .top-bar { padding: 10px 20px; }
    .main-nav { padding-left: 10px !important; }
    .journal-bar { padding: 14px 20px 0; }
    .container { padding: 0 16px; }
  }
  @media (max-width: 480px) {
    .login-card { border-radius: 10px; }
    .role-tabs { gap: 8px; }
    .nav-btn { padding: 8px 10px; font-size: 9.5px; }
  }
</style>
</head>
<body>

<!-- ── Top Bar ── -->
<header class="top-bar">
  <div class="brand-left">
    <div class="owl-wrap">
      <img src="../images/logo.jpeg" alt="BJIKS Logo" width="40" height="40" style="border-radius:3px;">
    </div>
    <div class="org-name">
      <strong>RASA</strong>
      Refined-Research &amp; Analytical Support Associates Pvt. Ltd.
    </div>
  </div>
  <div class="top-right">
    <div class="social-row">
      <div class="si" title="Facebook">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="#D4AF37">
          <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
        </svg>
      </div>
      <div class="si" title="Twitter">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="#D4AF37">
          <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-16.79.59 4.5 4.5 0 0 0 1.27 3.21A4.48 4.48 0 0 1 .96 6.4v.06c0 2.19 1.56 4.02 3.63 4.43a4.55 4.55 0 0 1-2.04.08c.58 1.8 2.26 3.1 4.25 3.14A9.05 9.05 0 0 1 0 19.54a12.77 12.77 0 0 0 6.92 2.03c8.3 0 12.85-6.88 12.85-12.85 0-.2 0-.39-.01-.58A9.17 9.17 0 0 0 23 3z"/>
        </svg>
      </div>
      <div class="si" title="LinkedIn">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="#D4AF37">
          <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/>
          <circle cx="4" cy="4" r="2" fill="#D4AF37"/>
        </svg>
      </div>
    </div>
    <div class="search-pill">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="2.5">
        <circle cx="11" cy="11" r="8"/>
        <path d="M21 21l-4.35-4.35"/>
      </svg>
      Search articles...
    </div>
  </div>
</header>

<!-- ── Journal Bar + Nav ── -->
<div class="journal-bar">
  <div class="journal-title">Bharat Journal of Indigenous Knowledge Systems (BJIKS)</div>
  <div class="journal-meta">ISSN (Online): Pending &nbsp;·&nbsp; Published by RASA &nbsp;·&nbsp; Open Access &nbsp;·&nbsp; Peer Reviewed &nbsp;·&nbsp; Hyderabad, India</div>
  <nav class="main-nav">
    <a href="../index.php"      class="nav-btn">Home</a>
    <a href="../about.php"      class="nav-btn">About</a>
    <a href="../editorial.php"  class="nav-btn">Editorial Board</a>
    <a href="../guidelines.php" class="nav-btn">Submission Guidelines</a>
    <a href="../reviewer.php"   class="nav-btn">Reviewer Portal</a>
    <a href="../articles.php"   class="nav-btn">Current Issues</a>
    <a href="../submit.php"     class="nav-btn">Submit Manuscript</a>
    <div class="nav-right">
      <a href="register.php" class="nav-btn register-btn">Register</a>
      <a href="login.php"    class="nav-btn login-btn-nav active">Login</a>
    </div>
  </nav>
</div>

<!-- ── Main Content ── -->
<div class="main-content">
  <div class="login-card">

    <!-- Card Header -->
    <div class="card-header">
      <h1 class="card-title">Welcome Back</h1>
      <p class="card-subtitle">Sign in to access your BJIKS dashboard</p>
      <div class="header-divider"></div>
    </div>

    <!-- Role Tabs -->
    <div class="role-tabs">
      <button type="button" class="role-tab active" id="tabAuthor" onclick="switchTab('author')">
        <span class="material-icons tab-icon">edit</span>
        <span class="tab-label">Author</span>
        <span class="tab-desc">Access submissions</span>
      </button>
      <button type="button" class="role-tab" id="tabReviewer" onclick="switchTab('reviewer')">
        <span class="material-icons tab-icon">science</span>
        <span class="tab-label">Peer Reviewer</span>
        <span class="tab-desc">Review manuscripts</span>
      </button>
    </div>

    <!-- Error Alert -->
    <div class="alert-error" id="alertError">
      <span class="material-icons" style="font-size:18px;">warning</span>
      <span id="errorMsg">Invalid User ID or password. Please try again.</span>
    </div>

    <!-- Login Form -->
    <form id="loginForm" method="POST" action="login_process.php" novalidate>
      <input type="hidden" name="role" id="loginRole" value="author">

      <div class="section-label">Login Credentials</div>

      <div class="field">
        <label>User ID</label>
        <input type="text" name="userid" id="userid"
               placeholder="Enter your username"
               autocomplete="username">
      </div>

      <div class="field">
        <label>Password</label>
        <div class="pw-wrap">
          <input type="password" name="password" id="password"
                 placeholder="Enter your password"
                 autocomplete="current-password">
          <button type="button" class="pw-toggle" onclick="togglePw()">
            <span class="material-icons" id="pwIcon">visibility</span>
          </button>
        </div>
      </div>

      <div class="forgot-row">
        <a href="forgot_password.php">Forgot password?</a>
      </div>

      <button type="submit" class="btn-submit" id="loginBtn">
        <span class="material-icons">login</span>
        <span id="loginBtnText">Sign In as Author</span>
      </button>
    </form>

    <div class="divider"><span>New to BJIKS?</span></div>

    <p class="register-link">
      Don't have an account? &nbsp;<a href="register.php">Register here &rarr;</a>
    </p>

  </div>
</div>

<?php include '../footer.php'; ?>

<script>
let activeTab = 'author';

function switchTab(role) {
  activeTab = role;
  document.getElementById('loginRole').value = role;

  document.getElementById('tabAuthor').classList.toggle('active', role === 'author');
  document.getElementById('tabReviewer').classList.toggle('active', role === 'reviewer');

  document.getElementById('loginBtnText').textContent =
    role === 'author' ? 'Sign In as Author' : 'Sign In as Reviewer';

  document.getElementById('alertError').style.display = 'none';
}

function togglePw() {
  const inp  = document.getElementById('password');
  const icon = document.getElementById('pwIcon');
  if (inp.type === 'password') {
    inp.type = 'text';
    icon.textContent = 'visibility_off';
  } else {
    inp.type = 'password';
    icon.textContent = 'visibility';
  }
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const uid   = document.getElementById('userid').value.trim();
  const pw    = document.getElementById('password').value;
  const alert = document.getElementById('alertError');

  if (!uid || !pw) {
    document.getElementById('errorMsg').textContent =
      'Please enter both User ID and Password.';
    alert.style.display = 'flex';
    return;
  }

  alert.style.display = 'none';

  /* Production: wire up to login_process.php */
  const btn = document.getElementById('loginBtn');
  btn.disabled = true;
  btn.innerHTML = '<span class="material-icons" style="animation:spin 1s linear infinite">refresh</span><span>Authenticating…</span>';

  // Submit form to backend
  const formData = new FormData();
  formData.append('userid', uid);
  formData.append('password', pw);
  formData.append('role', activeTab);

  fetch('login_process.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.json())
  .then(data => {
    btn.disabled = false;
    btn.innerHTML = '<span class="material-icons">login</span><span id="loginBtnText">' +
      (activeTab === 'author' ? 'Sign In as Author' : 'Sign In as Reviewer') + '</span>';
    
    if (data.success) {
      // Login successful - redirect to dashboard
      window.location.href = '../admin/dashboard.php';
    } else {
      // Login failed - show error message
      document.getElementById('errorMsg').textContent = data.message || 'Login failed. Please try again.';
      alert.style.display = 'flex';
    }
  })
  .catch(error => {
    btn.disabled = false;
    btn.innerHTML = '<span class="material-icons">login</span><span id="loginBtnText">' +
      (activeTab === 'author' ? 'Sign In as Author' : 'Sign In as Reviewer') + '</span>';
    document.getElementById('errorMsg').textContent = 'Connection error. Please try again.';
    alert.style.display = 'flex';
  });
});
</script>

<style>
@keyframes spin {
  0%   { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>

</body>
</html>