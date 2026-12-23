<?php
require_once dirname(__DIR__, 3) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 3) . '/auth/includes/url-helpers.php';

$webBase = bjiks_web_base_path();
$next = bjiks_sanitize_reviewer_redirect($_GET['next'] ?? 'public/peer-reviewer/frontend/dashboard/');
$returnTo = $webBase . '/public/pages/reviewer-portal/';
$loginProcess = $webBase . '/auth/backend/login_process.php';
$forgotHref = $webBase . '/auth/frontend/forgot-password.php';
$registerHref = $webBase . '/auth/frontend/register.php';

$login_error = '';
if (!empty($_SESSION['reviewer_login_error'])) {
    $login_error = (string) $_SESSION['reviewer_login_error'];
    unset($_SESSION['reviewer_login_error']);
} elseif (!empty($_SESSION['portal_login_error'])) {
    $login_error = (string) $_SESSION['portal_login_error'];
    unset($_SESSION['portal_login_error']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Reviewer Portal - BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="./assets/css/reviewer-portal.css">
</head>
<body>

<?php
$nav_base = '../../../';
include __DIR__ . '/../../../navbar.php';
?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-inner">
    <h1 style="color:gold;">Reviewer Portal</h1>
    <p>Join our distinguished team of peer reviewers and contribute to advancing indigenous knowledge systems research worldwide.</p>
  </div>
</section>

<!-- Main Content -->
<div class="main-content">
  <div class="content-grid">

    <!-- Left Column: Main Content -->
    <div class="content-main">

      <!-- Portal Header -->
      <div class="portal-header">
        <h1>Peer reviewer Guidlines</h1>
        <p class="portal-intro">Peer reviewers play a vital role in maintaining the scholarly integrity of the Bharat Journal of Integrated Knowledge Systems (BJIKS). We employ a Double-Blind Peer Review process to facilitate an unbiased evaluation of research, ensuring the journal remains a neutral platform for global academic dialogue.</p>
      </div>

      <!-- GUIDELINES FOR PEER REVIEWERS -->
      <div class="section-card">
        <h2>Guidelines for Peer Reviewers</h2>
        <p class="mandate-intro">The Bharat Journal of Integrated Knowledge Systems (BJIKS) relies on the expertise and objectivity of its peer reviewers to maintain the highest standards of scholarly excellence. We employ a Double-Blind Peer Review process to facilitate an unbiased evaluation of research, ensuring the journal remains a neutral platform for global academic dialogue.</p>
      </div>

      <!-- 1. Reviewer Mandate -->
      <div class="section-card">
        <h2>1. The "Refined" Reviewer Mandate: Objective Evaluation</h2>
        <p>Reviewers serve as the primary guardians of the journal's neutrality. Your role is not to agree or disagree with an author's philosophical stance, but to evaluate the validity of scholarly inquiry.</p>
        <div class="criteria-item">
          <h3>Constructive Impartiality</h3>
          <p>Reviewers must provide feedback that is entirely free from personal, political, or ideological bias. If a manuscript engages with sensitive social or philosophical topics, the reviewer's task is to ensure the author has maintained academic objectivity and avoided over-generalizations.</p>
        </div>
        <div class="criteria-item">
          <h3>Methodological Primacy</h3>
          <p>The fundamental strength of a paper lies in its evidence. Reviewers must prioritize the verification of findings—whether derived from qualitative fieldwork or quantitative data analysis (such as SPSS, regression, or path analysis)—over the specific philosophical framework used to interpret them.</p>
        </div>
      </div>

      <!-- 2. Evaluation Criteria -->
      <div class="section-card">
        <h2>2. Comprehensive Evaluation Criteria</h2>
        <p>To ensure a neutral and high-standard evaluation, reviewers must assess manuscripts based on the following pillars:</p>
        <div class="criteria-item">
          <h3>Integrated Scholarly Contribution</h3>
          <p>Does the research offer a novel synthesis of different knowledge types (e.g., merging traditional ecological practices with modern environmental science) in a way that is globally relevant?</p>
        </div>
        <div class="criteria-item">
          <h3>Analytical Depth</h3>
          <p>Does the author move beyond surface-level descriptions to provide a nuanced analysis of complexities within the "Integrated Knowledge" framework?</p>
        </div>
        <div class="criteria-item">
          <h3>Ethical Integrity</h3>
          <p>Does the study adhere to international ethical standards, particularly regarding informed consent and respectful, non-extractive representation of communities?</p>
        </div>
        <div class="criteria-item">
          <h3>Structural and Technical Precision</h3>
          <p>Is the work organized according to international standards (APA 7th edition), with clear, justified use of figures, tables, and LaTeX/mathematical notations?</p>
        </div>
      </div>

      <!-- 3. Ethical Standards -->
      <div class="section-card">
        <h2>3. Ethical Standards for Reviewers</h2>
        <div class="ethics-grid">
          <div class="ethics-item">
            <div class="ethics-icon">🔒</div>
            <div class="ethics-content">
              <h3>Confidentiality</h3>
              <p>Every manuscript is a confidential document. You must not share, discuss, or use the unpublished data/ideas for your own research or with others.</p>
            </div>
          </div>
          <div class="ethics-item">
            <div class="ethics-icon">⚖️</div>
            <div class="ethics-content">
              <h3>Conflict of Interest</h3>
              <p>If you identify a professional, personal, or financial relationship with the author, you must recuse yourself immediately to maintain the integrity of the double-blind system.</p>
            </div>
          </div>
          <div class="ethics-item">
            <div class="ethics-icon">⏰</div>
            <div class="ethics-content">
              <h3>Timeliness</h3>
              <p>We respect our authors' time. If you cannot complete the review within the agreed timeframe (typically 3 to 4 weeks), please inform the Editor-in-Chief immediately.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Reviewer Report Format -->
      <div class="section-card">
        <h2>4. Refined Reviewer Report Format</h2>
        <p>To maintain consistency and transparency, all reviews must be submitted via the BJIKS portal using the following structure:</p>
        <div class="criteria-item">
          <h3>1. Executive Summary</h3>
          <p>A neutral summary of the manuscript's core thesis and its relevance to the journal's scope of integrated knowledge.</p>
        </div>
        <div class="criteria-item">
          <h3>2. Critical Methodological Review</h3>
          <p>Detailed feedback on the research design, data collection, and analytical techniques used to support findings.</p>
        </div>
        <div class="criteria-item">
          <h3>3. Philosophical &amp; Theoretical Rigor</h3>
          <p>An assessment of whether the author's theoretical framework is applied consistently and supported by findings, regardless of the specific school of thought chosen.</p>
        </div>
        <div class="criteria-item">
          <h3>4. Final Recommendation</h3>
          <p>A clear, justified decision based on the manuscript's potential to reach international publication standards:</p>
          <ul class="methodology-list">
            <li><strong>Accept:</strong> No changes required.</li>
            <li><strong>Minor Revision:</strong> The paper is strong but needs small corrections.</li>
            <li><strong>Major Revision:</strong> The paper has potential but requires significant reworking and a second round of review.</li>
            <li><strong>Reject:</strong> The paper is fundamentally flawed or outside the scope of BJIKS.</li>
          </ul>
        </div>
      </div>

      <!-- 5. Recognition -->
      <div class="section-card">
        <h2>5. Recognition for Reviewers</h2>
        <p>BJIKS values the "Refined" expertise of our reviewers. To acknowledge your contribution, we provide:</p>
        <div class="recognition-list">
          <div class="recognition-item">
            <div class="recognition-icon">🏆</div>
            <div class="recognition-content">
              <h3>Official Certification</h3>
              <p>A Reviewer Certificate for each completed assignment.</p>
            </div>
          </div>
          <div class="recognition-item">
            <div class="recognition-icon">📋</div>
            <div class="recognition-content">
              <h3>Editorial Board Consideration</h3>
              <p>High-performing reviewers are prioritized for promotion to the BJIKS Editorial Board.</p>
            </div>
          </div>
          <div class="recognition-item">
            <div class="recognition-icon">🌐</div>
            <div class="recognition-content">
              <h3>Web of Science Integration</h3>
              <p>You can claim formal credit for your peer-review contributions through our integration with Web of Science.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Objectivity / Extra Ethics items -->
      <div class="section-card">
        <h2>Additional Ethical Commitments</h2>
        <div class="ethics-grid">
          <div class="ethics-item">
            <div class="ethics-icon">⚖️</div>
            <div class="ethics-content">
              <h3>Objectivity</h3>
              <p>Reviews must be unbiased. Personal prejudice regarding race, gender, or affiliation is strictly prohibited.</p>
            </div>
          </div>
          <div class="ethics-item">
            <div class="ethics-icon">⚠️</div>
            <div class="ethics-content">
              <h3>Conflict of Interest</h3>
              <p>Recuse yourself if any personal or professional relationship with the author is identified.</p>
            </div>
          </div>
          <div class="ethics-item">
            <div class="ethics-icon">⏰</div>
            <div class="ethics-content">
              <h3>Timeliness</h3>
              <p>Reviews are expected within 3 to 4 weeks.</p>
            </div>
          </div>
        </div>
      </div>

     

    </div><!-- /content-main -->

    <!-- Right Column: Sidebar -->
    <div class="content-sidebar">

      <!-- Reviewer Login Card -->
      <div class="reviewer-login-card">
        <div class="login-header">
          <h3>Reviewer Login</h3>
          <p>Access your reviewer dashboard and manage manuscript reviews.</p>
        </div>

        <?php if ($login_error !== ''): ?>
        <div class="login-error" role="alert"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>

        <form class="login-form" method="POST" action="<?php echo htmlspecialchars($loginProcess, ENT_QUOTES, 'UTF-8'); ?>" autocomplete="on">
          <input type="hidden" name="role" value="reviewer">
          <input type="hidden" name="next" value="<?php echo htmlspecialchars($next, ENT_QUOTES, 'UTF-8'); ?>">
          <input type="hidden" name="return_to" value="<?php echo htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8'); ?>">
          <div class="form-group">
            <label for="reviewer-email">Email</label>
            <input type="email" id="reviewer-email" name="login_identifier" placeholder="Enter your email" autocomplete="email" required>
          </div>
          <div class="form-group">
            <label for="reviewer-password">Password</label>
            <input type="password" id="reviewer-password" name="password" placeholder="Enter your password" required>
          </div>
          <div class="form-options">
            <label class="remember-me">
              <input type="checkbox" name="remember">
              <span>Remember me</span>
            </label>
            <a href="<?php echo htmlspecialchars($forgotHref, ENT_QUOTES, 'UTF-8'); ?>" class="forgot-link">Forgot password?</a>
          </div>
          <button type="submit" class="login-submit">
            <span>Sign In</span>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
              <polyline points="10,17 15,12 10,7"/>
              <line x1="15" y1="12" x2="3" y2="12"/>
            </svg>
          </button>
        </form>

        <div class="login-footer">
          <p>New reviewer? <a href="<?php echo htmlspecialchars($registerHref, ENT_QUOTES, 'UTF-8'); ?>">Apply here</a></p>
          <p>Need help? <a href="mailto:editor.bjiks@rasaedu.org">Contact support</a></p>
        </div>
      </div>

    </div><!-- /content-sidebar -->

  </div><!-- /content-grid -->
</div><!-- /main-content -->

<?php
$footer_base = '../../../';
include __DIR__ . '/../../../footer.php';
?>
<script src="./assets/js/reviewer-portal.js"></script>

</body>
</html>