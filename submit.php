<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Submit Manuscript - BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
/* RASA Color Scheme */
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

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{
  font-family:'DM Sans',sans-serif;
  background:var(--cream);
  color:var(--navy);
  min-height:100vh;
}
h1,h2,h3,h4,h5{font-family:'Cormorant Garamond',serif;}

/* Header Styles */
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
.si{width:32px;height:32px;border-radius:50%;background:rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:var(--trans);}
.si:hover{background:var(--gold);transform:scale(1.1);}
.search-pill{
  display:flex;align-items:center;gap:8px;
  padding:8px 16px;background:rgba(255,255,255,.1);
  border-radius:20px;color:rgba(255,255,255,.7);
  font-size:12px;cursor:pointer;transition:var(--trans);
}
.search-pill:hover{background:rgba(255,255,255,.15);color:var(--white);}

/* Journal Bar */
.journal-bar{
  background:var(--white);
  padding:20px 40px;
  text-align:center;
  border-bottom:1px solid var(--border);
}
.journal-title{
  font-family:'Cormorant Garamond',serif;
  font-size:20px;font-weight:700;
  color:var(--navy);letter-spacing:.3px;line-height:1.3;margin-bottom:4px;
}
.journal-meta{font-size:10.5px;color:var(--mid);letter-spacing:.5px;margin-bottom:12px;}

