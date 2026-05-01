<?php require_once 'pages/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>BJIKS — Bharat Journal of Indigenous Knowledge Systems</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Crimson+Text:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
<style>
/* ═══════════════════════════════════════════════
   GLOBAL TOKENS
═══════════════════════════════════════════════ */
:root{
  --navy:#002147;
  --navy-dark:#001630;
  --navy-mid:#003070;
  --gold:#D4AF37;
  --gold-light:#F0D078;
  --gold-pale:#FAF3D3;
  --gold-dark:#A8880F;
  --off-white:#F8F6F0;
  --light-grey:#F2F0EA;
  --border:#E4DFC8;
  --text-dark:#1A1A1A;
  --text-mid:#555;
  --text-light:#888;
  --white:#fff;
  --serif:'Playfair Display',Georgia,serif;
  --sans:'DM Sans',system-ui,sans-serif;
  --crimson:'Crimson Text',Georgia,serif;
}
*{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:var(--sans);background:var(--off-white);color:var(--text-dark);font-size:15px;line-height:1.7;}

/* ═══════════════════════════════════════════════
   UTILITY
═══════════════════════════════════════════════ */
.container{max-width:1160px;margin:0 auto;padding:0 28px;}
.section-pad{padding:56px 0;}
.serif{font-family:var(--serif);}
.gold{color:var(--gold);}
.navy{color:var(--navy);}
.hidden{display:none!important;}
.page{display:none;}
.page.active{display:block;}

/* ═══════════════════════════════════════════════
   ANNOUNCEMENT STRIP
═══════════════════════════════════════════════ */
.announce-strip{
  background:var(--navy);
  padding:7px 28px;
  display:flex;align-items:center;justify-content:space-between;gap:16px;
  font-size:12px;
}
.announce-strip .msg{color:rgba(255,255,255,0.7);display:flex;align-items:center;gap:10px;}
.announce-strip .badge{
  background:var(--gold);color:var(--navy);
  font-size:9px;font-weight:500;letter-spacing:1px;text-transform:uppercase;
  padding:2px 8px;border-radius:2px;flex-shrink:0;
}
.announce-strip .dismiss{color:rgba(255,255,255,0.4);cursor:pointer;font-size:16px;line-height:1;}

/* ═══════════════════════════════════════════════
   ALL ISSUES SECTION — CLEAN SIDEBAR LAYOUT
   (matches reference: left list + right panel)
═══════════════════════════════════════════════ */
.all-issues-section{
  background:var(--off-white);
  padding:0;
  border-bottom:.5px solid var(--border);
}
.all-issues-inner{
  display:grid;
  grid-template-columns:300px 1fr;
  min-height:520px;
  max-width:1160px;        /* ADD */
  margin:0 auto;           /* ADD — centers the whole block */
  padding:0 20px;          /* ADD — matches .container side padding */
  gap:0;
}

/* LEFT SIDEBAR */
/* LEFT SIDEBAR */
.ai-sidebar{
  background:var(--white);
  border-right:.5px solid var(--border);
  border-left:.5px solid var(--border);  /* ADD */
  border-top:.5px solid var(--border);   /* ADD */
  border-bottom:.5px solid var(--border);/* ADD */
  padding:0;
  margin-top:32px;         /* ADD — top breathing room */
  margin-bottom:32px;      /* ADD — bottom breathing room */
  border-radius:6px 0 0 6px; /* ADD */
  overflow:hidden;           /* ADD */
}
.ai-sidebar-head{
  padding:20px 24px 14px;
  border-bottom:2px solid var(--gold);
}
.ai-sidebar-head h2{
  font-family:var(--serif);font-size:18px;font-weight:700;
  color:var(--navy);letter-spacing:.2px;
}
.vol-list{
  list-style:none;padding:0;margin:0;
}
.vol-item{}
.vol-trigger{
  display:flex;align-items:center;justify-content:space-between;
  padding:13px 24px;
  cursor:pointer;
  border-bottom:.5px solid var(--border);
  transition:background .15s,color .15s;
  background:none;width:100%;text-align:left;
  font-family:var(--sans);
}
.vol-trigger:hover{background:var(--light-grey);}
.vol-trigger.active{
  background:var(--gold-pale);
  border-left:3px solid var(--gold);
  padding-left:21px;
}
.vol-trigger-label{
  font-size:14px;font-weight:600;color:var(--navy);
}
.vol-trigger.active .vol-trigger-label{color:var(--navy);}
.vol-arrow{
  font-size:11px;color:var(--text-light);
  transition:transform .2s;flex-shrink:0;
}
.vol-trigger.active .vol-arrow{
  transform:rotate(90deg);
  color:var(--gold-dark);
}

/* Issue sub-items inside expanded volume */
.vol-issues{
  display:none;
  background:var(--light-grey);
  border-bottom:.5px solid var(--border);
}
.vol-issues.open{display:block;}
.issue-trigger{
  display:flex;align-items:center;justify-content:space-between;
  padding:10px 24px 10px 36px;
  cursor:pointer;border-bottom:.5px solid rgba(228,223,200,.6);
  background:none;width:100%;text-align:left;font-family:var(--sans);
  transition:background .15s;
}
.issue-trigger:last-child{border-bottom:none;}
.issue-trigger:hover{background:rgba(212,175,55,.08);}
.issue-trigger.active{
  background:var(--gold-pale);
  font-weight:600;
}
.issue-trigger-label{
  font-size:13px;color:var(--navy);
}
.issue-trigger.active .issue-trigger-label{color:var(--navy);font-weight:600;}
.issue-trigger-year{
  font-size:11px;color:var(--text-light);
}

/* RIGHT PANEL */
.ai-panel{
  background:var(--white);
  padding:36px 40px;
  display:flex;
  flex-direction:column;
  margin-top:32px;           /* ADD — matches sidebar */
  margin-bottom:32px;        /* ADD */
  border:.5px solid var(--border); /* ADD */
  border-left:none;                /* ADD — shared border with sidebar */
  border-radius:0 6px 6px 0;      /* ADD */
}
.ai-panel-empty{
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  height:100%;text-align:center;color:var(--text-light);
  flex:1;
}
.ai-panel-empty svg{opacity:.25;margin-bottom:16px;}
.ai-panel-empty p{font-size:14px;line-height:1.7;}

/* Issue detail panel content */
.issue-detail-head{
  display:flex;align-items:flex-start;gap:28px;
  padding-bottom:24px;border-bottom:.5px solid var(--border);
  margin-bottom:24px;
}
.issue-detail-cover{
  width:100px;flex-shrink:0;
  background:var(--navy);border-radius:4px;
  box-shadow:4px 6px 20px rgba(0,33,71,.25);
  overflow:hidden;
}
.issue-detail-cover-top{
  background:var(--gold);padding:8px 10px;text-align:center;
}
.issue-detail-cover-top span{
  font-family:var(--serif);font-size:16px;font-weight:700;color:var(--navy);display:block;
}
.issue-detail-cover-body{
  padding:10px;text-align:center;
}
.issue-detail-cover-body img{
  width:64px;height:auto;object-fit:contain;
}
.issue-detail-cover-foot{
  background:rgba(212,175,55,.12);padding:5px 8px;text-align:center;
  border-top:.5px solid rgba(212,175,55,.3);
}
.issue-detail-cover-foot span{
  font-size:8px;color:var(--gold);letter-spacing:.8px;text-transform:uppercase;
}
.issue-detail-meta{}
.issue-detail-tag{
  display:inline-block;font-size:9px;font-weight:500;letter-spacing:1.2px;
  text-transform:uppercase;color:var(--gold-dark);background:var(--gold-pale);
  border:.5px solid rgba(168,136,15,.2);padding:3px 10px;border-radius:2px;
  margin-bottom:10px;
}
.issue-detail-title{
  font-family:var(--serif);font-size:22px;font-weight:700;
  color:var(--navy);margin-bottom:6px;line-height:1.3;
}
.issue-detail-date{
  font-size:13px;color:var(--text-mid);margin-bottom:10px;
}
.issue-detail-stats{
  display:flex;gap:18px;flex-wrap:wrap;margin-bottom:14px;
}
.issue-detail-stat{
  font-size:12px;color:var(--text-light);
  display:flex;align-items:center;gap:5px;
}
.issue-detail-stat strong{color:var(--navy);font-size:14px;}
.issue-detail-actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:4px;}
.btn-primary{
  background:var(--gold);color:var(--navy);border:none;border-radius:3px;
  padding:10px 20px;font-family:var(--sans);font-size:11.5px;font-weight:600;
  letter-spacing:.8px;text-transform:uppercase;cursor:pointer;
  transition:background .2s,transform .1s;
}
.btn-primary:hover{background:var(--gold-light);}
.btn-outline{
  background:transparent;color:var(--navy);border:.5px solid var(--border);
  border-radius:3px;padding:10px 20px;font-family:var(--sans);font-size:11.5px;
  font-weight:500;letter-spacing:.8px;text-transform:uppercase;cursor:pointer;
  transition:all .2s;
}
.btn-outline:hover{background:var(--light-grey);}

