<?php
// register.php - BJIKS Author & Peer Reviewer Registration
// Include DB connection: require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register – BJIKS Portal | RASA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <style>
    /* BJIKS Color Scheme - Same as index.php */
    :root {
      --navy: #002147;
      --navy-dark: #001630;
      --navy-mid: #003070;
      --gold: #D4AF37;
      --gold-light: #F0D078;
      --gold-pale: #FAF3D3;
      --gold-dark: #A8880F;
      --off-white: #F8F6F0;
      --light-grey: #F2F0EA;
      --border: #E4DFC8;
      --text-dark: #1A1A1A;
      --text-mid:#555;
      --text-light:#888;
      --white:#fff;
      --serif:'Playfair Display',Georgia,serif;
      --sans:'DM Sans',system-ui,sans-serif;
      --crimson:'Crimson Text',Georgia,serif;
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    /* Header Styles from index.php */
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
    .si:hover{background:rgba(212,175,55,.12);border-color:var(--gold);}
    .search-pill{
      background:rgba(255,255,255,.08);border:.5px solid rgba(212,175,55,.3);
      border-radius:20px;padding:6px 16px;font-size:12px;color:rgba(255,255,255,.6);
      display:flex;align-items:center;gap:7px;cursor:pointer;font-family:var(--sans);
      transition:background .2s;
    }
    .search-pill:hover{background:rgba(255,255,255,.12);color:rgba(255,255,255,.8);}

    /* Journal Bar from index.php */
    .journal-bar{
      background:var(--white);
      border-bottom:2.5px solid var(--gold);
      padding:16px 28px 0;
      text-align:center;
      position:sticky;top:0;z-index:100;
    }
    .journal-title{font-family:var(--serif);font-size:20px;font-weight:700;color:var(--navy);letter-spacing:-.5px;}
    .journal-meta{font-size:10.5px;color:var(--text-mid);letter-spacing:.4px;margin-bottom:12px;}

    /* Navigation from index.php */
    .main-nav{display:flex;justify-content:flex-start;gap:0;border-top:.5px solid var(--border);flex-wrap:wrap;padding-left:200px;}
    .nav-btn{
      padding:9px 16px;font-size:11px;font-weight:500;letter-spacing:.9px;
      color:var(--navy);cursor:pointer;border-bottom:2.5px solid transparent;
      transition:all .2s;text-transform:uppercase;background:none;border-left:none;border-right:none;border-top:none;
      font-family:var(--sans);position:relative;text-decoration:none;
    }
    .nav-btn:hover{border-bottom-color:var(--gold);color:var(--gold-dark);}
    .nav-btn.active{border-bottom-color:var(--navy);color:var(--navy);font-weight:500;}
    .nav-right{margin-left:auto;display:flex;gap:8px;}
    .register-btn{
      background:var(--gold)!important;color:var(--navy)!important;
      border:1px solid var(--gold)!important;border-radius:3px;
      padding:8px 16px!important;font-weight:600;text-decoration:none;
    }
    .register-btn:hover{
      background:var(--gold-light)!important;color:var(--navy)!important;
      transform:translateY(-1px);
    }
    .login-btn{
      background:transparent!important;color:var(--gold)!important;
      border:1px solid var(--gold)!important;border-radius:3px;
      padding:8px 16px!important;font-weight:600;text-decoration:none;
    }
    .login-btn:hover{
      background:var(--gold)!important;color:var(--navy)!important;
      transform:translateY(-1px);
    }

    /* Container class for footer compatibility */
    .container{max-width:1060px;margin:0 auto;padding:0 24px;}
    
    /* Footer styles moved to footer.php */

    /* Register Form Styles - Updated to match BJIKS theme */
    body {
      font-family: var(--sans);
      background: var(--off-white);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .main-content {
      flex: 1;
      padding: 40px 20px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .registration-container {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 12px;
      box-shadow: 0 4px 24px rgba(0,33,71,.10);
      width: 100%;
      max-width: 680px;
      padding: 40px;
    }

    .registration-header {
      text-align: center;
      margin-bottom: 32px;
    }

    .registration-title {
      font-family: var(--serif);
      font-size: 32px;
      font-weight: 700;
      color: var(--navy);
      margin-bottom: 8px;
    }

    .registration-subtitle {
      font-size: 14px;
      color: var(--text-mid);
      margin-bottom: 24px;
    }

  /* ─── Header ─── */
  .site-header {
    text-align: center;
    margin-bottom: 32px;
    animation: fadeDown 0.6s ease both;
  }
  .site-header .journal-name {
    font-family: 'Playfair Display', serif;
    font-size: clamp(22px, 5vw, 34px);
    color: var(--primary);
    letter-spacing: -0.5px;
  }
  .site-header .sub-name {
    font-size: 12px;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-top: 4px;
  }
  .header-divider {
    width: 60px; height: 3px;
    background: linear-gradient(90deg, var(--accent), var(--accent2));
    border-radius: 99px;
    margin: 12px auto 0;
  }

  /* ─── Card ─── */
  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    box-shadow: var(--shadow);
    width: 100%;
    max-width: 680px;
    padding: clamp(24px, 5vw, 48px);
    animation: fadeUp 0.6s ease 0.1s both;
  }

  .card-title {
    font-family: 'Playfair Display', serif;
    font-size: 22px;
    color: var(--primary);
    margin-bottom: 6px;
  }
  .card-subtitle {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 28px;
  }

  /* ─── Role Selector ─── */
  .role-selector {
    display: flex;
    gap: 12px;
    margin-bottom: 32px;
    flex-wrap: wrap;
  }
  .role-btn {
    flex: 1;
    min-width: 140px;
    padding: 14px 10px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    background: var(--bg);
    cursor: pointer;
    text-align: center;
    transition: all 0.22s ease;
    outline: none;
  }
  .role-btn .role-icon { font-size: 26px; display: block; margin-bottom: 6px; }
  .role-btn .role-label { font-size: 13px; font-weight: 600; color: var(--text); letter-spacing: 0.3px; }
  .role-btn .role-desc { font-size: 11px; color: var(--muted); margin-top: 3px; }
  .role-btn:hover { border-color: var(--accent); background: #fdf8f2; }
  .role-btn.active {
    border-color: var(--primary);
    background: #edf4ef;
    box-shadow: 0 0 0 3px rgba(26,58,42,0.10);
  }
  .role-btn.active .role-label { color: var(--primary); }

  /* ─── Section Label ─── */
  .section-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: var(--accent2);
    margin: 28px 0 14px;
    padding-bottom: 6px;
    border-bottom: 1px solid var(--border);
  }

  /* ─── Grid & Fields ─── */
  .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }
  .form-grid .span-full { grid-column: 1 / -1; }

  .field { display: flex; flex-direction: column; gap: 5px; }
  .field label {
    font-size: 12px;
    font-weight: 600;
    color: var(--muted);
    text-transform: uppercase;
    letter-spacing: 0.6px;
  }
  .field label .req { color: var(--error); margin-left: 2px; }

  .field input,
  .field select,
  .field textarea {
    padding: 11px 13px;
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    font-family: 'DM Sans', sans-serif;
    font-size: 14px;
    color: var(--text);
    background: #fafaf8;
    transition: border-color 0.18s, box-shadow 0.18s;
    outline: none;
    width: 100%;
  }
  .field input:focus,
  .field select:focus,
  .field textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(26,58,42,0.08);
    background: #fff;
  }
  .field input.invalid { border-color: var(--error); }
  .field .hint {
    font-size: 11px;
    color: var(--muted);
    margin-top: 2px;
  }
  .field .err-msg {
    font-size: 11px;
    color: var(--error);
    display: none;
    margin-top: 2px;
  }

  /* password toggle */
  .pw-wrap { position: relative; }
  .pw-wrap input { padding-right: 40px; }
  .pw-toggle {
    position: absolute; right: 11px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    color: var(--muted); font-size: 15px; line-height: 1;
    padding: 2px;
  }

  /* ─── Privacy Checkbox ─── */
  .privacy-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 26px;
    padding: 14px;
    background: #f9f6f0;
    border: 1px solid var(--border);
    border-radius: var(--radius);
  }
  .privacy-row input[type="checkbox"] {
    width: 17px; height: 17px;
    accent-color: var(--primary);
    margin-top: 2px;
    flex-shrink: 0;
    cursor: pointer;
  }
  .privacy-row label {
    font-size: 12.5px;
    color: var(--muted);
    cursor: pointer;
    line-height: 1.6;
  }
  .privacy-row label a { color: var(--primary); text-decoration: underline; }

  /* ─── Submit Button ─── */
  .btn-submit {
    margin-top: 28px;
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, var(--primary) 0%, #2d6647 100%);
    font-family: 'DM Sans', sans-serif;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.5px;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    transition: opacity 0.2s, transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 18px rgba(26,58,42,0.22);
  }
  .btn-submit:hover { opacity: 0.92; background-color:navy; transform: translateY(-1px); box-shadow: 0 8px 24px rgba(26,58,42,0.28); }
  .btn-submit:active { transform: translateY(0); color: black; }
  .btn-submit:disabled { opacity: 0.5; cursor: not-allowed; }

  /* ─── Login Link ─── */
  .login-link {
    text-align: center;
    margin-top: 20px;
    font-size: 13px;
    color: var(--muted);
    animation: fadeUp 0.6s ease 0.25s both;
  }
  .login-link a { color: var(--primary); font-weight: 600; text-decoration: none; border-bottom: 1.5px solid var(--accent); padding-bottom: 1px; }

  /* ─── Success Banner ─── */
  .success-banner {
    display: none;
    background: #eaf6ef;
    border: 1.5px solid #7bca9d;
    border-radius: var(--radius);
    padding: 16px 20px;
    color: var(--success);
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 24px;
    align-items: center;
    gap: 10px;
  }

  /* ─── Transitions for section reveal ─── */
  .form-section {
    transition: all 0.35s ease;
  }
  .hidden-section {
    display: none;
  }

  /* ─── Animations ─── */
  @keyframes fadeDown {
    from { opacity: 0; transform: translateY(-16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* ─── Responsive ─── */
  @media (max-width: 520px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-grid .span-full { grid-column: 1; }
    .role-btn { min-width: 100%; }
  }
</style>
</head>
<body>

<!-- Top Bar -->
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

<!-- Journal Bar -->
<div class="journal-bar">
  <div class="journal-title">Bharat Journal of Indigenous Knowledge Systems (BJIKS)</div>
  <div class="journal-meta">ISSN (Online): Pending &nbsp;·&nbsp; Published by RASA &nbsp;·&nbsp; Open Access &nbsp;·&nbsp; Peer Reviewed &nbsp;·&nbsp; Hyderabad, India</div>
  <nav class="main-nav">
    <a href="../index.php" class="nav-btn">Home</a>
    <a href="../about.php" class="nav-btn">About</a>
    <a href="../editorial.php" class="nav-btn">Editorial Board</a>
    <a href="../guidelines.php" class="nav-btn">Submissions Guidelines</a>
    <a href="../reviewer.php" class="nav-btn">Reviewer Portal</a>
    <a href="../articles.php" class="nav-btn">Current Issues</a>
    <a href="../submit.php" class="nav-btn">Submit Manuscript</a>
    <div class="nav-right">
      <a href="register.php" class="nav-btn register-btn active">Register</a>
      <a href="login.php" class="nav-btn login-btn">Login</a>
    </div>
  </nav>
</div>

<!-- Main Content -->
<div class="main-content">
  <div class="registration-container">

    <div class="registration-header">
      <h1 class="registration-title">Create Your Account</h1>
      <p class="registration-subtitle">Select your role below to register as an Author or Peer Reviewer</p>
    </div>

    <!-- Success Banner -->
    <div class="success-banner" id="successBanner">
      <span id="successMsg">Registration successful! A confirmation email has been sent.</span>
    </div>

    <form id="regForm" method="POST" action="register_process.php" novalidate>

    <!-- ── Role Selector ── -->
    <input type="hidden" name="role" id="roleInput" value="">
    <div class="role-selector">
      <button type="button" class="role-btn" id="btnAuthor" onclick="setRole('author')">
        <span class="material-icons role-icon">edit</span>
        <span class="role-label">Author</span>
        <span class="role-desc">Submit manuscripts</span>
      </button>
      <button type="button" class="role-btn" id="btnReviewer" onclick="setRole('reviewer')">
        <span class="material-icons role-icon">science</span>
        <span class="role-label">Peer Reviewer</span>
        <span class="role-desc">Review submissions</span>
      </button>
    </div>

    <!-- ══════════ AUTHOR SECTION ══════════ -->
    <div class="form-section hidden-section" id="authorSection">

      <div class="section-label">Personal &amp; Contact Details</div>
      <div class="form-grid">

        <div class="field">
          <label>Prefix <span class="req">*</span></label>
          <select name="author_prefix" id="author_prefix">
            <option value="">— Select —</option>
            <option>Mr.</option><option>Mrs.</option>
            <option>Dr.</option><option>Prof.</option>
          </select>
          <span class="err-msg" id="err_author_prefix">Please select a prefix.</span>
        </div>

        <div class="field">
          <label>Given Name <span class="req">*</span></label>
          <input type="text" name="given_name" id="given_name" placeholder="First name">
          <span class="err-msg" id="err_given_name">Required.</span>
        </div>

        <div class="field">
          <label>Family Name <span class="req">*</span></label>
          <input type="text" name="family_name" id="family_name" placeholder="Last name / Surname">
          <span class="err-msg" id="err_family_name">Required.</span>
        </div>

        <div class="field">
          <label>Designation <span class="req">*</span></label>
          <input type="text" name="author_designation" placeholder="e.g. Assistant Professor">
        </div>

        <div class="field span-full">
          <label>Affiliation <span class="req">*</span></label>
          <input type="text" name="author_affiliation" placeholder="University / Institution / Organisation">
        </div>

        <div class="field">
          <label>Email Address <span class="req">*</span></label>
          <input type="email" name="author_email" id="author_email" placeholder="academic@institution.edu">
          <span class="err-msg" id="err_author_email">Enter a valid email.</span>
        </div>

        <div class="field">
          <label>Mobile Number <span class="req">*</span></label>
          <input type="tel" name="author_mobile" placeholder="+91 XXXXXXXXXX">
          <span class="hint">Include country code (e.g. +91)</span>
        </div>

        <div class="field">
          <label>Country <span class="req">*</span></label>
          <select name="author_country" id="author_country">
            <option value="">— Select Country —</option>
          </select>
        </div>

        <div class="field">
          <label>ORCID ID</label>
          <input type="text" name="orcid_id" id="orcid_id" placeholder="0000-0000-0000-0000">
          <span class="hint">16-digit researcher identifier</span>
          <span class="err-msg" id="err_orcid_id">Format: 0000-0000-0000-0000</span>
        </div>

      </div>

      <div class="section-label">Login Credentials</div>
      <div class="form-grid">

        <div class="field">
          <label>User ID <span class="req">*</span></label>
          <input type="text" name="author_userid" id="author_userid" placeholder="Unique username">
          <span class="err-msg" id="err_author_userid">Required.</span>
        </div>

        <div class="field"><!-- spacer --></div>

        <div class="field">
          <label>Password <span class="req">*</span></label>
          <div class="pw-wrap">
            <input type="password" name="author_password" id="author_password" placeholder="Min. 8 characters">
            <button type="button" class="pw-toggle" onclick="togglePw('author_password',this)"><span class="material-icons">visibility</span></button>
          </div>
          <span class="err-msg" id="err_author_password">Min. 8 characters required.</span>
        </div>

        <div class="field">
          <label>Confirm Password <span class="req">*</span></label>
          <div class="pw-wrap">
            <input type="password" name="author_confirm_password" id="author_confirm_password" placeholder="Repeat password">
            <button type="button" class="pw-toggle" onclick="togglePw('author_confirm_password',this)"><span class="material-icons">visibility</span></button>
          </div>
          <span class="err-msg" id="err_author_confirm_password">Passwords do not match.</span>
        </div>

      </div>
    </div>
    <!-- ══ END AUTHOR ══ -->


    <!-- ══════════ REVIEWER SECTION ══════════ -->
    <div class="form-section hidden-section" id="reviewerSection">

      <div class="section-label">A — Identity</div>
      <div class="form-grid">

        <div class="field">
          <label>Prefix <span class="req">*</span></label>
          <select name="reviewer_prefix">
            <option value="">— Select —</option>
            <option>Mr.</option><option>Mrs.</option>
            <option>Dr.</option><option>Prof.</option>
          </select>
        </div>

        <div class="field">
          <label>Full Name <span class="req">*</span></label>
          <input type="text" name="reviewer_fullname" placeholder="Given Name + Family Name">
        </div>

        <div class="field">
          <label>Designation <span class="req">*</span></label>
          <input type="text" name="reviewer_designation" placeholder="e.g. Associate Professor">
        </div>

        <div class="field">
          <label>Academic Qualifications <span class="req">*</span></label>
          <input type="text" name="reviewer_qualification" placeholder="e.g. PhD, D.Litt, Post-Doc">
        </div>

        <div class="field span-full">
          <label>Affiliation <span class="req">*</span></label>
          <input type="text" name="reviewer_affiliation" placeholder="Department, University / Institution">
        </div>

      </div>

      <div class="section-label">B — Expertise</div>
      <div class="form-grid">

        <div class="field">
          <label>Area of Specialization <span class="req">*</span></label>
          <input type="text" name="specialization" placeholder="e.g. Sociology, Environmental Science">
        </div>

        <div class="field">
          <label>Key Research Interests <span class="req">*</span></label>
          <input type="text" name="research_interests" placeholder="Comma-separated keywords">
          <span class="hint">e.g. OBC Studies, Soil Health</span>
        </div>

        <div class="field">
          <label>Research Experience (Years) <span class="req">*</span></label>
          <input type="number" name="research_experience" min="0" max="60" placeholder="e.g. 12">
        </div>

        <div class="field">
          <label>Scholar Profile Link <span class="req">*</span></label>
          <input type="url" name="scholar_profile" placeholder="https://scholar.google.com/...">
          <span class="hint">Scopus or Google Scholar URL</span>
        </div>

      </div>

      <div class="section-label">C — Credentials</div>
      <div class="form-grid">

        <div class="field">
          <label>Email Address <span class="req">*</span></label>
          <input type="email" name="reviewer_email" id="reviewer_email" placeholder="professional@institution.edu">
          <span class="err-msg" id="err_reviewer_email">Enter a valid email.</span>
        </div>

        <div class="field">
          <label>Mobile Number <span class="req">*</span></label>
          <input type="tel" name="reviewer_mobile" placeholder="+91 XXXXXXXXXX">
          <span class="hint">Include country code</span>
        </div>

        <div class="field">
          <label>Country <span class="req">*</span></label>
          <select name="reviewer_country" id="reviewer_country">
            <option value="">— Select Country —</option>
          </select>
        </div>

        <div class="field">
          <label>User ID <span class="req">*</span></label>
          <input type="text" name="reviewer_userid" placeholder="Desired username">
        </div>

        <div class="field">
          <label>Password <span class="req">*</span></label>
          <div class="pw-wrap">
            <input type="password" name="reviewer_password" id="reviewer_password" placeholder="Secure password">
            <button type="button" class="pw-toggle" onclick="togglePw('reviewer_password',this)"><span class="material-icons">visibility</span></button>
          </div>
          <span class="err-msg" id="err_reviewer_password">Min. 8 characters required.</span>
        </div>

        <div class="field">
          <label>Confirm Password <span class="req">*</span></label>
          <div class="pw-wrap">
            <input type="password" name="reviewer_confirm_password" id="reviewer_confirm_password" placeholder="Repeat password">
            <button type="button" class="pw-toggle" onclick="togglePw('reviewer_confirm_password',this)"><span class="material-icons">visibility</span></button>
          </div>
          <span class="err-msg" id="err_reviewer_confirm_password">Passwords do not match.</span>
        </div>

      </div>
    </div>
    <!-- ══ END REVIEWER ══ -->


    <!-- Privacy Checkbox (shared) -->
    <div class="privacy-row hidden-section" id="privacyRow">
      <input type="checkbox" id="privacy" name="privacy" value="1">
      <label for="privacy">
        I agree to the <a href="privacy-policy.php" target="_blank">Privacy Policy</a> and
        <a href="terms.php" target="_blank">Terms of Service</a> of
        Research &amp; Academic Support Associates (RASA).
      </label>
    </div>

    <!-- Submit -->
    <button type="submit" class="btn-submit" id="submitBtn" disabled>
      Create Account
    </button>

  </form>
  </div>
</div>

<?php include '../footer.php'; ?>


<script>
/* ── Country list ── */
const COUNTRIES = ["Afghanistan","Albania","Algeria","Andorra","Angola","Antigua and Barbuda","Argentina","Armenia","Australia","Austria","Azerbaijan","Bahamas","Bahrain","Bangladesh","Barbados","Belarus","Belgium","Belize","Benin","Bhutan","Bolivia","Bosnia and Herzegovina","Botswana","Brazil","Brunei","Bulgaria","Burkina Faso","Burundi","Cabo Verde","Cambodia","Cameroon","Canada","Central African Republic","Chad","Chile","China","Colombia","Comoros","Congo","Costa Rica","Croatia","Cuba","Cyprus","Czech Republic","Denmark","Djibouti","Dominica","Dominican Republic","Ecuador","Egypt","El Salvador","Equatorial Guinea","Eritrea","Estonia","Eswatini","Ethiopia","Fiji","Finland","France","Gabon","Gambia","Georgia","Germany","Ghana","Greece","Grenada","Guatemala","Guinea","Guinea-Bissau","Guyana","Haiti","Honduras","Hungary","Iceland","India","Indonesia","Iran","Iraq","Ireland","Israel","Italy","Jamaica","Japan","Jordan","Kazakhstan","Kenya","Kiribati","Kosovo","Kuwait","Kyrgyzstan","Laos","Latvia","Lebanon","Lesotho","Liberia","Libya","Liechtenstein","Lithuania","Luxembourg","Madagascar","Malawi","Malaysia","Maldives","Mali","Malta","Marshall Islands","Mauritania","Mauritius","Mexico","Micronesia","Moldova","Monaco","Mongolia","Montenegro","Morocco","Mozambique","Myanmar","Namibia","Nauru","Nepal","Netherlands","New Zealand","Nicaragua","Niger","Nigeria","North Korea","North Macedonia","Norway","Oman","Pakistan","Palau","Palestine","Panama","Papua New Guinea","Paraguay","Peru","Philippines","Poland","Portugal","Qatar","Romania","Russia","Rwanda","Saint Kitts and Nevis","Saint Lucia","Saint Vincent and the Grenadines","Samoa","San Marino","Sao Tome and Principe","Saudi Arabia","Senegal","Serbia","Seychelles","Sierra Leone","Singapore","Slovakia","Slovenia","Solomon Islands","Somalia","South Africa","South Korea","South Sudan","Spain","Sri Lanka","Sudan","Suriname","Sweden","Switzerland","Syria","Taiwan","Tajikistan","Tanzania","Thailand","Timor-Leste","Togo","Tonga","Trinidad and Tobago","Tunisia","Turkey","Turkmenistan","Tuvalu","Uganda","Ukraine","United Arab Emirates","United Kingdom","United States","Uruguay","Uzbekistan","Vanuatu","Vatican City","Venezuela","Vietnam","Yemen","Zambia","Zimbabwe"];

function populateCountries() {
  ['author_country','reviewer_country'].forEach(id => {
    const sel = document.getElementById(id);
    COUNTRIES.forEach(c => {
      const o = document.createElement('option');
      o.value = o.textContent = c;
      sel.appendChild(o);
    });
  });
}
populateCountries();

/* ── Role switching ── */
let currentRole = '';

function setRole(role) {
  currentRole = role;
  document.getElementById('roleInput').value = role;

  document.getElementById('btnAuthor').classList.toggle('active', role === 'author');
  document.getElementById('btnReviewer').classList.toggle('active', role === 'reviewer');

  document.getElementById('authorSection').classList.toggle('hidden-section', role !== 'author');
  document.getElementById('reviewerSection').classList.toggle('hidden-section', role !== 'reviewer');
  document.getElementById('privacyRow').classList.remove('hidden-section');
  document.getElementById('submitBtn').disabled = false;

  document.getElementById('submitBtn').innerHTML =
    role === 'author' ? '<span class="material-icons" style="vertical-align: middle; margin-right: 8px;">edit</span> Register as Author' : '<span class="material-icons" style="vertical-align: middle; margin-right: 8px;">science</span> Register as Peer Reviewer';
}

/* ── Password toggle ── */
function togglePw(id, btn) {
  const inp = document.getElementById(id);
  const icon = btn.querySelector('.material-icons');
  if (inp.type === 'password') { 
    inp.type = 'text'; 
    icon.textContent = 'visibility_off';
  } else { 
    inp.type = 'password'; 
    icon.textContent = 'visibility';
  }
}

/* ── Client-side validation ── */
function show(id, msg) {
  const el = document.getElementById(id);
  if (el) { el.style.display = 'block'; if (msg) el.textContent = msg; }
}
function hide(id) {
  const el = document.getElementById(id);
  if (el) el.style.display = 'none';
}
function isValidEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }
function isValidOrcid(v) { return v === '' || /^\d{4}-\d{4}-\d{4}-\d{3}[\dX]$/.test(v); }

document.getElementById('regForm').addEventListener('submit', function(e) {
  e.preventDefault();
  let valid = true;

  if (!currentRole) { 
    alert('Please select Author or Peer Reviewer first.'); 
    return; 
  }

  // Clear previous error messages
  document.querySelectorAll('.err-msg').forEach(el => el.style.display = 'none');

  if (currentRole === 'author') {
    ['author_prefix','given_name','family_name','author_userid'].forEach(id => {
      const val = document.getElementById(id)?.value.trim();
      if (!val) { show('err_' + id); valid = false; }
      else       { hide('err_' + id); }
    });
    
    if (!isValidEmail(document.getElementById('author_email').value)) {
      show('err_author_email'); valid = false;
    } else hide('err_author_email');

    if (!isValidOrcid(document.getElementById('orcid_id').value)) {
      show('err_orcid_id'); valid = false;
    } else hide('err_orcid_id');

    const pw = document.getElementById('author_password').value;
    if (pw.length < 8) { show('err_author_password'); valid = false; }
    else hide('err_author_password');
    if (pw !== document.getElementById('author_confirm_password').value) {
      show('err_author_confirm_password'); valid = false;
    } else hide('err_author_confirm_password');
  }

  if (currentRole === 'reviewer') {
    if (!isValidEmail(document.getElementById('reviewer_email').value)) {
      show('err_reviewer_email'); valid = false;
    } else hide('err_reviewer_email');

    const pw = document.getElementById('reviewer_password').value;
    if (pw.length < 8) { show('err_reviewer_password'); valid = false; }
    else hide('err_reviewer_password');
    if (pw !== document.getElementById('reviewer_confirm_password').value) {
      show('err_reviewer_confirm_password'); valid = false;
    } else hide('err_reviewer_confirm_password');
  }

  if (!document.getElementById('privacy').checked) {
    alert('Please agree to the Privacy Policy and Terms of Service.');
    valid = false;
  }

  if (valid) {
    // Show loading state
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="material-icons" style="animation: spin 1s linear infinite;">refresh</span> Processing...';

    // Create form data
    const formData = new FormData(this);
    
    // Send AJAX request
    fetch('register_process.php', {
      method: 'POST',
      body: formData
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Show success message
        const banner = document.getElementById('successBanner');
        document.getElementById('successMsg').textContent = data.message;
        banner.style.display = 'flex';
        window.scrollTo({ top: 0, behavior: 'smooth' });
        
        // Reset form
        this.reset();
        setRole(''); // Reset role selection
        document.getElementById('authorSection').classList.add('hidden-section');
        document.getElementById('reviewerSection').classList.add('hidden-section');
        document.getElementById('privacyRow').classList.add('hidden-section');
        document.getElementById('submitBtn').disabled = true;
        document.getElementById('submitBtn').textContent = 'Create Account';
        
        // Reset role buttons
        document.getElementById('btnAuthor').classList.remove('active');
        document.getElementById('btnReviewer').classList.remove('active');
        
      } else {
        // Show error message
        alert('Registration Error: ' + data.message);
      }
    })
    .catch(error => {
      console.error('Error:', error);
      alert('Registration failed. Please try again later.');
    })
    .finally(() => {
      // Restore button state
      submitBtn.disabled = false;
      submitBtn.innerHTML = originalText;
    });
  }
});
</script>
</body>
</html>