/* Navigation */
.main-nav{display:flex;justify-content:flex-start;gap:0;border-top:.5px solid var(--border);flex-wrap:wrap;padding-left:200px;}
.nav-btn{
  padding:9px 16px;font-size:11px;font-weight:500;letter-spacing:.9px;
  color:var(--navy);cursor:pointer;border-bottom:2.5px solid transparent;
  transition:all .2s;text-transform:uppercase;background:none;border-left:none;border-right:none;border-top:none;
  font-family:'DM Sans',sans-serif;position:relative;text-decoration:none;
}
.nav-btn:hover{border-bottom-color:var(--gold);color:var(--gold-d);}
.nav-btn.active{border-bottom-color:var(--navy);color:var(--navy);font-weight:500;}
.nav-right{margin-left:auto;display:flex;gap:8px;}
.register-btn{
  background:var(--gold)!important;color:var(--navy)!important;
  border:1px solid var(--gold)!important;border-radius:3px;
  padding:8px 16px!important;font-weight:600;text-decoration:none;
}
.register-btn:hover{
  background:var(--gold-l)!important;color:var(--navy)!important;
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

/* Hero Section */
.hero{
  background:#002147;
  padding:60px 40px;
  text-align:center;
  position:relative;overflow:hidden;
}
.hero::before{
  content:'';position:absolute;
  top:-80px;right:-80px;
  width:300px;height:300px;border-radius:50%;
  background:radial-gradient(circle,rgba(212,175,55,.12),transparent 70%);
}
.hero-inner{position:relative;z-index:1;max-width:800px;margin:0 auto;}
.hero h1{
  font-size:clamp(32px,5vw,48px);font-weight:600;
  color:var(--white);line-height:1.2;margin-bottom:16px;
}
.hero h1 em{font-style:italic;color:var(--gold);}
.hero p{
  font-size:16px;color:rgba(255,255,255,.7);
  max-width:600px;margin:0 auto 24px;line-height:1.7;
}

/* Main Content */
.main-content{max-width:1200px;margin:0 auto;padding:40px 20px;}
.section-pad{padding:40px 0;}
.container{max-width:800px;margin:0 auto;}

/* Submission Portal */
.submission-portal{
  background:var(--white);
  border-radius:12px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  overflow:hidden;
  margin:32px 0;
}
.portal-header{
  background:linear-gradient(135deg,var(--navy) 0%,var(--navy-l) 100%);
  padding:32px;
  text-align:center;
  color:var(--white);
}
.portal-title{
  font-family:'Cormorant Garamond',serif;
  font-size:32px;font-weight:600;
  margin-bottom:12px;
}
.portal-subtitle{
  font-size:16px;color:rgba(255,255,255,.7);
  margin-bottom:24px;
}
.portal-actions{
  display:flex;gap:16px;justify-content:center;flex-wrap:wrap;
}
.btn-primary{
  display:inline-flex;align-items:center;gap:12px;
  padding:14px 32px;
  background:var(--gold);color:var(--navy);
  font-family:'DM Sans',sans-serif;
  font-size:16px;font-weight:600;
  border:none;border-radius:6px;
  cursor:pointer;
  transition:var(--trans);
  text-decoration:none;
}
.btn-primary:hover{
  background:var(--gold-l);
  transform:translateY(-2px);
  box-shadow:0 8px 24px rgba(212,175,55,.3);
}
.btn-secondary{
  display:inline-flex;align-items:center;gap:12px;
  padding:14px 32px;
  background:transparent;color:var(--white);
  font-family:'DM Sans',sans-serif;
  font-size:16px;font-weight:600;
  border:2px solid var(--white);border-radius:6px;
  cursor:pointer;
  transition:var(--trans);
  text-decoration:none;
}
.btn-secondary:hover{
  background:var(--white);
  color:var(--navy);
}

/* Content Sections */
.content-section{
  background:var(--white);
  border-radius:12px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:32px;
  margin:32px 0;
}
.content-section h2{
  font-size:28px;font-weight:600;color:var(--navy);
  margin-bottom:16px;border-left:4px solid var(--gold);padding-left:16px;
}
.content-section h3{
  font-size:22px;font-weight:600;color:var(--navy);
  margin-bottom:12px;margin-top:24px;
}
.content-section p{
  font-size:15px;color:var(--mid);line-height:1.7;margin-bottom:16px;
}
.content-section ul{
  margin:16px 0;padding-left:24px;
}
.content-section li{
  font-size:15px;color:var(--mid);line-height:1.7;margin-bottom:8px;
}

/* Process Steps */
.process-steps{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:24px;margin:32px 0;
}
.step-card{
  background:var(--cream);
  border-radius:8px;
  padding:24px;
  text-align:center;
  border-left:4px solid var(--gold);
  transition:var(--trans);
}
.step-card:hover{transform:translateY(-4px);box-shadow:var(--shadow);}
.step-number{
  width:50px;height:50px;
  border-radius:50%;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cormorant Garamond',serif;
  font-size:24px;font-weight:700;color:var(--navy);
  margin:0 auto 16px;
}
.step-title{
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:600;color:var(--navy);
  margin-bottom:12px;
}
.step-desc{
  font-size:14px;color:var(--mid);line-height:1.6;
}

/* Requirements Grid */
.requirements-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:32px;margin:32px 0;
}
.requirement-card{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
  transition:var(--trans);
}
.requirement-card:hover{box-shadow:0 8px 40px rgba(0,33,71,.14);}
.requirement-card h4{
  font-size:18px;color:var(--navy);margin-bottom:12px;
  display:flex;align-items:center;gap:8px;
}
.requirement-card h4::before{
  content:'';
  width:24px;height:24px;
  background:var(--gold);
  border-radius:50%;
  display:inline-block;
}
.requirement-card ul{
  list-style:none;padding:0;margin:0;
}
.requirement-card li{
  padding:8px 0;border-bottom:1px solid var(--border);
  font-size:14px;color:var(--mid);
}
.requirement-card li:last-child{border-bottom:none;}

/* Info Boxes */
.info-box{
  background:rgba(212,175,55,.1);
  border:1px solid rgba(212,175,55,.3);
  border-radius:6px;
  padding:16px;
  margin:16px 0;
}
.info-box h4{
  color:var(--navy);margin-bottom:8px;
}
.info-box p{
  font-size:14px;color:var(--mid);margin:0;
}

.warning-box{
  background:rgba(220,53,69,.1);
  border:1px solid rgba(220,53,69,.3);
  border-radius:6px;
  padding:16px;
  margin:16px 0;
}
.warning-box h4{
  color:#dc3545;margin-bottom:8px;
}
.warning-box p{
  font-size:14px;color:var(--mid);margin:0;
}

