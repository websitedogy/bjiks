<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Author Manuscript Submission – BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
/* ── TOKENS ──────────────────────────────────────────── */
:root {
  --navy:    #002147;
  --navy-m:  #0a2d5e;
  --navy-l:  #163a70;
  --gold:    #D4AF37;
  --gold-l:  #e8cb5e;
  --gold-d:  #b8960c;
  --cream:   #faf8f3;
  --off:     #f0ebe0;
  --mid:     #6b7a8d;
  --white:   #ffffff;
  --radius:  5px;
  --trans:   0.28s cubic-bezier(.4,0,.2,1);
  --shadow:  0 4px 24px rgba(0,33,71,.10);
}

/* ── RESET ───────────────────────────────────────────── */
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:'DM Sans',sans-serif;
  background:var(--cream);
  color:var(--navy);
  min-height:100vh;
  overflow-x:hidden;
}
h1,h2,h3,h4,h5{font-family:'Cormorant Garamond',serif;}

/* ── TOP MASTHEAD ────────────────────────────────────── */
.masthead{
  background:var(--navy);
  padding:0 40px;
  display:flex;align-items:center;justify-content:space-between;
  height:68px;
  border-bottom:3px solid var(--gold);
  position:sticky;top:0;z-index:100;
  box-shadow:0 2px 20px rgba(0,0,0,.35);
}
.masthead-brand{display:flex;align-items:center;gap:14px;text-decoration:none;}
.brand-seal{
  width:42px;height:42px;border-radius:3px;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cormorant Garamond',serif;
  font-size:20px;font-weight:700;color:var(--navy);
  flex-shrink:0;
}
.brand-text{display:flex;flex-direction:column;}
.brand-text .b1{
  font-family:'Cormorant Garamond',serif;
  font-size:16px;font-weight:700;color:var(--white);line-height:1;
}
.brand-text .b2{font-size:9px;letter-spacing:2.5px;color:var(--gold);text-transform:uppercase;}
.masthead-badge{
  font-size:11px;font-weight:600;letter-spacing:1px;
  padding:6px 14px;border-radius:20px;
  background:rgba(212,175,55,.15);
  border:1px solid rgba(212,175,55,.35);
  color:var(--gold);text-transform:uppercase;
}

/* ── PAGE HERO ───────────────────────────────────────── */
.page-hero{
  background:linear-gradient(135deg,var(--navy) 0%,var(--navy-l) 100%);
  padding:52px 40px 48px;
  position:relative;overflow:hidden;
}
.page-hero::before{
  content:'';position:absolute;
  top:-80px;right:-80px;
  width:300px;height:300px;border-radius:50%;
  background:radial-gradient(circle,rgba(212,175,55,.12),transparent 70%);
}
.page-hero::after{
  content:'';position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(212,175,55,.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(212,175,55,.04) 1px,transparent 1px);
  background-size:48px 48px;
}
.page-hero-inner{position:relative;z-index:1;max-width:860px;margin:0 auto;}
.hero-eyebrow{
  font-size:10px;font-weight:600;letter-spacing:4px;
  text-transform:uppercase;color:var(--gold);
  display:flex;align-items:center;gap:10px;margin-bottom:14px;
}
.hero-eyebrow::before{content:'';width:28px;height:1px;background:var(--gold);}
.page-hero h1{
  font-size:clamp(26px,4vw,48px);font-weight:600;
  color:var(--white);line-height:1.15;margin-bottom:10px;
}
.page-hero h1 em{font-style:italic;color:var(--gold);}
.page-hero p{
  font-size:15px;font-weight:300;color:rgba(255,255,255,.6);
  max-width:520px;line-height:1.7;
}
/* Step progress bar */
.step-progress{
  display:flex;align-items:center;gap:0;
  margin-top:36px;
}
.sp-item{
  display:flex;align-items:center;gap:0;
  flex:1;position:relative;
}
.sp-item:last-child .sp-line{display:none;}
.sp-dot{
  width:32px;height:32px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  font-size:12px;font-weight:700;
  background:rgba(255,255,255,.1);
  border:2px solid rgba(255,255,255,.25);
  color:rgba(255,255,255,.5);
  flex-shrink:0;
  transition:var(--trans);
  position:relative;z-index:1;
}
.sp-dot.active{background:var(--gold);border-color:var(--gold);color:var(--navy);}
.sp-dot.done{background:rgba(212,175,55,.3);border-color:var(--gold);color:var(--gold);}
.sp-label{
  font-size:10px;font-weight:600;letter-spacing:.5px;
  color:rgba(255,255,255,.4);margin-left:10px;
  text-transform:uppercase;white-space:nowrap;
}
.sp-dot.active + .sp-label{color:var(--gold);}
.sp-line{
  flex:1;height:1px;
  background:rgba(255,255,255,.15);
  margin:0 8px;
}

