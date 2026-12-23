<?php
/**
 * Shared admin helper functions for navbar notifications and user utilities.
 */

function bjiks_admin_name(): string {
    return $_SESSION['admin_full_name'] ?? $_SESSION['admin_username'] ?? 'Administrator';
}

function bjiks_admin_initials(): string {
    $name = bjiks_admin_name();
    $parts = preg_split('/\s+/', trim($name));
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }
    return strtoupper(substr($name, 0, 3));
}

function bjiks_generate_reviewer_user_id(mysqli $conn, string $email): string {
    $base = preg_replace('/[^a-z0-9]/i', '', strstr($email, '@', true) ?: 'reviewer');
    $base = substr(strtoupper($base), 0, 12);
    if ($base === '') {
        $base = 'REVIEWER';
    }
    $candidate = 'BJIKS-' . $base;
    $suffix = 0;
    while (true) {
        $uid = $suffix === 0 ? $candidate : $candidate . $suffix;
        $stmt = $conn->prepare('SELECT id FROM reviewers WHERE LOWER(user_id) = LOWER(?) LIMIT 1');
        $stmt->bind_param('s', $uid);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        if (!$exists) {
            return $uid;
        }
        $suffix++;
    }
}

/**
 * Build admin notification list from live database activity.
 *
 * @return array<int, array{type:string,title:string,message:string,url:string,time:string}>
 */
function bjiks_admin_notifications(mysqli $conn): array {
    $items = [];

    $pending_reviewers = $conn->query("SELECT COUNT(*) AS c FROM reviewers WHERE status = 'pending'");
    if ($pending_reviewers) {
        $count = (int) $pending_reviewers->fetch_assoc()['c'];
        if ($count > 0) {
            $items[] = [
                'type' => 'reviewer',
                'title' => 'Pending Reviewer Approvals',
                'message' => $count . ' reviewer' . ($count > 1 ? 's' : '') . ' awaiting approval',
                'url' => 'reviewers/?status=pending',
                'time' => 'Now',
            ];
        }
    }

    $new_submissions = $conn->query("SELECT COUNT(*) AS c FROM manuscripts WHERE status = 'submitted'");
    if ($new_submissions) {
        $count = (int) $new_submissions->fetch_assoc()['c'];
        if ($count > 0) {
            $items[] = [
                'type' => 'submission',
                'title' => 'New Submissions',
                'message' => $count . ' manuscript' . ($count > 1 ? 's' : '') . ' awaiting reviewer assignment',
                'url' => 'submissions/dashboard/',
                'time' => 'Today',
            ];
        }
    }

    $reviews = $conn->query("
        SELECT r.review_id, r.review_date, m.manuscript_id, m.title, rev.full_name
        FROM reviews r
        JOIN manuscripts m ON r.manuscript_id = m.id
        LEFT JOIN reviewers rev ON r.reviewer_id = rev.id
        ORDER BY r.review_date DESC
        LIMIT 5
    ");
    if ($reviews) {
        while ($row = $reviews->fetch_assoc()) {
            $items[] = [
                'type' => 'review',
                'title' => 'Review Submitted',
                'message' => ($row['full_name'] ?? 'Reviewer') . ' reviewed ' . $row['manuscript_id'],
                'url' => 'submissions/detail/?id=' . urlencode($row['manuscript_id']) . '#reviews',
                'time' => date('M d, H:i', strtotime($row['review_date'])),
            ];
        }
    }

    $recent_authors = $conn->query("
        SELECT given_name, family_name, email, registration_date
        FROM authors
        ORDER BY registration_date DESC
        LIMIT 3
    ");
    if ($recent_authors) {
        while ($row = $recent_authors->fetch_assoc()) {
            $name = trim(($row['given_name'] ?? '') . ' ' . ($row['family_name'] ?? ''));
            $items[] = [
                'type' => 'author',
                'title' => 'New Author Registration',
                'message' => ($name ?: $row['email']) . ' registered as author',
                'url' => 'authors/',
                'time' => date('M d, H:i', strtotime($row['registration_date'])),
            ];
        }
    }

    if (!function_exists('bjiks_fetch_recent_support_requests')) {
        $support_helper = __DIR__ . '/support-data.php';
        if (is_file($support_helper)) {
            require_once $support_helper;
        }
    }
    if (function_exists('bjiks_fetch_recent_support_requests')) {
        foreach (bjiks_fetch_recent_support_requests($conn, 5) as $row) {
            $source = bjiks_support_source_label((string) ($row['source_type'] ?? 'author'));
            $items[] = [
                'type' => 'support',
                'title' => 'Support Request',
                'message' => $source . ': ' . ($row['subject'] ?? 'New message'),
                'url' => 'support/?view=' . urlencode($row['source_type'] ?? 'author') . '&id=' . (int) ($row['id'] ?? 0),
                'time' => date('M d, H:i', strtotime($row['created_at'] ?? 'now')),
            ];
        }
    }

    return array_slice($items, 0, 12);
}

function bjiks_notification_icon(string $type): string {
    $icons = [
        'reviewer' => 'science',
        'submission' => 'upload_file',
        'review' => 'rate_review',
        'author' => 'person_add',
        'support' => 'support_agent',
    ];
    return $icons[$type] ?? 'notifications';
}
