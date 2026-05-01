<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Submission Guidelines - BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
/* RASA Color Scheme */
:root {
  --navy:      #002147;
  --navy-dark: #001530;
  --navy-m:    #0a2d5e;
  --navy-l:    #163a70;
  --gold:      #D4AF37;
  --gold-l:    #e8cb5e;
  --gold-d:    #b8960c;
  --cream:     #faf8f3;
  --off:       #f0ebe0;
  --mid:       #6b7a8d;
  --white:     #ffffff;
  --serif:     'Cormorant Garamond', serif;
  --sans:      'DM Sans', sans-serif;
  --radius:    5px;
  --trans:     0.28s cubic-bezier(.4,0,.2,1);
  --shadow:    0 4px 24px rgba(0,33,71,.10);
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
.container{max-width:1000px;margin:0 auto;}

/* Sidebar Layout */
.sidebar-layout{
  display:grid;grid-template-columns:1fr 300px;
  gap:32px;
}
.main-content-area{flex:1;}
.sidebar{position:sticky;top:20px;height:fit-content;}

/* Content Blocks */
.content-block{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:32px;
  margin-bottom:32px;
  transition:var(--trans);
}
.content-block:hover{box-shadow:0 8px 40px rgba(0,33,71,.14);}
.content-block h2{
  font-size:28px;font-weight:600;color:var(--navy);
  margin-bottom:16px;border-left:4px solid var(--gold);padding-left:16px;
}
.content-block h3{
  font-size:22px;font-weight:600;color:var(--navy);
  margin-bottom:12px;margin-top:24px;
}
.content-block p{
  font-size:15px;color:var(--mid);line-height:1.7;margin-bottom:16px;
}
.content-block ul{
  margin:16px 0;padding-left:24px;
}
.content-block li{
  font-size:15px;color:var(--mid);line-height:1.7;margin-bottom:8px;
}

/* Sidebar Cards */
.sidebar-card{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
  margin-bottom:24px;
  transition:var(--trans);
}
.sidebar-card:hover{box-shadow:0 8px 40px rgba(0,33,71,.14);}
.sidebar-card h4{
  font-size:18px;color:var(--navy);margin-bottom:16px;
  border-left:3px solid var(--gold);padding-left:12px;
}
.sidebar-card ul{
  list-style:none;padding:0;
}
.sidebar-card li{
  padding:8px 0;border-bottom:1px solid var(--border);
  font-size:14px;color:var(--mid);
}
.sidebar-card li:last-child{border-bottom:none;}
.sidebar-card a{
  color:var(--navy);text-decoration:none;font-weight:500;
}
.sidebar-card a:hover{color:var(--gold);}

/* Download Buttons */
.download-btn{
  display:inline-flex;align-items:center;gap:8px;
  padding:12px 20px;
  background:var(--navy);color:var(--white);
  border-radius:6px;text-decoration:none;
  font-size:14px;font-weight:500;transition:var(--trans);
}
.download-btn:hover{
  background:var(--navy-l);transform:translateY(-2px);
}
.download-btn svg{width:16px;height:16px;}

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

/* Warning Box */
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

/* Success Box */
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

/* Table Styles */
.guidelines-table{
  width:100%;border-collapse:collapse;margin:24px 0;
}
.guidelines-table th{
  background:var(--navy);color:var(--white);
  padding:12px;text-align:left;font-weight:600;
}
.guidelines-table td{
  padding:12px;border-bottom:1px solid var(--border);
}
.guidelines-table tr:nth-child(even){background:var(--cream);}

/* Footer styles moved to footer.php */

/* Responsive */
@media(max-width:768px){
  .main-nav{padding-left:20px!important;}
  .sidebar-layout{grid-template-columns:1fr;}
  .sidebar{position:static;}
  .content-block{padding:24px;}
  .hero{padding:40px 20px;}
}
@media(max-width:480px){
  .main-nav{gap:0;padding-left:10px!important;}
  .nav-btn:nth-child(4),.nav-btn:nth-child(5){display:none;}
  .content-block{padding:20px;}
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner">
    <h1>Submission <em>Guidelines</em></h1>
    <p>Comprehensive guidelines for submitting your manuscript to BJIKS. Follow these instructions to ensure your submission meets our quality standards.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    <div class="sidebar-layout">
      
      <!-- Main Content Area -->
      <div class="main-content-area">
        
        <!-- Author Instructions -->
        <div class="content-block">
          <h2>Author Instructions</h2>
          
          <h3>4.1 Submission Process</h3>
          <p>Welcome to BJIKS submission portal. To maintain the prestige of Bharat Journal of Indigenous Knowledge Systems, all authors are required to adhere strictly to these guidelines.</p>
          
          <div class="info-box">
            <h4>Submission Details</h4>
            <p><strong>Mode of Submission:</strong> All manuscripts must be submitted through our online submission system or via email to Editorial Office at <a href="mailto:editor.bjiks@rasa.org" style="color: var(--gold);">editor.bjiks@rasa.org</a>.</p>
            <p><strong>Format:</strong> Manuscripts must be submitted in .docx (Word) or .tex (LaTeX) format.</p>
            <p><strong>Language:</strong> BJIKS publishes exclusively in English (UK or US spellings are accepted, but must be consistent throughout).</p>
          </div>
        </div>

        <!-- Manuscript Structure -->
        <div class="content-block">
          <h2>4.2 Manuscript Structure</h2>
          <p>Every submission should follow this specific "Refined" sequence:</p>
          
          <div class="warning-box">
            <h4>1. Title Page (Submitted as a separate file)</h4>
            <p>To ensure a double-blind review, author details must not appear in the main manuscript. Include:</p>
            <ul>
              <li><strong>Full Title:</strong> Concise and informative.</li>
              <li><strong>Author Names:</strong> Full names and affiliations (Department, University, City, Country).</li>
              <li><strong>Corresponding Author:</strong> Mark with an asterisk (*) with a functional institutional email.</li>
              <li><strong>ORCID iDs:</strong> We encourage all authors to provide their ORCID identifiers.</li>
            </ul>
          </div>

          <div class="info-box">
            <h4>2. Main Manuscript (Anonymized)</h4>
            <ul>
              <li><strong>Abstract:</strong> A single paragraph (max 250 words) summarizing research objectives, methodology (e.g., field study in Adilabad, SPSS analysis), key findings, and policy implications.</li>
              <li><strong>Keywords:</strong> 5–7 specific terms (e.g., Soil Health, Social Philosophy, Telangana Tribes).</li>
              <li><strong>Introduction & Literature Review:</strong> State the problem, indigenous context, and gaps in current Social Science literature.</li>
              <li><strong>Material and Methods:</strong>
                <ul>
                  <li>• <strong>Qualitative:</strong> Describe fieldwork, interviews, or archival research.</li>
                  <li>• <strong>Quantitative:</strong> Describe sampling techniques and statistical tools (e.g., SPSS, AMOS).</li>
                </ul>
              </li>
              <li><strong>Results & Discussion:</strong> Present findings clearly, linking them back to "Indigenous Knowledge" framework.</li>
              <li><strong>Conclusion & References:</strong> APA 7th Edition style is mandatory.</li>
            </ul>
          </div>
        </div>

        <!-- Article Types & Lengths -->
        <div class="content-block">
          <h2>4.3 Article Types & Lengths</h2>
          
          <table class="guidelines-table">
            <thead>
              <tr>
                <th>Category</th>
                <th>Word Count</th>
                <th>Description</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Original Research</strong></td>
                <td>5,000 – 8,000</td>
                <td>New empirical or theoretical contributions to Social Science.</td>
              </tr>
              <tr>
                <td><strong>Review Article</strong></td>
                <td>7,000 – 10,000</td>
                <td>Critical synthesis and evaluation of existing IKS literature.</td>
              </tr>
              <tr>
                <td><strong>Policy Analysis</strong></td>
                <td>3,000 – 5,000</td>
                <td>Focus on indigenous law, governance, and government policy.</td>
              </tr>
              <tr>
                <td><strong>Case Studies</strong></td>
                <td>2,500 – 4,000</td>
                <td>In-depth analysis of specific community traditions or local technologies.</td>
              </tr>
            </tbody>
          </table>
          
          <div class="warning-box">
            <h4>Important Note</h4>
            <p>Word counts include references and abstracts.</p>
          </div>
        </div>

        <!-- Technical & Formatting Standards -->
        <div class="content-block">
          <h2>Technical & Formatting Standards</h2>
          
          <div class="info-box">
            <h4>The LaTeX & Word Blueprints</h4>
            <p>Authors are encouraged to use the BJIKS Master Template. For Word: 12-point Times New Roman, double-spaced, 1-inch margins. Tables and figures must be high-resolution (300 dpi) and cited in-text.</p>
          </div>
          
          <div class="info-box">
            <h4>Citation Style</h4>
            <p>APA 7th Edition. In-text example: (Suresh, 2026) or Suresh et al. (2026). Reference lists must include DOI links for Scopus-ready metadata.</p>
          </div>
        </div>

        <!-- Ethics, Plagiarism, and Malpractice Policy -->
        <div class="content-block">
          <h2>Ethics, Plagiarism, and Malpractice Policy</h2>
          
          <h3>5.1 Author Responsibilities</h3>
          <div class="warning-box">
            <p>Authors must ensure work is entirely original. BJIKS utilizes Turnitin/iThenticate to screen all submissions. Any form of plagiarism—including "self-plagiarism" or "text recycling"—is grounds for immediate rejection. Submitting the same manuscript to more than one journal concurrently is considered unethical.</p>
          </div>
          
          <h3>5.2 Ethics in Indigenous Research (The "RASA" Standard)</h3>
          <div class="info-box">
            <h4>Informed Consent</h4>
            <p>Authors must provide evidence that consent was obtained from indigenous participants, community elders, or local authorities.</p>
          </div>
          
          <div class="info-box">
            <h4>Cultural Sensitivity</h4>
            <p>Manuscripts must avoid derogatory language or misrepresentation of sacred traditional practices. Research should reflect benefit-sharing for communities studied.</p>
          </div>
          
          <h3>5.3 AI and Generative Tools Policy</h3>
          <div class="warning-box">
            <h4>Authorship</h4>
            <p>Generative AI tools (e.g., ChatGPT) cannot be listed as an author or co-author.</p>
          </div>
          
          <div class="info-box">
            <h4>Disclosure</h4>
            <p>Authors must disclose the use of AI tools in a dedicated "Declaration of AI Use" section. Human authors remain ultimately responsible for the accuracy and integrity of work.</p>
          </div>
        </div>

        <!-- Post-Acceptance -->
        <div class="content-block">
          <h2>Post-Acceptance</h2>
          
          <div class="success-box">
            <h4>Publication Process</h4>
            <ol>
              <li><strong>Refined Typesetting:</strong> The RASA team applies Navy & Gold branding.</li>
              <li><strong>Proofing:</strong> Authors receive a "Galley Proof" for final approval.</li>
              <li><strong>Digital Persistence:</strong> Articles receive a permanent DOI and global archival.</li>
            </ol>
          </div>
        </div>

      </div>

      <!-- Sidebar -->
      <div class="sidebar">
        
        <!-- Quick Downloads -->
        <div class="sidebar-card">
          <h4>Templates & Tools</h4>
          <ul>
            <li>
              <a href="#" class="download-btn" style="display:inline-flex;padding:8px 12px;font-size:12px; color:white;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
                LaTeX Template
              </a>
            </li>
            <li>
              <a href="#" class="download-btn" style="display:inline-flex;padding:8px 12px;font-size:12px; color:white;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
                Word Template
              </a>
            </li>
            <li>
              <a href="#" class="download-btn" style="display:inline-flex;padding:8px 12px;font-size:12px; color:white;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M7 10l5 5 5-5M12 15V3"/>
                </svg>
                APA Guide
              </a>
            </li>
          </ul>
        </div>

        <!-- Important Links -->
        <div class="sidebar-card">
          <h4>Important Links</h4>
          <ul>
            <li><a href="submit.php">Submit Manuscript</a></li>
            <li><a href="reviewer.php">Become a Reviewer</a></li>
            <li><a href="editorial.php">Editorial Board</a></li>
            <li><a href="about.php">Contact Editorial Office</a></li>
            <li><a href="articles.php">Current Issues</a></li>
          </ul>
        </div>

        <!-- Contact Info -->
        <div class="sidebar-card">
          <h4>Need Help?</h4>
          <p style="font-size:14px;color:var(--mid);line-height:1.6;">
            <strong>Email:</strong> editor.bjiks@rasaedu.org<br>
            <strong>Phone:</strong> +91 81211 84095<br>
            <strong>Office Hours:</strong> Mon-Fri, 9:00-17:00
          </p>
        </div>

      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