/* ── MAIN WRAPPER ────────────────────────────────────── */
.main-wrap{max-width:860px;margin:0 auto;padding:40px 20px 80px;}

/* ── STEP CARD ───────────────────────────────────────── */
.step-card{
  background:var(--white);
  border-radius:6px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  margin-bottom:28px;
  overflow:hidden;
  transition:box-shadow var(--trans);
}
.step-card:hover{box-shadow:0 8px 40px rgba(0,33,71,.14);}
.step-card-header{
  padding:18px 28px;
  background:var(--navy);
  display:flex;align-items:center;gap:14px;
}
.step-num{
  width:34px;height:34px;border-radius:50%;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cormorant Garamond',serif;
  font-size:16px;font-weight:700;color:var(--navy);
  flex-shrink:0;
}
.step-title{
  font-family:'Cormorant Garamond',serif;
  font-size:19px;font-weight:600;color:var(--white);
}
.step-subtitle{font-size:12px;color:rgba(255,255,255,.45);margin-top:1px;}
.step-card-body{padding:28px 28px 24px;}

/* ── FORM ELEMENTS ───────────────────────────────────── */
.form-label{
  display:block;font-size:11px;font-weight:600;
  letter-spacing:1.5px;text-transform:uppercase;
  color:var(--navy);margin-bottom:7px;
}
.req{color:var(--gold);}
.form-control,.form-select{
  width:100%;padding:12px 14px;
  border:1.5px solid rgba(0,33,71,.14);
  border-radius:var(--radius);
  font-family:'DM Sans',sans-serif;
  font-size:14px;color:var(--navy);
  background:var(--cream);
  transition:border-color var(--trans),box-shadow var(--trans);
  outline:none;appearance:none;
}
.form-control:focus,.form-select:focus{
  border-color:var(--gold);
  box-shadow:0 0 0 3px rgba(212,175,55,.12);
  background:var(--white);
}
.form-control::placeholder{color:rgba(0,33,71,.3);}
textarea.form-control{resize:vertical;min-height:110px;}
.word-count{
  font-size:11px;color:var(--mid);
  text-align:right;margin-top:4px;
}
.word-count span{font-weight:600;color:var(--navy);}

/* Custom select arrow */
.form-select{
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath fill='%23002147' d='M1 1l5 5 5-5'/%3E%3C/svg%3E");
  background-repeat:no-repeat;
  background-position:right 14px center;
  padding-right:36px;cursor:pointer;
}
.form-select option{background:var(--white);color:var(--navy);}

/* ── CHECKBOX CARDS ──────────────────────────────────── */
.checkbox-list{display:flex;flex-direction:column;gap:10px;}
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
.cb-card.checked{border-color:var(--gold);background:rgba(212,175,55,.06);}
.cb-card input[type="checkbox"]{
  width:17px;height:17px;flex-shrink:0;
  accent-color:var(--gold);cursor:pointer;
  margin-top:1px;
}
.cb-card-label{
  font-size:13.5px;color:var(--navy);line-height:1.5;
}
.cb-card-label strong{font-weight:600;}

/* Compliance alert */
.compliance-note{
  display:flex;align-items:flex-start;gap:10px;
  padding:12px 16px;
  background:rgba(212,175,55,.08);
  border:1px solid rgba(212,175,55,.25);
  border-radius:var(--radius);
  margin-bottom:16px;
  font-size:12px;color:#7a6010;
  line-height:1.5;
}
.compliance-note svg{flex-shrink:0;margin-top:1px;}

