<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__, 2) . '/includes/db.php';
require_once dirname(__DIR__, 3) . '/public/includes/issue-helpers.php';

if (!$conn instanceof mysqli || $conn->connect_error) {
    fwrite(STDERR, "Database connection is unavailable.\n");
    exit(1);
}

try {
    bjiks_ensure_issue_status_schema($conn);

    $result = $conn->query("
        UPDATE issues
        SET status = 'published'
        WHERE status = 'scheduled'
          AND published_at IS NOT NULL
          AND published_at <= NOW()
    ");
    if (!$result) {
        throw new RuntimeException('Could not publish due scheduled issues: ' . $conn->error);
    }

    $published_count = $conn->affected_rows;
    if ($published_count > 0) {
        bjiks_sync_archived_issues($conn);
    }

    fwrite(STDOUT, 'Published due issues: ' . $published_count . PHP_EOL);
} catch (Throwable $e) {
    fwrite(STDERR, 'Scheduled publishing failed: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
