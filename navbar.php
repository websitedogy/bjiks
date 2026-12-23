<?php
// Navbar Component for BJIKS Website
if (!isset($nav_base)) {
    $nav_base = '';
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if (preg_match('#/(author|reviewer|admin|pages|auth|public)(/|$)#', $script)) {
        $nav_base = '../';
    }
}
$nb = $nav_base;
$script_path = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
$current_page = basename($script_path);

$is_public_about = str_contains($script_path, '/public/pages/about/');
$is_public_editorial = str_contains($script_path, '/public/pages/editorial-board/');
$is_public_submit = str_contains($script_path, '/public/pages/submit-manuscript/');
$is_public_indexing = str_contains($script_path, '/public/pages/indexing/');
$is_public_reviewer = str_contains($script_path, '/public/pages/reviewer-portal/');
$is_public_published = str_contains($script_path, '/public/pages/published-articles/');
$is_public_guidelines = str_contains($script_path, '/public/pages/submission-guidelines/');

$published_active = $is_public_published || in_array($current_page, ['articles.php', 'archived-volumes.php', 'archived-issues.php'], true);
$guidelines_active = $is_public_guidelines || in_array($current_page, [
    'guidelines.php',
    'policies.php',
    'Liscensing.php',
    'Copyright_policy.php',
    'Word-Article.php',
    'APA.php',
], true);

$reviewer_portal_href = $nb . 'public/pages/reviewer-portal/';
$reviewer_portal_active = $is_public_reviewer || ($current_page === 'reviewer.php');
if (session_status() === PHP_SESSION_ACTIVE
    && isset($_SESSION['user_id'])
    && ($_SESSION['role'] ?? '') === 'reviewer') {
    $reviewer_portal_href = $nb . 'public/pages/reviewer-portal/';
    $reviewer_portal_active = $is_public_reviewer;
}
$home_active = $is_public_home = str_contains($script_path, '/public/index.php') || ($current_page === 'index.php' && !$is_public_about && !$is_public_editorial && !$is_public_submit && !$is_public_indexing && !$is_public_reviewer && !$is_public_published && !$is_public_guidelines);
$indexing_active = $is_public_indexing || ($current_page === 'indexing.php');
$auth_login_active = ($current_page === 'login.php');
$auth_register_active = ($current_page === 'register.php');

if (!defined('BJIKS_FAVICON_EMITTED')) {
    define('BJIKS_FAVICON_EMITTED', true);
    $favicon_href = $nb . 'public/assets/images/logo.jpeg';
}
?>
<?php if (defined('BJIKS_FAVICON_EMITTED') && !empty($favicon_href)): ?>
<script>
(function () {
  var href = <?php echo json_encode($favicon_href); ?>;
  [['icon', 'image/jpeg'], ['shortcut icon', 'image/jpeg'], ['apple-touch-icon', null]].forEach(function (item) {
    var rel = item[0], type = item[1];
    if (document.querySelector('link[rel="' + rel + '"]')) return;
    var link = document.createElement('link');
    link.rel = rel;
    link.href = href;
    if (type) link.type = type;
    document.head.appendChild(link);
  });
})();
</script>
<?php endif; ?>
<?php
if (!function_exists('bjiks_asset_url')) {
    require_once __DIR__ . '/public/includes/asset-helpers.php';
}
?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($nb . 'public/home/assets/css/navbar.css', ENT_QUOTES, 'UTF-8'); ?>">
<?php
if (!defined('BJIKS_PAGE_LOADER_EMITTED') && !defined('BJIKS_SKIP_PAGE_LOADER')) {
    define('BJIKS_PAGE_LOADER_EMITTED', true);
    include __DIR__ . '/public/includes/page-loader.php';
}
?>

