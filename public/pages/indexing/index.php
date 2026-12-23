<?php
require_once dirname(__DIR__, 3) . '/auth/database/db.php';
require_once dirname(__DIR__, 2) . '/includes/indexing-partners.php';
require_once dirname(__DIR__, 2) . '/includes/seo-helpers.php';

$seo = bjiks_load_page_seo($conn ?? null, 'indexing');
$seo['page_title'] = $seo['page_title'] ?? 'Indexing | BJIKS';
$seo['h1_heading'] = $seo['h1_heading'] !== 'BJIKS' ? $seo['h1_heading'] : 'Indexing & Discoverability';

$indexing_partners = [];
if ($conn) {
    $indexing_partners = bjiks_get_indexing_partners($conn, true);
} else {
    $indexing_partners = bjiks_default_indexing_partners();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include dirname(__DIR__, 2) . '/includes/seo-head.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="./assets/css/indexing.css">
</head>
<body>

<?php
$nav_base = '../../../';
include dirname(__DIR__, 3) . '/navbar.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Global Discoverability</span>
    <h1><?php echo htmlspecialchars($seo['h1_heading']); ?></h1>
    <p>BJIKS partners with leading indexing and metadata services to ensure published research is discoverable, citable, and permanently accessible worldwide.</p>
  </div>
</section>

<section class="indexing-section">
  <div class="container">
    <div class="indexing-intro">
      <h2>Our Indexing Partners</h2>
      <p>Click on any partner below to visit their official website and learn more about their indexing services.</p>
    </div>

    <?php if (count($indexing_partners) === 0): ?>
    <div class="empty-partners">Indexing partners will be listed here soon.</div>
    <?php else: ?>
    <div class="partners-grid">
      <?php foreach ($indexing_partners as $partner):
          $img = bjiks_indexing_image_href($partner['image_file'] ?? '');
          $name = $partner['name'] ?? '';
          $url = $partner['url'] ?? '#';
          $desc = trim((string) ($partner['description'] ?? ''));
      ?>
      <a href="<?php echo htmlspecialchars($url); ?>" class="partner-card" target="_blank" rel="noopener noreferrer" title="Visit <?php echo htmlspecialchars($name); ?>">
        <?php if ($img !== ''): ?>
        <div class="partner-logo">
          <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($name); ?>">
        </div>
        <?php endif; ?>
        <?php if ($name !== ''): ?>
        <h3><?php echo htmlspecialchars($name); ?></h3>
        <?php endif; ?>
        <?php if ($desc !== ''): ?>
        <p><?php echo htmlspecialchars($desc); ?></p>
        <?php endif; ?>
        <span class="partner-link">
          Visit
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M7 17L17 7"/><path d="M7 7h10v10"/></svg>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php
$footer_base = '../../../';
include dirname(__DIR__, 3) . '/footer.php';
?>
<script src="./assets/js/indexing.js"></script>
</body>
</html>
