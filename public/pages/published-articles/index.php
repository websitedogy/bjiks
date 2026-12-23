<?php
require_once __DIR__ . '/../../../auth/database/db.php';
require_once __DIR__ . '/../../includes/issue-helpers.php';
require_once __DIR__ . '/../../includes/seo-helpers.php';
require_once __DIR__ . '/../../includes/article-id-helpers.php';

$articles = [];
$error_msg = "";
$issue_meta_text = "";
$current_issue_pair = null;
$seo = bjiks_load_page_seo($conn, 'articles');

if ($conn && $conn instanceof mysqli) {
    try {
        bjiks_sync_archived_issues($conn);
        $current_issue_pair = bjiks_get_latest_published_issue_pair($conn);
        if ($current_issue_pair !== null) {
            $articles = bjiks_get_published_volume_issue_articles(
                $conn,
                $current_issue_pair['volume'],
                $current_issue_pair['issue']
            );
        }
        $issue_meta_text = bjiks_get_current_issue_meta($conn);
    } catch (Exception $e) {
        $error_msg = "Error loading articles: " . $e->getMessage();
    }
} else {
    $error_msg = "Database connection not available. Please check your database configuration.";
}

$search_q = trim((string) ($_GET['q'] ?? ''));
if ($search_q !== '' && !empty($articles)) {
    $needle = mb_strtolower($search_q);
    $articles = array_values(array_filter($articles, static function (array $article) use ($needle): bool {
        $haystack = mb_strtolower(implode(' ', array_filter([
            $article['title'] ?? '',
            $article['author_name'] ?? '',
            $article['excerpt'] ?? '',
            $article['category'] ?? '',
            strip_tags((string) ($article['page_content'] ?? '')),
        ])));
        return str_contains($haystack, $needle);
    }));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../includes/seo-head.php'; ?>
<link rel="stylesheet" href="./assets/css/published-articles.css">
</head>
<body>
<?php
$nav_base = '../../../';
include __DIR__ . '/../../../navbar.php';
?>

<section class="page-hero">
  <div class="page-hero-inner">
    <h1><?php echo htmlspecialchars($seo['h1_heading']); ?></h1>
    <p>Browse peer-reviewed research on Integrated Knowledge Systems published by BJIKS.</p>
    <?php if ($search_q !== ''): ?>
      <p class="issue-meta">Search results for &ldquo;<?php echo htmlspecialchars($search_q); ?>&rdquo; &mdash; <?php echo count($articles); ?> article<?php echo count($articles) === 1 ? '' : 's'; ?> found</p>
    <?php elseif ($issue_meta_text !== ''): ?>
      <p class="issue-meta"><?php echo htmlspecialchars($issue_meta_text); ?></p>
    <?php endif; ?>
  </div>
</section>

<div class="main-content">
  <?php if (!empty($error_msg)): ?>
    <div class="error-state">&#9888; <?php echo htmlspecialchars($error_msg); ?></div>
  <?php elseif (!empty($articles)): ?>
    <div class="articles-grid" id="articlesGrid">
      <?php foreach ($articles as $article):
        $initials = strtoupper(substr($article['author_name'] ?? 'A', 0, 1));
        $cat      = strtolower(trim($article['category'] ?? ''));
        $date     = !empty($article['data']) ? date('d M Y', strtotime($article['data'])) : date('d M Y', strtotime($article['published_at'] ?? $article['created_at']));
        $raw_excerpt = trim($article['excerpt'] ?? '');
        if ($raw_excerpt === '') {
            $raw_excerpt = mb_substr(strip_tags($article['page_content'] ?? ''), 0, 220);
            if (mb_strlen($article['page_content'] ?? '') > 220) $raw_excerpt .= '…';
        }
        $excerpt = htmlspecialchars($raw_excerpt);
      ?>
      <div class="article-card"
           data-cat="<?php echo htmlspecialchars($cat); ?>"
           onclick="location.href='<?php echo htmlspecialchars(bjiks_article_view_url($conn, $article), ENT_QUOTES, 'UTF-8'); ?>'">

        <?php if (!empty($article['category'])): ?>
          <span class="card-category"><?php echo htmlspecialchars($article['category']); ?></span>
        <?php endif; ?>

        <h3 class="card-title"><?php echo htmlspecialchars($article['title']); ?></h3>

        <?php if (!empty($raw_excerpt)): ?>
          <p class="card-excerpt"><?php echo $excerpt; ?></p>
        <?php endif; ?>

        <div class="card-footer">
          <div class="card-author-wrap">
            <div class="avatar"><?php echo htmlspecialchars($initials); ?></div>
            <div class="card-meta">
              <div class="card-author"><?php echo htmlspecialchars($article['author_name'] ?? '—'); ?></div>
              <div class="card-date"><?php echo $date; ?></div>
            </div>
          </div>

          <?php
            $doi_url = bjiks_build_doi_url($article['doi_suffix'] ?? '');
            if ($doi_url !== ''):
          ?>
          <a class="card-doi-link"
             href="<?php echo htmlspecialchars($doi_url); ?>"
             target="_blank"
             rel="noopener noreferrer"
             onclick="event.stopPropagation()"
             title="<?php echo htmlspecialchars($doi_url); ?>">
            <?php echo htmlspecialchars($doi_url); ?>
          </a>
          <?php else: ?>
          <span class="card-doi-link" aria-hidden="true"></span>
          <?php endif; ?>

          <div class="card-read-row">
            <a class="card-read"
               href="<?php echo htmlspecialchars(bjiks_article_view_url($conn, $article), ENT_QUOTES, 'UTF-8'); ?>"
               onclick="event.stopPropagation()">
              Read
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                <path d="M5 12h14M12 5l7 7-7 7"/>
              </svg>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <div class="empty-icon">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6b7a8d" stroke-width="1.5">
          <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
          <polyline points="14 2 14 8 20 8"/>
          <line x1="16" y1="13" x2="8" y2="13"/>
          <line x1="16" y1="17" x2="8" y2="17"/>
          <polyline points="10 9 9 9 8 9"/>
        </svg>
      </div>
      <h3>No Articles Published Yet</h3>
      <p>Our editorial team is reviewing manuscripts.<br>Check back soon for new research.</p>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../../../footer.php'; ?>
<script src="./assets/js/published-articles.js"></script>
</body>
</html>
