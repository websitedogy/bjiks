<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Editorial Board - BJIKS</title>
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
  background:linear-gradient(135deg,var(--navy) 0%,var(--navy-l) 100%);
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

/* Tab Navigation */
.tab-nav{
  display:flex;justify-content:center;gap:0;
  border-bottom:2px solid var(--border);
  margin-bottom:32px;
}
.tab-btn{
  padding:12px 24px;
  background:none;border:none;
  font-size:14px;font-weight:600;
  color:var(--mid);cursor:pointer;
  border-bottom:3px solid transparent;
  transition:var(--trans);
  font-family:'DM Sans',sans-serif;
  text-transform:uppercase;letter-spacing:1px;
}
.tab-btn:hover{color:var(--navy);}
.tab-btn.active{
  color:var(--navy);
  border-bottom-color:var(--gold);
}

/* Tab Content */
.tab-content{display:none;}
.tab-content.active{display:block;}

/* Editor-in-Chief Card */
.eic-card{
  display:flex;align-items:center;gap:24px;
  background:var(--white);border-radius:12px;
  box-shadow:0 8px 32px rgba(0,33,71,.12);
  padding:32px;margin-bottom:32px;
  border-left:4px solid var(--gold);
}
.eic-avatar{
  width:120px;height:120px;flex-shrink:0;
  border-radius:50%;overflow:hidden;
  background:var(--gold-pale);
}
.eic-info{flex:1;}
.eic-info .title{
  font-size:14px;color:var(--gold);font-weight:600;
  text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;
}
.eic-info .name{
  font-family:'Cormorant Garamond',serif;
  font-size:28px;font-weight:700;color:var(--navy);
  margin-bottom:8px;
}
.eic-info .deg{
  font-size:16px;color:var(--mid);margin-bottom:8px;
  line-height:1.5;
}
.eic-info .spec{
  font-size:15px;color:var(--text-dark);line-height:1.5;
}
.eic-info .email{
  font-size:14px;color:var(--gold);margin-top:8px;
  font-weight:500;
}

/* Editors Layout */
.editors-layout{
  display:grid;grid-template-columns:1fr 1fr;
  gap:40px;align-items:start;
}
.editor-column{
  display:flex;flex-direction:column;
}

/* Editorial Grid */
.editorial-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
  gap:24px;margin-bottom:32px;
}
.board-member-card{
  background:var(--white);
  border-radius:12px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
  transition:var(--trans);
  display:flex;align-items:flex-start;gap:20px;
}
.board-member-card:hover{transform:translateY(-4px);box-shadow:0 8px 40px rgba(0,33,71,.14);}
.member-photo-area{
  width:80px;height:80px;
  border-radius:50%;
  overflow:hidden;
  flex-shrink:0;
  border:3px solid var(--gold);
  background:var(--cream);
}
.member-photo-area img{
  width:100%;height:100%;
  object-fit:cover;
}
.member-info{
  flex:1;
  display:flex;flex-direction:column;gap:4px;
}
.member-name{
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:600;color:var(--navy);
  line-height:1.3;
}
.member-designation{
  font-size:14px;color:var(--gold);
  font-weight:600;
  line-height:1.3;
}
.member-dept{
  font-size:13px;color:var(--mid);
  line-height:1.3;
}
.member-inst{
  font-size:12px;color:var(--mid);
  line-height:1.3;
  font-style:italic;
}
.member-email{
  font-size:12px;color:var(--navy);
  margin-top:8px;
}
.member-email a{
  color:var(--navy);text-decoration:none;
  transition:var(--trans);
}
.member-email a:hover{
  color:var(--gold);
}