/* Articles list in panel */
.issue-articles-head{
  font-family:var(--serif);font-size:16px;font-weight:600;
  color:var(--navy);margin-bottom:14px;
  display:flex;align-items:center;justify-content:space-between;
}
.article-row{
  display:flex;align-items:flex-start;gap:14px;
  padding:14px 0;border-bottom:.5px solid var(--border);
}
.article-row:last-child{border-bottom:none;}
.article-row-num{
  width:28px;height:28px;border-radius:50%;background:var(--gold-pale);
  display:flex;align-items:center;justify-content:center;
  font-size:11px;font-weight:600;color:var(--gold-dark);flex-shrink:0;margin-top:2px;
}
.article-row-body{flex:1;}
.article-row-type{
  font-size:9.5px;font-weight:500;letter-spacing:1px;text-transform:uppercase;
  color:var(--gold-dark);margin-bottom:3px;
}
.article-row-title{
  font-family:var(--serif);font-size:14px;font-weight:600;
  color:var(--navy);margin-bottom:3px;line-height:1.4;
}
.article-row-author{font-size:12px;color:var(--text-mid);}
.article-row-doi{font-size:11px;color:var(--text-light);}
.article-row-actions{display:flex;gap:6px;margin-top:6px;}
.btn-sm{
  padding:4px 12px;font-size:10.5px;font-weight:500;border-radius:2px;
  cursor:pointer;font-family:var(--sans);letter-spacing:.4px;
}
.btn-sm-gold{background:var(--gold);color:var(--navy);border:none;}
.btn-sm-gold:hover{background:var(--gold-light);}
.btn-sm-outline{background:transparent;color:var(--navy);border:.5px solid var(--border);}
.btn-sm-outline:hover{background:var(--light-grey);}

/* No articles placeholder */
.no-articles-msg{
  padding:32px 0;text-align:center;color:var(--text-light);font-size:13px;
}

/* ═══════════════════════════════════════════════
   STATS BAR
═══════════════════════════════════════════════ */
.stats-bar{background:var(--navy);padding:18px 28px;}
.stats-grid{display:flex;gap:0;justify-content:center;}
.stat-item{text-align:center;padding:0 36px;border-right:.5px solid rgba(212,175,55,.2);}
.stat-item:last-child{border-right:none;}
.stat-num{font-family:var(--serif);font-size:28px;font-weight:700;color:var(--gold);line-height:1;}
.stat-lbl{font-size:10.5px;color:rgba(255,255,255,.55);letter-spacing:.8px;text-transform:uppercase;margin-top:4px;}

/* ═══════════════════════════════════════════════
   SECTION HEADERS
═══════════════════════════════════════════════ */
.sec-header{text-align:center;margin-bottom:40px;}
.sec-tag{
  display:inline-block;font-size:10px;font-weight:500;letter-spacing:1.5px;
  text-transform:uppercase;color:var(--gold-dark);background:var(--gold-pale);
  border:.5px solid rgba(168,136,15,.2);padding:4px 14px;border-radius:2px;margin-bottom:12px;
}
.sec-title{font-family:var(--serif);font-size:30px;font-weight:700;color:var(--navy);margin-bottom:10px;}
.sec-sub{font-size:15px;color:var(--text-mid);max-width:580px;margin:0 auto;line-height:1.7;}
.gold-rule{width:50px;height:2px;background:var(--gold);margin:14px auto 0;}

/* ═══════════════════════════════════════════════
   HERO SECTION
═══════════════════════════════════════════════ */
.hero-section{
  background:linear-gradient(135deg,var(--navy),var(--navy-dark));
  padding:60px 0;
  position:relative;
  overflow:hidden;
}
.hero-container{
  max-width:1200px;margin:0 auto;padding:0 20px;
}
.hero-content{
  display:grid;grid-template-columns:1fr 1fr;
  gap:60px;align-items:center;
}
.hero-left{
  display:flex;justify-content:center;align-items:center;
}
.hero-image{
  max-width:80%;height:auto;
  max-height:400px;
  border-radius:12px;
  box-shadow:0 20px 40px rgba(0,0,0,0.3);
  transition:transform 0.3s ease;
  object-fit:contain;
}
.hero-image:hover{
  transform:scale(1.02);
}
.hero-right h1{
  font-family:'Cormorant Garamond',serif;
  font-size:42px;font-weight:700;
  color:var(--gold);margin-bottom:24px;
  line-height:1.2;
}
.hero-right p{
  font-size:18px;line-height:1.7;
  color:rgba(255,255,255,0.9);
  margin:0;
}

/* ═══════════════════════════════════════════════
   SCOPE SECTION
═══════════════════════════════════════════════ */
.scope-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;}
.scope-card{
  background:var(--white);border:.5px solid var(--border);border-radius:6px;
  padding:18px 20px;border-top:3px solid var(--gold);transition:transform .2s,box-shadow .2s;
}
.scope-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,33,71,.08);}
.scope-icon{font-size:24px;margin-bottom:10px;}
.scope-name{font-family:var(--serif);font-size:14px;font-weight:600;color:var(--navy);margin-bottom:6px;}
.scope-desc{font-size:12px;color:var(--text-mid);line-height:1.6;}

/* ═══════════════════════════════════════════════
   TWO / THREE COLUMN
═══════════════════════════════════════════════ */
.two-col{display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:start;}
.three-col{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}

/* ═══════════════════════════════════════════════
   CONTENT BLOCKS
═══════════════════════════════════════════════ */
.content-block{background:var(--white);border:.5px solid var(--border);border-radius:8px;padding:28px 32px;margin-bottom:24px;}
.content-block h3{font-family:var(--serif);font-size:19px;color:var(--navy);margin-bottom:14px;padding-bottom:10px;border-bottom:.5px solid var(--border);}
.content-block h4{font-family:var(--serif);font-size:15px;color:var(--navy);margin:18px 0 8px;}
.content-block p{color:var(--text-mid);line-height:1.8;margin-bottom:12px;}
.content-block ul{margin-left:0;list-style:none;}
.content-block ul li{
  color:var(--text-mid);padding:6px 0 6px 22px;position:relative;
  border-bottom:.5px solid rgba(228,223,200,.5);font-size:14px;line-height:1.7;
}
.content-block ul li:last-child{border-bottom:none;}
.content-block ul li::before{
  content:'';position:absolute;left:0;top:14px;
  width:8px;height:8px;border-radius:50%;background:var(--gold);flex-shrink:0;
}
.content-block ul li strong{color:var(--navy);}
.navy-block{background:var(--navy);border-color:var(--navy);}
.navy-block h3,.navy-block h4{color:var(--gold);}
.navy-block p,.navy-block li{color:rgba(255,255,255,.75)!important;}
.navy-block li::before{background:var(--gold)!important;}

/* ═══════════════════════════════════════════════
   EDITORIAL BOARD
═══════════════════════════════════════════════ */
.board-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;}
.board-card{
  background:var(--white);border:.5px solid var(--border);border-radius:8px;
  padding:22px;text-align:center;transition:transform .2s,box-shadow .2s;
  border-top:3px solid var(--gold);
}
.board-card:hover{transform:translateY(-3px);box-shadow:0 8px 24px rgba(0,33,71,.1);}
.board-avatar{
  width:64px;height:64px;border-radius:50%;background:var(--navy);
  display:flex;align-items:center;justify-content:center;margin:0 auto 14px;
  font-family:var(--serif);font-size:22px;font-weight:700;color:var(--gold);
}
.board-name{font-family:var(--serif);font-size:15px;font-weight:600;color:var(--navy);margin-bottom:4px;}
.board-role{font-size:11px;color:var(--gold-dark);letter-spacing:.5px;text-transform:uppercase;margin-bottom:6px;}
.board-affil{font-size:12px;color:var(--text-mid);font-style:italic;margin-bottom:8px;}
.board-domain{font-size:11.5px;color:var(--text-light);}
.eic-card{
  background:var(--navy);border-top:4px solid var(--gold);
  border-radius:8px;padding:28px 32px;display:flex;align-items:center;gap:24px;
  margin-bottom:28px;
}
.eic-avatar{
  width:80px;height:80px;border-radius:50%;background:var(--gold);
  display:flex;align-items:center;justify-content:center;
  font-family:var(--serif);font-size:28px;font-weight:700;color:var(--navy);flex-shrink:0;
}
.eic-info .title{font-size:11px;letter-spacing:1.2px;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:4px;}
.eic-info .name{font-family:var(--serif);font-size:22px;font-weight:700;color:var(--gold);margin-bottom:4px;}
.eic-info .deg{font-size:13px;color:rgba(255,255,255,.7);margin-bottom:6px;}
.eic-info .spec{font-size:12.5px;color:rgba(255,255,255,.5);font-style:italic;}