<!-- TOP BRANDING BAR -->
<header class="top-bar">
  <div class="brand-left">
    <div class="owl-wrap">
      <img src="<?php echo $nb; ?>public/assets/images/logo.jpeg" alt="BJIKS Logo" width="58" height="58" loading="eager">
    </div>
    <div class="org-name">
      REFINED-RESEARCH &amp; ANALYTICAL SUPPORT ASSOCIATES PRIVATE LIMITED.
    </div>
  </div>
  <div class="top-right">
    <div class="search-wrap" id="siteSearchWrap">
      <div class="search-pill">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,.5)" stroke-width="2.5" aria-hidden="true">
          <circle cx="11" cy="11" r="8"/>
          <path d="M21 21l-4.35-4.35"/>
        </svg>
        <input
          type="search"
          id="searchInput"
          placeholder="Search articles..."
          autocomplete="off"
          aria-label="Search articles"
          aria-controls="searchResultsDropdown"
          aria-expanded="false"
          data-search-api="<?php echo htmlspecialchars($nb . 'ajax/search_articles.php', ENT_QUOTES, 'UTF-8'); ?>"
          data-articles-url="<?php echo htmlspecialchars($nb . 'public/pages/published-articles/', ENT_QUOTES, 'UTF-8'); ?>"
          data-page-base="<?php echo htmlspecialchars($nb, ENT_QUOTES, 'UTF-8'); ?>"
        >
      </div>
      <div id="searchResultsDropdown" class="search-dropdown" role="listbox" hidden>
        <div class="search-dropdown-status" id="searchDropdownStatus"></div>
        <div class="search-dropdown-list" id="searchDropdownList"></div>
        <a href="#" class="search-dropdown-all" id="searchViewAll" hidden>View all results</a>
      </div>
    </div>
  </div>
</header>

