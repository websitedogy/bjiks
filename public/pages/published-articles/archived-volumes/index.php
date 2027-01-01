<?php
// DB connection from root .env via auth/database/db.php
require_once dirname(__DIR__, 4) . '/auth/database/db.php';
require_once dirname(__DIR__, 3) . '/includes/issue-helpers.php';
require_once dirname(__DIR__, 3) . '/includes/seo-helpers.php';
require_once dirname(__DIR__, 3) . '/includes/article-id-helpers.php';

$seo = bjiks_load_page_seo($conn ?? null, 'archived-volumes');

$selected_volume = isset($_GET['volume']) ? trim((string)$_GET['volume']) : '';
$selected_issue  = isset($_GET['issue']) ? trim((string)$_GET['issue']) : '';

$volumes = [];
$volume_issue_groups = [];
$issue_articles = [];
$volume_label = '';
$volume_period = '';
$issue_label = '';
$issue_period = '';
$error_msg = '';

$is_volume_view = $selected_volume !== '';
$is_issue_view  = $is_volume_view && $selected_issue !== '';

if ($conn && $conn instanceof mysqli) {
    try {
        bjiks_sync_archived_issues($conn);
        $volumes = bjiks_get_archived_volumes($conn);

        if ($is_volume_view) {
            $volume_label = 'Volume ' . $selected_volume;
            $volume_issue_groups = bjiks_get_archived_volume_issue_groups($conn, $selected_volume);

            foreach ($volumes as $v) {
                if ((string)$v['volume'] === $selected_volume) {
                    $volume_period = bjiks_volume_period_label_from_row($v);
                    break;
                }
            }

            if ($is_issue_view) {
                $issue_label = 'Issue ' . $selected_issue;
                $issue_articles = bjiks_get_archived_volume_issue_articles($conn, $selected_volume, $selected_issue);

                foreach ($volume_issue_groups as $g) {
                    if ((string)$g['issue'] === $selected_issue) {
                        $issue_period = bjiks_issue_period_label(
                            $selected_issue,
                            $g['period_start'] ?? null,
                            $g['period_end'] ?? null,
                            $selected_volume
                        );
                        break;
                    }
                }
            }
        }
    } catch (Exception $e) {
        $error_msg = 'Error loading archived volumes: ' . $e->getMessage();
    }
} else {
    $error_msg = 'Database connection not available. Please check your database configuration.';
}