/* ── FILE UPLOAD ─────────────────────────────────────── */
.file-drop{
  border:2px dashed rgba(0,33,71,.18);
  border-radius:var(--radius);
  padding:28px 20px;
  text-align:center;
  cursor:pointer;
  transition:border-color var(--trans),background var(--trans);
  background:var(--cream);
  position:relative;
}
.file-drop:hover,.file-drop.dragover{
  border-color:var(--gold);
  background:rgba(212,175,55,.04);
}
.file-drop input[type="file"]{
  position:absolute;inset:0;opacity:0;cursor:pointer;
}
.file-icon{font-size:28px;margin-bottom:8px;display:block;}
.file-drop p{font-size:14px;color:var(--mid);}
.file-drop small{font-size:11px;color:rgba(0,33,71,.35);}
.file-preview{
  margin-top:10px;padding:10px 14px;
  background:rgba(212,175,55,.1);
  border:1px solid rgba(212,175,55,.3);
  border-radius:4px;
  display:none;align-items:center;gap:10px;
  font-size:13px;color:var(--navy);
}
.file-preview.show{display:flex;}
.file-preview .remove{
  margin-left:auto;background:none;border:none;
  cursor:pointer;font-size:18px;color:var(--mid);
  line-height:1;transition:color var(--trans);
}
.file-preview .remove:hover{color:#dc3545;}

/* ── ROW GRID ────────────────────────────────────────── */
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
.form-group{margin-bottom:20px;}
.form-group:last-child{margin-bottom:0;}

/* ── SUBMIT BUTTON ───────────────────────────────────── */
.submit-wrap{
  text-align:center;
  padding:8px 0 0;
}
.btn-submit{
  display:inline-flex;align-items:center;gap:12px;
  padding:16px 48px;
  background:var(--gold);color:var(--navy);
  font-family:'DM Sans',sans-serif;
  font-size:14px;font-weight:700;
  letter-spacing:1px;text-transform:uppercase;
  border:none;border-radius:var(--radius);
  cursor:pointer;
  transition:all var(--trans);
  box-shadow:0 4px 20px rgba(212,175,55,.3);
}
.btn-submit:hover{
  background:var(--gold-l);
  transform:translateY(-3px);
  box-shadow:0 10px 36px rgba(212,175,55,.4);
}
.btn-submit:disabled{
  background:rgba(212,175,55,.4);
  cursor:not-allowed;transform:none;
  box-shadow:none;
}
.btn-submit svg{width:20px;height:20px;}
.submit-note{
  font-size:12px;color:var(--mid);margin-top:12px;
  line-height:1.5;
}

/* ── SUCCESS MODAL ───────────────────────────────────── */
.modal-overlay{
  display:none;position:fixed;inset:0;z-index:9999;
  background:rgba(0,33,71,.8);backdrop-filter:blur(6px);
  align-items:center;justify-content:center;
}
.modal-overlay.show{display:flex;animation:fadeIn .3s ease;}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
.modal-box{
  background:var(--white);border-radius:8px;
  padding:56px 48px;max-width:500px;width:90%;
  text-align:center;
  animation:modalPop .4s cubic-bezier(.34,1.56,.64,1) both;
}
@keyframes modalPop{from{transform:scale(.85);opacity:0}to{transform:scale(1);opacity:1}}
.modal-icon{font-size:64px;margin-bottom:16px;}
.modal-box h2{
  font-size:30px;color:var(--navy);margin-bottom:10px;
}
.modal-box p{font-size:15px;color:var(--mid);line-height:1.7;margin-bottom:24px;}
.modal-id{
  padding:12px 24px;
  background:rgba(212,175,55,.1);
  border:1px solid rgba(212,175,55,.3);
  border-radius:4px;
  font-family:'Cormorant Garamond',serif;
  font-size:20px;font-weight:700;color:var(--navy);
  letter-spacing:2px;display:inline-block;margin-bottom:24px;
}
.btn-close-modal{
  display:inline-flex;align-items:center;gap:8px;
  padding:12px 32px;
  background:var(--navy);color:var(--white);
  border:none;border-radius:var(--radius);
  font-size:13px;font-weight:600;letter-spacing:.5px;
  cursor:pointer;transition:var(--trans);
}
.btn-close-modal:hover{background:var(--navy-l);}

/* ── FOOTER ──────────────────────────────────────────── */
.page-footer{
  background:var(--navy);
  padding:24px 40px;
  display:flex;align-items:center;justify-content:space-between;
  flex-wrap:wrap;gap:12px;
  font-size:12px;color:rgba(255,255,255,.4);
  border-top:2px solid var(--gold);
}
.page-footer a{color:rgba(255,255,255,.4);text-decoration:none;transition:var(--trans);}
.page-footer a:hover{color:var(--gold);}

/* ── ANIMATIONS ──────────────────────────────────────── */
.step-card{
  opacity:0;transform:translateY(24px);
  animation:cardIn .5s ease both;
}
.step-card:nth-child(1){animation-delay:.05s;}
.step-card:nth-child(2){animation-delay:.12s;}
.step-card:nth-child(3){animation-delay:.19s;}
.step-card:nth-child(4){animation-delay:.26s;}
.submit-area{opacity:0;transform:translateY(20px);animation:cardIn .5s .32s ease both;}
@keyframes cardIn{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:translateY(0)}}

