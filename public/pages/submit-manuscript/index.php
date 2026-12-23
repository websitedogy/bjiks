<?php
require_once dirname(__DIR__, 3) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 3) . '/auth/database/db.php';
require_once dirname(__DIR__, 2) . '/includes/seo-helpers.php';

$seo = bjiks_load_page_seo($conn ?? null, 'submit');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include dirname(__DIR__, 2) . '/includes/seo-head.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<link rel="stylesheet" href="./assets/css/submit-manuscript.css">
</head>
<body>

<?php
$nav_base = '../../../';
include dirname(__DIR__, 3) . '/navbar.php';
?>

<!-- PAGE HERO -->
<section class="page-hero">
  <div class="page-hero-inner">
    <h1>Submit Manuscript</h1>
    <p>Ready to share your research with the world? Submit your manuscript to BJIKS and contribute to advancing Integrated Knowledge Systems research.</p>
  </div>
</section>

<!-- MAIN CONTENT -->
<div class="main-content">
  <div class="content-grid">
    <!-- LEFT -->
    <div class="content-main">
      <div class="section-title">Submission Preparation Checklist</div>
      <div class="section-desc">As part of the submission process, authors are required to check off their submission's compliance with all of the following items:</div>
      <div class="checklist">
        <div class="checklist-item" data-check>
          <div class="cb-wrap"><svg viewBox="0 0 10 10"><polyline points="1.5,5 4,7.5 8.5,2"/></svg></div>
          <label>The submission has not been previously published, nor is it before another journal for consideration.</label>
        </div>
        <div class="checklist-item" data-check>
          <div class="cb-wrap"><svg viewBox="0 0 10 10"><polyline points="1.5,5 4,7.5 8.5,2"/></svg></div>
          <label>The submission file is in Microsoft Word (.docx) or LaTeX (.tex) document file format.</label>
        </div>
        <div class="checklist-item" data-check>
          <div class="cb-wrap"><svg viewBox="0 0 10 10"><polyline points="1.5,5 4,7.5 8.5,2"/></svg></div>
          <label>Where available, URLs for the references (DOIs) have been provided.</label>
        </div>
        <div class="checklist-item" data-check>
          <div class="cb-wrap"><svg viewBox="0 0 10 10"><polyline points="1.5,5 4,7.5 8.5,2"/></svg></div>
          <label>The text is double-spaced; uses a 12-point font (Times New Roman); and all illustrations, figures, and tables are placed within the text at the appropriate points.</label>
        </div>
        <div class="checklist-item" data-check>
          <div class="cb-wrap"><svg viewBox="0 0 10 10"><polyline points="1.5,5 4,7.5 8.5,2"/></svg></div>
          <label>The text adheres to the stylistic and bibliographic requirements outlined in the <strong>Author Guidelines (APA 7th Edition)</strong>.</label>
        </div>
        <div class="checklist-item warn-item" data-check>
          <div class="cb-wrap"><svg viewBox="0 0 10 10"><polyline points="1.5,5 4,7.5 8.5,2"/></svg></div>
          <label><strong>Anonymization:</strong> All author identification has been removed from the main manuscript file to ensure a double-blind review.</label>
        </div>
      </div>
      <div class="help-box">
        <h4>Need Help?</h4>
        <p>If you encounter technical difficulties with the online submission system, please contact our technical support at <a href="mailto:support@rasaedu.org">support@rasaedu.org</a>.</p>
      </div>
    </div>

    <!-- RIGHT SIDEBAR: Author Login (modular) -->
    <div class="content-sidebar">
      <?php include __DIR__ . '/author-login/form.php'; ?>
    </div>
  </div>
</div>

