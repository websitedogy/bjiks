<?php
if (!isset($page_title, $meta_description, $hero_title, $hero_subtitle, $policy_content)) {
    http_response_code(500);
    exit('Policy page configuration is incomplete.');
}

require_once __DIR__ . '/../../../../auth/database/db.php';
require_once __DIR__ . '/../../../includes/seo-helpers.php';
require_once __DIR__ . '/../../../includes/url-helpers.php';

if (!isset($seo)) {
    $policy_key = $policy_page_key ?? pathinfo(basename($_SERVER['SCRIPT_NAME'] ?? ''), PATHINFO_FILENAME);
    $seo = bjiks_load_page_seo($conn, $policy_key);
    $seo['page_title'] = $page_title;
    $seo['meta_description'] = $meta_description;
    if (!empty($hero_title)) {
        $seo['h1_heading'] = strip_tags($hero_title);
    }
}

$asset_prefix = $asset_prefix ?? '../';
$base = rtrim(bjiks_web_base_path(), '/');
$base = $base === '' ? '' : $base;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../../includes/seo-head.php'; ?>
<link rel="stylesheet" href="<?php echo htmlspecialchars($asset_prefix, ENT_QUOTES, 'UTF-8'); ?>assets/css/policy-layout.css">
</head>
<body>

<?php
// Policy subpages live one level deeper than /public/pages/ pages.
$nav_base = '../../../../';
?>
<?php include __DIR__ . '/../../../../navbar.php'; ?>

<section class="hero">
  <div class="hero-inner">
    <h1><?php echo $hero_title; ?></h1>
    <p><?php echo htmlspecialchars($hero_subtitle); ?></p>
  </div>
</section>

<div class="main-content">
  <div class="container">
    <div class="sidebar-layout">
      <div class="main-content-area">
        <?php echo $policy_content; ?>
      </div>

      <div class="sidebar">
        <div class="sidebar-card">
          <h4>Policy &amp; Formatting</h4>
          <ul>
            <li><a href="<?php echo $base; ?>/public/pages/submission-guidelines/terms-and-conditions/"<?php echo ($policy_active ?? '') === 'terms' ? ' class="active"' : ''; ?>>Terms and Conditions</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/submission-guidelines/licensing-terms/"<?php echo ($policy_active ?? '') === 'licensing' ? ' class="active"' : ''; ?>>Licensing &amp; Terms</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/submission-guidelines/copyright-policy/"<?php echo ($policy_active ?? '') === 'copyright' ? ' class="active"' : ''; ?>>Copyright Policy</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/submission-guidelines/word-article-format/"<?php echo ($policy_active ?? '') === 'word' ? ' class="active"' : ''; ?>>Word Article Format</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/submission-guidelines/apa-citation-guidelines/"<?php echo ($policy_active ?? '') === 'apa' ? ' class="active"' : ''; ?>>APA Citation Guidelines</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/submission-guidelines/">Submission Guidelines</a></li>
          </ul>
        </div>

        <div class="sidebar-card">
          <h4>Important Links</h4>
          <ul>
            <li><a href="<?php echo $base; ?>/public/pages/submit-manuscript/">Submit Manuscript</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/reviewer-portal/">Become a Reviewer</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/editorial-board/">Editorial Board</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/about/">Contact Editorial Office</a></li>
            <li><a href="<?php echo $base; ?>/public/pages/published-articles/">Current Issues</a></li>
          </ul>
        </div>

        <div class="sidebar-card">
          <h4>Need Help?</h4>
          <p>
            <strong>Email:</strong> editor.bjiks@rasaedu.org<br>
            <strong>Phone:</strong> +91 81211 84095<br>
            <strong>Office Hours:</strong> Mon-Fri, 9:00-17:00
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
$footer_base = '../../../../';
include __DIR__ . '/../../../../footer.php';
?>
<script src="<?php echo htmlspecialchars($asset_prefix, ENT_QUOTES, 'UTF-8'); ?>assets/js/policy-layout.js"></script>
</body>
</html>