/* ── RESPONSIVE ──────────────────────────────────────── */
@media(max-width:640px){
  .masthead{padding:0 20px;}
  .page-hero{padding:36px 20px 32px;}
  .main-wrap{padding:24px 16px 60px;}
  .step-card-body{padding:20px 18px 18px;}
  .form-row{grid-template-columns:1fr;}
  .step-progress{display:none;}
  .sp-label{display:none;}
}
</style>
</head>
<body>

<!-- MASTHEAD -->
<header class="masthead">
  <a href="#" class="masthead-brand">
    <div class="brand-seal">B</div>
    <div class="brand-text">
      <span class="b1">BJIKS</span>
      <span class="b2">Academic Journal</span>
    </div>
  </a>
  <div class="masthead-badge">Author Portal</div>
</header>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow">Manuscript Submission</div>
    <h1>Author <em>Submission</em> Portal</h1>
    <p>Submit your research for double-blind peer review. Complete all four steps carefully before submitting your manuscript.</p>

    <!-- Step Progress -->
    <div class="step-progress">
      <div class="sp-item">
        <div class="sp-dot done">✓</div>
        <span class="sp-label">Classification</span>
        <div class="sp-line"></div>
      </div>
      <div class="sp-item">
        <div class="sp-dot active">2</div>
        <span class="sp-label">Compliance</span>
        <div class="sp-line"></div>
      </div>
      <div class="sp-item">
        <div class="sp-dot">3</div>
        <span class="sp-label">Metadata</span>
        <div class="sp-line"></div>
      </div>
      <div class="sp-item">
        <div class="sp-dot">4</div>
        <span class="sp-label">Upload</span>
        <div class="sp-line"></div>
      </div>
    </div>
  </div>
</div>