<!-- JOURNAL GOVERNANCE & PUBLICATION POLICIES -->
<div class="governance-wrap">
  <div class="governance-box">

    <p class="gov-red">Journal Governance &amp; Publication Policies</p>

    <p class="gov-h">1. Frequency of Publication</p>
    <p class="gov-p">The <strong><u>Bharat</u> Journal of Integrated Knowledge Systems</strong> is a quarterly, peer-reviewed journal. To ensure a consistent flow of high-quality research, we adhere to the following publication schedule:</p>
    <ul class="gov-ul">
      <li><strong>Issue I (Spring):</strong> January – March</li>
      <li><strong>Issue II (Summer):</strong> April – June</li>
      <li><strong>Issue III (Monsoon):</strong> July – September</li>
      <li><strong>Issue IV (Winter):</strong> October – December</li>
    </ul>

    <p class="gov-h" id="apc-information">2. Article Processing Charges (APC) &amp; Access Model</p>
    <p class="gov-p">BJIKS operates as a <strong>Open Access</strong> journal, ensuring that Integrated Knowledge is accessible to the global scholarly community. To maintain the high standards of professional editing, <span class="uline">HTML-XML</span> conversion, digital hosting, and global indexing, the following Article Processing Charges (APC) apply upon the acceptance of a manuscript:</p>
    <ul class="gov-ul">
      <li><strong>For Indian Authors: ₹5,900 INR</strong> (Includes ₹5,000 base fee + 18% GST).</li>
      <li><strong>For International Authors: $85 USD</strong> (Calculated as ₹5,000 base fee + 18% GST + International <span class="uline">Forex</span> Markup &amp; Transaction Fees).</li>
    </ul>

    <p class="gov-sh">Technical Standards &amp; Accessibility:</p>
    <ul class="gov-ul">
      <li><strong>HTML-Sourced Full Text:</strong> To meet international <span class="uline">interoperability</span> standards, all BJIKS articles are published as <strong>HTML-sourced</strong> web versions, ensuring high visibility, search engine optimization (SEO), and compatibility with screen readers.</li>
      <li><strong>Master <span class="uline">LaTeX</span> Template:</strong> For the final PDF version, BJIKS utilizes a proprietary <strong>Master <span class="uline">LaTeX</span> Template</strong> designed for precision and academic elegance. This template is made accessible to all submitting authors to ensure their research meets the highest formatting standards of the "Social Science Universe".</li>
    </ul>

    <p class="gov-sh">Open Access Policy:</p>
    <ul class="gov-ul">
      <li>All articles published in Bharat Journal of Integrated Knowledge Systems (a subsidiary of Refined-Research & Analytical Support Associates Private Limited) are distributed under a CC BY 4.0 license. Authors retain copyright ownership while permitting global readers to download, reuse, and distribute the work, provided original credit is properly cited.</li>
      <li><strong>Global Exchange:</strong> BJIKS is committed to the principle that making research freely available to the public supports a greater global exchange of knowledge and safeguards the future of Integrated Knowledge Systems.</li>
    </ul>

    <p class="gov-h">3. Peer Review Policy</p>
    <p class="gov-p">The Bharat Journal of Integrated Knowledge Systems (BJIKS) relies on the expertise and objectivity of its peer reviewers to maintain the highest standards of scholarly excellence. We employ a <strong>Double-Blind Peer Review</strong> process to facilitate an unbiased evaluation of research, ensuring the journal remains a neutral platform for global academic dialogue.</p>

    <p class="gov-sh">Peer Review Process &amp; Decision Handling:</p>
    <ul class="gov-ul">
      <li><strong>1. Initial Editorial Screening:</strong> All submitted manuscripts are first evaluated by the Managing Editor to assess scope, originality, structural formatting, and basic scholarly standards.</li>
      <li><strong>2. Double-Blind Evaluation:</strong> Manuscripts that pass initial screening are assigned to at least two independent, external peer reviewers who are recognized domain experts in the manuscript’s specific field of research. To ensure strict anonymity, both the identity of the author(s) and the reviewers remain concealed throughout the review cycle.</li>
      <li><strong>3. Evaluation Criteria:</strong> Reviewers assess submissions based on originality, methodology, academic rigor, relevance to the field, and ethical compliance.</li>
      <li><strong>4. Final Decision:</strong> The final decision regarding the acceptance, revision, or rejection of a manuscript rests with the Editor-in-Chief / Managing Editor, guided directly by the reports and final recommendations of the expert peer reviewers.</li>
    </ul>

    <p class="gov-h">4. Digital Archiving &amp; Preservation Statement</p>
    <p class="gov-p">To ensure the permanent availability and preservation of scholarly research, BJIKS has implemented a robust digital archiving strategy:</p>
    <ul class="gov-ul">
      <li><strong>Cloud Preservation:</strong> All published articles and <span class="uline">datasets</span> are archived using <strong>Unlimited Cloud Hosting</strong> services via <span class="uline">Hostinger</span>, providing high-speed redundancy and 99.9% uptime.</li>
      <li><strong>Internal Repository:</strong> RASA maintains a dedicated digital repository to safeguard all manuscript versions, ensuring that the "Social Science Universe" remains accessible to future generations of researchers.</li>
    </ul>

    <p class="gov-h">5. Plagiarism &amp; AI Ethics Policy</p>
    <p class="gov-p">BJIKS maintains a zero-tolerance policy toward academic dishonesty. All submissions undergo rigorous screening using industry-standard software (<span class="uline">Turnitin/iThenticate</span>).</p>
    <ul class="gov-ul">
      <li><strong>Similarity Index:</strong> Manuscripts must demonstrate a <strong>similarity index of below 15%</strong> (excluding references and bibliography).</li>
      <li><strong>Artificial Intelligence (AI) Policy:</strong> While we recognize the role of emerging technologies, the core intellectual contribution must be human-led. <strong>AI-generated content must be below 20%.</strong></li>
      <li><strong>Mandatory Disclosure:</strong> Authors are <strong>strictly required to disclose</strong> the use of AI tools (such as <span class="uline">LLMs</span> for grammar or data analysis) in the "Acknowledgments" or "Methods" section of the paper.</li>
      <li>Failure to meet these standards or to disclose AI usage will result in immediate desk rejection.</li>
    </ul>

  </div>
</div>

<?php
$footer_base = '../../../';
include dirname(__DIR__, 3) . '/footer.php';
?>
<script src="./assets/js/submit-manuscript.js"></script>
</body>
</html>
