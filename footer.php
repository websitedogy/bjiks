<?php
// Footer Component for BJIKS Website
if (!isset($footer_base)) {
    $footer_base = '';
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if (str_contains($script, '/public/pages/')) {
        $footer_base = '../../../';
    } elseif (str_contains($script, '/public/contact/')) {
        $footer_base = '../../';
    } elseif (preg_match('#/(author|reviewer|admin|pages|public)(/|$)#', $script)) {
        $footer_base = '../';
    }
}
$fb = $footer_base;
$linkedin_url = 'https://www.linkedin.com/in/srinivaskatherasala';
$google_business_url = 'https://www.google.com/search?sca_esv=369c93141247d39f&sxsrf=APpeQnt0A6-N18tU4jCxDFkjfUP3yKr70w%3A1782361882845&q=Bharat%20Journal%20of%20Integrated%20Knowledge%20Systems&stick=H4sIAAAAAAAAAONgU1I1qDAzN0lMSzVKNDNOSzNKS0yxMqgwNDJMSUpLMjdLNDW1SLJIXcSq55SRWJRYouCVX1qUl5ijkJ-m4JlXkpoOFEtNUfDOyy_PSU1JT1UIriwuSc0tBgBL_yNVWgAAAA&mat=CW-ATBIOuLsV&ved=2ahUKEwj7iI23x6GVAxX1fGwGHWtlLlsQrMcEegQIHhAC';
?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($fb . 'public/home/assets/css/footer.css', ENT_QUOTES, 'UTF-8'); ?>">

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="footer-brand-head">
          <a href="<?php echo $fb; ?>index.php" class="footer-logo-link" title="BJIKS Home" aria-label="BJIKS Home">
            <img src="<?php echo $fb; ?>public/assets/images/logo.jpeg" alt="BJIKS Logo" width="68" height="68" loading="lazy">
          </a>
          <div class="name">BJIKS</div>
        </div>
        <div class="tagline">Bharat Journal of Integrated Knowledge Systems â€” A &ldquo;Refined&rdquo; peer-reviewed open access journal published by Refined-Research &amp; Analytical Support Associates Private Limited (RASA), Hyderabad, India.</div>
      </div>

      <details class="footer-section footer-col" open>
        <summary><h5>Journal</h5></summary>
        <div class="footer-links">
          <a href="<?php echo $fb; ?>public/pages/about/">About BJIKS</a>
          <a href="<?php echo $fb; ?>public/pages/editorial-board/">Editorial Board</a>
          <a href="<?php echo $fb; ?>public/pages/published-articles/">Current Issue</a>
          <a href="<?php echo $fb; ?>public/pages/published-articles/archived-volumes/">All Issues / Archive</a>
        </div>
      </details>

      <details class="footer-section footer-col" open>
        <summary><h5>Authors</h5></summary>
        <div class="footer-links">
          <a href="<?php echo $fb; ?>public/pages/submit-manuscript/">Submit Manuscript</a>
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/">Author Guidelines</a>
          <a href="<?php echo $fb; ?>public/pages/submit-manuscript/#apc-information">APC Information</a>
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/#ethics-policy">Ethics Policy</a>
          <a href="<?php echo $fb; ?>public/pages/reviewer-portal/">Peer Review Process</a>
        </div>
      </details>

      <details class="footer-section footer-col" open>
        <summary><h5>Resources</h5></summary>
        <div class="footer-links">
          <a href="https://www.overleaf.com/read/byydydwnrxjd#9a1032" target="_blank" rel="noopener noreferrer">LaTeX Template</a>
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/word-article-format/">Word Template</a>
          <a href="https://rasaedu.org/" target="_blank" rel="noopener noreferrer">SPSS Support</a>
          <a href="<?php echo $fb; ?>public/pages/submit-manuscript/">Call for Papers</a>
          <a href="<?php echo $fb; ?>public/contact/">Contact Us</a>
        </div>
      </details>

      <details class="footer-section footer-col" open>
        <summary><h5>Policies</h5></summary>
        <div class="footer-links">
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/terms-and-conditions/">Terms and Conditions</a>
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/licensing-terms/">Liscensing &amp; Terms</a>
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/word-article-format/">Word Article Format Guidelines</a>
          <a href="<?php echo $fb; ?>public/pages/submission-guidelines/apa-citation-guidelines/">APA Citation Guidelines</a>
        </div>
      </details>

      <div class="footer-connect">
        <a href="<?php echo htmlspecialchars($linkedin_url); ?>" class="footer-social-link" target="_blank" rel="noopener noreferrer" aria-label="BJIKS on LinkedIn" title="LinkedIn">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="#D4AF37" aria-hidden="true">
            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/>
            <circle cx="4" cy="4" r="2" fill="#D4AF37"/>
          </svg>
        </a>
        <a href="<?php echo htmlspecialchars($google_business_url); ?>" class="footer-gmb-link" target="_blank" rel="noopener noreferrer" title="Review BJIKS on Google" aria-label="Review BJIKS on Google">
          <img src="<?php echo $fb; ?>public/assets/images/google_my_business.jpeg" alt="Google My Business" width="118" height="118" loading="lazy">
        </a>
      </div>
    </div>

    <div class="footer-bottom">
      <div class="footer-copy">
        &copy; 2026 BJIKS. Published by Refined-Research &amp; Analytical Support Associates (RASA) Private Limited.<br>
        All articles are published under the <a href="<?php echo $fb; ?>public/pages/submission-guidelines/licensing-terms/">Creative Commons Attribution 4.0 International License (CC BY 4.0)</a>. &middot; Hyderabad, Telangana, India.
      </div>
      <div class="cc-badge">
        <a href="<?php echo $fb; ?>public/pages/submission-guidelines/licensing-terms/" title="CC BY 4.0 License">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--gold)" aria-hidden="true">
            <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
          </svg>
          CC BY 4.0
        </a>
      </div>
    </div>
  </div>
</footer>
<script src="<?php echo htmlspecialchars($fb . 'public/home/assets/js/footer.js', ENT_QUOTES, 'UTF-8'); ?>"></script>
<?php
if (!defined('BJIKS_MAIN_JS_LOADED')) {
    define('BJIKS_MAIN_JS_LOADED', true);
    if (!function_exists('bjiks_enqueue_scripts')) {
        require_once __DIR__ . '/public/includes/asset-helpers.php';
    }
    echo bjiks_enqueue_scripts(['assets/js/main.js']);
}
?>

