<?php
require_once __DIR__ . '/../../../auth/database/db.php';
require_once __DIR__ . '/../../includes/seo-helpers.php';
$seo = bjiks_load_page_seo($conn, 'about');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../includes/seo-head.php'; ?>
<link rel="stylesheet" href="./assets/css/about.css">
</head>
<body>

<?php
$nav_base = '../../../';
include __DIR__ . '/../../../navbar.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner">
    <h1><?php echo htmlspecialchars($seo['h1_heading']); ?></h1>
    <p>Bharat Journal of Integrated Knowledge Systems — advancing interdisciplinary scholarship in Social Sciences and Integrated Knowledge Systems.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="container">
    
    <!-- Journal Mission -->
    <div class="content-block">
      <h2>Our Mission &amp; Vision</h2>
      <p>The <strong>Bharat Journal of Integrated Knowledge Systems</strong> is a peer-reviewed, open-access journal dedicated to advancing scholarship at the intersection of Social Sciences, Qualitative and Quantitative Analysis, and Integrated Knowledge Systems (IKS). Published by Refined-Research &amp; Analytical Support Associates Private Limited (RASA), BJIKS bridges traditional wisdom with contemporary academic discourse while preserving and validating Integrated Knowledge for global research and policy.</p>
      
      <div class="mission-grid">
        <div class="mission-card">
          <h3>Preserve</h3>
          <p>Document and preserve Integrated Knowledge Systems, practices, and traditions at risk of being lost through modernization and rapid social change.</p>
        </div>
        <div class="mission-card">
          <h3>Research</h3>
          <p>Facilitate rigorous academic research on Integrated Knowledge across sociology, anthropology, environmental science, sustainable agriculture, and policy studies.</p>
        </div>
        <div class="mission-card">
          <h3>Bridge</h3>
          <p>Foster dialogue between knowledge-holding communities and academic researchers to advance collaborative, ethical, and evidence-based learning.</p>
        </div>
        <div class="mission-card">
          <h3>Impact</h3>
          <p>Influence policy and practice by demonstrating how Integrated Knowledge Systems address contemporary social, ecological, and development challenges.</p>
        </div>
      </div>
    </div>

    <div class="content-block">
      <h2>Scope of the Journal</h2>      
      <p>BJIKS welcomes original research, critical reviews, case studies, and policy analyses across Social Sciences, Qualitative &amp; Quantitative Analysis, Sustainable Agriculture, and Integrated Knowledge Systems. Our scope includes, but is not limited to, the following domains:</p>
      <h3>1. Integrated Technologies, Healthcare &amp; Food Systems</h3>
      <ul>
        <li><strong>Ecological Stewardship:</strong> Applying Integrated Knowledge to agriculture, forestry, and fisheries through sustainable, biodiversity-focused practices.</li>
        <li><strong>Health &amp; Ethnomedicine:</strong> Holistic wellness, traditional healing systems, and documented use of local medicinal knowledge within Integrated Knowledge frameworks.</li>
        <li><strong>Cultural Heritage:</strong> Identity, language, folklore, oral traditions, and community-based knowledge transmission.</li>
        <li><strong>Climate &amp; Innovation:</strong> Integrated technologies and ancestral strategies for climate adaptation and resilience.</li>
        <li><strong>Rights &amp; Governance:</strong> Customary laws, community intellectual property, ethical archiving, and legal protection of Integrated Knowledge.</li>
        <li><strong>System Integration:</strong> Merging Integrated Knowledge with contemporary science and policy for inclusive, sustainable development.</li>
      </ul>
      <h3>2. Governance, Law &amp; Public Policy</h3>
      <ul>
        <li><strong>Political Science &amp; Jurisprudence:</strong> Customary laws, community governance, and interactions between traditional legal systems and modern constitutional frameworks.</li>
        <li><strong>Public Administration:</strong> Community-led administration, decentralized public services, and Integrated Knowledge in governance models.</li>
        <li><strong>Intellectual Property Rights (IPR):</strong> Safeguarding Integrated Knowledge holders and traditional cultural expressions in a globalized economy.</li>
        <li><strong>Geopolitics of Knowledge:</strong> How Integrated Knowledge Systems shape international relations and global policy-making.</li>
      </ul>
      <h3>3. Social Structures &amp; Human Welfare</h3>
      <ul>
        <li><strong>Sociology &amp; Social Anthropology:</strong> Community structures, social stratification, inclusion, and rural social systems.</li>
        <li><strong>Social Work &amp; Community Development:</strong> Integrated Knowledge–informed welfare, crisis resilience, and culturally respectful methodologies.</li>
        <li><strong>Rural Sociology:</strong> Non-urban social dynamics, communal bonds, and sustainable livelihoods grounded in Integrated Knowledge.</li>
      </ul>
      <h3>4. Philosophy, Education &amp; History</h3>
      <ul>
        <li><strong>Global Social Philosophy:</strong> Ethics, social justice, and intellectual contributions toward equitable societies.</li>
        <li><strong>Inclusive Pedagogy &amp; Education:</strong> Ethno-education, mother-tongue learning, and integrating Integrated Knowledge into modern curricula.</li>
        <li><strong>Heritage &amp; Historical Studies:</strong> Cultural heritage, oral histories, and civilizational knowledge documented through rigorous scholarship.</li>
      </ul>
      <h3>5. Ecology, Economy &amp; Wellness</h3>
      <ul>
        <li><strong>Ecological Sciences &amp; Sustainable Agriculture:</strong> Soil management, water systems, biodiversity conservation, and organic traditions in food security.</li>
        <li><strong>Development Economics:</strong> Integrated economic models, natural resource governance, and sustainable vocational knowledge.</li>
        <li><strong>Psychology &amp; Wellness:</strong> Community healing, mental health practices, and collective identity within Integrated Knowledge contexts.</li>
      </ul>
      <h3>Universal Knowledge &amp; Interdisciplinary Commitment</h3>
      <p>BJIKS is not limited to any single community, region, or narrow philosophy. We view Integrated Knowledge Systems not as relics of the past, but as living, evidence-based frameworks for contemporary research and policy.</p>
      <p>By fostering dialogue across fields—from Public Administration to Sustainable Ecology—we publish research with impact for the academic community and global policy-making.</p>
    </div>

    <div class="content-block">
      <h2>Editorial Excellence</h2>
      <p>BJIKS maintains the highest standards of academic publishing through rigorous double-blind peer review, professional editorial support, and commitment to scholarly integrity. Every published article meets international standards of excellence while respecting ethical research with communities whose Integrated Knowledge is under study.</p>
      <h3>Quality Assurance</h3>
      <ul>
        <li>Double-blind peer review process with experts from relevant fields</li>
        <li>Professional copyediting and typesetting using industry-standard templates</li>
        <li>Plagiarism screening using advanced detection tools</li>
        <li>Ethical compliance with international research standards</li>
        <li>DOI assignment for permanent citation and discoverability</li>
      </ul>
    </div>

    <div class="content-block">
      <h2>Journal Metrics</h2>
      <p>BJIKS is a quarterly, online-only, Gold Open Access journal founded in 2026, dedicated to Integrated Knowledge Systems research.</p>
      <div class="stats-grid">
        <div class="stat-item"><div class="stat-number">2026</div><div class="stat-label">Founded</div></div>
        <div class="stat-item"><div class="stat-number">4</div><div class="stat-label">Issues Per Year</div></div>
        <div class="stat-item"><div class="stat-number">Open</div><div class="stat-label">Access</div></div>
      </div>
    </div>

    <div class="content-block">
      <h2>Publisher Information</h2>
      <p class="pub-section-title">Publisher &amp; Contact Information</p>
      <p class="pub-sub-heading">Journal Ownership &amp; Management</p>
      <p class="pub-paragraph">
        The <strong>Bharat Journal of Integrated Knowledge Systems</strong> — a peer-reviewed journal covering Social Sciences, Qualitative &amp; Quantitative Analysis, Sustainable Agriculture, and Integrated Knowledge Systems — is owned and published by:
      </p>
      <ul class="pub-list">
        <li><strong>Publisher:</strong> REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED</li>
        <li><strong>Corporate Identity Number (CIN):</strong> U85500TS2026PTC214657</li>
        <li><strong>Registered Office Address:</strong> H. No.: 12-1-503/38, Laxminagar, Lalapet, Secunderabad, Hyderabad, Telangana, India. PIN code: 500017.</li>
      </ul>
      <p class="pub-sub-heading">Official Correspondence</p>
      <p class="pub-paragraph">For editorial inquiries, manuscript status, or peer-review matters:</p>
      <ul class="pub-list">
        <li><strong>Editor:</strong> <a href="mailto:editor.bjiks@rasaedu.org">editor.bjiks@rasaedu.org</a></li>
        <li><strong>Phone/WhatsApp:</strong> +91 8121184095</li>
      </ul>
      <p class="pub-paragraph">For corporate, legal, or technical support:</p>
      <ul class="pub-list">
        <li><strong>Publisher Support Email:</strong> <a href="mailto:support@rasaedu.org">support@rasaedu.org</a></li>
        <li><strong>Website:</strong> <a href="http://www.rasaedu.org" target="_blank">www.rasaedu.org</a></li>
      </ul>
    </div>

  </div>
</div>

<?php include __DIR__ . '/../../../footer.php'; ?>

</body>
</html>