/* Board Grid (Legacy) */
.board-grid{
  display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:24px;margin-bottom:32px;
}
.board-card{
  background:var(--white);
  border-radius:8px;
  border:1px solid rgba(0,33,71,.08);
  box-shadow:var(--shadow);
  padding:24px;
  transition:var(--trans);
}
.board-card:hover{transform:translateY(-4px);box-shadow:0 8px 40px rgba(0,33,71,.14);}
.board-avatar{
  width:60px;height:60px;
  border-radius:50%;
  background:var(--cream);
  display:flex;align-items:center;justify-content:center;
  font-family:'Cormorant Garamond',serif;
  font-size:24px;font-weight:700;color:var(--navy);
  margin:0 auto 16px;
}
.board-name{
  font-family:'Cormorant Garamond',serif;
  font-size:18px;font-weight:600;color:var(--navy);
  text-align:center;margin-bottom:8px;
}
.board-role{
  font-size:14px;color:var(--gold);
  text-align:center;margin-bottom:8px;
  font-weight:600;
}
.board-affil{
  font-size:13px;color:var(--mid);
  text-align:center;margin-bottom:8px;
}
.board-domain{
  font-size:12px;color:var(--mid);
  text-align:center;font-style:italic;
}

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

/* Footer styles moved to footer.php */

