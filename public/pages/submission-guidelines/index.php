<?php
require_once __DIR__ . '/../../../auth/database/db.php';
require_once __DIR__ . '/../../includes/seo-helpers.php';
$seo = bjiks_load_page_seo($conn, 'guidelines');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../includes/seo-head.php'; ?>
<link rel="stylesheet" href="./assets/css/policy-layout.css">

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
          
          <h3> Submission Process</h3>
          <p>Welcome to BJIKS submission portal. To maintain the prestige of Bharat Journal of Integrated Knowledge Systems, all authors are required to adhere strictly to these guidelines.</p>
          
          <div class="info-box">
            <h4>Submission Details</h4>
            <p><strong>Mode of Submission:</strong> All manuscripts must be submitted through our online submission system or via email to Editorial Office at <a href="mailto:editor.bjiks@rasaedu.org" style="color: var(--gold);">editor.bjiks@rasaedu.org</a>.</p>
            <p><strong>Format:</strong> Manuscripts must be submitted in .docx (Word) or .tex (LaTeX) format.</p>
            <p><strong>Language:</strong> BJIKS publishes exclusively in English (UK or US spellings are accepted, but must be consistent throughout).</p>
          </div>
        </div>

        <!-- Manuscript Structure -->
        <div class="content-block">
          <h2> Manuscript Structure</h2>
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
              <li><strong>Introduction & Literature Review:</strong> State the problem, Integrated Knowledge context, and gaps in current Social Science literature.</li>
              <li><strong>Material and Methods:</strong>
                <ul>
                  <li>• <strong>Qualitative:</strong> Describe fieldwork, interviews, or archival research.</li>
                  <li>• <strong>Quantitative:</strong> Describe sampling techniques and statistical tools (e.g., SPSS, AMOS).</li>
                </ul>
              </li>
              <li><strong>Results & Discussion:</strong> Present findings clearly, linking them back to "Integrated Knowledge" framework.</li>
              <li><strong>Conclusion & References:</strong> APA 7th Edition style is mandatory.</li>
            </ul>
          </div>
        </div>

        <!-- Article Types & Lengths -->
        <div class="content-block">
          <h2> Article Types & Lengths</h2>
          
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
                <td>Focus on Integrated Knowledge in law, governance, and government policy.</td>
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
            <p style="padding-left: 2em; text-indent: -2em;">
              Katherasala, U. K., &amp; Bheenaveni, R. S., (2026). Title of the Manucripte  <i>Bharat Journal of Integrated Knowledge Systems</i>, <i> 1 </i>(1). 
              <a href="https://doi.org/10.1080/bjias1123">https://doi.org/10.1080/bjias1123</a>
            </p>
          </div>
        </div>

        <!-- Ethics, Plagiarism, and Malpractice Policy -->
        <div class="content-block" id="ethics-policy">
          <h2>Ethics, Plagiarism, and Malpractice Policy</h2>
          
          <h3>Author Responsibilities</h3>
          <div class="warning-box">
            <p>Authors must ensure work is entirely original. BJIKS utilizes Turnitin/iThenticate to screen all submissions. Any form of plagiarism—including "self-plagiarism" or "text recycling"—is grounds for immediate rejection. Submitting the same manuscript to more than one journal concurrently is considered unethical.</p>
          </div>
          
          <h3>Ethics in Integrated Knowledge Research (The "RASA" Standard)</h3>
          <div class="info-box">
            <h4>Informed Consent</h4>
            <p>Authors must provide evidence that consent was obtained from knowledge-holding community participants, community elders, or local authorities.</p>
          </div>
          
          <div class="info-box">
            <h4>Cultural Sensitivity</h4>
            <p>Manuscripts must avoid derogatory language or misrepresentation of sacred traditional practices. Research should reflect benefit-sharing for communities studied.</p>
          </div>
          
          <h3>AI and Generative Tools Policy</h3>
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
        
        <!-- Templates & Tools -->
        <div class="sidebar-card">
          <h4>Templates & Tools</h4>
          <ul>
            <li><a href="https://www.overleaf.com/read/byydydwnrxjd#9a1032" target="_blank" rel="noopener noreferrer" class="download-btn">LaTeX Template</a></li>
            <li><a href="../submission-guidelines/word-article-format/" class="download-btn">Word Template</a></li>
            <li><a href="../submission-guidelines/apa-citation-guidelines/" class="download-btn">APA Citation Guidelines</a></li>
            <li><a href="../submission-guidelines/copyright-policy/" class="download-btn">Copyright Policy</a></li>
          </ul>
        </div>

        <!-- Important Links -->
        <div class="sidebar-card">
          <h4>Important Links</h4>
          <ul>
            <li><a href="../submit-manuscript/">Submit Manuscript</a></li>
            <li><a href="../reviewer-portal/">Become a Reviewer</a></li>
            <li><a href="../editorial-board/">Editorial Board</a></li>
            <li><a href="../about/">Contact Editorial Office</a></li>
            <li><a href="../published-articles/">Current Issues</a></li>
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

<?php include __DIR__ . '/../../../footer.php'; ?>
<script src="./assets/js/policy-layout.js"></script>
</body>
</html>
