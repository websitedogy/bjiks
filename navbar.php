<?php
// Navbar Component for BJIKS Website
?>
<style>
/* Navbar Styles */
/* TOP BRANDING BAR */
.top-bar{
  background:var(--navy);
  padding:9px 28px;
  display:flex;align-items:center;justify-content:space-between;gap:16px;
}
.brand-left{display:flex;align-items:center;gap:12px;margin-left:20px;}
.owl-wrap{width:60px;height:60px;flex-shrink:0;}
.org-name{font-size:11px;color:var(--gold);letter-spacing:.3px;line-height:1.5;}
.org-name strong{font-size:12.5px;letter-spacing:1.4px;font-weight:500;display:block;color:#E8C84A;}
.top-right{display:flex;align-items:center;gap:14px;}
.search-pill{
  background:rgba(255,255,255,.08);border:.5px solid rgba(212,175,55,.3);
  border-radius:20px;padding:8px 20px;font-size:12px;color:rgba(255,255,255,.6);
  display:flex;align-items:center;gap:7px;cursor:pointer;font-family:var(--sans);
  transition:background .2s;
}
.search-pill:hover{background:rgba(255,255,255,.14);}
.search-pill input{
  background:transparent;border:none;outline:none;
  color:var(--white);font-size:12px;width:250px;
  font-family:'DM Sans',sans-serif;
}
.search-pill input::placeholder{
  color:rgba(255,255,255,.5);
}

/* JOURNAL IDENTITY + MAIN NAV */
.journal-bar{
  background:var(--white);
  border-bottom:2.5px solid var(--gold);
  padding:16px 28px 0;
}
.journal-title{
  font-family:var(--serif);font-size:20px;font-weight:700;
  color:var(--navy);letter-spacing:.3px;line-height:1.3;margin-bottom:4px;
  text-align:center;
}
.journal-meta{text-align:center;font-size:10.5px;color:var(--text-light);letter-spacing:.5px;margin-bottom:12px;}
.main-nav{display:flex;justify-content:flex-start;gap:0;border-top:.5px solid var(--border);flex-wrap:wrap;padding-left:200px;}
.nav-btn{
  padding:9px 16px;font-size:11px;font-weight:500;letter-spacing:.9px;
  color:var(--navy);cursor:pointer;border-bottom:2.5px solid transparent;
  transition:all .2s;text-transform:uppercase;background:none;border-left:none;border-right:none;border-top:none;
  font-family:var(--sans);position:relative;text-decoration:none;display:inline-block;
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

/* Responsive Design */
@media(max-width:768px){
  .main-nav{padding-left:20px!important;}
  .top-bar{padding:12px 20px;}
  .owl-wrap{width:50px;height:50px;}
  .org-name{font-size:10px;}
  .org-name strong{font-size:11px;}
  .search-pill{padding:6px 12px;}
  .search-pill input{width:180px;}
}
@media(max-width:600px){
  .journal-title{font-size:15px;}
  .main-nav{justify-content:flex-start;overflow-x:auto;padding-left:20px!important;}
  .top-bar{flex-direction:column;gap:12px;padding:12px 20px;}
  .brand-left{width:100%;justify-content:center;}
  .top-right{width:100%;justify-content:center;}
  .search-pill{width:100%;max-width:300px;margin:0 auto;}
  .search-pill input{width:100%;}
  .journal-bar{padding:12px 20px 0;}
  .journal-meta{font-size:9px;line-height:1.4;margin-bottom:8px;}
  .nav-btn{padding:8px 12px;font-size:10px;white-space:nowrap;}
  .nav-right{margin-left:auto;padding-right:10px;}
  .register-btn,.login-btn{padding:6px 10px;font-size:9px;}
}
@media(max-width:480px){
  .owl-wrap{width:45px;height:45px;}
  .org-name{font-size:9px;text-align:center;}
  .org-name strong{font-size:10px;}
  .search-pill{padding:5px 10px;font-size:11px;}
  .search-pill input{font-size:11px;}
}
</style>

<!-- TOP BRANDING BAR -->
<header class="top-bar">
  <div class="brand-left">
    <div class="owl-wrap">
      <img src="images/logo.jpeg" alt="BJIKS Logo" width="60" height="60" style="border-radius:3px;">
    </div>
    <div class="org-name">
      <strong>RASA</strong>
      Refined-Research & Analytical Support Associates Private Limited.
    </div>
  </div>
  <div class="top-right">
    <div class="search-pill">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="2.5">
        <circle cx="11" cy="11" r="8"/>
        <path d="M21 21l-4.35-4.35"/>
      </svg>
      <input type="text" id="searchInput" placeholder="Search articles..." onkeyup="performSearch(event)">
    </div>
  </div>
</header>

<!-- JOURNAL IDENTITY + MAIN NAV -->
<div class="journal-bar">
  <div class="journal-title">Bharat Journal of Indigenous Knowledge Systems (BJIKS)</div>
  <div class="journal-meta">ISSN (Online): Pending &nbsp;·&nbsp; Published by RASA &nbsp;·&nbsp; Open Access &nbsp;·&nbsp; Peer Reviewed &nbsp;·&nbsp; Hyderabad, India</div>
  <nav class="main-nav">
    <a href="index.php" class="nav-btn active">Home</a>
    <a href="about.php" class="nav-btn">About</a>
    <a href="editorial.php" class="nav-btn">Editorial Board</a>
    <a href="guidelines.php" class="nav-btn">Submissions Guidelines</a>
    <a href="reviewer.php" class="nav-btn">Reviewer Portal</a>
    <a href="articles.php" class="nav-btn">Current Issues</a>
    <a href="submit.php" class="nav-btn">Submit Manuscript</a>
    <div class="nav-right">
      <a href="pages/register.php" class="nav-btn register-btn">Register</a>
      <a href="pages/login.php" class="nav-btn login-btn">Login</a>
    </div>
  </nav>
</div>