/* Responsive */
@media(max-width:768px){
  .main-nav{padding-left:20px!important;}
  .eic-card{flex-direction:column;text-align:center;gap:20px;}
  .eic-avatar{margin:0 auto;}
  .editors-layout{grid-template-columns:1fr;gap:32px;}
  .editorial-grid{grid-template-columns:1fr;}
  .board-member-card{padding:20px;}
  .board-member-avatar{width:60px;height:60px;}
  .board-member-info{margin-left:16px;}
  .board-member-info h3{font-size:16px;}
  .board-member-info p{font-size:13px;}
  .content-block{padding:24px;}
  .hero{padding:40px 20px;}
  .tab-nav{flex-wrap:overflow-x:auto;}
}
@media(max-width:480px){
  .main-nav{gap:0;padding-left:10px!important;}
  .nav-btn:nth-child(4),.nav-btn:nth-child(5){display:none;}
  .stats-grid{grid-template-columns:1fr;}
  .eic-avatar{width:80px;height:80px;font-size:32px;}
  .editorial-grid{grid-template-columns:1fr;}
  .board-member-card{padding:16px;}
  .member-photo-area{width:60px;height:60px;}
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner">
    <h1>Editorial <em>Leadership</em></h1>
    <p>Meet the distinguished scholars and experts leading BJIKS in advancing Indigenous Knowledge Systems research worldwide.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    
    <!-- Tab Navigation -->
    <div class="tab-nav">
      <button class="tab-btn active" onclick="showTab('eic',this)">Editor-in-Chief</button>
      <button class="tab-btn" onclick="showTab('board',this)">Full Board</button>
      <button class="tab-btn" onclick="showTab('advisory',this)">Advisory Panel</button>
    </div>

    <!-- Editor-in-Chief Tab -->
    <div id="eic" class="tab-content active">
      <div class="editors-layout">
        <!-- Editor-in-Chief -->
        <div class="editor-column">
          <div class="eic-card">
            <div class="eic-avatar">
              <img src="images/board/Katherasala.jpeg" alt="Dr. Srinivas Katherasala" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            </div>
            <div class="eic-info">
              <div class="title">Editor</div>
              <div class="name">Dr. Srinivas Katherasala</div>
              <div class="deg">PhD - Social Work, Osmania University, Hyderabad</div>
              <div class="spec">Managing Direcor & CEO, REFINED-RESEARCH & ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</div>
            </div>
          </div>

          <div class="content-block">
            <h2>Editor's Vision</h2>
            <p>Dr. Srinivas Katherasala leads BJIKS with a vision to bridge indigenous knowledge systems with contemporary academic discourse. His expertise in social work and indigenous studies provides the foundation for rigorous scholarly evaluation of manuscripts addressing traditional wisdom and modern societal challenges.</p>
            
            <h3>Research Focus</h3>
            <ul>
              <li>Indigenous agricultural practices and food security systems</li>
              <li>Traditional water management and environmental conservation</li>
              <li>Social philosophy and community-based governance</li>
              <li>Ethnographic research methodologies in indigenous contexts</li>
              <li>Policy integration of traditional knowledge systems</li>
            </ul>

            <h3>Academic Contributions</h3>
            <p>With over 15 years of experience in social work research and indigenous studies, Dr. Katherasala has published extensively on topics ranging from sustainable agriculture to community development. His work emphasizes the importance of preserving traditional knowledge while adapting it to contemporary challenges.</p>
          </div>
        </div>

        <!-- Executive Editor -->
        <div class="editor-column">
          <div class="eic-card">
            <div class="eic-avatar">
              <img src="images/board/ram.jpeg" alt="Dr. Ram Shepherd Bheenaveni" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            </div>
            <div class="eic-info">
              <div class="title">Executive Editor</div>
              <div class="name">Dr. Ram Shepherd Bheenaveni</div>
              <div class="deg">Assistant Professor & Chairperson Board of Studies</div>
              <div class="spec">Department of Sociology & Social Work, Osmania University, Hyderabad</div>
              <div class="email">Email: bheenaveni@osmania.ac.in</div>
            </div>
          </div>

          <div class="content-block">
            <h2>Executive Editor's Profile</h2>
            <p>Dr. Ram Shepherd Bheenaveni brings extensive expertise in sociology and social work to the BJIKS editorial team. As Assistant Professor and Chairperson of Board of Studies at Osmania University, he plays a crucial role in shaping academic discourse and research methodologies in indigenous knowledge systems.</p>
            
            <h3>Academic Leadership</h3>
            <ul>
              <li>Chairperson of Board of Studies, Department of Sociology & Social Work</li>
              <li>Expertise in social theory and indigenous community development</li>
              <li>Research focus on rural sociology and social transformation</li>
              <li>Commitment to interdisciplinary research approaches</li>
              <li>Advocate for evidence-based policy development</li>
            </ul>

            <h3>Research Contributions</h3>
            <p>Dr. Bheenaveni's academic work emphasizes the intersection of traditional knowledge systems with modern social theory. His research contributes to understanding how indigenous practices can inform contemporary social work methodologies and community development strategies.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Full Board Tab -->
    <div id="board" class="tab-content">
      <div class="content-block">
        <h2>Editorial Board</h2>
        <p style="margin-bottom: 20px; color: #555;">The BJIKS Editorial Board comprises distinguished scholars from premier national and institutions, ensuring the highest standards of peer-review and academic excellence.</p>
      </div>

      <div class="editorial-grid">
        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/one.jpg" alt="Prof. Sudershan Pasupuleti">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Sudershan Pasupuleti</span>
            <span class="member-designation">Professor & Associate Dean</span>
            <span class="member-dept">School of Social Work</span>
            <span class="member-inst">The University of Texas Rio Grande Valley, USA</span>
            <div class="member-email">📧 <a href="mailto:sudershan.pasupuleti@utrgv.edu">sudershan.pasupuleti@utrgv.edu</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/srinivas.jpeg" alt="Prof. Gurram Srinivas">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Gurram Srinivas</span>
            <span class="member-designation">Professor</span>
            <span class="member-dept">CSSS, School of Social Sciences</span>
            <span class="member-inst">Jawaharlal Nehru University, New Delhi</span>
            <div class="member-email">📧 <a href="mailto:gsrinivas@mail.jnu.ac.in">gsrinivas@mail.jnu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/Jayanti.jpeg" alt="Prof. Jayanti Dutta">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Jayanti Dutta</span>
            <span class="member-designation">Professor and Programme-Director</span>
            <span class="member-dept">Malviya Mission Teachers' Training Centre</span>
            <span class="member-inst">Panjab University, Chandigarh</span>
            <div class="member-email">📧 <a href="mailto:jayanti@pu.ac.in">jayanti@pu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/Shashi_Punam.jpeg" alt="Prof. Shashi Punam">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Shashi Punam</span>
            <span class="member-designation">Professor</span>
            <span class="member-dept">Department of Social Work</span>
            <span class="member-inst">Central University of Himachal Pradesh, India</span>
            <div class="member-email">📧 <a href="mailto:shashipunam@hpcu.ac.in">shashipunam@hpcu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/Birdal.jpg" alt="Prof. Birpal Singh">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Birpal Singh</span>
            <span class="member-designation">Professor and Chairperson</span>
            <span class="member-dept">Panchayat Administration & Nyaya Panchayat</span>
            <span class="member-inst">National Law Institute University (NLIU), Bhopal</span>
            <div class="member-email">📧 <a href="mailto:birpalsingh@nliu.ac.in">birpalsingh@nliu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/Suresh_sir.jpeg" alt="Prof. Suresh Naik">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Suresh Naik</span>
            <span class="member-designation">Professor</span>
            <span class="member-dept">Department of Economics</span>
            <span class="member-inst">University of Mangalore, Karnataka, India</span>
            <div class="member-email">📧 <a href="mailto:sureshkumbhashi@mangaloreuniversity.ac.in">sureshkumbhashi@mangaloreuniversity.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/suneetha.jpeg" alt="Prof. Suneetha V">
          </div>
          <div class="member-info">
            <span class="member-name">Prof. Suneetha V</span>
            <span class="member-designation">Professor and Principal</span>
            <span class="member-dept">Department of Sociology, Govt. First Grade College</span>
            <span class="member-inst">Affiliated to Mangalore University, Karnataka, India</span>
            <div class="member-email">📧 <a href="mailto:udupi_suneetha@yahoo.com">udupi_suneetha@yahoo.com</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/shankar.jpeg" alt="Dr. Shankar Paripally">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Shankar Paripally</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Department of Education Policy</span>
            <span class="member-inst">National Institute of Educational Planning and Administration</span>
            <span class="member-inst">(A Deemed to be University), Under Ministry of Education</span>
            <div class="member-email">📧 <a href="mailto:shankar@niepa.ac.in">shankar@niepa.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/Sucharita.jpeg" alt="Dr. Sucharita Pujari">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Sucharita Pujari</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Centre for PG Studies & CHRD</span>
            <span class="member-inst">NIRD&PR, Hyderabad, Telangana, India</span>
            <div class="member-email">📧 <a href="mailto:sucharitapujari@nird.gov.in">sucharitapujari@nird.gov.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/jai.png" alt="Dr. Jai Singh">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Jai Singh</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">Department of English Literature</span>
            <span class="member-inst">EFL University, Hyderabad, Telangana, India</span>
            <div class="member-email">📧 <a href="mailto:jai@efluniversity.ac.in">jai@efluniversity.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/Krishna.jpg" alt="Dr. Krishna Reddy Chittedi">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Krishna Reddy Chittedi</span>
            <span class="member-designation">Associate Professor</span>
            <span class="member-dept">School of Economics</span>
            <span class="member-inst">University of Hyderabad, Telangana, India</span>
            <div class="member-email">📧 <a href="mailto:krc@uohyd.ac.in">krc@uohyd.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/shankar-sharma.webp" alt="Dr. Gouri Shankar Sharma">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Gouri Shankar Sharma</span>
            <span class="member-designation"> Dean-HR (PGDM) & Associate Professor</span>
            <span class="member-dept">GNIOT Institute of Management Studies (GIMS)</span>
            <span class="member-inst">University of Jharkhand / GIMS, Uttar Pradesh, India</span>
            <div class="member-email">📧 <a href="mailto:gourishankarsharma@gims.net.in">gourishankarsharma@gims.net.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/ram.jpeg" alt="Dr. Ram Shepherd Bheenaveni">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Ram Shepherd Bheenaveni</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Department of Sociology</span>
            <span class="member-inst">Osmania University, Hyderabad, Telangana, India</span>
            <div class="member-email">📧 <a href="mailto:bheenaveni@osmania.ac.in">bheenaveni@osmania.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/ramulu.jpeg" alt="Dr. Sreeramulu Gosikonda">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Sreeramulu Gosikonda</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Department of Sociology</span>
            <span class="member-inst">Banaras Hindu University (BHU), Uttar Pradesh, India</span>
            <div class="member-email">📧 <a href="mailto:sreeramulug@bhu.ac.in">sreeramulug@bhu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/aks.jpeg" alt="Dr Anil Kumar Singh">
          </div>
          <div class="member-info">
            <span class="member-name">Dr Anil Kumar Singh</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Tourism Management</span>
            <span class="member-inst">Banaras Hindu University (BHU), Uttar Pradesh, India</span>
            <div class="member-email">📧 <a href="mailto:akstourism@bhu.ac.in">akstourism@bhu.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card">
          <div class="member-photo-area">
            <img src="images/board/smruti_Ranjan_Dhal.jpeg" alt="Dr. Smruti Ranjan Dhal">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Smruti Ranjan Dhal</span>
            <span class="member-designation">Assistant Professor</span>
            <span class="member-dept">Dept. of Gandhian Thoughts and Peace Studies</span>
            <span class="member-inst">Central University of Gujarat, India</span>
            <div class="member-email">📧 <a href="mailto:smruti.dhal@cug.ac.in">smruti.dhal@cug.ac.in</a></div>
          </div>
        </div>

        <div class="board-member-card" style="border-bottom-color: var(--gold);">
          <div class="member-photo-area">
            <img src="images/board/katherasala.jpeg" alt="Dr. Srinivas Katherasala">
          </div>
          <div class="member-info">
            <span class="member-name">Dr. Srinivas Katherasala</span>
            <span class="member-designation">Editor & Publisher</span>
            <span class="member-dept">Refined Research & Academic Support Associates (RASA)</span>
            <span class="member-inst">Director & CEO, RASA Pvt. Ltd., Hyderabad, India</span>
            <div class="member-email">📧 <a href="mailto:editor.bjiks@rasa.org">editor.bjiks@rasa.org</a></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Advisory Panel Tab -->
    <div id="advisory" class="tab-content">
      <div class="content-block">
        <h2>Advisory Panel</h2>
        <p>Our distinguished advisory panel comprises leading scholars from prestigious institutions worldwide, providing strategic guidance and ensuring the highest academic standards for BJIKS publications.</p>
        
        <h3>Panel Responsibilities</h3>
        <ul>
          <li><strong>International Collaboration:</strong> Experts from BHU, NIEPA, JNU, UTRGV and Osmania University, and international institutions</li>
          <li><strong>Interdisciplinary Expertise:</strong> Covering all social sciences including sociology, anthropology, economics, law, and environmental sciences</li>
          <li><strong>Indigenous Knowledge Focus:</strong> Specialists in traditional knowledge systems and community-based research</li>
          <li><strong>Policy Integration:</strong> Advisors with experience in translating research into policy recommendations</li>
        </ul>

        <h3>Strategic Guidance</h3>
        <p>The advisory panel meets quarterly to review journal progress, discuss emerging trends in indigenous knowledge research, and provide recommendations for special issues and thematic collections. Their expertise ensures that BJIKS remains at the forefront of academic publishing in this vital field.</p>

        <h3>Global Network</h3>
        <p>Through our advisory panel's extensive international network, BJIKS maintains connections with researchers and institutions across Asia, Africa, Europe, and the Americas. This global perspective enriches our publication scope and ensures diverse representation of indigenous knowledge systems worldwide.</p>
      </div>

      <div class="content-block">
        <h2>Join Our Editorial Team</h2>
        <p>BJIKS welcomes expressions of interest from qualified scholars who wish to contribute to our editorial mission. Ideal candidates should have:</p>
        <ul>
          <li>PhD in relevant field with focus on indigenous knowledge systems</li>
          <li>Strong publication record in peer-reviewed journals</li>
          <li>Experience with academic peer review processes</li>
          <li>Commitment to ethical research practices</li>
          <li>Interest in bridging traditional knowledge with contemporary scholarship</li>
        </ul>
        <p><strong>Contact:</strong> editor.bjiks@rasaedu.org for editorial opportunities.</p>
      </div>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>

<script>
function showTab(tabName, btn) {
  // Hide all tab contents
  document.querySelectorAll('.tab-content').forEach(content => {
    content.classList.remove('active');
  });
  
  // Remove active class from all tab buttons
  document.querySelectorAll('.tab-btn').forEach(button => {
    button.classList.remove('active');
  });
  
  // Show selected tab content
  document.getElementById(tabName).classList.add('active');
  
  // Add active class to clicked button
  btn.classList.add('active');
}
</script>

</body>
</html>
