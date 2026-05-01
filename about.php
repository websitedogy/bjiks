<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>About BJIKS - Bharat Journal of Indigenous Knowledge Systems</title>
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


.register-btn{
  background:var(--gold)!important;color:var(--navy)!important;
  border:1px solid var(--gold)!important;border-radius:3px;
  padding:8px 16px!important;font-weight:600;
}
.register-btn:hover{
  background:var(--gold-l)!important;color:var(--navy)!important;
  transform:translateY(-1px);
}
.login-btn{
  background:transparent!important;color:var(--gold)!important;
  border:1px solid var(--gold)!important;border-radius:3px;
  padding:8px 16px!important;font-weight:600;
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

/* Mission Section */
.mission-grid{
  display:grid;grid-template-columns:1fr 1fr;
  gap:32px;margin-top:32px;
}
.mission-card{
  background:var(--cream);
  border-radius:8px;
  padding:24px;
  border-left:4px solid var(--gold);
}
.mission-card h3{
  font-size:20px;color:var(--navy);margin-bottom:12px;
}
.mission-card p{
  font-size:14px;color:var(--mid);line-height:1.6;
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
  .mission-grid{grid-template-columns:1fr;}
  .stats-grid{grid-template-columns:repeat(2,1fr);}
  .content-block{padding:24px;}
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
    <h1>About <em>BJIKS</em></h1>
    <p>Bharat Journal of Indigenous Knowledge Systems (BJIKS) is a premier academic publication dedicated to preserving, documenting, and advancing indigenous knowledge systems across India and beyond.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    
    <!-- Journal Mission -->
    <div class="content-block">
      <h2>Our Mission & Vision</h2>
      <p>BJIKS serves as a scholarly platform for researchers, practitioners, and communities to share indigenous knowledge systems that have been passed down through generations. Our mission is to bridge traditional wisdom with contemporary academic discourse while ensuring the preservation and recognition of indigenous intellectual heritage.</p>
      
      <div class="mission-grid">
        <div class="mission-card">
          <h3>Preserve</h3>
          <p>Document and preserve indigenous knowledge systems, practices, and traditions that risk being lost in modernization.</p>
        </div>
        <div class="mission-card">
          <h3>Research</h3>
          <p>Facilitate rigorous academic research on indigenous knowledge across disciplines including sociology, anthropology, environmental science, and policy studies.</p>
        </div>
        <div class="mission-card">
          <h3>Bridge</h3>
          <p>Create meaningful dialogue between traditional knowledge holders and academic researchers to foster collaborative learning.</p>
        </div>
        <div class="mission-card">
          <h3>Impact</h3>
          <p>Influence policy and practice by showcasing the relevance and applicability of indigenous knowledge in addressing contemporary challenges.</p>
        </div>
      </div>
    </div>

    <!-- Journal Scope -->
    <div class="content-block">
      <h2>Scope of the Journal</h2>
      <p>The Bharat Journal of Indigenous Knowledge Systems (BJIKS) is a premier, peer-reviewed interdisciplinary journal dedicated to the "Social Science Universe." We seek to bridge the gap between ancient wisdom and modern scientific inquiry. Our scope is intentionally broad, focusing on the global capacity of indigenous knowledge systems to provide sustainable solutions for contemporary challenges.</p>
      
      <p>We welcome original research, critical reviews, and policy analyses across the following integrated domains:</p>
      
      <h3>1. Governance, Law & Public Policy</h3>
      <ul>
        <li><strong>Political Science & Jurisprudence:</strong> Analysis of customary laws, tribal governance models, and the interaction between traditional legal systems and modern constitutional frameworks.</li>
        <li><strong>Public Administration:</strong> Research on indigenous models of bureaucracy, community-led administrative practices, and the decentralization of public services.</li>
        <li><strong>Intellectual Property Rights (IPR):</strong> Safeguarding the rights of indigenous knowledge holders and traditional cultural expressions in a globalized economy.</li>
        <li><strong>Geopolitics of Knowledge:</strong> How traditional worldviews and indigenous diplomacy influence contemporary international relations and global policy-making.</li>
      </ul>
      
      <h3>2. Social Structures & Human Welfare</h3>
      <ul>
        <li><strong>Sociology & Social Anthropology:</strong> Studies on community structures, social stratification, inclusive practices for marginalized populations, and the evolution of rural social systems.</li>
        <li><strong>Social Work & Community Development:</strong> Applying indigenous values to social welfare, community-led resilience in times of crisis, and methodologies that respect the cultural integrity of marginalized groups.</li>
        <li><strong>Rural Sociology:</strong> Analysis of social dynamics in non-urban settings and the preservation of communal bonds and sustainable livelihoods.</li>
      </ul>
      
      <h3>3. Philosophy, Education & History</h3>
      <ul>
        <li><strong>Global Social Philosophy:</strong> Inquiry into ethical frameworks, the philosophy of social justice, and the intellectual contributions of global social reformers toward equitable societies.</li>
        <li><strong>Inclusive Pedagogy & Education:</strong> Research on ethno-education, the cognitive importance of mother tongues, and integrating traditional knowledge into modern educational curricula.</li>
        <li><strong>Heritage & Historical Studies:</strong> Documentation of cultural heritage, oral histories, and archaeological perspectives on ancient civilizational knowledge and local technologies.</li>
      </ul>
      
      <h3>4. Ecology, Economy & Wellness</h3>
      <ul>
        <li><strong>Ecological Sciences & Sustainable Agriculture:</strong> Research on traditional soil management, indigenous irrigation, biodiversity conservation, and the role of organic traditions in global food security.</li>
        <li><strong>Development Economics:</strong> Exploration of indigenous economic models, the political economy of natural resource management, and sustainable vocational knowledge.</li>
        <li><strong>Indigenous Psychology & Wellness:</strong> Studies on community-based healing systems, traditional mental health practices, and the psychology of collective identity.</li>
      </ul>
      
      <h3>Universal Knowledge & Interdisciplinary Commitment</h3>
      <p>BJIKS is not limited to any single community, region, or narrow philosophy. We are dedicated to a wider, interdisciplinary seeking that views indigenous knowledge not as a relic of the past, but as a living, breathing science.</p>
      <p>By fostering a dialogue between various fieldsâfrom Public Administration to Sustainable Ecologyâwe aim to publish research that has a high impact on both the academic community and global policy-making.</p>
    </div>

    <!-- Editorial Excellence -->
    <div class="content-block">
      <h2>Editorial Excellence</h2>
      <p>BJIKS maintains the highest standards of academic publishing through rigorous peer review, professional editorial support, and commitment to scholarly integrity. Our editorial process ensures that every published article meets international standards of academic excellence while respecting the ethical considerations of working with indigenous communities.</p>
      
      <h3>Quality Assurance</h3>
      <ul>
        <li>Double-blind peer review process with experts from relevant fields</li>
        <li>Professional copyediting and typesetting using industry-standard templates</li>
        <li>Plagiarism screening using advanced detection tools</li>
        <li>Ethical compliance with international research standards</li>
        <li>DOI assignment for permanent citation and discoverability</li>
      </ul>
    </div>

    <!-- Statistics -->
    <div class="content-block">
      <h2>Journal Impact</h2>
      <div class="stats-grid">
        <div class="stat-item">
          <div class="stat-number">2026</div>
          <div class="stat-label">Founded</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">4</div>
          <div class="stat-label">Issues Per Year</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">Open</div>
          <div class="stat-label">Access</div>
        </div>
      </div>
    </div>

    <!-- Publisher Information -->
    <div class="content-block">
      <h2>Publisher Information</h2>
      <p>BJIKS is published by Refined-Research & Analytical Support Associates (RASA) Private Limited, Hyderabad, India. RASA brings together expertise in academic publishing, research methodology, and indigenous studies to ensure the highest quality publication standards.</p>
      
      <h3>About RASA</h3>
      <p>RASA Private Limited is committed to advancing scholarly communication and supporting academic excellence across disciplines. With a focus on indigenous knowledge systems and social sciences, RASA provides comprehensive publishing services including editorial support, research methodology assistance, and dissemination strategies.</p>
      
      <h3>Contact Information</h3>
      <ul>
        <li><strong>Publisher:</strong> RASA Private Limited, Hyderabad, India</li>
        <li><strong>Email:</strong> editorial@bjiks.rasa.org.in</li>
        <li><strong>Website:</strong> www.bjiks.rasa.org.in</li>
        <li><strong>Address:</strong> Hyderabad, Telangana, India</li>
      </ul>
    </div>

  </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>