<!-- â•â•â• JOURNAL BAR â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<div class="journal-bar">

  <!-- Desktop: centered title & meta -->
  <div class="journal-title-desktop">Bharat Journal of Integrated Knowledge Systems</div>
  <div class="journal-meta-desktop">
    ISSN (Online): 3139-4248 &nbsp;&middot;&nbsp; Published by RASA &nbsp;&middot;&nbsp;
    Open Access &nbsp;&middot;&nbsp; Peer Reviewed
  </div>

  <!-- Mobile: title left + hamburger right (hidden on desktop) -->
  <div class="journal-bar-mobile-header">
    <div class="journal-bar-mobile-text">
      <div class="journal-title-mobile">Bharat Journal of Integrated Knowledge Systems</div>
      <div class="journal-meta-mobile">
        <span class="meta-chip">ISSN (Online): 3139-4248</span>
        <span class="meta-chip">Open Access</span>
        <span class="meta-chip">Peer Reviewed</span>
      </div>
    </div>
    <button type="button" class="hamburger" id="hamburgerBtn" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
      <span></span><span></span><span></span>
    </button>
  </div>

  <!-- Desktop nav -->
  <nav class="main-nav">
    <a href="<?php echo $nb; ?>index.php"      class="nav-btn<?php echo $home_active ? ' active' : ''; ?>">Home</a>
    <a href="<?php echo $nb; ?>public/pages/about/"      class="nav-btn<?php echo ($is_public_about || $current_page === 'about.php') ? ' active' : ''; ?>">About</a>
    <a href="<?php echo $nb; ?>public/pages/editorial-board/"  class="nav-btn<?php echo ($is_public_editorial || $current_page === 'editorial.php') ? ' active' : ''; ?>">Editorial Board</a>
    <div class="nav-dropdown<?php echo $guidelines_active ? ' open' : ''; ?>" id="guidelinesDropdown">
      <button type="button" class="nav-btn nav-dropdown-toggle<?php echo $guidelines_active ? ' active' : ''; ?>" aria-expanded="<?php echo $guidelines_active ? 'true' : 'false'; ?>" aria-haspopup="true" id="guidelinesDropdownBtn">
        Submission Guidelines
        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="nav-dropdown-menu" role="menu" aria-label="Submission guidelines and policies">
        <a href="<?php echo $nb; ?>public/pages/submission-guidelines/" role="menuitem" class="<?php echo ($is_public_guidelines || $current_page === 'guidelines.php') ? 'active' : ''; ?>">Submission Guidelines</a>
        <a href="<?php echo $nb; ?>public/pages/submission-guidelines/terms-and-conditions/" role="menuitem" class="<?php echo $current_page === 'policies.php' ? 'active' : ''; ?>">Terms and Conditions</a>
        <a href="<?php echo $nb; ?>public/pages/submission-guidelines/licensing-terms/" role="menuitem" class="<?php echo $current_page === 'Liscensing.php' ? 'active' : ''; ?>">Licensing &amp; Terms</a>
        <a href="<?php echo $nb; ?>public/pages/submission-guidelines/word-article-format/" role="menuitem" class="<?php echo $current_page === 'Word-Article.php' ? 'active' : ''; ?>">Word Article Format</a>
        <a href="<?php echo $nb; ?>public/pages/submission-guidelines/apa-citation-guidelines/" role="menuitem" class="<?php echo $current_page === 'APA.php' ? 'active' : ''; ?>">APA Citation Guidelines</a>
      </div>
    </div>
    <a href="<?php echo $reviewer_portal_href; ?>" class="nav-btn<?php echo $reviewer_portal_active ? ' active' : ''; ?>">Reviewer Portal</a>
    <div class="nav-dropdown<?php echo $published_active ? ' open' : ''; ?>" id="publishedDropdown">
      <button type="button" class="nav-btn nav-dropdown-toggle<?php echo $published_active ? ' active' : ''; ?>" aria-expanded="<?php echo $published_active ? 'true' : 'false'; ?>" aria-haspopup="true" id="publishedDropdownBtn">
        Published Articles
        <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
      </button>
      <div class="nav-dropdown-menu" role="menu" aria-label="Published articles">
        <a href="<?php echo $nb; ?>public/pages/published-articles/" role="menuitem" class="<?php echo ($is_public_published || $current_page === 'articles.php') ? 'active' : ''; ?>">Current Issues</a>
        <a href="<?php echo $nb; ?>public/pages/published-articles/archived-volumes/" role="menuitem" class="<?php echo in_array($current_page, ['archived-volumes.php', 'archived-issues.php'], true) ? 'active' : ''; ?>">Archived Volumes</a>
      </div>
    </div>
    <a href="<?php echo $nb; ?>public/pages/submit-manuscript/"     class="nav-btn<?php echo ($is_public_submit || $current_page === 'submit.php') ? ' active' : ''; ?>">Submit Manuscript</a>
    <a href="<?php echo $nb; ?>public/pages/indexing/"   class="nav-btn<?php echo $indexing_active ? ' active' : ''; ?>">Indexing</a>
    <div class="nav-right">
      <a href="<?php echo $nb; ?>auth/frontend/register.php" class="nav-btn register-btn<?php echo $auth_register_active ? ' active' : ''; ?>">Register</a>
      <a href="<?php echo $nb; ?>auth/frontend/login.php"    class="nav-btn login-btn<?php echo $auth_login_active ? ' active' : ''; ?>">Login</a>
    </div>
  </nav>
</div>