<!-- MAIN FORM -->
<div class="main-wrap">
<form id="authorForm" novalidate>

  <!-- STEP 1: CLASSIFICATION -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">1</div>
      <div>
        <div class="step-title">Article Classification</div>
        <div class="step-subtitle">Select the type of article you are submitting</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="form-group">
        <label class="form-label">Type of Article <span class="req">*</span></label>
        <select class="form-select" id="articleType" required>
          <option value="" disabled selected>— Select article type —</option>
          <option value="research">Research Article</option>
          <option value="review">Review Article</option>
          <option value="case">Case Studies</option>
          <option value="short">Short Communication</option>
          <option value="resubmit">Re-Submission (Requires previous Manuscript ID)</option>
        </select>
      </div>
      <!-- Re-submission ID (shown conditionally) -->
      <div class="form-group" id="prevIdWrap" style="display:none;">
        <label class="form-label">Previous Manuscript ID <span class="req">*</span></label>
        <input type="text" class="form-control" id="prevManuscriptId"
               placeholder="e.g. BJIKS-2024-0042" />
      </div>
    </div>
  </div>

  <!-- STEP 2: COMPLIANCE -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">2</div>
      <div>
        <div class="step-title">Ethical &amp; Technical Compliance</div>
        <div class="step-subtitle">All boxes must be checked to proceed</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="compliance-note">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
          <circle cx="8" cy="8" r="7" stroke="#b8960c" stroke-width="1.5"/>
          <path d="M8 5v4M8 11v.5" stroke="#b8960c" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <span>Required declarations before submission. The Submit button will remain disabled until all conditions are affirmed.</span>
      </div>
      <div class="checkbox-list">
        <label class="cb-card compliance-cb">
          <input type="checkbox" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I confirm that this manuscript is <strong>original</strong> and has not been published elsewhere.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I have obtained <strong>informed consent</strong> from all indigenous participants/communities involved.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">The manuscript is formatted according to the <strong>BJIKS Master LaTeX/Word Blueprint</strong>.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">All author identities have been <strong>removed</strong> from the "Article Body File" for double-blind review.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I agree to the <strong>BJIKS Open Access (CC BY 4.0)</strong> copyright terms.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I declare that there are <strong>no competing financial or professional interests</strong>.</span>
        </label>
      </div>
    </div>
  </div>

  <!-- STEP 3: METADATA -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">3</div>
      <div>
        <div class="step-title">Metadata Entry</div>
        <div class="step-subtitle">Provide details about your article</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="form-group">
        <label class="form-label">Article Title <span class="req">*</span></label>
        <input type="text" class="form-control" id="articleTitle"
               placeholder="Enter the full title of your manuscript" required/>
      </div>

      <div class="form-group">
        <label class="form-label">Abstract <span class="req">*</span> <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Max 250 words)</span></label>
        <textarea class="form-control" id="abstractText" rows="6"
                  placeholder="Provide a concise summary of your research — background, methods, results, and conclusion..." required
                  oninput="countWords(this,'abstractCount',250)"></textarea>
        <div class="word-count">Words: <span id="abstractCount">0</span> / 250</div>
      </div>

      <div class="form-group">
        <label class="form-label">Keywords <span class="req">*</span> <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Separate by commas)</span></label>
        <input type="text" class="form-control" id="keywords"
               placeholder="e.g. social sciences, qualitative research, policy analysis" required/>
      </div>

      <div class="form-group">
        <label class="form-label">Comments to the Editor <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <textarea class="form-control" id="editorComments" rows="4"
                  placeholder="Any confidential notes for the Editor-in-Chief..."></textarea>
      </div>
    </div>
  </div>

  <!-- STEP 4: FILE UPLOAD -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">4</div>
      <div>
        <div class="step-title">File Upload</div>
        <div class="step-subtitle">Upload your manuscript and any supplementary files</div>
      </div>
    </div>
    <div class="step-card-body">

      <div class="form-group">
        <label class="form-label">Upload Manuscript File <span class="req">*</span></label>
        <div class="file-drop" id="msDrop" onclick="document.getElementById('msFile').click()">
          <input type="file" id="msFile" accept=".pdf,.docx,.tex" onchange="handleFile(this,'msPreview','msFileName')"/>
          <span class="file-icon">📄</span>
          <p>Click or drag &amp; drop your manuscript</p>
          <small>Accepted: .pdf, .docx, .tex — Max 20 MB</small>
        </div>
        <div class="file-preview" id="msPreview">
          <span>📄</span>
          <span id="msFileName"></span>
          <button type="button" class="remove" onclick="removeFile('msFile','msPreview')">×</button>
        </div>
      </div>

      <div class="form-group" style="margin-bottom:0;">
        <label class="form-label">Upload Supplementary Data <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <div class="file-drop" id="suppDrop" onclick="document.getElementById('suppFile').click()">
          <input type="file" id="suppFile" accept=".pdf,.docx,.xlsx,.csv,.zip,.jpg,.png"
                 onchange="handleFile(this,'suppPreview','suppFileName')"/>
          <span class="file-icon">📎</span>
          <p>Click or drag &amp; drop supplementary data</p>
          <small>SPSS tables, high-res images, datasets — Max 50 MB</small>
        </div>
        <div class="file-preview" id="suppPreview">
          <span>📎</span>
          <span id="suppFileName"></span>
          <button type="button" class="remove" onclick="removeFile('suppFile','suppPreview')">×</button>
        </div>
      </div>

    </div>
  </div>

  <!-- SUBMIT -->
  <div class="submit-area">
    <div class="submit-wrap">
      <button type="submit" class="btn-submit" id="submitBtn" disabled>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z"/>
        </svg>
        Submit Manuscript
      </button>
      <p class="submit-note">
        By submitting you affirm all compliance declarations above.<br/>
        You will receive an automated acknowledgement with your Manuscript ID.
      </p>
    </div>
  </div>

</form>
</div>

<!-- SUCCESS MODAL -->
<div class="modal-overlay" id="successModal">
  <div class="modal-box">
    <div class="modal-icon">🎓</div>
    <h2>Submission Received</h2>
    <p>Your manuscript has been successfully submitted for double-blind peer review. Please save your Manuscript ID for future correspondence.</p>
    <div class="modal-id" id="generatedId">BJIKS-2025-0000</div>
    <p style="font-size:13px;color:var(--mid);margin-bottom:24px;">
      The editorial office will contact you within <strong>5 working days</strong> with the reviewer assignment status.
    </p>
    <button class="btn-close-modal" onclick="closeModal()">
      ✓ &nbsp; Done
    </button>
  </div>
