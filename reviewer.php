<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Reviewer Portal - BJIKS</title>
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
.container{max-width:1200px;margin:0 auto;}

/* Reviewer Layout */
.reviewer-layout{
  display:grid;
  grid-template-columns:2fr 1fr;
  gap:40px;
  align-items:start;
}
.reviewer-left{display:flex;flex-direction:column;gap:24px;}
.reviewer-right{display:flex;flex-direction:column;gap:24px;}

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

/* Benefits List */
.benefits-list{display:flex;flex-direction:column;gap:16px;margin-top:20px;}
.benefit-item{
  padding:16px;background:var(--cream);
  border-radius:6px;
  border-left:3px solid var(--gold);
}
.benefit-item h4{
  font-size:16px;color:var(--navy);margin-bottom:8px;
}
.benefit-item p{
  font-size:14px;color:var(--mid);line-height:1.5;margin:0;
}

/* Process Steps */
.process-steps{display:flex;flex-direction:column;gap:20px;margin-top:20px;}
.process-step{
  display:flex;align-items:flex-start;gap:16px;
  padding:16px;background:var(--cream);
  border-radius:6px;
}
.step-number{
  width:36px;height:36px;
  border-radius:50%;
  background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:700;color:var(--navy);
  flex-shrink:0;
}
.step-content h4{
  font-size:16px;color:var(--navy);margin-bottom:6px;
}
.step-content p{
  font-size:14px;color:var(--mid);line-height:1.5;margin:0;
}

/* Benefits Grid */
.benefits-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:24px;margin:32px 0;
}
.benefit-card{
  background:var(--cream);
  border-radius:8px;
  padding:24px;
  border-left:4px solid var(--gold);
}
.benefit-card h4{
  font-size:18px;color:var(--navy);margin-bottom:12px;
}
.benefit-card p{
  font-size:14px;color:var(--mid);line-height:1.6;
}

/* Login Container */
.login-container{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:32px;
}
.login-header{
  text-align:center;margin-bottom:24px;
}
.login-header h2{
  font-size:24px;color:var(--navy);margin-bottom:8px;
}
.login-header p{
  font-size:14px;color:var(--mid);line-height:1.5;
}
.login-form{margin-bottom:20px;}
.form-options{
  display:flex;justify-content:space-between;align-items:center;
  margin-bottom:24px;
}
.checkbox-label{
  display:flex;align-items:center;gap:8px;
  font-size:14px;color:var(--navy);cursor:pointer;
}
.checkbox-label input[type="checkbox"]{
  display:none;
}
.checkmark{
  width:16px;height:16px;border:1px solid var(--navy);
  border-radius:3px;display:flex;align-items:center;justify-content:center;
  font-size:10px;color:var(--white);
}
.checkbox-label input[type="checkbox"]:checked + .checkmark{
  background:var(--gold);border-color:var(--gold);
}
.checkbox-label input[type="checkbox"]:checked + .checkmark::after{
  content:'\2713';
}
.forgot-link{
  font-size:13px;color:var(--gold);text-decoration:none;
  font-weight:500;
}
.forgot-link:hover{text-decoration:underline;}
.login-btn{
  width:100%;padding:14px;
  background:var(--gold);color:var(--navy);
  font-family:'DM Sans',sans-serif;
  font-size:16px;font-weight:600;
  border:none;border-radius:6px;
  cursor:pointer;transition:var(--trans);
  text-transform:uppercase;letter-spacing:1px;
}
.login-btn:hover{
  background:var(--gold-l);
  transform:translateY(-2px);
  box-shadow:0 8px 24px rgba(212,175,55,.3);
}
.login-footer{
  text-align:center;padding-top:20px;border-top:1px solid rgba(0,33,71,.1);
}
.login-footer p{
  font-size:13px;color:var(--mid);margin:0;
}
.login-footer a{
  color:var(--gold);text-decoration:none;font-weight:500;
}
.login-footer a:hover{text-decoration:underline;}

/* Stats Card */
.stats-card{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
}
.stats-card h3{
  font-size:18px;color:var(--navy);margin-bottom:16px;
}
.mini-stats{display:flex;flex-direction:column;gap:12px;}
.mini-stat{
  display:flex;align-items:center;gap:12px;
  padding:12px;background:var(--cream);
  border-radius:6px;
}
.mini-number{
  font-size:20px;font-weight:700;color:var(--gold);
  font-family:'Cormorant Garamond',serif;
  min-width:40px;
}
.mini-label{
  font-size:13px;color:var(--navy);
}