/* ═══════════════════════════════════════════════
   PROCESS STEPS
═══════════════════════════════════════════════ */
.steps-row{display:flex;gap:0;align-items:flex-start;flex-wrap:wrap;}
.step{flex:1;min-width:140px;text-align:center;padding:20px 16px;position:relative;}
.step:not(:last-child)::after{content:'→';position:absolute;right:-12px;top:28px;font-size:20px;color:var(--gold);font-weight:300;}
.step-num{width:48px;height:48px;border-radius:50%;background:var(--gold);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-family:var(--serif);font-size:18px;font-weight:700;color:var(--navy);}
.step-title{font-size:12.5px;font-weight:500;color:var(--navy);margin-bottom:6px;}
.step-desc{font-size:11.5px;color:var(--text-light);line-height:1.6;}

/* ═══════════════════════════════════════════════
   TABLE
═══════════════════════════════════════════════ */
.styled-table{width:100%;border-collapse:collapse;font-size:13.5px;}
.styled-table thead tr{background:var(--navy);}
.styled-table thead th{color:var(--gold);font-weight:500;letter-spacing:.5px;padding:12px 16px;text-align:left;font-family:var(--sans);}
.styled-table tbody tr{border-bottom:.5px solid var(--border);}
.styled-table tbody tr:hover{background:var(--light-grey);}
.styled-table td{padding:12px 16px;color:var(--text-mid);vertical-align:top;}
.styled-table td:first-child{color:var(--navy);font-weight:500;}

/* ═══════════════════════════════════════════════
   CFP BANNER
═══════════════════════════════════════════════ */
.cfp-banner{
  background:var(--navy);border-radius:8px;padding:36px 40px;
  display:flex;align-items:center;justify-content:space-between;gap:24px;
  border-left:6px solid var(--gold);
}
.cfp-text h3{font-family:var(--serif);font-size:22px;color:var(--gold);margin-bottom:8px;}
.cfp-text p{font-size:14px;color:rgba(255,255,255,.7);max-width:540px;line-height:1.7;}
.deadline-pill{
  background:var(--gold);color:var(--navy);border-radius:4px;
  padding:8px 16px;font-size:12px;font-weight:500;letter-spacing:.6px;
  text-align:center;white-space:nowrap;
}
.deadline-pill .dl-lbl{font-size:9px;letter-spacing:1px;text-transform:uppercase;opacity:.7;display:block;margin-bottom:2px;}
.deadline-pill .dl-date{font-family:var(--serif);font-size:16px;font-weight:700;}

/* ═══════════════════════════════════════════════
   TABS
═══════════════════════════════════════════════ */
.tab-bar{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:28px;flex-wrap:wrap;}
.tab-btn{
  padding:10px 20px;font-size:12px;font-weight:500;letter-spacing:.6px;
  text-transform:uppercase;color:var(--text-mid);cursor:pointer;
  border-bottom:2px solid transparent;margin-bottom:-2px;background:none;border-top:none;border-left:none;border-right:none;
  font-family:var(--sans);transition:all .2s;
}
.tab-btn.active{color:var(--navy);border-bottom-color:var(--gold);}
.tab-btn:hover{color:var(--navy);}
.tab-pane{display:none;}
.tab-pane.active{display:block;}

/* ═══════════════════════════════════════════════
   LICENSES / BADGES
═══════════════════════════════════════════════ */
.license-badge{
  display:inline-flex;align-items:center;gap:8px;
  background:var(--white);border:.5px solid var(--border);border-radius:4px;
  padding:8px 14px;font-size:12px;color:var(--text-mid);
}
.cc-icon{font-size:18px;}
.highlight-box{
  background:var(--gold-pale);border:.5px solid rgba(168,136,15,.2);
  border-radius:6px;border-left:4px solid var(--gold);
  padding:16px 20px;margin:16px 0;
}
.highlight-box p{color:var(--text-dark);font-size:14px;line-height:1.7;margin:0;}
.highlight-box h4{
  font-size:18px;font-weight:700;
  margin:0 0 16px 0;
  font-family:'Cormorant Garamond',serif;
  color:var(--text-dark);
}
.issues-list{
  display:grid;grid-template-columns:1fr 1fr;
  gap:12px;margin-bottom:16px;
}
.issue-item{
  display:flex;align-items:center;
  padding:8px 12px;background:rgba(255,255,255,.5);
  border-radius:4px;font-size:14px;
  color:var(--text-dark);
}
/* Search pill styles moved to navbar.php */

