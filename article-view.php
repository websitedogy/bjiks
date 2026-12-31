<?php
/**
 * Public article viewer — canonical URL:
 *   https://www.bjiks.org/article-view.php?1201
 *   /bjiks/article-view.php?1201  (local)
 *
 * Accepts ?1201 (bare query) or ?id=1201.
 */

require_once __DIR__ . '/auth/database/db.php';
require_once __DIR__ . '/public/includes/seo-helpers.php';
require_once __DIR__ . '/public/includes/article-id-helpers.php';
require_once __DIR__ . '/public/includes/page-content-helpers.php';
require_once __DIR__ . '/public/includes/article-metrics-helpers.php';
require_once __DIR__ . '/public/includes/url-helpers.php';

if (!($conn instanceof mysqli) || $conn->connect_error) {
    http_response_code(503);
    echo 'Service temporarily unavailable.';
    exit;
}

$rawId = trim((string) ($_GET['id'] ?? ''));
$rawQuery = (string) ($_SERVER['QUERY_STRING'] ?? '');
$compactFromQuery = (strpos($rawQuery, '=') === false) ? trim($rawQuery) : '';

$code = $rawId !== '' ? $rawId : $compactFromQuery;

$webBase = bjiks_web_base_path();
$articlesListUrl = ($webBase === '' ? '' : $webBase) . '/public/pages/published-articles/';
$archivedBaseUrl = ($webBase === '' ? '' : $webBase) . '/public/pages/published-articles/archived-volumes/';

if ($code === '') {
    header('Location: ' . $articlesListUrl);
    exit;
}

$article = null;

try {
    if (preg_match('/^\d{4,}$/', $code)) {
        $article = bjiks_resolve_article_by_compact_code($conn, $code);
    }

    if (!$article && ctype_digit($code)) {
        $stmt = $conn->prepare("
            SELECT *
            FROM issues
            WHERE id = ?
              AND (status = 'archived' OR (status = 'published' AND published_at <= NOW()))
            LIMIT 1
        ");
        $dbId = (int) $code;
        $stmt->bind_param('i', $dbId);
        $stmt->execute();
        $article = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }

    if (!$article) {
        header('Location: ' . $articlesListUrl);
        exit;
    }

    $canonicalCode = bjiks_article_public_id($conn, $article);
    if ($code !== $canonicalCode) {
        header('Location: article-view.php?' . rawurlencode($canonicalCode), true, 302);
        exit;
    }

    $back_url = $articlesListUrl;
    if (($article['status'] ?? '') === 'archived') {
        $vol = trim((string) ($article['volume'] ?? ''));
        $iss = trim((string) ($article['issue'] ?? ''));
        if ($vol !== '' && $iss !== '') {
            $back_url = $archivedBaseUrl . '?volume=' . rawurlencode($vol) . '&issue=' . rawurlencode($iss);
        } elseif ($vol !== '') {
            $back_url = $archivedBaseUrl . '?volume=' . rawurlencode($vol);
        } else {
            $back_url = $archivedBaseUrl;
        }
    }
} catch (Throwable $e) {
    header('Location: ' . $articlesListUrl);
    exit;
}

$page_content = (string) ($article['page_content'] ?? '');
$page_title = htmlspecialchars((string) ($article['title'] ?? 'Article'), ENT_QUOTES, 'UTF-8');

if (trim($page_content) === '') {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>No Content - BJIKS</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:40px; text-align:center; color:#666; }
        .box { max-width:600px; margin:0 auto; background:#fff; padding:40px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,.1); }
        h1 { color:#333; } a { color:#002147; font-weight:bold; }
    </style>
</head>
<body>
    <div class="box">
        <h1>No Content Available</h1>
        <p>The editorial team may be preparing the content for this article.</p>
        <p><a href="' . htmlspecialchars($back_url, ENT_QUOTES, 'UTF-8') . '">← Back to Articles</a></p>
    </div>
</body>
</html>';
    exit;
}

if (session_status() !== PHP_SESSION_ACTIVE && !session_start()) {
    error_log('Unable to start session for article view tracking.');
} elseif (empty($_SESSION['admin_logged_in'])) {
    $viewSessionKey = 'bjiks_article_viewed_' . (int) $article['id'];
    if (empty($_SESSION[$viewSessionKey])) {
        try {
            $viewStmt = $conn->prepare('UPDATE issues SET view_count = COALESCE(view_count, 0) + 1 WHERE id = ?');
            $viewIssueId = (int) $article['id'];
            $viewStmt->bind_param('i', $viewIssueId);
            $viewStmt->execute();
            if ($viewStmt->affected_rows === 1) {
                $_SESSION[$viewSessionKey] = true;
            }
            $viewStmt->close();
        } catch (Throwable $e) {
            error_log('Unable to increment article view count: ' . $e->getMessage());
        }
    }
}

$seo = bjiks_issue_to_seo($article);
$seo['og_type'] = 'article';
$seo['canonical_url'] = bjiks_normalize_public_url('article-view.php?' . $canonicalCode);
$page_content = bjiks_inject_seo_into_html($page_content, $seo);
$page_content = bjiks_inject_page_content_base($page_content);
echo bjiks_inject_article_metrics($page_content, (int) $article['id']);
