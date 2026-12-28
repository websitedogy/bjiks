
<?php
require_once __DIR__ . '/public/includes/url-helpers.php';
$siteBasePath = bjiks_web_base_path();
$requestPath = parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if ($siteBasePath !== '' && $requestPath === $siteBasePath) {
    $queryString = (string) ($_SERVER['QUERY_STRING'] ?? '');
    header('Location: ' . $siteBasePath . '/' . ($queryString !== '' ? '?' . $queryString : ''), true, 302);
    exit;
}

require_once __DIR__ . '/auth/database/db.php';

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require_once 'public/includes/seo-helpers.php';
require_once 'public/includes/article-id-helpers.php';
$seo = bjiks_load_page_seo($conn, 'index');
$seo['page_title'] = 'BJIKS | Bharat Journal of Integrated Knowledge Systems';
$seo['extra_css'] = ['assets/css/style.css', 'assets/css/home.css'];
$seo_preload_image = is_file(__DIR__ . '/public/assets/images/india.webp')
    ? 'public/assets/images/india.webp'
    : 'public/assets/images/india.png';
require_once 'public/includes/asset-helpers.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include 'public/includes/seo-head.php'; ?>
<link rel="stylesheet" href="public/home/assets/css/home.css">
</head>
<body>

<!-- ANNOUNCEMENT STRIP -->
<!-- <div class="announce-strip" id="announceStrip">
  <div class="msg">
    <span class="badge">New</span>
    <span>BJIKS is now accepting submissions for Volume 1, Issue 2 (2026). &nbsp;<strong style="color:var(--gold);cursor:pointer;" onclick="showPage('submit')">Submit your manuscript â†’</strong></span>
  </div>
  <span class="dismiss" onclick="document.getElementById('announceStrip').remove()">Ã—</span>
</div> -->

<?php include 'navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero-section">
  <div class="hero-container">
    <div class="hero-content">

      <!-- IMAGE â€” order:1 on both desktop and mobile (left on desktop, top on mobile) -->
      <div class="hero-left">
        <?php
        echo bjiks_responsive_image('public/assets/images/india.webp', 'public/assets/images/india.png', 'BJIKS Journal Cover', [
            'class' => 'hero-image',
            'width' => '480',
            'height' => '640',
            'loading' => 'eager',
            'fetchpriority' => 'high',
        ]);
        ?>
      </div>

      <!-- TEXT â€” order:2 (right on desktop, below on mobile) -->
      <div class="hero-right">
        <h1><?php echo htmlspecialchars($seo['h1_heading']); ?></h1>
        <p>The Bharat Journal of Integrated Knowledge Systems is a peer-reviewed, open-access multidisciplinary journal dedicated to the documentation, validation, and dissemination of Integrated Knowledge. As a subsidiary of Refined-Research &amp; Analytical Support Associates Private Limited (RASA), BJIKS bridges the gap between traditional heritage and modern scientific inquiry, focusing on sustainable development, social equity, and evidence-based research.</p>
      </div>

    </div>
  </div>