/* Benefits Card */
.benefits-card{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
}
.benefits-card h3{
  font-size:18px;color:var(--navy);margin-bottom:16px;
}
.benefits-checklist{
  list-style:none;padding:0;margin:0;
}
.benefits-checklist li{
  font-size:14px;color:var(--mid);line-height:1.5;
  margin-bottom:8px;padding-left:20px;position:relative;
}
.benefits-checklist li::before{
  content:'\2713';
  position:absolute;left:0;top:0;
  color:var(--gold);font-weight:bold;
}
.form-group{
  margin-bottom:24px;
}
.form-label{
  display:block;font-size:14px;font-weight:600;
  color:var(--navy);margin-bottom:8px;
}
.form-control{
  width:100%;padding:12px 16px;
  border:1px solid rgba(0,33,71,.2);
  border-radius:6px;
  font-family:'DM Sans',sans-serif;
  font-size:15px;color:var(--navy);
  background:var(--white);
  transition:border-color var(--trans);
}
.form-control:focus{
  outline:none;border-color:var(--gold);
  box-shadow:0 0 0 3px rgba(212,175,55,.12);
}
textarea.form-control{resize:vertical;min-height:120px;}
.form-select{
  width:100%;padding:12px 16px;
  border:1px solid rgba(0,33,71,.2);
  border-radius:6px;
  font-family:'DM Sans',sans-serif;
  font-size:15px;color:var(--navy);
  background:var(--white);
  cursor:pointer;
}
.submit-btn{
  display:inline-flex;align-items:center;gap:12px;
  padding:14px 32px;
  background:var(--gold);color:var(--navy);
  font-family:'DM Sans',sans-serif;
  font-size:16px;font-weight:600;
  border:none;border-radius:6px;
  cursor:pointer;
  transition:var(--trans);
  text-transform:uppercase;letter-spacing:1px;
}
.submit-btn:hover{
  background:var(--gold-l);
  transform:translateY(-2px);
  box-shadow:0 8px 24px rgba(212,175,55,.3);
}

/* Stats Section */
.stats-grid{
  display:grid;grid-template-columns:repeat(4,1fr);
  gap:24px;margin:32px 0;
}
.stat-item{
  text-align:center;
  padding:24px;
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  transition:var(--trans);
}
.stat-item:hover{transform:translateY(-4px);box-shadow:var(--shadow);}
.stat-number{
  font-size:36px;font-weight:700;color:var(--gold);
  font-family:'Cormorant Garamond',serif;
  margin-bottom:8px;
}
.stat-label{
  font-size:12px;color:var(--mid);text-transform:uppercase;letter-spacing:1px;
}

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