</div>

<!-- FOOTER -->
<footer class="page-footer">
  <span>© 2025 BJIKS — Bharat Journal of Indigenous Knowledge &amp; Social Sciences</span>
  <div style="display:flex;gap:20px;">
    <a href="#">Author Guidelines</a>
    <a href="#">Editorial Policy</a>
    <a href="#">Contact EIC</a>
  </div>
</footer>

<script>
/* ── COMPLIANCE CHECK ────────────────────────────────── */
const TOTAL_COMPLIANCE = 6;
function toggleCb(inp){
  inp.closest('.cb-card').classList.toggle('checked', inp.checked);
}
function checkCompliance(){
  const checked = document.querySelectorAll('.compliance-cb input:checked').length;
  const allGood = (checked === TOTAL_COMPLIANCE)
                && document.getElementById('articleType').value !== ''
                && document.getElementById('articleTitle').value.trim() !== ''
                && document.getElementById('abstractText').value.trim() !== ''
                && document.getElementById('keywords').value.trim() !== ''
                && document.getElementById('msFile').files.length > 0;
  document.getElementById('submitBtn').disabled = !allGood;
}

/* Also check on other field changes */
['articleType','articleTitle','abstractText','keywords'].forEach(id=>{
  document.getElementById(id).addEventListener('input', checkCompliance);
  document.getElementById(id).addEventListener('change', checkCompliance);
});
document.getElementById('msFile').addEventListener('change', checkCompliance);

/* ── RESUBMISSION TOGGLE ─────────────────────────────── */
document.getElementById('articleType').addEventListener('change', function(){
  const wrap = document.getElementById('prevIdWrap');
  wrap.style.display = this.value === 'resubmit' ? 'block' : 'none';
  checkCompliance();
});

/* ── WORD COUNT ──────────────────────────────────────── */
function countWords(el, countId, max){
  const words = el.value.trim().split(/\s+/).filter(Boolean).length;
  const el2 = document.getElementById(countId);
  el2.textContent = words;
  el2.style.color = words > max ? '#dc3545' : 'var(--navy)';
  el2.closest('.word-count').style.color = words > max ? '#dc3545' : '';
}

/* ── FILE HANDLING ───────────────────────────────────── */
function handleFile(input, previewId, nameId){
  if(!input.files.length) return;
  const f = input.files[0];
  document.getElementById(nameId).textContent = f.name;
  document.getElementById(previewId).classList.add('show');
  checkCompliance();
}
function removeFile(inputId, previewId){
  document.getElementById(inputId).value = '';
  document.getElementById(previewId).classList.remove('show');
  checkCompliance();
}

/* Drag & drop */
['msDrop','suppDrop'].forEach(id=>{
  const el = document.getElementById(id);
  el.addEventListener('dragover', e=>{e.preventDefault();el.classList.add('dragover');});
  el.addEventListener('dragleave', ()=>el.classList.remove('dragover'));
  el.addEventListener('drop', e=>{
    e.preventDefault();el.classList.remove('dragover');
    const targetInput = el.querySelector('input[type="file"]');
    if(e.dataTransfer.files.length){
      targetInput.files = e.dataTransfer.files;
      const previewId = el.id==='msDrop' ? 'msPreview' : 'suppPreview';
      const nameId    = el.id==='msDrop' ? 'msFileName' : 'suppFileName';
      handleFile(targetInput, previewId, nameId);
    }
  });
});
   
/* ── FORM SUBMIT ─────────────────────────────────────── */
document.getElementById('authorForm').addEventListener('submit', function(e){
  e.preventDefault();
  const id = 'BJIKS-' + new Date().getFullYear() + '-' +
             String(Math.floor(1000 + Math.random()*9000));
  document.getElementById('generatedId').textContent = id;
  document.getElementById('successModal').classList.add('show');
});
function closeModal(){
  document.getElementById('successModal').classList.remove('show');
  document.getElementById('authorForm').reset();
  document.querySelectorAll('.cb-card').forEach(c=>c.classList.remove('checked'));
  document.querySelectorAll('.file-preview').forEach(p=>p.classList.remove('show'));
  document.getElementById('prevIdWrap').style.display='none';
  document.getElementById('abstractCount').textContent='0';
  document.getElementById('submitBtn').disabled=true;
}
</script>
</body>
</html>