.success-box{
  background:rgba(25,135,84,.1);
  border:1px solid rgba(25,135,84,.3);
  border-radius:6px;
  padding:16px;
  margin:16px 0;
}
.success-box h4{
  color:#198754;margin-bottom:8px;
}
.success-box p{
  font-size:14px;color:var(--mid);margin:0;
}

/* Timeline */
.timeline{
  position:relative;margin:32px 0;
}
.timeline::before{
  content:'';position:absolute;
  left:20px;top:0;bottom:0;
  width:2px;background:var(--gold);
}
.timeline-item{
  position:relative;padding-left:60px;margin-bottom:32px;
}
.timeline-item::before{
  content:'';position:absolute;
  left:12px;top:6px;
  width:16px;height:16px;
  border-radius:50%;
  background:var(--gold);
  border:3px solid var(--white);
}
.timeline-date{
  font-size:14px;color:var(--gold);
  font-weight:600;margin-bottom:8px;
}
.timeline-title{
  font-size:18px;color:var(--navy);margin-bottom:8px;
}
.timeline-desc{
  font-size:14px;color:var(--mid);line-height:1.6;
}

/* FAQ Section */
.faq-section{
  background:var(--white);
  border-radius:12px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:32px;
  margin:32px 0;
}
.faq-item{
  margin-bottom:16px;
  border-bottom:1px solid var(--border);
  padding-bottom:16px;
}
.faq-item:last-child{
  border-bottom:none;margin-bottom:0;padding-bottom:0;
}
.faq-question{
  font-size:16px;font-weight:600;color:var(--navy);
  cursor:pointer;padding:12px;
  background:var(--cream);
  border-radius:6px;
  margin-bottom:8px;
  transition:var(--trans);
}
.faq-question:hover{
  background:var(--gold-l);
  color:var(--navy);
}
.faq-answer{
  font-size:14px;color:var(--mid);line-height:1.6;
  padding:0 12px;
  display:none;
}
.faq-item.active .faq-answer{
  display:block;
}

/* Footer */
.footer{
  background:var(--navy);
  padding:40px;
  border-top:3px solid var(--gold);
}
.footer-content{
  max-width:1200px;margin:0 auto;
  display:grid;grid-template-columns:2fr 1fr 1fr 1fr;
  gap:32px;
}
.footer-section h4{
  font-size:16px;color:var(--gold);margin-bottom:16px;
}
.footer-section p, .footer-section a{
  font-size:13px;color:rgba(255,255,255,.7);line-height:1.6;
  text-decoration:none;display:block;margin-bottom:8px;
}
.footer-section a:hover{color:var(--gold);}
.footer-bottom{
  text-align:center;
  padding-top:24px;border-top:1px solid rgba(255,255,255,.1);
  font-size:12px;color:rgba(255,255,255,.5);
}

/* Responsive */
@media(max-width:768px){
  .main-nav{padding-left:20px!important;}
  .requirements-grid{grid-template-columns:1fr;}
  .process-steps{grid-template-columns:1fr;}
  .portal-actions{flex-direction:column;}
  .footer-content{grid-template-columns:1fr;gap:24px;}
  .content-section{padding:24px;}
  .hero{padding:40px 20px;}
}
@media(max-width:480px){
  .main-nav{gap:0;padding-left:10px!important;}
  .nav-btn:nth-child(4),.nav-btn:nth-child(5){display:none;}
  .content-section{padding:20px;}
}
</style>
</head>
<body>

