<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Peer Reviewer Portal – BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
/* ── TOKENS ──────────────────────────────────────────── */
:root {
  --navy:   #002147;
  --navy-m: #0a2d5e;
  --navy-l: #163a70;
  --gold:   #D4AF37;
  --gold-l: #e8cb5e;
  --gold-d: #b8960c;
  --cream:  #faf8f3;
  --off:    #f0ebe0;
  --mid:    #6b7a8d;
  --white:  #ffffff;
  --radius: 5px;
  --trans:  0.28s cubic-bezier(.4,0,.2,1);
  --shadow: 0 4px 24px rgba(0,33,71,.10);
}

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:'DM Sans',sans-serif;
  background:var(--cream);
  color:var(--navy);
  min-height:100vh;
}
h1,h2,h3,h4,h5{font-family:'Cormorant Garamond',serif;}

/* ── TOP BAR ─────────────────────────────────────────── */
.topbar{
  background:var(--navy);
  padding:0 40px;
  height:64px;
  display:flex;align-items:center;justify-content:space-between;
  border-bottom:3px solid var(--gold);
  position:sticky;top:0;z-index:100;
  box-shadow:0 2px 20px rgba(0,0,0,.35);
}
.topbar-brand{display:flex;align-items:center;gap:14px;text-decoration:none;}
.brand-seal{
  width:40px;height:40px;border-radius:3px;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cormorant Garamond',serif;
  font-size:19px;font-weight:700;color:var(--navy);flex-shrink:0;
}
.brand-text .b1{
  font-family:'Cormorant Garamond',serif;
  font-size:16px;font-weight:700;color:var(--white);line-height:1;
}
.brand-text .b2{font-size:9px;letter-spacing:2.5px;color:var(--gold);text-transform:uppercase;}
.topbar-right{display:flex;align-items:center;gap:12px;}
.secure-badge{
  display:flex;align-items:center;gap:7px;
  font-size:11px;color:rgba(255,255,255,.55);
  padding:6px 12px;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);
  border-radius:20px;
}
.secure-dot{width:7px;height:7px;border-radius:50%;background:#4caf50;animation:pulse 2s ease infinite;}
@keyframes pulse{0%,100%{box-shadow:0 0 0 0 rgba(76,175,80,.4)}50%{box-shadow:0 0 0 5px rgba(76,175,80,0)}}
.reviewer-chip{
  display:flex;align-items:center;gap:8px;
  font-size:12px;color:var(--gold);
  padding:6px 14px;
  background:rgba(212,175,55,.1);
  border:1px solid rgba(212,175,55,.25);
  border-radius:20px;
  font-weight:600;letter-spacing:.5px;
}
.reviewer-chip .avatar-sm{
  width:22px;height:22px;border-radius:50%;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-size:10px;font-weight:700;color:var(--navy);
}

/* ── PAGE HERO ───────────────────────────────────────── */
.page-hero{
  background:linear-gradient(135deg,var(--navy) 0%,#0d2d54 60%,var(--navy-l) 100%);
  padding:48px 40px 44px;
  position:relative;overflow:hidden;
}
.page-hero::before{
  content:'';position:absolute;
  bottom:-100px;left:-100px;
  width:350px;height:350px;border-radius:50%;
  background:radial-gradient(circle,rgba(212,175,55,.08),transparent 65%);
}
.page-hero::after{
  content:'REVIEWER';
  position:absolute;right:60px;top:50%;transform:translateY(-50%);
  font-family:'Cormorant Garamond',serif;
  font-size:120px;font-weight:700;
  color:rgba(212,175,55,.05);
  line-height:1;pointer-events:none;
  letter-spacing:8px;
}
.hero-inner{position:relative;z-index:1;max-width:900px;margin:0 auto;
  display:flex;align-items:flex-end;justify-content:space-between;gap:40px;
  flex-wrap:wrap;
}
.hero-left{}
.hero-eyebrow{
  font-size:10px;font-weight:600;letter-spacing:4px;
  text-transform:uppercase;color:var(--gold);
  display:flex;align-items:center;gap:10px;margin-bottom:12px;
}
.hero-eyebrow::before{content:'';width:28px;height:1px;background:var(--gold);}
.page-hero h1{
  font-size:clamp(24px,4vw,44px);font-weight:600;
  color:var(--white);line-height:1.15;margin-bottom:8px;
}
.page-hero h1 em{font-style:italic;color:var(--gold);}
.page-hero .sub{font-size:14px;color:rgba(255,255,255,.55);font-weight:300;}
.hero-meta{
  display:flex;flex-direction:column;gap:8px;
  min-width:200px;
}
.meta-pill{
  padding:8px 16px;
  background:rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);
  border-radius:4px;
  font-size:11px;
}
.meta-pill .ml{color:rgba(255,255,255,.4);font-size:10px;letter-spacing:1px;text-transform:uppercase;display:block;margin-bottom:2px;}
.meta-pill .mv{color:var(--white);font-weight:600;}

/* ── LAYOUT ──────────────────────────────────────────── */
.main-wrap{max-width:900px;margin:0 auto;padding:36px 20px 80px;}

/* ── SECTION CARD ────────────────────────────────────── */
.sec-card{
  background:var(--white);
  border-radius:6px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  margin-bottom:24px;
  overflow:hidden;
  animation:cardIn .5s ease both;
}
.sec-card:nth-child(1){animation-delay:.04s;}
.sec-card:nth-child(2){animation-delay:.10s;}
.sec-card:nth-child(3){animation-delay:.16s;}
.sec-card:nth-child(4){animation-delay:.22s;}
@keyframes cardIn{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.sec-header{
  padding:16px 24px;
  background:var(--navy);
  display:flex;align-items:center;justify-content:space-between;
}
.sec-header-left{display:flex;align-items:center;gap:12px;}
.sec-tag{
  width:28px;height:28px;border-radius:4px;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:700;color:var(--navy);
  flex-shrink:0;
}
.sec-title{
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:600;color:var(--white);
}
.sec-subtitle{font-size:11px;color:rgba(255,255,255,.4);margin-top:1px;}
.sec-badge{
  font-size:10px;font-weight:600;letter-spacing:.5px;
  padding:4px 10px;border-radius:10px;
  text-transform:uppercase;
}
.badge-private{background:rgba(220,53,69,.2);color:#ff6b7a;}
.badge-blind{background:rgba(212,175,55,.15);color:var(--gold);}
.badge-required{background:rgba(76,175,80,.15);color:#66bb6a;}
.sec-body{padding:24px 24px 22px;}

/* ── ETHICS SECTION ──────────────────────────────────── */
.ethics-notice{
  display:flex;align-items:flex-start;gap:12px;
  padding:14px 16px;
  background:rgba(212,175,55,.07);
  border:1px solid rgba(212,175,55,.2);
  border-radius:var(--radius);
  margin-bottom:18px;
  font-size:12px;color:#7a6010;line-height:1.6;
}
.ethics-notice svg{flex-shrink:0;margin-top:2px;}

/* ── CHECKBOX CARDS ──────────────────────────────────── */
.cb-list{display:flex;flex-direction:column;gap:10px;}
.cb-card{
  display:flex;align-items:flex-start;gap:14px;
  padding:14px 16px;
  border:1.5px solid rgba(0,33,71,.1);
  border-radius:var(--radius);
  cursor:pointer;
  transition:border-color var(--trans),background var(--trans);
  background:var(--cream);
}
.cb-card:hover{border-color:var(--gold);background:var(--white);}
.cb-card.checked{border-color:var(--gold);background:rgba(212,175,55,.05);}
.cb-card input[type="checkbox"]{
  width:17px;height:17px;flex-shrink:0;
  accent-color:var(--gold);cursor:pointer;margin-top:2px;
}
.cb-card-text .cb-title{font-size:13.5px;font-weight:600;color:var(--navy);display:block;margin-bottom:2px;}
.cb-card-text .cb-desc{font-size:12px;color:var(--mid);line-height:1.5;}

/* ── MANUSCRIPT VIEW ─────────────────────────────────── */
.ms-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;}
.ms-field{
  padding:14px 16px;
  background:var(--cream);
  border:1px solid rgba(0,33,71,.08);
  border-radius:var(--radius);
}
.ms-field .lbl{
  font-size:10px;font-weight:600;letter-spacing:1.5px;
  text-transform:uppercase;color:var(--mid);margin-bottom:5px;display:block;
}
.ms-field .val{font-size:14px;color:var(--navy);font-weight:500;line-height:1.4;}
.ms-field .val.blinded{
  display:flex;align-items:center;gap:6px;
  font-size:12px;color:var(--mid);font-weight:400;font-style:italic;
}
.ms-field .val.blinded::before{
  content:'🔒';font-size:12px;font-style:normal;
}
.ms-abstract{
  padding:16px;
  background:var(--cream);
  border:1px solid rgba(0,33,71,.08);
  border-left:3px solid var(--gold);
  border-radius:var(--radius);
  font-size:13.5px;color:var(--navy);line-height:1.7;
  margin-bottom:20px;
}
.ms-abstract .abs-label{
  font-size:10px;font-weight:600;letter-spacing:1.5px;
  text-transform:uppercase;color:var(--gold);margin-bottom:8px;display:block;
}
.download-btn{
  display:inline-flex;align-items:center;gap:10px;
  padding:12px 24px;
  background:var(--navy);color:var(--white);
  font-family:'DM Sans',sans-serif;
  font-size:13px;font-weight:600;
  border:none;border-radius:var(--radius);
  cursor:pointer;
  text-decoration:none;
  transition:all var(--trans);
}
.download-btn:hover{background:var(--navy-l);transform:translateY(-2px);}
.download-btn svg{width:18px;height:18px;}

/* ── FORM ELEMENTS ───────────────────────────────────── */
.form-label{
  display:block;font-size:11px;font-weight:600;
  letter-spacing:1.5px;text-transform:uppercase;
  color:var(--navy);margin-bottom:7px;
}
.req{color:var(--gold);}
.form-control{
  width:100%;padding:12px 14px;
  border:1.5px solid rgba(0,33,71,.14);
  border-radius:var(--radius);
  font-family:'DM Sans',sans-serif;
  font-size:14px;color:var(--navy);
  background:var(--cream);
  transition:border-color var(--trans),box-shadow var(--trans);
  outline:none;
}
.form-control:focus{
  border-color:var(--gold);
  box-shadow:0 0 0 3px rgba(212,175,55,.12);
  background:var(--white);
}
.form-control::placeholder{color:rgba(0,33,71,.3);}
textarea.form-control{resize:vertical;min-height:130px;}
.form-group{margin-bottom:22px;}
.form-group:last-child{margin-bottom:0;}
.private-note{
  display:flex;align-items:center;gap:7px;
  font-size:11px;color:#dc3545;margin-top:5px;
  opacity:.8;
}

/* ── RECOMMENDATION RADIO ────────────────────────────── */
.rec-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;}
.rec-opt{
  padding:16px 16px;
  border:2px solid rgba(0,33,71,.1);
  border-radius:var(--radius);
  cursor:pointer;
  transition:border-color var(--trans),background var(--trans),transform var(--trans);
  background:var(--cream);
  position:relative;
}
.rec-opt:hover{border-color:var(--gold);background:var(--white);}
.rec-opt.selected{border-color:var(--gold);background:rgba(212,175,55,.07);transform:none;}
.rec-opt input[type="radio"]{
  position:absolute;top:14px;right:14px;
  width:17px;height:17px;accent-color:var(--gold);cursor:pointer;
}
.rec-title{
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:700;color:var(--navy);
  margin-bottom:4px;display:block;padding-right:28px;
}
.rec-desc{font-size:12px;color:var(--mid);line-height:1.4;}
/* Color coding */
.rec-opt.accept .rec-title{color:#198754;}
.rec-opt.accept.selected{border-color:#198754;background:rgba(25,135,84,.06);}
.rec-opt.minor .rec-title{color:#0d6efd;}
.rec-opt.minor.selected{border-color:#0d6efd;background:rgba(13,110,253,.05);}
.rec-opt.major .rec-title{color:#fd7e14;}
.rec-opt.major.selected{border-color:#fd7e14;background:rgba(253,126,20,.05);}
.rec-opt.reject .rec-title{color:#dc3545;}
.rec-opt.reject.selected{border-color:#dc3545;background:rgba(220,53,69,.05);}

/* ── SUBMIT AREA ─────────────────────────────────────── */
.reviewer-submit{
  display:flex;flex-direction:column;align-items:center;
  gap:12px;padding:8px 0;
}
.ethics-lock-msg{
  display:flex;align-items:center;gap:8px;
  font-size:12px;color:var(--mid);
  padding:10px 16px;
  background:rgba(0,33,71,.04);
  border:1px solid rgba(0,33,71,.08);
  border-radius:20px;
}
.ethics-lock-msg.unlocked{
  background:rgba(25,135,84,.07);
  border-color:rgba(25,135,84,.2);
  color:#146c43;
}
.btn-review-submit{
  display:inline-flex;align-items:center;gap:12px;
  padding:16px 52px;
  background:var(--gold);color:var(--navy);
  font-family:'DM Sans',sans-serif;
  font-size:14px;font-weight:700;
  letter-spacing:1px;text-transform:uppercase;
  border:none;border-radius:var(--radius);
  cursor:pointer;
  transition:all var(--trans);
  box-shadow:0 4px 20px rgba(212,175,55,.3);
}
.btn-review-submit:hover{
  background:var(--gold-l);
  transform:translateY(-3px);
  box-shadow:0 10px 36px rgba(212,175,55,.4);
}
.btn-review-submit:disabled{
  background:rgba(212,175,55,.35);
  cursor:not-allowed;transform:none;box-shadow:none;
}
.btn-review-submit svg{width:20px;height:20px;}

/* ── MODAL ───────────────────────────────────────────── */
.modal-overlay{
  display:none;position:fixed;inset:0;z-index:9999;
  background:rgba(0,33,71,.82);backdrop-filter:blur(6px);
  align-items:center;justify-content:center;
}
.modal-overlay.show{display:flex;animation:fadeIn .3s ease;}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.modal-box{
  background:var(--white);border-radius:8px;
  padding:52px 44px;max-width:480px;width:90%;
  text-align:center;
  animation:modalPop .4s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes modalPop{from{transform:scale(.85);opacity:0}to{transform:scale(1);opacity:1}}
.modal-icon{font-size:60px;margin-bottom:16px;}
.modal-box h2{font-size:28px;color:var(--navy);margin-bottom:10px;}
.modal-box p{font-size:14px;color:var(--mid);line-height:1.7;margin-bottom:20px;}
.modal-ref{
  padding:10px 22px;
  background:rgba(212,175,55,.1);
  border:1px solid rgba(212,175,55,.3);
  border-radius:4px;
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:700;color:var(--navy);
  letter-spacing:2px;display:inline-block;margin-bottom:24px;
}
.btn-done{
  padding:12px 36px;
  background:var(--navy);color:var(--white);
  border:none;border-radius:var(--radius);
  font-size:13px;font-weight:600;letter-spacing:.5px;
  cursor:pointer;transition:var(--trans);
}
.btn-done:hover{background:var(--navy-l);}

/* ── FOOTER ──────────────────────────────────────────── */
.page-footer{
  background:var(--navy);
  padding:22px 40px;
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:12px;
  font-size:12px;color:rgba(255,255,255,.4);
  border-top:2px solid var(--gold);
}
.page-footer a{color:rgba(255,255,255,.4);text-decoration:none;transition:var(--trans);}
.page-footer a:hover{color:var(--gold);}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media(max-width:640px){
  .topbar{padding:0 16px;}
  .page-hero{padding:32px 16px 28px;}
  .main-wrap{padding:20px 14px 60px;}
  .ms-grid{grid-template-columns:1fr;}
  .rec-grid{grid-template-columns:1fr;}
  .hero-inner{flex-direction:column;}
  .hero-meta{flex-direction:row;flex-wrap:wrap;}
  .topbar-right .secure-badge{display:none;}
}
</style>
</head>
<body>

<!-- TOP BAR -->
<header class="topbar">
  <a href="#" class="topbar-brand">
    <div class="brand-seal">B</div>
    <div class="brand-text">
      <span class="b1">BJIKS</span>
      <span class="b2">Academic Journal</span>
    </div>
  </a>
  <div class="topbar-right">
    <div class="secure-badge">
      <div class="secure-dot"></div>
      Secure Session
    </div>
    <div class="reviewer-chip">
      <div class="avatar-sm">R</div>
      Reviewer Portal
    </div>
  </div>
</header>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-eyebrow">Double-Blind Review</div>
      <h1>Peer Reviewer <em>Evaluation</em> Portal</h1>
      <p class="sub">This is a private, secure interface for invited reviewers only. Your identity is protected throughout the review process.</p>
    </div>
    <div class="hero-meta">
      <div class="meta-pill">
        <span class="ml">Manuscript ID</span>
        <span class="mv" id="displayArticleId">BJIKS-2025-0148</span>
      </div>
      <div class="meta-pill">
        <span class="ml">Review Deadline</span>
        <span class="mv" id="displayDeadline">—</span>
      </div>
    </div>
  </div>
</div>

<!-- FORM -->
<div class="main-wrap">
<form id="reviewerForm" novalidate>

  <!-- ETHICS & DISCLOSURE -->
  <div class="sec-card">
    <div class="sec-header">
      <div class="sec-header-left">
        <div class="sec-tag">⚖</div>
        <div>
          <div class="sec-title">Reviewer Ethics &amp; Conflict of Interest Disclosure</div>
          <div class="sec-subtitle">Must be completed to unlock the Submit button</div>
        </div>
      </div>
      <span class="sec-badge badge-required">Required</span>
    </div>
    <div class="sec-body">
      <div class="ethics-notice">
        <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
          <circle cx="7.5" cy="7.5" r="6.5" stroke="#b8960c" stroke-width="1.3"/>
          <path d="M7.5 4.5V8M7.5 10.5v.1" stroke="#b8960c" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        Before proceeding, please affirm all five declarations. Submission is disabled until all are confirmed.
      </div>
      <div class="cb-list" id="ethicsCbs">
        <label class="cb-card">
          <input type="checkbox" onchange="toggleCb(this);checkReviewerReady()"/>
          <div class="cb-card-text">
            <span class="cb-title">No Conflict of Interest</span>
            <span class="cb-desc">I declare no personal, professional, or financial connection to the author(s) and no competing interest that would bias my evaluation.</span>
          </div>
        </label>
        <label class="cb-card">
          <input type="checkbox" onchange="toggleCb(this);checkReviewerReady()"/>
          <div class="cb-card-text">
            <span class="cb-title">Subject Expertise</span>
            <span class="cb-desc">I confirm I possess the necessary subject-matter expertise to evaluate this manuscript, including relevant sociological theories and methodological approaches.</span>
          </div>
        </label>
        <label class="cb-card">
          <input type="checkbox" onchange="toggleCb(this);checkReviewerReady()"/>
          <div class="cb-card-text">
            <span class="cb-title">Confidentiality</span>
            <span class="cb-desc">I agree to maintain strict confidentiality. I will not share, distribute, or use the unpublished data or ideas herein for any purpose.</span>
          </div>
        </label>
        <label class="cb-card">
          <input type="checkbox" onchange="toggleCb(this);checkReviewerReady()"/>
          <div class="cb-card-text">
            <span class="cb-title">Objectivity</span>
            <span class="cb-desc">My evaluation is based solely on scholarly merit and methodological rigor, free from bias regarding the author's identity, affiliation, or perspective.</span>
          </div>
        </label>
        <label class="cb-card">
          <input type="checkbox" onchange="toggleCb(this);checkReviewerReady()"/>
          <div class="cb-card-text">
            <span class="cb-title">Timeliness</span>
            <span class="cb-desc">I acknowledge I am providing feedback in accordance with BJIKS standards of promptness and professional integrity.</span>
          </div>
        </label>
      </div>
    </div>
  </div>

  <!-- PART A: MANUSCRIPT SUMMARY -->
  <div class="sec-card">
    <div class="sec-header">
      <div class="sec-header-left">
        <div class="sec-tag">A</div>
        <div>
          <div class="sec-title">Manuscript Summary</div>
          <div class="sec-subtitle">View-only — provided by the editorial office</div>
        </div>
      </div>
      <span class="sec-badge badge-blind">Double-Blind</span>
    </div>
    <div class="sec-body">
      <div class="ms-grid">
        <div class="ms-field">
          <span class="lbl">Article ID</span>
          <span class="val">BJIKS-2025-0148</span>
        </div>
        <div class="ms-field">
          <span class="lbl">Submission Date</span>
          <span class="val">24 March 2025</span>
        </div>
        <div class="ms-field">
          <span class="lbl">Title of Article</span>
          <span class="val">Indigenous Knowledge Systems and Community-Led Climate Adaptation in Telangana</span>
        </div>
        <div class="ms-field">
          <span class="lbl">Type</span>
          <span class="val">Research Article</span>
        </div>
        <div class="ms-field">
          <span class="lbl">Author Name(s)</span>
          <span class="val blinded">Hidden — Double-Blind Review</span>
        </div>
        <div class="ms-field">
          <span class="lbl">Affiliations</span>
          <span class="val blinded">Hidden — Double-Blind Review</span>
        </div>
      </div>

      <div class="ms-abstract">
        <span class="abs-label">Abstract</span>
        This study investigates how indigenous knowledge systems among tribal communities in Telangana inform and influence local climate adaptation strategies. Using a mixed-methods approach combining ethnographic fieldwork with quantitative ecological surveys (n=240), the research identifies seven distinct adaptation mechanisms rooted in traditional agricultural and water-management practices. Findings suggest that integrating IKS frameworks with formal climate policy can significantly improve community resilience, with a 34% improvement in crop yield stability observed in intervention villages. The study contributes to the growing literature on biocultural diversity and calls for formal recognition of IKS in state-level climate adaptation plans.
      </div>

      <a href="#" class="download-btn" onclick="return false;" title="Download manuscript PDF">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
        </svg>
        Download Manuscript PDF for Review
      </a>
    </div>
  </div>

  <!-- PART B: REVIEWER FEEDBACK -->
  <div class="sec-card">
    <div class="sec-header">
      <div class="sec-header-left">
        <div class="sec-tag">B</div>
        <div>
          <div class="sec-title">Reviewer Feedback</div>
          <div class="sec-subtitle">Provide your detailed scholarly assessment</div>
        </div>
      </div>
      <span class="sec-badge badge-private">Private</span>
    </div>
    <div class="sec-body">
      <div class="form-group">
        <label class="form-label">Reviewer Comments for the Editor <span class="req">*</span></label>
        <textarea class="form-control" id="editorComments" rows="6"
                  placeholder="Confidential notes visible only to the Editor-in-Chief — your honest professional assessment, concerns about scope, methodological issues, etc."
                  required oninput="checkReviewerReady()"></textarea>
        <div class="private-note">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
            <rect x="1" y="5" width="11" height="8" rx="1.5" stroke="#dc3545" stroke-width="1.2"/>
            <path d="M4 5V4a2.5 2.5 0 015 0v1" stroke="#dc3545" stroke-width="1.2"/>
          </svg>
          Only the Editor-in-Chief will see these comments. Not shared with the author.
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Reviewer Comments for the Author <span class="req">*</span></label>
        <textarea class="form-control" id="authorComments" rows="6"
                  placeholder="Constructive, actionable feedback that will be forwarded to the author — be specific, scholarly, and fair. Your identity remains protected."
                  required oninput="checkReviewerReady()"></textarea>
        <div class="private-note" style="color:var(--mid);">
          <svg width="13" height="13" viewBox="0 0 13 13" fill="none">
            <circle cx="6.5" cy="6.5" r="5.5" stroke="var(--mid)" stroke-width="1.2"/>
            <path d="M6.5 4v3.5M6.5 9v.1" stroke="var(--mid)" stroke-width="1.3" stroke-linecap="round"/>
          </svg>
          Your identity remains blinded. Author cannot identify the reviewer.
        </div>
      </div>
    </div>
  </div>

  <!-- PART C: RECOMMENDATION -->
  <div class="sec-card">
    <div class="sec-header">
      <div class="sec-header-left">
        <div class="sec-tag">C</div>
        <div>
          <div class="sec-title">Final Recommendation</div>
          <div class="sec-subtitle">Select your editorial decision</div>
        </div>
      </div>
    </div>
    <div class="sec-body">
      <p style="font-size:13px;color:var(--mid);margin-bottom:18px;line-height:1.6;">
        Please select the recommendation that most accurately reflects your scholarly assessment of this manuscript's fitness for publication in BJIKS.
      </p>
      <div class="rec-grid">
        <div class="rec-opt accept" onclick="selectRec(this,'accept')">
          <input type="radio" name="recommendation" value="accept"/>
          <span class="rec-title">✓ Accept</span>
          <p class="rec-desc">The manuscript is ready for publication without further revision.</p>
        </div>
        <div class="rec-opt minor" onclick="selectRec(this,'minor')">
          <input type="radio" name="recommendation" value="minor"/>
          <span class="rec-title">✎ Minor Revision</span>
          <p class="rec-desc">Small corrections to text, citations, or formatting needed.</p>
        </div>
        <div class="rec-opt major" onclick="selectRec(this,'major')">
          <input type="radio" name="recommendation" value="major"/>
          <span class="rec-title">⚡ Major Revision</span>
          <p class="rec-desc">Significant rework required; a second review will follow.</p>
        </div>
        <div class="rec-opt reject" onclick="selectRec(this,'reject')">
          <input type="radio" name="recommendation" value="reject"/>
          <span class="rec-title">✕ Reject</span>
          <p class="rec-desc">Not suitable for BJIKS or fundamentally flawed in method/scope.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- SUBMIT -->
  <div class="reviewer-submit">
    <div class="ethics-lock-msg" id="lockMsg">
      Complete all ethics declarations to unlock submission
    </div>
    <button type="submit" class="btn-review-submit" id="reviewSubmitBtn" disabled>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z"/>
      </svg>
      Submit Final Evaluation
    </button>
    <p style="font-size:12px;color:var(--mid);text-align:center;max-width:420px;line-height:1.6;">
      By submitting you confirm all ethics declarations and the accuracy of your evaluation. This action cannot be undone.
    </p>
  </div>

</form>
</div>

<!-- SUCCESS MODAL -->
<div class="modal-overlay" id="reviewModal">
  <div class="modal-box">
    <div class="modal-icon">✅</div>
    <h2>Evaluation Submitted</h2>
    <p>Thank you for your scholarly contribution. Your evaluation has been securely transmitted to the Editor-in-Chief. Your identity remains protected throughout the editorial process.</p>
    <div class="modal-ref" id="evalRef">REV-2025-0000</div>
    <p style="font-size:12px;color:var(--mid);margin-bottom:24px;">
      The editorial office will process your recommendation and notify you of the final decision. Save your reference number for correspondence.
    </p>
    <button class="btn-done" onclick="closeReviewModal()">✓ &nbsp; Done</button>
  </div>
</div>

<!-- FOOTER -->
<footer class="page-footer">
  <span>© 2025 BJIKS — Confidential Reviewer Interface. Unauthorized access is prohibited.</span>
  <div style="display:flex;gap:20px;">
    <a href="#">Reviewer Guidelines</a>
    <a href="#">BJIKS Ethics Policy</a>
    <a href="#">Contact EIC</a>
  </div>
</footer>

<script>
/* ── DEADLINE ────────────────────────────────────────── */
const deadline = new Date();
deadline.setDate(deadline.getDate() + 14);
document.getElementById('displayDeadline').textContent =
  deadline.toLocaleDateString('en-IN',{day:'numeric',month:'short',year:'numeric'});

/* ── CHECKBOX TOGGLE ─────────────────────────────────── */
function toggleCb(inp){
  inp.closest('.cb-card').classList.toggle('checked', inp.checked);
}

/* ── RECOMMENDATION ──────────────────────────────────── */
function selectRec(el, val){
  document.querySelectorAll('.rec-opt').forEach(o=>{
    o.classList.remove('selected');
    o.querySelector('input').checked = false;
  });
  el.classList.add('selected');
  el.querySelector('input').checked = true;
  checkReviewerReady();
}

/* ── ENABLE/DISABLE SUBMIT ───────────────────────────── */
const ETHICS_COUNT = 5;
function checkReviewerReady(){
  const ethicsOk   = document.querySelectorAll('#ethicsCbs input:checked').length === ETHICS_COUNT;
  const editorOk   = document.getElementById('editorComments').value.trim().length > 20;
  const authorOk   = document.getElementById('authorComments').value.trim().length > 20;
  const recOk      = document.querySelector('input[name="recommendation"]:checked') !== null;

  const allOk = ethicsOk && editorOk && authorOk && recOk;
  document.getElementById('reviewSubmitBtn').disabled = !allOk;

  const lockMsg = document.getElementById('lockMsg');
  if(allOk){
    lockMsg.innerHTML = '🔓 All requirements met — ready to submit';
    lockMsg.classList.add('unlocked');
  } else if(ethicsOk){
    lockMsg.innerHTML = '⚠ Complete feedback and recommendation to submit';
    lockMsg.classList.remove('unlocked');
  } else {
    lockMsg.innerHTML = '🔒 Complete all ethics declarations to unlock submission';
    lockMsg.classList.remove('unlocked');
  }
}

/* ── SUBMIT ──────────────────────────────────────────── */
document.getElementById('reviewerForm').addEventListener('submit', function(e){
  e.preventDefault();
  const ref = 'REV-' + new Date().getFullYear() + '-' +
              String(Math.floor(1000 + Math.random()*9000));
  document.getElementById('evalRef').textContent = ref;
  document.getElementById('reviewModal').classList.add('show');
});

function closeReviewModal(){
  document.getElementById('reviewModal').classList.remove('show');
  document.getElementById('reviewerForm').reset();
  document.querySelectorAll('.cb-card').forEach(c=>c.classList.remove('checked'));
  document.querySelectorAll('.rec-opt').forEach(o=>o.classList.remove('selected'));
  document.getElementById('reviewSubmitBtn').disabled = true;
  checkReviewerReady();
}
</script>
</body>
</html>