/* Testimonial Cards */
.testimonial-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:24px;margin:32px 0;
}
.testimonial-card{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
  transition:var(--trans);
}
.testimonial-card:hover{box-shadow:0 8px 40px rgba(0,33,71,.14);}
.testimonial-text{
  font-size:15px;color:var(--mid);line-height:1.6;
  font-style:italic;margin-bottom:16px;
}
.testimonial-author{
  font-weight:600;color:var(--navy);
}
.testimonial-role{
  font-size:14px;color:var(--mid);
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
  .reviewer-layout{grid-template-columns:1fr;gap:24px;}
  .process-grid{grid-template-columns:1fr;}
  .benefits-grid{grid-template-columns:1fr;}
  .stats-grid{grid-template-columns:repeat(2,1fr);}
  .testimonial-grid{grid-template-columns:1fr;}
  .footer-content{grid-template-columns:1fr;gap:24px;}
  .content-block{padding:24px;}
  .login-container{padding:24px;}
  .hero{padding:40px 20px;}
}
@media(max-width:480px){
  .main-nav{gap:0;padding-left:10px!important;}
  .nav-btn:nth-child(4),.nav-btn:nth-child(5){display:none;}
  .stats-grid{grid-template-columns:1fr;}
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner">
    <h1>Reviewer <em>Portal</em></h1>
    <p>Join our distinguished team of peer reviewers and contribute to advancing indigenous knowledge systems research worldwide.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    <div class="reviewer-layout">
      
      <!-- Left Side: Reviewer Details -->
      <div class="reviewer-left">
        
        <!-- Why Become a Reviewer -->
        <div class="content-block">
          <h2>Why Become a Reviewer?</h2>
          <p>As a peer reviewer for BJIKS, you play a crucial role in maintaining academic excellence and advancing the field of indigenous knowledge systems.</p>
          
          <div class="benefits-list">
            <div class="benefit-item">
              <h4>Academic Contribution</h4>
              <p>Contribute to advancing indigenous knowledge research and maintain rigorous academic standards.</p>
            </div>
            <div class="benefit-item">
              <h4>Professional Development</h4>
              <p>Stay current with research trends, enhance evaluation skills, and expand your academic network.</p>
            </div>
            <div class="benefit-item">
              <h4>Recognition</h4>
              <p>Receive acknowledgment, build academic reputation, and add valuable service to your CV.</p>
            </div>
            <div class="benefit-item">
              <h4>Global Impact</h4>
              <p>Influence research directions worldwide and contribute to preserving indigenous knowledge.</p>
            </div>
          </div>
        </div>

        <!-- Review Process -->
        <div class="content-block">
          <h2>Peer Review Process</h2>
          <p>BJIKS follows a rigorous double-blind peer review process to ensure the highest quality of published articles.</p>
          
          <div class="process-steps">
            <div class="process-step">
              <div class="step-number">1</div>
              <div class="step-content">
                <h4>Manuscript Assignment</h4>
                <p>Receive manuscripts matching your expertise and research interests.</p>
              </div>
            </div>
            <div class="process-step">
              <div class="step-number">2</div>
              <div class="step-content">
                <h4>Quality Evaluation</h4>
                <p>Assess methodology, originality, significance within 2-3 weeks.</p>
              </div>
            </div>
            <div class="process-step">
              <div class="step-number">3</div>
              <div class="step-content">
                <h4>Constructive Feedback</h4>
                <p>Provide detailed comments to help authors improve their work.</p>
              </div>
            </div>
            <div class="process-step">
              <div class="step-number">4</div>
              <div class="step-content">
                <h4>Recommendation</h4>
                <p>Submit recommendation: Accept, Minor Revision, Major Revision, or Reject.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Requirements -->
        <div class="content-block">
          <h2>Reviewer Requirements</h2>
          
          <h3>Qualifications</h3>
          <ul>
            <li>PhD or equivalent terminal degree in relevant field</li>
            <li>Strong publication record in peer-reviewed journals</li>
            <li>Expertise in indigenous knowledge systems or related disciplines</li>
            <li>Experience with academic peer review processes</li>
            <li>Commitment to timely and thorough reviews</li>
          </ul>

          <h3>Expertise Areas</h3>
          <ul>
            <li>Indigenous knowledge systems and traditional practices</li>
            <li>Anthropology and sociology of indigenous communities</li>
            <li>Traditional ecological knowledge and environmental management</li>
            <li>Indigenous education and knowledge transmission</li>
            <li>Policy analysis and indigenous rights</li>
            <li>Research methodology in indigenous contexts</li>
          </ul>

          <div class="info-box">
            <h4>Time Commitment</h4>
            <p>2-4 manuscripts per year, 4-6 hours per review, completed within 2-3 weeks.</p>
          </div>
        </div>

      </div>

      <!-- Right Side: Login Form -->
      <div class="reviewer-right">
        
        <div class="login-container">
          <div class="login-header">
            <h2>Reviewer Login</h2>
            <p>Access your reviewer dashboard and manage manuscript reviews.</p>
          </div>
          
          <form id="reviewerLoginForm" class="login-form">
            <div class="form-group">
              <label class="form-label">Email Address *</label>
              <input type="email" class="form-control" name="email" required placeholder="Enter your email">
            </div>
            
            <div class="form-group">
              <label class="form-label">Password *</label>
              <input type="password" class="form-control" name="password" required placeholder="Enter your password">
            </div>
            
            <div class="form-options">
              <label class="checkbox-label">
                <input type="checkbox" name="remember">
                <span class="checkmark"></span>
                Remember me
              </label>
              <a href="#" class="forgot-link">Forgot Password?</a>
            </div>
            
            <button type="submit" class="login-btn">
              Sign In
            </button>
          </form>
          
          <div class="login-footer">
            <p>Don't have an account? <a href="#become-reviewer">Become a Reviewer</a></p>
          </div>
        </div>

        <!-- Quick Stats -->
        <div class="stats-card">
          <h3>Our Reviewer Community</h3>
          <div class="mini-stats">
            <div class="mini-stat">
              <div class="mini-number">50+</div>
              <div class="mini-label">Active Reviewers</div>
            </div>
            <div class="mini-stat">
              <div class="mini-number">15+</div>
              <div class="mini-label">Countries</div>
            </div>
            <div class="mini-stat">
              <div class="mini-number">200+</div>
              <div class="mini-label">Reviews Completed</div>
            </div>
          </div>
        </div>

        <!-- Benefits -->
        <div class="benefits-card">
          <h3>Reviewer Benefits</h3>
          <ul class="benefits-checklist">
            <li>Reviewer Certificate for each completed assignment</li>
            <li>Editorial Board pathway for high-performing reviewers</li>
            <li>Web of Science (Publons) integration for review credit</li>
            <li>Access to cutting-edge research in indigenous knowledge</li>
            <li>Professional development and networking opportunities</li>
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
document.getElementById('reviewerLoginForm').addEventListener('submit', function(e) {
  e.preventDefault();
  
  const email = this.email.value;
  const password = this.password.value;
  
  // Simple validation
  if (!email || !password) {
    alert('Please fill in all required fields.');
    return;
  }
  
  // Simulate login process
  alert('Login functionality would be implemented here. For now, this is a demo.');
  
  // In a real implementation, you would:
  // 1. Send AJAX request to server
  // 2. Validate credentials
  // 3. Redirect to reviewer dashboard
  console.log('Login attempt:', { email, password });
});

// Handle forgot password link
document.querySelector('.forgot-link').addEventListener('click', function(e) {
  e.preventDefault();
  alert('Password reset functionality would be implemented here. Please contact the editorial office for assistance.');
});

// Handle become reviewer link
document.querySelector('.login-footer a').addEventListener('click', function(e) {
  e.preventDefault();
  // Scroll to the requirements section or redirect to registration
  document.querySelector('.reviewer-left').scrollIntoView({ behavior: 'smooth' });
});
</script>

</body>
</html>