<!-- â•â•â• MOBILE DRAWER (outside .journal-bar) â•â•â•â•â•â•â•â•â•â•â•â•â•â•â•â• -->
<nav class="mobile-menu" id="mobileMenu" aria-label="Mobile navigation">
  <a href="<?php echo $nb; ?>index.php"      class="<?php echo $home_active ? 'active' : ''; ?>">Home</a>
  <a href="<?php echo $nb; ?>public/pages/about/" class="<?php echo ($is_public_about || $current_page === 'about.php') ? 'active' : ''; ?>">About</a>
  <a href="<?php echo $nb; ?>public/pages/editorial-board/" class="<?php echo ($is_public_editorial || $current_page === 'editorial.php') ? 'active' : ''; ?>">Editorial Board</a>
  <div class="mobile-submenu<?php echo $guidelines_active ? ' open' : ''; ?>" id="mobileGuidelinesSubmenu">
    <button type="button" class="mobile-submenu-toggle<?php echo $guidelines_active ? ' active' : ''; ?>" id="mobileGuidelinesToggle" aria-expanded="<?php echo $guidelines_active ? 'true' : 'false'; ?>">
      Submission Guidelines
      <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="mobile-submenu-items">
      <a href="<?php echo $nb; ?>public/pages/submission-guidelines/" class="<?php echo ($is_public_guidelines || $current_page === 'guidelines.php') ? 'active' : ''; ?>">Submission Guidelines</a>
      <a href="<?php echo $nb; ?>public/pages/submission-guidelines/terms-and-conditions/" class="<?php echo $current_page === 'policies.php' ? 'active' : ''; ?>">Terms and Conditions</a>
      <a href="<?php echo $nb; ?>public/pages/submission-guidelines/licensing-terms/" class="<?php echo $current_page === 'Liscensing.php' ? 'active' : ''; ?>">Licensing &amp; Terms</a>
      <a href="<?php echo $nb; ?>public/pages/submission-guidelines/word-article-format/" class="<?php echo $current_page === 'Word-Article.php' ? 'active' : ''; ?>">Word Article Format</a>
      <a href="<?php echo $nb; ?>public/pages/submission-guidelines/apa-citation-guidelines/" class="<?php echo $current_page === 'APA.php' ? 'active' : ''; ?>">APA Citation Guidelines</a>
    </div>
  </div>
  <a href="<?php echo $reviewer_portal_href; ?>" class="<?php echo $reviewer_portal_active ? 'active' : ''; ?>">Reviewer Portal</a>
  <div class="mobile-submenu<?php echo $published_active ? ' open' : ''; ?>" id="mobilePublishedSubmenu">
    <button type="button" class="mobile-submenu-toggle<?php echo $published_active ? ' active' : ''; ?>" id="mobilePublishedToggle" aria-expanded="<?php echo $published_active ? 'true' : 'false'; ?>">
      Published Articles
      <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="mobile-submenu-items">
      <a href="<?php echo $nb; ?>public/pages/published-articles/" class="<?php echo ($is_public_published || $current_page === 'articles.php') ? 'active' : ''; ?>">Current Issues</a>
      <a href="<?php echo $nb; ?>public/pages/published-articles/archived-volumes/" class="<?php echo in_array($current_page, ['archived-volumes.php', 'archived-issues.php'], true) ? 'active' : ''; ?>">Archived Volumes</a>
    </div>
  </div>
  <a href="<?php echo $nb; ?>public/pages/submit-manuscript/" class="<?php echo ($is_public_submit || $current_page === 'submit.php') ? 'active' : ''; ?>">Submit Manuscript</a>
  <a href="<?php echo $nb; ?>public/pages/indexing/" class="<?php echo $indexing_active ? 'active' : ''; ?>">Indexing</a>
  <div class="mobile-auth">
    <a href="<?php echo $nb; ?>auth/frontend/register.php" class="m-register<?php echo $auth_register_active ? ' active' : ''; ?>">Register</a>
    <a href="<?php echo $nb; ?>auth/frontend/login.php"    class="m-login<?php echo $auth_login_active ? ' active' : ''; ?>">Login</a>
  </div>
</nav>
<?php if (!defined('BJIKS_NAVBAR_JS_LOADED')) {
    define('BJIKS_NAVBAR_JS_LOADED', true);
    ?>
<script src="<?php echo htmlspecialchars($nb . 'public/home/assets/js/navbar.js', ENT_QUOTES, 'UTF-8'); ?>" defer></script>
<?php } ?>
