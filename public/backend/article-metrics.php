<?php

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

require_once dirname(__DIR__, 2) . '/auth/database/db.php';

function bjiks_metrics_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli) || $conn->connect_error) {
    bjiks_metrics_response(['ok' => false, 'error' => 'Database connection unavailable.'], 503);
}

$issueId = (int) ($_POST['issue_id'] ?? $_GET['issue_id'] ?? 0);
if ($issueId <= 0) {
    bjiks_metrics_response(['ok' => false, 'error' => 'Invalid article ID.'], 400);
}

if (!in_array($_SERVER['REQUEST_METHOD'] ?? '', ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    bjiks_metrics_response(['ok' => false, 'error' => 'Method not allowed.'], 405);
}

try {
    $conn->query("
        CREATE TABLE IF NOT EXISTS issue_metrics (
            issue_id INT NOT NULL PRIMARY KEY,
            download_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $publicIssue = $conn->prepare("
        SELECT id
        FROM issues
        WHERE id = ?
          AND (status = 'archived' OR (status = 'published' AND published_at <= NOW()))
        LIMIT 1
    ");
    $publicIssue->bind_param('i', $issueId);
    $publicIssue->execute();
    $isPublic = $publicIssue->get_result()->fetch_assoc();
    $publicIssue->close();

    if (!$isPublic) {
        bjiks_metrics_response(['ok' => false, 'error' => 'Article not found.'], 404);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (($_POST['action'] ?? '') !== 'download') {
            bjiks_metrics_response(['ok' => false, 'error' => 'Invalid metrics action.'], 400);
        }

        $downloadStmt = $conn->prepare("
            INSERT INTO issue_metrics (issue_id, download_count)
            VALUES (?, 1)
            ON DUPLICATE KEY UPDATE download_count = download_count + 1
        ");
        $downloadStmt->bind_param('i', $issueId);
        $downloadStmt->execute();
        $downloadStmt->close();
    }

    $metricsStmt = $conn->prepare("
        SELECT COALESCE(i.view_count, 0) AS view_count,
               COALESCE(m.download_count, 0) AS download_count
        FROM issues i
        LEFT JOIN issue_metrics m ON m.issue_id = i.id
        WHERE i.id = ?
        LIMIT 1
    ");
    $metricsStmt->bind_param('i', $issueId);
    $metricsStmt->execute();
    $metrics = $metricsStmt->get_result()->fetch_assoc();
    $metricsStmt->close();

    if (!$metrics) {
        bjiks_metrics_response(['ok' => false, 'error' => 'Article metrics unavailable.'], 404);
    }

    bjiks_metrics_response([
        'ok' => true,
        'view_count' => (int) $metrics['view_count'],
        'download_count' => (int) $metrics['download_count'],
    ]);
} catch (Throwable $e) {
    error_log('Unable to read or update article metrics: ' . $e->getMessage());
    bjiks_metrics_response(['ok' => false, 'error' => 'Article metrics unavailable.'], 500);
}