</section>

  <!-- STATS BAR -->
  <div class="stats-bar">
    <div class="stats-grid container">
      <div class="stat-item"><div class="stat-num"><?php 
        $volCount = '01';
        if ($conn instanceof mysqli && !$conn->connect_error) {
            $volumes_result = mysqli_query($conn, "SELECT COUNT(DISTINCT volume) as count FROM issues WHERE volume IS NOT NULL");
            if ($volumes_result) {
                $volumes_row = mysqli_fetch_assoc($volumes_result);
                $volCount = $volumes_row['count'] ?: '01';
            }
        }
        echo htmlspecialchars((string) $volCount, ENT_QUOTES, 'UTF-8');
      ?></div><div class="stat-lbl">Volumes Published</div></div>
      <div class="stat-item"><div class="stat-num"><?php 
        // Editorial board table doesn't exist yet, using hardcoded value
        echo '16';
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
      <p class="sec-sub">BJIKS is a premier, multidisciplinary, peer-reviewed international journal dedicated to elevating Integrated Knowledge Systems in the global academic discourse.</p>
      <div class="gold-rule"></div>
    </div>
    <div class="two-col">
      <div class="content-block">
          <h3>Our Mission</h3>
          <p>The <strong>Bharat Journal of Integrated Knowledge Systems</strong> is a peer-reviewed, open access journal dedicated to advancing scholarship at the intersection of Social Sciences and Integrated Knowledge. Established as a subsidiary of Refined-Research &amp; Analytical Support Associates Private Limited (RASA), registered under the Ministry of Corporate Affairs, Government of India.</p>
          <p>BJIKS provides a platform for original research, reviews, policy briefs, and commentaries that highlight Integrated Knowledge Systems and their relevance in contemporary society.</p>
          <ul>
            <li><strong>Validation:</strong> Scientific and sociological validation of traditional practices through rigorous data analysis including SPSS and Qualitative methodologies.</li>
            <li><strong>Interdisciplinary Dialogue:</strong> Collaboration across all branches of Social Sciences to study the impact of Integrated systems on modern society.</li>
            <li><strong>Policy Influence:</strong> Translate grassroots Integrated wisdom into Scholar-Ready blueprints for government policy and international regulations.</li>
            <li><strong>Preservation:</strong> Document oral traditions, local technologies, and social philosophies at risk of being lost in rapid globalization.</li>
          </ul>
        </div>
        <div>
          <div class="content-block journal-profile-block" style="border-top:3px solid var(--gold);">
            <h3>About Journal</h3>
            <p class="journal-profile-lead">Bharat Journal of Integrated Knowledge Systems is a peer-reviewed, online-only scholarly journal committed to advancing interdisciplinary research in Social Sciences, Qualitative and Quantitative Analysis, Sustainable Agriculture, and Integrated Knowledge Systems.</p>
            <ul>
              <li><strong>Journal Title:</strong> Bharat Journal of Integrated Knowledge Systems</li>
              <li><strong>ISSN (Online):</strong> 3139-4248</li>
              <li><strong>Starting Year:</strong> 2026</li>
              <li><strong>Format of Publication:</strong> Online-Only</li>
              <li><strong>Language:</strong> English</li>
              <li><strong>Subject and Scope:</strong> Social Sciences, Qualitative &amp; Quantitative Analysis, Sustainable Agriculture, and Integrated Knowledge Systems</li>
              <li><strong>Publisher:</strong> REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</li>
              <li><strong>Corporate Identity Number (CIN)</strong> U85500TS2026PTC214657</li>
              <li><strong>Registered Office Address:</strong> H. No.: 12-1-503/38, Laxminagar, Lalapet, Secunderabad, Hyderabad, Telangana, India. PIN code: 500017.</li>
              <li><strong>Publisher Support Email: </strong> support@rasaedu.org</li>
              <li><strong>Website: </strong> www.rasaedu.org</li>


              <li><strong>Frequency:</strong> Quarterly (4 Issues per Year)</li>
            </ul>
            <h4>Quarterly Publication Cycle</h4>
            <p class="journal-profile-note">Each annual volume is published in four distinct issues, following a strict quarterly schedule:</p>
            <ul class="pub-cycle-list">
              <li><strong>Issue 1 (January - March):</strong> Published on March 31</li>
              <li><strong>Issue 2 (April - June):</strong> Published on June 30</li>
              <li><strong>Issue 3 (July - September):</strong> Published on September 30</li>
              <li><strong>Issue 4 (October - December):</strong> Published on December 31</li>
            </ul>
            <ul>
              <li><strong>Access Type:</strong> Gold Open Access â€” Free to read, download and share</li>
              <li><strong>License:</strong> CC BY 4.0 International</li>
              <li><strong>Review Process:</strong> Double-Blind Peer Review</li>
              <li><strong>APC:</strong> Article Processing Charges apply (<a href="public/pages/submit-manuscript/" style="color:var(--navy);font-weight:500;">see For Submission</a>)</li>
            </ul>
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
        <h2 class="sec-title" style="cursor:pointer;color:var(--navy);text-decoration:underline;" 
    onclick="window.location.href='public/pages/published-articles/'">Recent Publications</h2>
        <div class="gold-rule"></div>
      </div>
      <?php
      $result = ($conn instanceof mysqli && !$conn->connect_error)
          ? $conn->query("SELECT * FROM issues WHERE status = 'published' AND published_at <= NOW() ORDER BY published_at DESC LIMIT 5")
          : false;
      if ($result && $result->num_rows > 0) {
        while ($article = $result->fetch_assoc()) {
          echo '<div class="announce-card" style="cursor:pointer;" onclick="window.location.href=\'' . htmlspecialchars(bjiks_article_view_url($conn, $article), ENT_QUOTES, 'UTF-8') . '\'">';
          echo '<div class="announce-dot"></div>';
          echo '<div>';
          echo '<div class="announce-date">' . date('F Y', strtotime($article['published_at'])) . '</div>';
          echo '<div class="announce-title">' . htmlspecialchars($article['title']) . '</div>';
          echo '<div class="announce-desc">' . htmlspecialchars($article['excerpt'] ?? substr(strip_tags($article['content'] ?? ''), 0, 150) . '...') . '</div>';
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
        <p class="sec-sub">BJIKS covers the entire breadth of Social Sciences through the lens of Integrated Knowledge Systems.</p>
        <div class="gold-rule"></div>
      </div>
      <div class="scope-grid">
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></div><div class="scope-name">Sociology &amp; Social Work</div><div class="scope-desc">Community structures, social stratification, exclusion of marginalized groups, and rural sociology.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M14 2H6c-1.1 0-2 .9-2 2v16c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg></div><div class="scope-name">Social Philosophy</div><div class="scope-desc">Critical studies on social reformers, Dr. B.R. Ambedkar's philosophy, and ethical frameworks of Integrated communities.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg></div><div class="scope-name">Sustainable Agriculture</div><div class="scope-desc">Traditional soil health management, organic trends, Integrated irrigation, and biodiversity conservation.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2l-5.5 9h11L12 2zm0 3.84L13.93 9h-3.87L12 5.84zM17.5 13c-2.49 0-4.5 2.01-4.5 4.5s2.01 4.5 4.5 4.5 4.5-2.01 4.5-4.5-2.01-4.5-4.5-4.5zm0 7c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5zM3 21.5h8v-8H3v8zm2-6h4v4H5v-4z"/></svg></div><div class="scope-name">Political Science &amp; Law</div><div class="scope-desc">Customary laws, tribal governance, and Intellectual Property Rights (IPR) of Integrated holders.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg></div><div class="scope-name">Economics &amp; Development</div><div class="scope-desc">Integrated economic models, sustainable livelihoods, and the political economy of natural resources.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82zM12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg></div><div class="scope-name">Education &amp; Pedagogy</div><div class="scope-desc">Ethno-education, the role of mother tongues in learning, and traditional knowledge in modern curricula.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg></div><div class="scope-name">History &amp; Archaeology</div><div class="scope-desc">Cultural heritage, oral histories, and the study of ancient civilizational knowledge systems.</div></div>
        <div class="scope-card"><div class="scope-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="var(--gold)"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg></div><div class="scope-name">Psychology</div><div class="scope-desc">Integrated healing systems and community-based mental health practices and traditional therapeutic approaches.</div></div>
      </div>
    </div>
  </section>

</div><!-- end page-home -->

<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<!-- PAGE: ABOUT                                -->
<!-- â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div id="page-about" class="page">
  <div style="background:var(--navy);padding:40px 28px;text-align:center;">
    <div class="container">
      <span class="sec-tag" style="background:rgba(212,175,55,.15);border-color:rgba(212,175,55,.3);color:var(--gold);">About the Journal</span>
      <h2 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">About BJIKS</h2>
      <p style="font-size:15px;color:rgba(255,255,255,.6);max-width:600px;margin:10px auto 0;">Our history, vision, and commitment to elevating Integrated Knowledge in global academic discourse.</p>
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
            <p><strong>Bharat Journal of Integrated Knowledge Systems</strong> is a premier, multidisciplinary, peer-reviewed international journal published by <strong>Refined-Research &amp; Analytical Support Associates (RASA) Private Limited</strong>.</p>
            <p>The journal is born from a prestigious vision: to provide a "Refined" academic platform where the ancient, localized, and Integrated Knowledge of India (Bharat) and the global south is integrated with modern Social Science methodologies.</p>
          </div>
          <div class="highlight-box">
            <p><strong>RASA Standard:</strong> Every article published in BJIKS is professionally typeset using the BJIKS Master LaTeX Blueprint â€” ensuring that PDF documents meet the highest typographic standards used by the world's leading scientific publishers.</p>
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
            <p>The primary <strong>Aim</strong> of BJIKS is to elevate Integrated Knowledge Systems (IKS) to the highest level of global academic discourse.</p>
            <h4>Our Four Core Objectives</h4>
            <ul>
              <li><strong>Validation:</strong> Scientific and sociological validation of traditional practices through rigorous data analysis.</li>
              <li><strong>Interdisciplinary Dialogue:</strong> Collaboration across all branches of the Social Sciences.</li>
              <li><strong>Policy Influence:</strong> Translate grassroots Integrated wisdom into "Scholar-Ready" blueprints for policy.</li>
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
              <div class="deg">PhD â€” Social Work, Osmania University, Hyderabad</div>
              <div class="spec">Specialization: Integrated Knowledge, Sustainable Agriculture, and Social Philosophy</div>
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
      <h2 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Editorial Board</h2>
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
            <div class="spec">Specialization: Integrated Knowledge, Sustainable Agriculture, and Social Philosophy</div>
          </div>
        </div>
        <div class="content-block">
          <h3>Editor-in-Chief's Vision</h3>
          <p>Dr. Srinivas Katherasala leads BJIKS with a vision to bridge Integrated Knowledge Systems with contemporary academic discourse.</p>
        </div>
      </div>
      <div id="editorial-tab-board" class="tab-pane">
        <div class="board-grid">
          <div class="board-card"><div class="board-avatar">JN</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Advisory Board</div><div class="board-affil">Jawaharlal Nehru University, New Delhi</div><div class="board-domain">Sociology of Integrated Systems</div></div>
          <div class="board-card"><div class="board-avatar">OU</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Advisory Board</div><div class="board-affil">Osmania University, Hyderabad</div><div class="board-domain">Social Philosophy &amp; Policy</div></div>
          <div class="board-card"><div class="board-avatar">IN</div><div class="board-name">Professor [Name], PhD</div><div class="board-role">Advisory Board</div><div class="board-affil">International University</div><div class="board-domain">Global Integrated Rights</div></div>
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
      <h2 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Submit Manuscript</h2>
    </div>
  </div>
  <div class="section-pad">
    <div class="container">
      <div class="cfp-banner" style="margin-bottom:36px;">
        <div class="cfp-text">
          <h3>Start Your Submission Journey</h3>
          <p>BJIKS welcomes original research, review articles, policy analyses, and case studies on Integrated Knowledge Systems.</p>
        </div>
        <div>
          <a href="public/pages/submit-manuscript/" class="btn-primary" style="display:inline-block;padding:14px 28px;text-decoration:none;">Open Submission Portal</a>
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
            <li><strong>Ethical Compliance:</strong> Informed consent obtained from Integrated participants</li>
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
      <h2 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Browse Articles</h2>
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
            <h3>Volume 1, Issue 1 â€” Inaugural Edition</h3>
            <p>January â€“ June 2026 Â· Peer-reviewed, Open Access Â· BJIKS inaugural issue.</p>
          </div>
          <div><button class="btn-primary" style="width:auto;padding:12px 24px;display:inline-block;">Download Full Issue PDF</button></div>
        </div>
        <div class="articles-grid">
          <?php
          $art_r = ($conn instanceof mysqli && !$conn->connect_error)
              ? $conn->query("SELECT * FROM issues WHERE status='published' AND published_at <= NOW() ORDER BY published_at DESC")
              : false;
          if ($art_r && $art_r->num_rows > 0) {
            while ($a = $art_r->fetch_assoc()) {
              echo '<div class="article-card">';
              echo '<span class="article-type">' . htmlspecialchars($a['category'] ?? 'Article') . '</span>';
              echo '<div class="article-title">' . htmlspecialchars($a['title']) . '</div>';
              echo '<div class="article-authors">' . htmlspecialchars($a['author_name'] ?? '') . ' (' . date('Y', strtotime($a['published_at'])) . ')</div>';
              echo '<div class="article-doi">Volume ' . ($a['volume'] ?? 1) . ', Issue ' . ($a['issue'] ?? 1) . ' · DOI: Pending</div>';
              echo '<div class="article-actions"><button class="btn-sm btn-sm-gold">Read PDF</button><button class="btn-sm btn-sm-outline">Abstract</button></div>';
              echo '</div>';
            }
          } else {
            echo '<div class="article-card"><div class="article-title">No articles published yet.</div></div>';
          }
          ?>
        </div>
      </div>
      <div id="articles-tab-all" class="tab-pane">
        <?php
        $vol_res2 = ($conn instanceof mysqli && !$conn->connect_error)
            ? $conn->query("SELECT DISTINCT volume, issue, published_at, COUNT(*) as cnt FROM issues WHERE status='published' AND published_at <= NOW() GROUP BY volume, issue ORDER BY volume DESC, issue ASC")
            : false;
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
                <a href="public/pages/published-articles/?volume=<?= $vn ?>&issue=<?= $il['issue'] ?>" style="background:var(--gold);color:var(--navy);font-size:11px;font-weight:500;padding:5px 14px;border-radius:3px;text-decoration:none;letter-spacing:.5px;">View â†’</a>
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
              <tr><td>Original Research</td><td>5,000 â€“ 8,000</td><td>New empirical or theoretical contributions with SPSS/qualitative methodology.</td></tr>
              <tr><td>Review Article</td><td>7,000 â€“ 10,000</td><td>Critical synthesis of IKS literature with comprehensive scope.</td></tr>
              <tr><td>Policy Analysis</td><td>3,000 â€“ 5,000</td><td>Focus on Integrated law, government policy, and societal implications.</td></tr>
              <tr><td>Case Studies (BIKS)</td><td>2,500 â€“ 4,000</td><td>In-depth look at specific community traditions and Integrated practices.</td></tr>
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
      <h2 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">For Authors</h2>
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
              <li><strong>5â€“7 keywords</strong> are provided for indexing</li>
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
            <p>APC details will be published upon journal launch. APC is charged only <strong>after acceptance</strong> â€” submission is always free.</p>
            <div class="highlight-box"><p>For the inaugural Volume 1, Issue 1 (2026), BJIKS is offering a <strong>founding author discount</strong>. Contact <a href="mailto:editorial@bjiks.rasa.org.in" style="color:var(--navy);font-weight:500;">editorial@bjiks.rasa.org.in</a> for details.</p></div>
          </div>
        </div>
        <div id="authors-tab-ethics" class="tab-pane">
          <div class="content-block">
            <h3>Ethics &amp; Disclosures</h3>
            <p>BJIKS maintains a <strong>zero-tolerance policy</strong> for plagiarism. All submissions are screened using <strong>Turnitin/iThenticate</strong>. Authors must obtain informed consent from Integrated participants.</p>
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
      <h2 style="font-family:var(--serif);font-size:34px;color:var(--white);margin-top:12px;">Peer Review</h2>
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
              <li><strong>Timeliness:</strong> Reviews must be completed within 3â€“4 weeks.</li>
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

<script src="public/home/assets/js/home.js"></script>

</body>
</html>