/* ═══════════════════════════════════════════════
   CONTACT SECTION
═══════════════════════════════════════════════ */
.contact-grid{display:grid;grid-template-columns:1fr 1fr;gap:24px;}
.contact-card{background:var(--white);border:.5px solid var(--border);border-radius:8px;padding:24px;border-top:3px solid var(--gold);}
.contact-card h4{font-family:var(--serif);font-size:16px;color:var(--navy);margin-bottom:16px;}
.contact-row{display:flex;align-items:flex-start;gap:12px;padding:10px 0;border-bottom:.5px solid var(--border);}
.contact-row:last-child{border-bottom:none;}
.contact-icon{width:32px;height:32px;border-radius:50%;background:var(--gold-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0;}
.contact-label{font-size:11px;color:var(--text-light);letter-spacing:.4px;text-transform:uppercase;margin-bottom:2px;}
.contact-val{font-size:13.5px;color:var(--navy);}

/* ═══════════════════════════════════════════════
   SIDEBAR LAYOUT
═══════════════════════════════════════════════ */
.sidebar-layout{display:grid;grid-template-columns:280px 1fr;gap:28px;align-items:start;}
.sidebar{position:sticky;top:120px;}
.sidebar-menu{background:var(--white);border:.5px solid var(--border);border-radius:8px;overflow:hidden;}
.sidebar-menu-title{background:var(--navy);color:var(--gold);font-size:11px;font-weight:500;letter-spacing:1px;text-transform:uppercase;padding:12px 18px;}
.sidebar-menu-item{
  display:block;padding:11px 18px;font-size:13px;color:var(--text-mid);
  border-bottom:.5px solid var(--border);cursor:pointer;transition:all .15s;
  background:none;text-align:left;width:100%;font-family:var(--sans);
}
.sidebar-menu-item:last-child{border-bottom:none;}
.sidebar-menu-item:hover,.sidebar-menu-item.active{background:var(--gold-pale);color:var(--navy);}
.sidebar-menu-item.active{font-weight:500;border-left:3px solid var(--gold);}

/* ═══════════════════════════════════════════════
   ANNOUNCEMENT CARDS
═══════════════════════════════════════════════ */
.announce-card{
  background:var(--white);border:.5px solid var(--border);border-radius:6px;
  padding:18px 22px;display:flex;align-items:flex-start;gap:14px;
  margin-bottom:14px;transition:transform .15s;
}
.announce-card:hover{transform:translateX(3px);}
.announce-dot{width:10px;height:10px;border-radius:50%;background:var(--gold);margin-top:7px;flex-shrink:0;}
.announce-date{font-size:11px;color:var(--text-light);margin-bottom:4px;letter-spacing:.3px;}
.announce-title{font-size:14px;font-weight:500;color:var(--navy);margin-bottom:4px;}
.announce-desc{font-size:12.5px;color:var(--text-mid);line-height:1.6;}

/* Footer styles moved to footer.php */

/* ═══════════════════════════════════════════════
   BG HELPERS
═══════════════════════════════════════════════ */
.bg-white{background:var(--white);}
.bg-grey{background:var(--light-grey);}
.bg-navy{background:var(--navy);}

/* ═══════════════════════════════════════════════
   ARTICLES GRID (for Browse Articles page)
═══════════════════════════════════════════════ */
.articles-grid{display:flex;flex-direction:column;gap:14px;}
.article-card{background:var(--white);border:.5px solid var(--border);border-radius:6px;padding:22px 24px;border-left:3px solid var(--gold);}
.article-type{font-size:9.5px;font-weight:500;letter-spacing:1px;text-transform:uppercase;color:var(--gold-dark);background:var(--gold-pale);padding:3px 8px;border-radius:2px;display:inline-block;margin-bottom:8px;}
.article-title{font-family:var(--serif);font-size:15px;font-weight:600;color:var(--navy);margin-bottom:6px;line-height:1.4;}
.article-authors{font-size:12.5px;color:var(--text-mid);margin-bottom:4px;}
.article-doi{font-size:11.5px;color:var(--text-light);margin-bottom:10px;}
.article-actions{display:flex;gap:8px;}

/* ═══════════════════════════════════════════════
   RESPONSIVE
═══════════════════════════════════════════════ */
@media(max-width:900px){
 .all-issues-inner{
    grid-template-columns:1fr;
    padding:0 20px;          /* ADD */
  }
  .ai-sidebar{border-right:none;border-bottom:.5px solid var(--border);}
  .two-col,.three-col,.contact-grid{grid-template-columns:1fr;}
  .sidebar-layout{grid-template-columns:1fr;}
  .sidebar{position:static;}
  .cfp-banner{flex-direction:column;}
  .stats-grid{flex-wrap:wrap;}
  .stat-item{border-right:none;padding:12px 20px;}
}
@media(max-width:768px){
  .reviewer-layout{grid-template-columns:1fr;gap:24px;}
  .process-grid{grid-template-columns:1fr;}
  .benefits-grid{grid-template-columns:1fr;}
  .login-container{max-width:100%;margin:0;}
  .stats-grid{grid-template-columns:repeat(2,1fr);padding:12px;}
  .stat-item{border-right:none;padding:12px 20px;}
}
@media(max-width:600px){
  .eic-card{flex-direction:column;text-align:center;}
  .issue-detail-head{flex-direction:column;}
}
</style>
</head>
<body>

<!-- ANNOUNCEMENT STRIP -->
<div class="announce-strip" id="announceStrip">
  <div class="msg">
    <span class="badge">New</span>
    <span>BJIKS is now accepting submissions for Volume 1, Issue 2 (2026). &nbsp;<strong style="color:var(--gold);cursor:pointer;" onclick="showPage('submit')">Submit your manuscript →</strong></span>
  </div>
  <span class="dismiss" onclick="document.getElementById('announceStrip').remove()">×</span>
</div>

<?php include 'navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero-section">
  <div class="hero-container">
    <div class="hero-content">
      <div class="hero-left">
        <img src="images/india.png" alt="India Map" class="hero-image">
      </div>
      <div class="hero-right">
        <h2 style="color:gold;">Bharat Journal of Indigenous Knowledge Systems</h2>
        <p>The Bharat Journal of Indigenous Knowledge Systems (BJIKS) is a peer-reviewed, open-access multidisciplinary journal dedicated to the documentation, validation, and dissemination of indigenous wisdom. As a subsidiary of Research & Academic Support Associates (RASA), BJIKS bridges the gap between traditional heritage and modern scientific inquiry, focusing on sustainable development, social equity, and evidence-based research.</p>
      </div>
    </div>
  </div>
</section>

<!-- SEARCH RESULTS -->
<div id="searchResults" style="display:none; background:var(--white); padding:20px; margin:20px auto; max-width:1200px; border-radius:8px; box-shadow:var(--shadow);">
  <h3 style="color:var(--navy); margin-bottom:16px;">Search Results</h3>
  <div id="searchResultsList"></div>
</div>

<!-- PAGE: HOME                                 -->
<!-- ═══════════════════════════════════════════ -->
<div id="page-home" class="page active">

  <!-- ═══════════════════════════════════════════
       ALL ISSUES — SIDEBAR + PANEL LAYOUT
       matches reference screenshot style
  ═══════════════════════════════════════════ -->
  <section class="all-issues-section">
    <div class="all-issues-inner">

      <!-- LEFT SIDEBAR: Volume/Issue accordion list -->
      <aside class="ai-sidebar">
        <div class="ai-sidebar-head">
          <h2>All Issues</h2>
        </div>
        <ul class="vol-list">
        <?php
          // Fetch all distinct volumes + issues from DB
          $vol_sql = "SELECT DISTINCT volume, issue, published_at
                      FROM issues
                      WHERE status = 'published'
                      ORDER BY volume DESC, issue ASC";
          $vol_res = $conn->query($vol_sql);

          // Group by volume
          $volumes = [];
          if ($vol_res && $vol_res->num_rows > 0) {
            while ($r = $vol_res->fetch_assoc()) {
              $volumes[$r['volume']][] = $r;
            }
          }

          $first_vol = true;
          foreach ($volumes as $vol_num => $issues) {
            $vol_year = date('Y', strtotime($issues[0]['published_at']));
            $is_open = $first_vol ? 'active' : '';
            $sub_open = $first_vol ? 'open' : '';
        ?>
          <li class="vol-item">
            <button class="vol-trigger <?= $is_open ?>"
              onclick="toggleVol(this, <?= $vol_num ?>)">
              <span class="vol-trigger-label">Volume <?= $vol_num ?> | <?= $vol_year ?></span>
              <span class="vol-arrow">&#9658;</span>
            </button>
            <div class="vol-issues <?= $sub_open ?>" id="vol-issues-<?= $vol_num ?>">
              <?php foreach ($issues as $iss): ?>
              <button class="issue-trigger"
                onclick="showIssuePanel(<?= $vol_num ?>, <?= $iss['issue'] ?>, this)">
                <span class="issue-trigger-label">Issue <?= $iss['issue'] ?></span>
                <span class="issue-trigger-year"><?= date('M Y', strtotime($iss['published_at'])) ?></span>
              </button>
              <?php endforeach; ?>
            </div>
          </li>
        <?php $first_vol = false; } ?>

        <?php if (empty($volumes)): ?>
          <li style="padding:20px 24px;font-size:13px;color:var(--text-light);">
            No published issues yet.
          </li>
        <?php endif; ?>
        </ul>
      </aside>

      <!-- RIGHT PANEL: shows issue detail when selected -->
      <div class="ai-panel" id="ai-panel">

        <!-- Default empty state / journal intro -->
        <div class="ai-panel-empty" id="panel-empty">
          <svg width="56" height="56" viewBox="0 0 24 24" fill="var(--navy)">
            <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
          </svg>
          <p style="font-size:15px;font-family:var(--serif);color:var(--navy);font-weight:600;margin-bottom:6px;">
            Bharat Journal of Indigenous Knowledge Systems
          </p>
          <p>BJIKS is an international peer-reviewed open access journal publishing original research on Indigenous Knowledge Systems across the Social Sciences.</p>
          <p style="margin-top:12px;font-size:12px;">Select a volume and issue from the left to browse articles.</p>
        </div>

        <!-- Dynamic issue detail — filled by JS -->
        <div id="panel-issue" style="display:none;">
          <div class="issue-detail-head">
            <div class="issue-detail-cover">
              <div class="issue-detail-cover-top"><span>BJIKS</span></div>
              <div class="issue-detail-cover-body">
                <img src="images/logo.jpeg" alt="BJIKS" onerror="this.style.display='none'">
              </div>
              <div class="issue-detail-cover-foot"><span id="panel-cover-vol">Vol 1</span></div>
            </div>
            <div class="issue-detail-meta">
              <div class="issue-detail-tag">Published Issue</div>
              <div class="issue-detail-title" id="panel-title">Volume 1, Issue 1</div>
              <div class="issue-detail-date" id="panel-date"></div>
              <div class="issue-detail-stats">
                <div class="issue-detail-stat"><strong id="panel-count">0</strong>&nbsp;Articles</div>
                <div class="issue-detail-stat">Open Access</div>
                <div class="issue-detail-stat">Peer Reviewed</div>
              </div>
              <div class="issue-detail-actions">
                <button class="btn-primary" id="panel-view-btn"
                  onclick="window.location.href='articles.php?volume=1&issue=1'">
                  View Full Issue
                </button>
                
              </div>
            </div>
          </div>

          <!-- Article list -->
          <div class="issue-articles-head">
            <span>Articles in this Issue</span>  
          </div>
          <div id="panel-articles-list"></div>
        </div>

      </div><!-- end ai-panel -->
    </div><!-- end all-issues-inner -->
  </section>

  <!-- STATS BAR -->
  <div class="stats-bar">
    <div class="stats-grid container">
      <div class="stat-item"><div class="stat-num"><?php 
        $volumes_query = "SELECT COUNT(DISTINCT volume) as count FROM issues WHERE volume IS NOT NULL";
        $volumes_result = mysqli_query($conn, $volumes_query);
        $volumes_row = mysqli_fetch_assoc($volumes_result);
        echo $volumes_row['count'] ?: '01';
      ?></div><div class="stat-lbl">Volumes Published</div></div>
      <div class="stat-item"><div class="stat-num"><?php 
        // Editorial board table doesn't exist yet, using hardcoded value
        echo '17';
      ?></div><div class="stat-lbl">Editorial Board Members</div></div>
      <div class="stat-item"><div class="stat-num"><?php 
        // Editorial board table doesn't exist yet, using hardcoded value
        echo '07';
      ?></div><div class="stat-lbl">Disciplines Covered</div></div>
    </div>
  </div>
</section>

<!-- JOURNAL OVERVIEW -->
<section class="section-pad bg-white">
  <div class="container">
    <div class="sec-header">
      <span class="sec-tag">Journal Overview</span>
      <h2 class="sec-title">A "Refined" Academic Platform</h2>
      <p class="sec-sub">BJIKS is a premier, multidisciplinary, peer-reviewed international journal dedicated to elevating Indigenous Knowledge Systems in the global academic discourse.</p>
      <div class="gold-rule"></div>
    </div>
    <div class="two-col">
      <div class="content-block">
          <h3>Our Mission</h3>
          <p>The <strong>Bharat Journal of Indigenous Knowledge Systems (BJIKS)</strong> is a peer-reviewed, open access journal dedicated to advancing scholarship at the intersection of Social Sciences and Indigenous Knowledge. Established as a subsidiary of Refined-Research &amp; Analytical Support Associates Pvt. Ltd. (RASA), registered under the Ministry of Corporate Affairs, Government of India.</p>
          <p>BJIKS provides a platform for original research, reviews, policy briefs, and commentaries that highlight indigenous knowledge systems and their relevance in contemporary society.</p>
          <ul>
            <li><strong>Validation:</strong> Scientific and sociological validation of traditional practices through rigorous data analysis including SPSS and Qualitative methodologies.</li>
            <li><strong>Interdisciplinary Dialogue:</strong> Collaboration across all branches of Social Sciences to study the impact of indigenous systems on modern society.</li>
            <li><strong>Policy Influence:</strong> Translate grassroots indigenous wisdom into Scholar-Ready blueprints for government policy and international regulations.</li>
            <li><strong>Preservation:</strong> Document oral traditions, local technologies, and social philosophies at risk of being lost in rapid globalization.</li>
          </ul>
        </div>
        <div>
          <div class="content-block" style="border-top:3px solid var(--gold);">
            <h3>Key Information</h3>
            <ul>
              <li><strong>Publisher:</strong>REFINED-RESEARCH & ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</li>
              <li><strong>ISSN (Online):</strong> Pending</li>
              <li><strong>Access Type:</strong> Gold Open Access — Free to read, download and share</li>
              <li><strong>License:</strong> CC BY 4.0 International</li>
              <li><strong>Review Process:</strong> Double-Blind Peer Review</li>
              <li><strong>Languages:</strong> English (UK or US)</li>
              <li><strong>APC:</strong> Article Processing Charges apply (see For Authors)</li>
              <li><strong>Indexing Target:</strong> Scopus, Web of Science (UGC CARE List)</li>
            </ul>
          </div>
          <div class="highlight-box">
            <h4>Volume 1 - 2026 Issues</h4>
            <div class="issues-list">
              <div class="issue-item">
                <strong>Issue 1:</strong> January - March 2026
              </div>
              <div class="issue-item">
                <strong>Issue 2:</strong> April - June 2026
              </div>
              <div class="issue-item">
                <strong>Issue 3:</strong> July - September 2026
              </div>
              <div class="issue-item">
                <strong>Issue 4:</strong> October - December 2026
              </div>
            </div>
            <p>BJIKS invites original research, review articles, policy analyses, and case studies across all Social Science disciplines for publication in our quarterly issues.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- RECENT PUBLICATIONS -->
  <section class="section-pad bg-grey">
    <div class="container">
      <div class="sec-header">
        <span class="sec-tag">Latest Articles</span>
        <h2 class="sec-title">Recent Publications</h2>
        <div class="gold-rule"></div>
      </div>
      <?php
      $query = "SELECT * FROM issues WHERE status = 'published' ORDER BY published_at DESC LIMIT 5";
      $result = $conn->query($query);
      if ($result && $result->num_rows > 0) {
        while ($article = $result->fetch_assoc()) {
          echo '<div class="announce-card">';
          echo '<div class="announce-dot"></div>';
          echo '<div>';
          echo '<div class="announce-date">' . date('F Y', strtotime($article['published_at'])) . '</div>';
          echo '<div class="announce-title">' . htmlspecialchars($article['title']) . '</div>';
          echo '<div class="announce-desc">' . htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content']), 0, 150) . '...') . '</div>';
          echo '</div></div>';
        }
      } else {
        echo '<div class="announce-card"><div class="announce-dot"></div><div>';
        echo '<div class="announce-date">Coming Soon</div>';
        echo '<div class="announce-title">No Articles Available</div>';
        echo '<div class="announce-desc">The latest articles will be published here soon.</div>';
        echo '</div></div>';
      }
      ?>
    </div>
  </section>

  <!-- SCOPE -->
  <section class="section-pad bg-white">
    <div class="container">
      <div class="sec-header">
        <span class="sec-tag">Aims &amp; Scope</span>
        <h2 class="sec-title">The Social Science Universe</h2>
        <p class="sec-sub">BJIKS covers the entire breadth of Social Sciences through the lens of Indigenous Knowledge Systems.</p>
        <div class="gold-rule"></div>
      </div>
      <div class="scope-grid">
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></div><div class="scope-name">Sociology &amp; Social Work</div><div class="scope-desc">Community structures, social stratification, exclusion of marginalized groups, and rural sociology.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg></div><div class="scope-name">Social Philosophy</div><div class="scope-desc">Critical studies on social reformers, Dr. B.R. Ambedkar's philosophy, and ethical frameworks of indigenous communities.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg></div><div class="scope-name">Sustainable Agriculture</div><div class="scope-desc">Traditional soil health management, organic trends, indigenous irrigation, and biodiversity conservation.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2l-5.5 9h11L12 2zm0 3.84L13.93 9h-3.87L12 5.84zM17.5 13c-2.49 0-4.5 2.01-4.5 4.5s2.01 4.5 4.5 4.5 4.5-2.01 4.5-4.5-2.01-4.5-4.5-4.5zm0 7c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5zM3 21.5h8v-8H3v8zm2-6h4v4H5v-4z"/></svg></div><div class="scope-name">Political Science &amp; Law</div><div class="scope-desc">Customary laws, tribal governance, and Intellectual Property Rights (IPR) of indigenous holders.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg></div><div class="scope-name">Economics &amp; Development</div><div class="scope-desc">Indigenous economic models, sustainable livelihoods, and the political economy of natural resources.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg></div><div class="scope-name">Education &amp; Pedagogy</div><div class="scope-desc">Ethno-education, the role of mother tongues in learning, and traditional knowledge in modern curricula.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></div><div class="scope-name">History &amp; Archaeology</div><div class="scope-desc">Cultural heritage, oral histories, and the study of ancient civilizational knowledge systems.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg></div><div class="scope-name">Psychology</div><div class="scope-desc">Indigenous healing systems and community-based mental health practices and traditional therapeutic approaches.</div></div>
      </div>
    </div>
  </section>

</div><!-- end page-home -->

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: ABOUT                                -->
<!-- ═══════════════════════════════════════════ -->
<div id="page-about" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">About the Journal</span>
      <h1 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">About BJIKS</h1>
      <p style="font-size:15px;color:rgba(255,255,255,.6);max-width:600px;margin:10px auto 0;">Our history, vision, and commitment to elevating Indigenous Knowledge in global academic discourse.</p>
    </div>
  </div>
  <div class="section-pad">
    <div class="container sidebar-layout">
      <div class="sidebar">
        <div class="sidebar-menu">
          <div class="sidebar-menu-title">About the Journal</div>
          <button class="sidebar-menu-item active" onclick="showTab('about','overview',this)">Overview &amp; Vision</button>
          <button class="sidebar-menu-item" onclick="showTab('about','aims',this)">Aims &amp; Objectives</button>
          <button class="sidebar-menu-item" onclick="showTab('about','scope',this)">Scope of the Journal</button>
          <button class="sidebar-menu-item" onclick="showTab('about','openaccess',this)">Open Access Policy</button>
          <button class="sidebar-menu-item" onclick="showTab('about','quality',this)">Quality &amp; Impact</button>
          <button class="sidebar-menu-item" onclick="showTab('about','board',this)">Editorial Board</button>
        </div>
      </div>
      <div class="main-content">
        <div id="about-tab-overview" class="tab-pane active">
          <div class="content-block">
            <h3>Overview &amp; Vision</h3>
            <p><strong>Bharat Journal of Indigenous Knowledge Systems (BJIKS)</strong> is a premier, multidisciplinary, peer-reviewed international journal published by <strong>Refined-Research &amp; Analytical Support Associates (RASA) Private Limited</strong>.</p>
            <p>The journal is born from a prestigious vision: to provide a "Refined" academic platform where the ancient, localized, and indigenous wisdom of India (Bharat) and the global south is integrated with modern Social Science methodologies.</p>
          </div>
          <div class="highlight-box">
            <p><strong>RASA Standard:</strong> Every article published in BJIKS is professionally typeset using the BJIKS Master LaTeX Blueprint — ensuring that PDF documents meet the highest typographic standards used by the world's leading scientific publishers.</p>
          </div>
          <div class="content-block" style="margin-top:20px;">
            <h3>Publisher Details</h3>
            <ul>
              <li><strong>Full Name:</strong> Refined-Research &amp; Analytical Support Associates Private Limited (RASA)</li>
              <li><strong>Registration:</strong> Ministry of Corporate Affairs, Government of India</li>
              <li><strong>Registered Office:</strong> Hyderabad, Telangana, India</li>
              <li><strong>Editorial Email:</strong> editorial@bjiks.rasa.org.in</li>
              <li><strong>Contact Email:</strong> editor.bjiks@rasaedu.org</li>
            </ul>
          </div>
        </div>
        <div id="about-tab-aims" class="tab-pane">
          <div class="content-block">
            <h3>Aims &amp; Objectives</h3>
            <p>The primary <strong>Aim</strong> of BJIKS is to elevate Indigenous Knowledge Systems (IKS) to the highest level of global academic discourse.</p>
            <h4>Our Four Core Objectives</h4>
            <ul>
              <li><strong>Validation:</strong> Scientific and sociological validation of traditional practices through rigorous data analysis.</li>
              <li><strong>Interdisciplinary Dialogue:</strong> Collaboration across all branches of the Social Sciences.</li>
              <li><strong>Policy Influence:</strong> Translate grassroots indigenous wisdom into "Scholar-Ready" blueprints for policy.</li>
              <li><strong>Preservation:</strong> Document oral traditions, local technologies, and social philosophies at risk.</li>
            </ul>
          </div>
        </div>
        <div id="about-tab-scope" class="tab-pane">
          <div class="content-block">
            <h3>Scope of the Journal</h3>
            <p>BJIKS covers the entire "Social Science Universe." We welcome original research, review articles, and policy briefs in: Sociology &amp; Social Work, Social Philosophy, Sustainable Agriculture, Political Science &amp; Law, Economics &amp; Development, Education &amp; Pedagogy, History &amp; Archaeology, and Psychology.</p>
          </div>
        </div>
        <div id="about-tab-openaccess" class="tab-pane">
          <div class="content-block">
            <h3>Open Access Policy</h3>
            <p>BJIKS provides immediate <strong>Gold Open Access</strong> to its content under <strong>CC BY 4.0</strong>. Authors retain full copyright.</p>
          </div>
        </div>
        <div id="about-tab-quality" class="tab-pane">
          <div class="content-block">
            <h3>Journal Quality &amp; Impact</h3>
            <p>BJIKS targets <strong>Scopus</strong>, <strong>Web of Science</strong>, and the <strong>UGC CARE List</strong>. Every article is typeset using the BJIKS Master LaTeX Blueprint.</p>
          </div>
        </div>
        <div id="about-tab-board" class="tab-pane">
          <div class="eic-card">
            <div class="eic-avatar">SK</div>
            <div class="eic-info">
              <div class="title">Editor-in-Chief</div>
              <div class="name">Dr. Srinivas Katherasala</div>
              <div class="deg">PhD — Social Work, Osmania University, Hyderabad</div>
              <div class="spec">Specialization: Indigenous Knowledge, Sustainable Agriculture, and Social Philosophy</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PAGE: EDITORIAL BOARD -->
<div id="page-editorial" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">Leadership</span>
      <h1 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Editorial Board</h1>
    </div>
  </div>
  <div class="section-pad">
    <div class="container">
      <div class="tab-bar">
        <button class="tab-btn active" onclick="showTab('editorial','eic',this)">Editor-in-Chief</button>
        <button class="tab-btn" onclick="showTab('editorial','board',this)">Full Board</button>
        <button class="tab-btn" onclick="showTab('editorial','advisory',this)">Advisory Panel</button>
      </div>
      <div id="editorial-tab-eic" class="tab-pane active">
        <div class="eic-card">
          <div class="eic-avatar">SK</div>
          <div class="eic-info">
            <div class="title">Editor-in-Chief</div>
            <div class="name">Dr. Srinivas Katherasala</div>
            <div class="deg">PhD - Social Work, Osmania University, Hyderabad</div>
            <div class="spec">Specialization: Indigenous Knowledge, Sustainable Agriculture, and Social Philosophy</div>
          </div>
        </div>
        <div class="content-block">
          <h3>Editor-in-Chief's Vision</h3>
          <p>Dr. Srinivas Katherasala leads BJIKS with a vision to bridge indigenous knowledge systems with contemporary academic discourse.</p>
        </div>
      </div>
      <div id="editorial-tab-board" class="tab-pane">
        <div class="board-grid">
          <div class="board-card"><div class="board-avatar">JN</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Advisory Board</div><div class="board-affil">Jawaharlal Nehru University, New Delhi</div><div class="board-domain">Sociology of Indigenous Systems</div></div>
          <div class="board-card"><div class="board-avatar">OU</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Advisory Board</div><div class="board-affil">Osmania University, Hyderabad</div><div class="board-domain">Social Philosophy &amp; Policy</div></div>
          <div class="board-card"><div class="board-avatar">IN</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Advisory Board</div><div class="board-affil">International University</div><div class="board-domain">Global Indigenous Rights</div></div>
          <div class="board-card"><div class="board-avatar">AE</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Associate Editor</div><div class="board-affil">Premier Institute</div><div class="board-domain">Economics &amp; Development</div></div>
          <div class="board-card"><div class="board-avatar">AE</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Associate Editor</div><div class="board-affil">Premier Institute</div><div class="board-domain">Law &amp; Public Policy</div></div>
          <div class="board-card"><div class="board-avatar">AE</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Associate Editor</div><div class="board-affil">Premier Institute</div><div class="board-domain">Anthropology &amp; Tribal Studies</div></div>
        </div>
      </div>
      <div id="editorial-tab-advisory" class="tab-pane">
        <div class="content-block">
          <h3>Advisory Panel</h3>
          <p>Our distinguished advisory panel comprises leading scholars from prestigious institutions worldwide.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PAGE: SUBMIT MANUSCRIPT -->
<div id="page-submit" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">Submission Portal</span>
      <h1 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Submit Manuscript</h1>
    </div>
  </div>
  <div class="section-pad">
    <div class="container">
      <div class="cfp-banner" style="margin-bottom:36px;">
        <div class="cfp-text">
          <h3>Start Your Submission Journey</h3>
          <p>BJIKS welcomes original research, review articles, policy analyses, and case studies on Indigenous Knowledge Systems.</p>
        </div>
        <div>
          <a href="author-submission.php" class="btn-primary" style="display:inline-block;padding:14px 28px;text-decoration:none;">Open Submission Portal</a>
        </div>
      </div>
      <div class="two-col">
        <div class="content-block">
          <h3>Before You Submit</h3>
          <ul>
            <li><strong>Prepare Your Manuscript:</strong> Format according to BJIKS guidelines (LaTeX or Word template)</li>
            <li><strong>Double-Blind Review:</strong> Remove all author identifiers from the manuscript file</li>
            <li><strong>Abstract &amp; Keywords:</strong> Prepare concise abstract (max 250 words) and 5-7 keywords</li>
            <li><strong>Author Consent:</strong> Ensure all co-authors have reviewed and approved the submission</li>
          </ul>
        </div>
        <div class="content-block">
          <h3>Submission Requirements</h3>
          <ul>
            <li><strong>Original Work:</strong> Manuscript must be original and not under consideration elsewhere</li>
            <li><strong>Ethical Compliance:</strong> Informed consent obtained from indigenous participants</li>
            <li><strong>Word Limits:</strong> Research (5-8K), Review (7-10K), Policy (3-5K), Case (2.5-4K words)</li>
            <li><strong>File Formats:</strong> .docx, .tex, or .pdf for manuscript</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PAGE: ARTICLES -->
<div id="page-articles" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">Articles</span>
      <h1 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Browse Articles</h1>
    </div>
  </div>
  <div class="section-pad">
    <div class="container">
      <div class="tab-bar">
        <button class="tab-btn active" onclick="showTab('articles','current',this)">Current Issue</button>
        <button class="tab-btn" onclick="showTab('articles','all',this)">All Issues</button>
        <button class="tab-btn" onclick="showTab('articles','types',this)">Article Types</button>
        <button class="tab-btn" onclick="showTab('articles','cited',this)">Most Cited / Downloaded</button>
      </div>
      <div id="articles-tab-current" class="tab-pane active">
        <div class="cfp-banner" style="margin-bottom:28px;">
          <div class="cfp-text">
            <h3>Volume 1, Issue 1 — Inaugural Edition</h3>
            <p>January – June 2026 · Peer-reviewed, Open Access · BJIKS inaugural issue.</p>
          </div>
          <div><button class="btn-primary" style="width:auto;padding:12px 24px;display:inline-block;">Download Full Issue PDF</button></div>
        </div>
        <div class="articles-grid">
          <?php
          $art_q = "SELECT * FROM issues WHERE status='published' ORDER BY published_at DESC";
          $art_r = $conn->query($art_q);
          if ($art_r && $art_r->num_rows > 0) {
            $i = 1;
            while ($a = $art_r->fetch_assoc()) {
              echo '<div class="article-card">';
              echo '<span class="article-type">' . htmlspecialchars($a['category'] ?? 'Article') . '</span>';
              echo '<div class="article-title">' . htmlspecialchars($a['title']) . '</div>';
              echo '<div class="article-authors">' . htmlspecialchars($a['author_name'] ?? '') . ' (' . date('Y', strtotime($a['published_at'])) . ')</div>';
              echo '<div class="article-doi">Volume ' . ($a['volume'] ?? 1) . ', Issue ' . ($a['issue'] ?? 1) . ' · DOI: Pending</div>';
              echo '<div class="article-actions"><button class="btn-sm btn-sm-gold">Read PDF</button><button class="btn-sm btn-sm-outline">Abstract</button></div>';
              echo '</div>';
              $i++;
            }
          } else {
            echo '<div class="article-card"><div class="article-title">No articles published yet.</div></div>';
          }
          ?>
        </div>
      </div>
      <div id="articles-tab-all" class="tab-pane">
        <?php
        $vol_sql2 = "SELECT DISTINCT volume, issue, published_at, COUNT(*) as cnt FROM issues WHERE status='published' GROUP BY volume, issue ORDER BY volume DESC, issue ASC";
        $vol_res2 = $conn->query($vol_sql2);
        $vols2 = [];
        if ($vol_res2 && $vol_res2->num_rows > 0) {
          while ($r = $vol_res2->fetch_assoc()) $vols2[$r['volume']][] = $r;
        }
        foreach ($vols2 as $vn => $iss_list):
          $vy = date('Y', strtotime($iss_list[0]['published_at']));
        ?>
        <div class="vol-accordion" style="background:var(--white);border:.5px solid var(--border);border-radius:6px;margin-bottom:12px;overflow:hidden;">
          <div class="vol-header" style="display:flex;align-items:center;justify-content:space-between;padding:15px 22px;cursor:pointer;border-left:4px solid var(--gold);"
            onclick="this.parentElement.classList.toggle('open');var b=this.parentElement.querySelector('.vol-body');b.style.display=b.style.display=='block'?'none':'block';this.querySelector('.va').style.transform=b.style.display=='block'?'rotate(90deg)':'rotate(0deg)'">
            <span style="font-family:var(--serif);font-size:15px;font-weight:600;color:var(--navy);">Volume <?= $vn ?> | <?= $vy ?></span>
            <span class="va" style="font-size:11px;color:var(--text-light);transition:transform .2s;">&#9658;</span>
          </div>
          <div class="vol-body" style="display:none;border-top:.5px solid var(--border);padding:10px 22px 14px;">
            <?php foreach ($iss_list as $il): ?>
            <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:.5px solid rgba(228,223,200,.5);">
              <div>
                <span style="font-size:13px;font-weight:500;color:var(--navy);">Issue <?= $il['issue'] ?></span>
                <span style="font-size:11.5px;color:var(--text-light);margin-left:10px;"><?= date('F Y', strtotime($il['published_at'])) ?></span>
              </div>
              <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:11px;color:var(--text-light);"><?= $il['cnt'] ?> article<?= $il['cnt'] != 1 ? 's' : '' ?></span>
                <a href="articles.php?volume=<?= $vn ?>&issue=<?= $il['issue'] ?>" style="background:var(--gold);color:var(--navy);font-size:11px;font-weight:500;padding:5px 14px;border-radius:3px;text-decoration:none;letter-spacing:.5px;">View →</a>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endforeach; ?>
        <?php if (empty($vols2)): ?>
        <div class="content-block"><h3>All Issues / Archive</h3><p style="font-size:13px;color:var(--text-light);">No published issues found yet.</p></div>
        <?php endif; ?>
      </div>
      <div id="articles-tab-types" class="tab-pane">
        <div class="content-block">
          <h3>Article Types &amp; Word Limits</h3>
          <table class="styled-table" style="margin-top:10px;">
            <thead><tr><th>Category</th><th>Word Count</th><th>Description</th></tr></thead>
            <tbody>
              <tr><td>Original Research</td><td>5,000 – 8,000</td><td>New empirical or theoretical contributions with SPSS/qualitative methodology.</td></tr>
              <tr><td>Review Article</td><td>7,000 – 10,000</td><td>Critical synthesis of IKS literature with comprehensive scope.</td></tr>
              <tr><td>Policy Analysis</td><td>3,000 – 5,000</td><td>Focus on indigenous law, government policy, and societal implications.</td></tr>
              <tr><td>Case Studies (BIKS)</td><td>2,500 – 4,000</td><td>In-depth look at specific community traditions and indigenous practices.</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div id="articles-tab-cited" class="tab-pane">
        <div class="content-block">
          <h3>Most Cited &amp; Most Downloaded</h3>
          <p>Citation and download metrics will be available after the first full publication cycle. Check back after Volume 1 Issue 1 metrics are compiled (Q3 2026).</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PAGE: GUIDELINES -->
<div id="page-guidelines" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">Submission Hub</span>
      <h1 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">For Authors</h1>
      <p style="font-size:15px;color:rgba(255,255,255,.6);max-width:580px;margin:10px auto 0;">Everything you need to submit your research to BJIKS.</p>
    </div>
  </div>
  <div class="section-pad">
    <div class="container sidebar-layout">
      <div class="sidebar">
        <div class="sidebar-menu">
          <div class="sidebar-menu-title">For Authors</div>
          <button class="sidebar-menu-item active" onclick="showTab('authors','checklist',this)">Submission Checklist</button>
          <button class="sidebar-menu-item" onclick="showTab('authors','guidelines',this)">Author Guidelines</button>
          <button class="sidebar-menu-item" onclick="showTab('authors','structure',this)">Manuscript Structure</button>
          <button class="sidebar-menu-item" onclick="showTab('authors','apc',this)">APC &amp; Fees</button>
            <h3>Submission Checklist</h3>
            <ul>
              <li>Manuscript is in <strong>.docx</strong> or <strong>.tex</strong> (LaTeX) format</li>
              <li><strong>Title Page</strong> submitted as a separate file</li>
              <li><strong>Main Manuscript</strong> is fully anonymized</li>
              <li>Abstract is a <strong>single paragraph, max 250 words</strong></li>
              <li><strong>5–7 keywords</strong> are provided for indexing</li>
              <li>References follow <strong>APA 7th Edition</strong> style with DOI links</li>
              <li>All tables and figures are high-resolution (300 dpi)</li>
              <li>Conflict of interest and AI use declarations are included</li>
              <li>Word count is within the limits for your article type</li>
            </ul>
          </div>
        </div>
        <div id="authors-tab-guidelines" class="tab-pane">
          <div class="content-block">
            <h3>Author Guidelines</h3>
            <p>All manuscripts must be submitted via email to <strong>editorial@bjiks.rasa.org.in</strong> in .docx or .tex format. BJIKS follows <strong>APA 7th Edition</strong> citation style.</p>
          </div>
        </div>
        <div id="authors-tab-structure" class="tab-pane">
          <div class="content-block">
            <h3>Manuscript Structure</h3>
            <p>Manuscripts should follow the standard BJIKS structure: Title Page (separate), Abstract, Keywords, Introduction, Literature Review, Methodology, Results &amp; Discussion, Conclusion, References.</p>
          </div>
        </div>
        <div id="authors-tab-apc" class="tab-pane">
          <div class="content-block">
            <h3>Article Processing Charges (APC)</h3>
            <p>APC details will be published upon journal launch. APC is charged only <strong>after acceptance</strong> — submission is always free.</p>
            <div class="highlight-box"><p>For the inaugural Volume 1, Issue 1 (2026), BJIKS is offering a <strong>founding author discount</strong>. Contact <a href="mailto:editorial@bjiks.rasa.org.in" style="color:var(--navy);font-weight:500;">editorial@bjiks.rasa.org.in</a> for details.</p></div>
          </div>
        </div>
        <div id="authors-tab-ethics" class="tab-pane">
          <div class="content-block">
            <h3>Ethics &amp; Disclosures</h3>
            <p>BJIKS maintains a <strong>zero-tolerance policy</strong> for plagiarism. All submissions are screened using <strong>Turnitin/iThenticate</strong>. Authors must obtain informed consent from indigenous participants.</p>
          </div>
        </div>
        <div id="authors-tab-copyright" class="tab-pane">
          <div class="content-block">
            <h3>Copyright &amp; Licensing</h3>
            <p>All articles published in BJIKS are licensed under <strong>CC BY 4.0</strong>. Authors retain copyright and grant RASA a non-exclusive publishing license.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- PAGE: REVIEWER -->
<div id="page-reviewer" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">Quality Gate</span>
      <h1 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Peer Review</h1>
    </div>
  </div>
  <div class="section-pad">
    <div class="container">
      <div class="sec-header"><span class="sec-tag">How It Works</span><h2 class="sec-title">The Review Process</h2><div class="gold-rule"></div></div>
      <div class="content-block" style="margin-bottom:32px;">
        <div class="steps-row">
          <div class="step"><div class="step-num">1</div><div class="step-title">Submission</div><div class="step-desc">Author submits via email or portal</div></div>
          <div class="step"><div class="step-num">2</div><div class="step-title">Editorial Check</div><div class="step-desc">EiC checks scope, format, plagiarism</div></div>
          <div class="step"><div class="step-num">3</div><div class="step-title">Double-Blind Review</div><div class="step-desc">Two independent expert reviewers</div></div>
          <div class="step"><div class="step-num">4</div><div class="step-title">Decision</div><div class="step-desc">Accept / Revise / Reject</div></div>
          <div class="step"><div class="step-num">5</div><div class="step-title">Typesetting</div><div class="step-desc">LaTeX typesetting, galley proof</div></div>
          <div class="step"><div class="step-num">6</div><div class="step-title">Publication</div><div class="step-desc">Published online, DOI assigned</div></div>
        </div>
      </div>
      <div class="two-col">
        <div class="content-block">
          <h3>Guidelines for Reviewers</h3>
          <ul>
            <li><strong>Scholarly Significance:</strong> Does the paper address a significant gap in IKS literature?</li>
            <li><strong>Methodological Rigor:</strong> Are SPSS/statistical analyses correct and appropriate?</li>
            <li><strong>Structural Clarity:</strong> Is the manuscript well-organized?</li>
            <li><strong>Ethical Standards:</strong> Did the authors respect cultural sensitivities?</li>
          </ul>
        </div>
        <div>
          <div class="content-block">
            <h3>Reviewer Ethics</h3>
            <ul>
              <li><strong>Confidentiality:</strong> Every manuscript is a confidential document.</li>
              <li><strong>Objectivity:</strong> Reviews must be conducted objectively.</li>
              <li><strong>Conflict of Interest:</strong> Recuse yourself if conflict exists.</li>
              <li><strong>Timeliness:</strong> Reviews must be completed within 3–4 weeks.</li>
            </ul>
          </div>
          <div class="content-block" style="margin-top:20px;background:var(--navy);border-color:var(--navy);">
            <h3 style="color:var(--gold);">Reviewer Recognition</h3>
            <ul>
              <li style="color:rgba(255,255,255,.7)!important;"><strong style="color:var(--gold);">Reviewer Certificate:</strong> Official certificate for each assignment</li>
              <li style="color:rgba(255,255,255,.7)!important;"><strong style="color:var(--gold);">Editorial Board Pathway:</strong> High-performing reviewers considered for promotion</li>
              <li style="color:rgba(255,255,255,.7)!important;"><strong style="color:var(--gold);">Web of Science Credits:</strong> Integration with Publons</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>

<script>
/* ─── Page / Tab navigation ─── */
function showPage(pageId) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
  var page = document.getElementById('page-' + pageId);
  if (page) page.classList.add('active');
  document.querySelectorAll('.nav-btn').forEach(function(btn) {
    if (btn.getAttribute('onclick') && btn.getAttribute('onclick').indexOf("'" + pageId + "'") !== -1) {
      btn.classList.add('active');
    }
  });
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
function showTab(pageId, tabId, btn) {
  var prefix = pageId + '-tab-';
  document.querySelectorAll('[id^="' + prefix + '"]').forEach(function(t) { t.classList.remove('active'); });
  var tab = document.getElementById(prefix + tabId);
  if (tab) tab.classList.add('active');
  if (btn) {
    var parentMenu = btn.closest('.sidebar-menu') || btn.closest('.tab-bar');
    if (parentMenu) parentMenu.querySelectorAll('button').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
  }
}

/* ─── All Issues Sidebar Logic ─── */
function toggleVol(btn, volNum) {
  var isActive = btn.classList.contains('active');
  // Close all
  document.querySelectorAll('.vol-trigger').forEach(function(b) { b.classList.remove('active'); });
  document.querySelectorAll('.vol-issues').forEach(function(d) { d.classList.remove('open'); });
  // Open clicked (toggle)
  if (!isActive) {
    btn.classList.add('active');
    var sub = document.getElementById('vol-issues-' + volNum);
    if (sub) sub.classList.add('open');
  }
}

function showIssuePanel(vol, issue, btn) {
  // Mark active
  document.querySelectorAll('.issue-trigger').forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');

  // Show loading state
  document.getElementById('panel-empty').style.display = 'none';
  var panel = document.getElementById('panel-issue');
  panel.style.display = 'block';

  // Update static fields
  document.getElementById('panel-title').textContent = 'Volume ' + vol + ', Issue ' + issue;
  document.getElementById('panel-cover-vol').textContent = 'Vol ' + vol + ' · Iss ' + issue;
  document.getElementById('panel-view-btn').onclick = function() {
    window.location.href = 'articles.php?volume=' + vol + '&issue=' + issue;
  };

  // AJAX fetch articles for this volume+issue
  var xhr = new XMLHttpRequest();
  xhr.open('GET', 'ajax/get_issue_articles.php?volume=' + vol + '&issue=' + issue, true);
  xhr.onload = function() {
    if (xhr.status === 200) {
      try {
        var data = JSON.parse(xhr.responseText);
        document.getElementById('panel-date').textContent = data.pub_date || '';
        document.getElementById('panel-count').textContent = data.articles ? data.articles.length : 0;
        var list = document.getElementById('panel-articles-list');
        list.innerHTML = '';
        if (data.articles && data.articles.length > 0) {
          data.articles.forEach(function(a, idx) {
            list.innerHTML +=
              '<div class="article-row">' +
                '<div class="article-row-num">' + (idx + 1) + '</div>' +
                '<div class="article-row-body">' +
                  '<div class="article-row-type">' + (a.category || 'Article') + '</div>' +
                  '<div class="article-row-title">' + a.title + '</div>' +
                  '<div class="article-row-author">' + (a.author_name || '') + '</div>' +
                  '<div class="article-row-doi">DOI: Pending</div>' +
                  '<div class="article-row-actions">' +
                    '<button class="btn-sm btn-sm-gold">Read PDF</button>' +
                    '<button class="btn-sm btn-sm-outline">Abstract</button>' +
                  '</div>' +
                '</div>' +
              '</div>';
          });
        } else {
          list.innerHTML = '<div class="no-articles-msg">No articles found for this issue.</div>';
        }
      } catch(e) {
        document.getElementById('panel-articles-list').innerHTML =
          '<div class="no-articles-msg">Could not load articles.</div>';
      }
    }
  };
  xhr.send();
}

/* Auto-open first issue if volumes exist */
window.addEventListener('DOMContentLoaded', function() {
  var firstIssue = document.querySelector('.issue-trigger');
  if (firstIssue) {
    firstIssue.click();
  }
});

/* Search functionality */
function performSearch(event) {
  var searchTerm = event.target.value.toLowerCase();
  var searchResults = document.getElementById('searchResults');
  var searchResultsList = document.getElementById('searchResultsList');
  
  if (searchTerm.length < 2) {
    searchResults.style.display = 'none';
    return;
  }
  
  // Simulate search with sample data
  var sampleArticles = [
    { title: 'Indigenous Knowledge Systems in Modern Agriculture', author: 'Dr. R. Kumar', issue: 'Volume 1, Issue 1', type: 'Research Article' },
    { title: 'Traditional Water Management in Rural Communities', author: 'Dr. S. Patel', issue: 'Volume 1, Issue 1', type: 'Case Study' },
    { title: 'Policy Analysis of Tribal Education Systems', author: 'Dr. M. Sharma', issue: 'Volume 1, Issue 2', type: 'Policy Analysis' },
    { title: 'Cultural Preservation in Digital Age', author: 'Dr. A. Singh', issue: 'Volume 1, Issue 2', type: 'Review Article' },
    { title: 'Traditional Medicine and Scientific Validation', author: 'Dr. P. Gupta', issue: 'Volume 1, Issue 3', type: 'Research Article' }
  ];
  
  var results = sampleArticles.filter(function(article) {
    return article.title.toLowerCase().includes(searchTerm) ||
           article.author.toLowerCase().includes(searchTerm) ||
           article.type.toLowerCase().includes(searchTerm);
  });
  
  if (results.length > 0) {
    var resultsHTML = results.map(function(article) {
      return '<div style="padding:12px; border-bottom:1px solid #eee; cursor:pointer;" onclick="alert(\'Navigate to article: ' + article.title + '\')">' +
        '<h4 style="color:var(--navy); margin:0 0 8px 0;">' + article.title + '</h4>' +
        '<p style="margin:0 0 4px 0; color:var(--mid); font-size:14px;">' + article.author + '</p>' +
        '<p style="margin:0; color:var(--gold); font-size:12px;">' + article.issue + ' · ' + article.type + '</p>' +
      '</div>';
    }).join('');
    
    searchResultsList.innerHTML = resultsHTML;
    searchResults.style.display = 'block';
  } else {
    searchResultsList.innerHTML = '<div style="padding:20px; text-align:center; color:var(--mid);">No articles found matching "' + searchTerm + '"</div>';
    searchResults.style.display = 'block';
  }
}

/* Close search results when clicking outside */
document.addEventListener('click', function(event) {
  var searchResults = document.getElementById('searchResults');
  var searchInput = document.getElementById('searchInput');
  
  if (!searchResults.contains(event.target) && event.target !== searchInput) {
    searchResults.style.display = 'none';
  }
});
</script>
</body>
</html>