<!-- Top Bar -->
<header class="top-bar">
  <div class="brand-left">
    <div class="owl-wrap">
      <img src="images/logo.jpeg" alt="BJIKS Logo" width="40" height="40" style="border-radius:3px;">
    </div>
    <div class="org-name">
      <strong>RASA</strong>
      Refined-Research & Analytical Support Associates Pvt. Ltd.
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
    <a href="index.php" class="nav-btn">Home</a>
    <a href="about.php" class="nav-btn">About</a>
    <a href="editorial.php" class="nav-btn">Editorial Board</a>
    <a href="guidelines.php" class="nav-btn">Submissions Guidelines</a>
    <a href="reviewer.php" class="nav-btn">Reviewer Portal</a>
    <a href="articles.php" class="nav-btn">Current Issues</a>
    <a href="submit.php" class="nav-btn active">Submit Manuscript</a>
    <div class="nav-right">
      <a href="register.php" class="nav-btn register-btn">Register</a>
      <a href="login.php" class="nav-btn login-btn">Login</a>
    </div>
  </nav>
</div>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner">
    <h1>Submit <em>Manuscript</em></h1>
    <p>Ready to share your research with the world? Submit your manuscript to BJIKS and contribute to advancing indigenous knowledge systems research.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    
    <!-- Submission Portal -->
    <div class="submission-portal">
      <div class="portal-header">
        <div class="portal-title">Start Your Submission</div>
        <div class="portal-subtitle">Choose your preferred submission method and begin the journey to publication</div>
        <div class="portal-actions">
          <a href="author-submission.php" class="btn-primary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z"/>
            </svg>
            Online Submission Portal
          </a>
          <a href="mailto:editorial@bjiks.rasa.org.in" class="btn-secondary">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
            Email Submission
          </a>
        </div>
      </div>
    </div>

    <!-- Before You Submit -->
    <div class="content-section">
      <h2>Before You Submit</h2>
      <p>Ensure your manuscript meets our requirements before submission. Following these guidelines will help streamline the review process.</p>
      
      <div class="requirements-grid">
        <div class="requirement-card">
          <h4>Manuscript Requirements</h4>
          <ul>
            <li>Original work not published elsewhere</li>
            <li>Formatted according to BJIKS guidelines</li>
            <li>Double-blind review ready (author identifiers removed)</li>
            <li>Abstract (150-250 words) and 5-7 keywords</li>
            <li>Complete references in APA 7th edition</li>
            <li>All figures and tables properly labeled</li>
          </ul>
        </div>
        <div class="requirement-card">
          <h4>Ethical Requirements</h4>
          <ul>
            <li>Informed consent from participants</li>
            <li>Ethical approval from institutional review board</li>
            <li>Respect for indigenous community rights</li>
            <li>Proper acknowledgment of contributions</li>
            <li>Declaration of conflicts of interest</li>
            <li>Data availability statement</li>
          </ul>
        </div>
      </div>

      <div class="warning-box">
        <h4>Important: Double-Blind Review</h4>
        <p>Remove all author identifiers from the manuscript file including names, affiliations, and acknowledgments. Submit author information separately in the title page.</p>
      </div>
    </div>

    <!-- Submission Process -->
    <div class="content-section">
      <h2>Submission Process</h2>
      <p>Our streamlined submission process ensures your manuscript receives careful consideration while maintaining academic rigor.</p>
      
      <div class="process-steps">
        <div class="step-card">
          <div class="step-number">1</div>
          <div class="step-title">Preparation</div>
          <div class="step-desc">Format your manuscript according to guidelines, prepare all required files, and ensure ethical compliance.</div>
        </div>
        <div class="step-card">
          <div class="step-number">2</div>
          <div class="step-title">Submission</div>
          <div class="step-desc">Upload your manuscript through our online portal or send via email with all required documents.</div>
        </div>
        <div class="step-card">
          <div class="step-number">3</div>
          <div class="step-title">Initial Review</div>
          <div class="step-desc">Editorial screening for scope, quality, and compliance with submission requirements.</div>
        </div>
        <div class="step-card">
          <div class="step-number">4</div>
          <div class="step-title">Peer Review</div>
          <div class="step-desc">Double-blind peer review by 2-3 experts in your field (4-6 weeks).</div>
        </div>
        <div class="step-card">
          <div class="step-number">5</div>
          <div class="step-title">Decision</div>
          <div class="step-desc">Editorial decision based on reviewer recommendations (8-12 weeks total).</div>
        </div>
        <div class="step-card">
          <div class="step-number">6</div>
          <div class="step-title">Publication</div>
          <div class="step-desc">Accepted manuscripts undergo professional typesetting and online publication.</div>
        </div>
      </div>
    </div>

    <!-- Article Types -->
    <div class="content-section">
      <h2>Article Types</h2>
      <p>BJIKS accepts various types of manuscripts. Choose the category that best fits your research:</p>
      
      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-date">5,000 - 8,000 words</div>
          <div class="timeline-title">Research Article</div>
          <div class="timeline-desc">Original empirical research with methodology, results, and discussion. Includes quantitative, qualitative, or mixed-methods studies.</div>
        </div>
        <div class="timeline-item">
          <div class="timeline-date">7,000 - 10,000 words</div>
          <div class="timeline-title">Review Article</div>
          <div class="timeline-desc">Comprehensive literature review, meta-analysis, or theoretical framework development in indigenous knowledge systems.</div>
        </div>
        <div class="timeline-item">
          <div class="timeline-date">2,500 - 4,000 words</div>
          <div class="timeline-title">Case Study</div>
          <div class="timeline-desc">Detailed analysis of specific indigenous knowledge practices, community initiatives, or cultural preservation efforts.</div>
        </div>
        <div class="timeline-item">
          <div class="timeline-date">3,000 - 5,000 words</div>
          <div class="timeline-title">Policy Analysis</div>
          <div class="timeline-desc">Examination of policies affecting indigenous communities, analysis of legal frameworks, or recommendations for policy integration.</div>
        </div>
        <div class="timeline-item">
          <div class="timeline-date">1,500 - 2,500 words</div>
          <div class="timeline-title">Short Communication</div>
          <div class="timeline-desc">Brief reports on ongoing research, preliminary findings, methodological innovations, or community perspectives.</div>
        </div>
      </div>
    </div>

    <!-- Fees and Timeline -->
    <div class="content-section">
      <h2>Publication Fees & Timeline</h2>
      
      <h3>Article Processing Charges (APC)</h3>
      <p>BJIKS is an open access journal. Article Processing Charges apply after acceptance:</p>
      <ul>
        <li><strong>Research Article:</strong> INR 15,000 ($200)</li>
        <li><strong>Review Article:</strong> INR 20,000 ($250)</li>
        <li><strong>Case Study:</strong> INR 10,000 ($150)</li>
        <li><strong>Policy Analysis:</strong> INR 12,000 ($175)</li>
        <li><strong>Short Communication:</strong> INR 8,000 ($100)</li>
      </ul>
      
      <div class="info-box">
        <h4>Fee Waivers</h4>
        <p>Limited fee waivers are available for authors from developing countries and those without institutional support. Contact editorial@bjiks.rasa.org.in for waiver requests.</p>
      </div>

      <h3>Timeline</h3>
      <ul>
        <li><strong>Initial Screening:</strong> 2-3 weeks</li>
        <li><strong>Peer Review:</strong> 4-6 weeks</li>
        <li><strong>Author Revision:</strong> 4-8 weeks</li>
        <li><strong>Final Decision:</strong> 8-12 weeks from submission</li>
        <li><strong>Online Publication:</strong> 2-4 weeks after acceptance</li>
      </ul>
    </div>

    <!-- FAQ Section -->
    <div class="faq-section">
      <h2 style="font-size:28px;font-weight:600;color:var(--navy);margin-bottom:24px;border-left:4px solid var(--gold);padding-left:16px;">Frequently Asked Questions</h2>
      
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">How do I prepare my manuscript for submission?</div>
        <div class="faq-answer">
          Follow our detailed submission guidelines, use the provided templates, ensure double-blind review format, and include all required documents (title page, main manuscript, cover letter, supplementary files).
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">What is the review process?</div>
        <div class="faq-answer">
          All manuscripts undergo initial screening followed by double-blind peer review by 2-3 experts. Reviewers evaluate originality, methodology, significance, and clarity. The process typically takes 8-12 weeks.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">Can I submit a manuscript that is under review elsewhere?</div>
        <div class="faq-answer">
          No. All manuscripts must be original and not under consideration by other journals. Simultaneous submission is considered unethical publishing behavior.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">How do I ensure my manuscript is double-blind ready?</div>
        <div class="faq-answer">
          Remove all author identifiers from the main manuscript file, including names, affiliations, acknowledgments, and any self-referential text. Submit author information separately in the title page.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">What file formats are accepted?</div>
        <div class="faq-answer">
          Main manuscript: .docx, .tex, or .pdf. Figures: .jpg, .png, .tiff (minimum 300 DPI). Tables: Excel files or embedded in manuscript. Supplementary data: .pdf, .xlsx, .csv, .zip.
        </div>
      </div>
      
      <div class="faq-item">
        <div class="faq-question" onclick="toggleFAQ(this)">How can I track my submission status?</div>
        <div class="faq-answer">
          You will receive email notifications at each stage of the review process. For status updates, contact editorial@bjiks.rasa.org.in with your manuscript reference number.
        </div>
      </div>
    </div>

    <!-- Contact Information -->
    <div class="content-section">
      <h2>Need Help?</h2>
      <p>Our editorial team is here to assist you throughout the submission process. Don't hesitate to reach out with any questions.</p>
      
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-top:24px;">
        <div>
          <h4>Contact Editorial Office</h4>
          <ul style="list-style:none;padding:0;">
            <li style="padding:8px 0;"><strong>Email:</strong> editor.bjiks@rasaedu.org</li>
            <li style="padding:8px 0;"><strong>Phone:</strong> +91 81211 84095</li>
            <li style="padding:8px 0;"><strong>Office Hours:</strong> Mon-Fri, 9:00-17:00</li>
          </ul>
        </div>
        <div>
          <h4>Quick Links</h4>
          <ul style="list-style:none;padding:0;">
            <li style="padding:8px 0;"><a href="guidelines.php" style="color:var(--navy);text-decoration:none;">Author Guidelines</a></li>
            <li style="padding:8px 0;"><a href="reviewer.php" style="color:var(--navy);text-decoration:none;">Become a Reviewer</a></li>
            <li style="padding:8px 0;"><a href="editorial.php" style="color:var(--navy);text-decoration:none;">Editorial Board</a></li>
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Footer -->
<footer class="footer">
  <div class="footer-content">
    <div class="footer-section">
      <h4>BJIKS</h4>
      <p>Bharat Journal of Indigenous Knowledge Systems - A premier peer-reviewed open access journal published by RASA Private Limited, Hyderabad, India.</p>
    </div>
    <div class="footer-section">
      <h4>Journal</h4>
      <a href="about.php">About BJIKS</a>
      <a href="editorial.php">Editorial Board</a>
      <a href="articles.php">Current Issue</a>
      <a href="articles.php">All Issues</a>
    </div>
    <div class="footer-section">
      <h4>Authors</h4>
      <a href="submit.php">Submit Manuscript</a>
      <a href="guidelines.php">Author Guidelines</a>
      <a href="guidelines.php">APC Information</a>
      <a href="guidelines.php">Ethics Policy</a>
    </div>
    <div class="footer-section">
      <h4>Resources</h4>
      <a href="guidelines.php">LaTeX Template</a>
      <a href="guidelines.php">Word Template</a>
      <a href="reviewer.php">Peer Review Process</a>
      <a href="about.php">Contact Us</a>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© 2026 BJIKS. Published by Refined-Research & Analytical Support Associates (RASA) Private Limited. All articles are published under the Creative Commons Attribution 4.0 International License (CC BY 4.0). · Hyderabad, Telangana, India.</p>
  </div>
</footer>

<script>
function toggleFAQ(element) {
  const faqItem = element.parentElement;
  const allItems = document.querySelectorAll('.faq-item');
  
  // Close all other items
  allItems.forEach(item => {
    if (item !== faqItem) {
      item.classList.remove('active');
    }
  });
  
  // Toggle current item
  faqItem.classList.toggle('active');
}
</script>

</body>
</html>