if ($is_issue_view) {
    $page_title = $volume_label . ' - ' . $issue_label . ' — Archived Volumes — BJIKS';
} elseif ($is_volume_view) {
    $page_title = $volume_label . ' — Archived Volumes — BJIKS';
} else {
    $page_title = 'Archived Volumes — BJIKS | Bharat Journal of Integrated Knowledge Systems';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/../../../includes/seo-head.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="./assets/css/archived-volumes.css">
</head>
<body>

<?php
$nav_base = '../../../../';
include __DIR__ . '/../../../../navbar.php';
?>

<section class="page-hero">
  <div class="page-hero-inner">
    <?php if ($is_issue_view): ?>
      <h1><?php echo htmlspecialchars($volume_label . ' — ' . $issue_label); ?></h1>
      <p>Archived articles in this issue.</p>
      <?php if ($issue_period !== ''): ?>
        <p class="issue-meta"><?php echo htmlspecialchars($issue_period); ?></p>
      <?php endif; ?>
    <?php elseif ($is_volume_view && $volume_label !== ''): ?>
      <h1><?php echo htmlspecialchars($volume_label); ?></h1>
      <p>Select an issue to view all articles in that issue.</p>
      <?php if ($volume_period !== ''): ?>
        <p class="issue-meta"><?php echo htmlspecialchars($volume_period); ?></p>
      <?php endif; ?>
    <?php else: ?>
      <h1>Archived <em>Volumes</em></h1>
      <p>Select a volume, then select an issue, then view all articles in that issue.</p>
    <?php endif; ?>
  </div>
</section>

<div class="main-content">
  <?php if (!empty($error_msg)): ?>
    <div class="error-state">&#9888; <?php echo htmlspecialchars($error_msg); ?></div>

  <?php elseif ($is_issue_view): ?>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="./">Archived Volumes</a>
      <span>/</span>
      <a href="./?volume=<?php echo urlencode($selected_volume); ?>"><?php echo htmlspecialchars($volume_label); ?></a>
      <span>/</span>
      <span><?php echo htmlspecialchars($issue_label); ?></span>
    </nav>

    <div class="section-head">
      <h2>Articles in <?php echo htmlspecialchars($issue_label); ?></h2>
      <span class="section-count"><?php echo count($issue_articles); ?> article<?php echo count($issue_articles) === 1 ? '' : 's'; ?></span>
    </div>

    <?php if (!empty($issue_articles)): ?>
      <div class="issues-grid">
        <?php foreach ($issue_articles as $article):
          $initials = strtoupper(substr($article['author_name'] ?? 'A', 0, 1));
          $date = !empty($article['data']) ? date('d M Y', strtotime($article['data'])) : date('d M Y', strtotime($article['published_at'] ?? $article['created_at']));
          $raw_excerpt = trim($article['excerpt'] ?? '');
          if ($raw_excerpt === '') {
              $raw_excerpt = mb_substr(strip_tags($article['page_content'] ?? ''), 0, 220);
              if (mb_strlen($article['page_content'] ?? '') > 220) $raw_excerpt .= '…';
          }
          $article_href = bjiks_article_view_url($conn, $article);
        ?>
        <div class="issue-card" data-href="<?php echo htmlspecialchars($article_href); ?>">
          <span class="issue-badge">Article<?php if (!empty($article['category'])): ?> · <?php echo htmlspecialchars($article['category']); ?><?php endif; ?></span>
          <h3 class="issue-title"><?php echo htmlspecialchars($article['title']); ?></h3>
          <?php if ($raw_excerpt !== ''): ?>
            <p class="issue-excerpt"><?php echo htmlspecialchars($raw_excerpt); ?></p>
          <?php endif; ?>
          <div class="issue-footer article-footer">
            <div class="issue-author-wrap">
              <div class="avatar"><?php echo htmlspecialchars($initials); ?></div>
              <div>
                <div class="issue-author"><?php echo htmlspecialchars($article['author_name'] ?? '—'); ?></div>
                <div class="issue-date"><?php echo $date; ?></div>
              </div>
            </div>
            <?php
              $doi_url = bjiks_build_doi_url($article['doi_suffix'] ?? '');
              if ($doi_url !== ''):
            ?>
            <a class="issue-doi-link"
               href="<?php echo htmlspecialchars($doi_url); ?>"
               target="_blank"
               rel="noopener noreferrer"
               onclick="event.stopPropagation()"
               title="<?php echo htmlspecialchars($doi_url); ?>">
              <?php echo htmlspecialchars($doi_url); ?>
            </a>
            <?php else: ?>
            <span class="issue-doi-link" aria-hidden="true"></span>
            <?php endif; ?>
            <div class="issue-read-row">
              <a class="issue-read" href="<?php echo htmlspecialchars($article_href); ?>" onclick="event.stopPropagation()">Read</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>No Articles Found</h3>
        <p>This issue does not contain archived articles yet.</p>
        <a href="./?volume=<?php echo urlencode($selected_volume); ?>" class="back-link">← Back to Issues</a>
      </div>
    <?php endif; ?>

  <?php elseif ($is_volume_view): ?>
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="./">Archived Volumes</a>
      <span>/</span>
      <span><?php echo htmlspecialchars($volume_label); ?></span>
    </nav>

    <div class="section-head">
      <h2>Issues in <?php echo htmlspecialchars($volume_label); ?></h2>
      <span class="section-count"><?php echo count($volume_issue_groups); ?> issue<?php echo count($volume_issue_groups) === 1 ? '' : 's'; ?></span>
    </div>

    <?php if (!empty($volume_issue_groups)): ?>
      <div class="issues-grid">
        <?php foreach ($volume_issue_groups as $issue_group):
          $issueNo = (string)$issue_group['issue'];
          $issuePeriodText = bjiks_issue_period_label(
              $issueNo,
              $issue_group['period_start'] ?? null,
              $issue_group['period_end'] ?? null,
              $selected_volume
          );
          $issueHref = './?volume=' . urlencode($selected_volume) . '&issue=' . urlencode($issueNo);
        ?>
        <a class="issue-card" href="<?php echo htmlspecialchars($issueHref); ?>">
          <span class="issue-badge">Archived Issue</span>
          <h3 class="issue-title">Issue <?php echo htmlspecialchars($issueNo); ?></h3>
          <p class="issue-excerpt">
            <?php if ($issuePeriodText !== ''): ?>
              <?php echo htmlspecialchars($issuePeriodText); ?><br/>
            <?php endif; ?>
            This issue contains <?php echo (int)$issue_group['article_count']; ?> archived article<?php echo (int)$issue_group['article_count'] === 1 ? '' : 's'; ?>.
          </p>
          <div class="issue-footer">
            <span class="issue-meta-inline"><?php echo (int)$issue_group['article_count']; ?> article<?php echo (int)$issue_group['article_count'] === 1 ? '' : 's'; ?></span>
            <span class="issue-read">
              View Articles
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </span>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state">
        <h3>No Issues Found</h3>
        <p>This volume does not contain archived issues yet.</p>
        <a href="./" class="back-link">← Back to Volumes</a>
      </div>
    <?php endif; ?>

  <?php elseif (!empty($volumes)): ?>
    <div class="section-head">
      <h2>Browse Volumes</h2>
      <span class="section-count"><?php echo count($volumes); ?> volume<?php echo count($volumes) === 1 ? '' : 's'; ?></span>
    </div>
    <div class="volumes-grid">
      <?php foreach ($volumes as $volume_row):
        $vol_num = $volume_row['volume'];
        $period = bjiks_volume_period_label_from_row($volume_row);
        $volume_href = './?volume=' . urlencode((string)$vol_num);
      ?>
      <a class="volume-card" href="<?php echo htmlspecialchars($volume_href); ?>">
        <div class="volume-number">Archive</div>
        <h3>Volume <?php echo htmlspecialchars((string)$vol_num); ?></h3>
        <p><?php echo $period !== '' ? htmlspecialchars($period) : 'Published research from earlier BJIKS releases.'; ?></p>
        <div class="volume-card-footer">
          <span class="volume-stat"><?php echo (int)$volume_row['issue_count']; ?> issue<?php echo (int)$volume_row['issue_count'] === 1 ? '' : 's'; ?> · <?php echo (int)$volume_row['article_count']; ?> article<?php echo (int)$volume_row['article_count'] === 1 ? '' : 's'; ?></span>
          <span class="volume-open">
            View Issues
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <h3>No Archived Volumes Yet</h3>
      <p>Older volumes will appear here once issues are moved to the archive.</p>
      <a href="../" class="back-link">View Current Issues</a>
    </div>
  <?php endif; ?>
</div>

<?php
$footer_base = '../../../../';
include __DIR__ . '/../../../../footer.php';
?>
<script src="./assets/js/archived-volumes.js"></script>
</body>
</html>
