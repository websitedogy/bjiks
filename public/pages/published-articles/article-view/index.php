<?php
/**
 * Legacy deep URL — redirect to canonical root article-view.php?{code}
 * Old: /public/pages/published-articles/article-view/?id=1201
 * New: /article-view.php?1201
 */

require_once dirname(__DIR__, 4) . '/auth/database/db.php';
require_once dirname(__DIR__, 3) . '/includes/article-id-helpers.php';
require_once dirname(__DIR__, 3) . '/includes/url-helpers.php';

$rawId = trim((string) ($_GET['id'] ?? ''));
$rawQuery = (string) ($_SERVER['QUERY_STRING'] ?? '');
$compactFromQuery = (strpos($rawQuery, '=') === false) ? trim($rawQuery) : '';
$code = $rawId !== '' ? $rawId : $compactFromQuery;

$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$prefix = $webBase === '' ? '' : $webBase;

if ($code === '') {
    header('Location: ' . $prefix . '/public/pages/published-articles/', true, 302);
    exit;
}

// Prefer canonical compact code when resolvable
if (($conn instanceof mysqli) && !$conn->connect_error && preg_match('/^\d{4,}$/', $code)) {
    $article = bjiks_resolve_article_by_compact_code($conn, $code);
    if ($article) {
        $code = bjiks_article_public_id($conn, $article);
    }
} elseif (($conn instanceof mysqli) && !$conn->connect_error && ctype_digit($code)) {
    $stmt = $conn->prepare("
        SELECT * FROM issues
        WHERE id = ?
          AND (status = 'archived' OR (status = 'published' AND published_at <= NOW()))
        LIMIT 1
    ");
    if ($stmt) {
        $dbId = (int) $code;
        $stmt->bind_param('i', $dbId);
        $stmt->execute();
        $article = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($article) {
            $code = bjiks_article_public_id($conn, $article);
        }
    }
}

header('Location: ' . $prefix . '/article-view.php?' . rawurlencode($code), true, 301);
exit;
