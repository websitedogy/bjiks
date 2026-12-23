<?php

if (!function_exists('bjiks_reviewer_assignment_share_url')) {
    /**
     * Absolute (when possible) login→evaluation link for a manuscript assignment.
     * Used by admin submissions list "copy reviewer link".
     */
    function bjiks_reviewer_assignment_share_url(int $manuscriptInternalId): string
    {
        if ($manuscriptInternalId <= 0) {
            return '';
        }

        if (!function_exists('bjiks_web_base_path')) {
            require_once dirname(__DIR__, 2) . '/public/includes/url-helpers.php';
        }

        $next = 'public/peer-reviewer/frontend/evaluation/?manuscript_id=' . $manuscriptInternalId;
        $webBase = bjiks_web_base_path();
        $path = ($webBase === '' ? '' : $webBase) . '/auth/frontend/login.php?next=' . rawurlencode($next);

        $host = trim((string) ($_SERVER['HTTP_HOST'] ?? ''));
        if ($host !== '') {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            $scheme = $https ? 'https' : 'http';
            // Prefer SITE_URL on live when host looks like bjiks.org
            if (function_exists('bjiks_site_base_url') && preg_match('#bjiks\.org$#i', $host)) {
                return rtrim(bjiks_site_base_url(), '/') . $path;
            }
            return $scheme . '://' . $host . $path;
        }

        if (function_exists('bjiks_site_base_url')) {
            return rtrim(bjiks_site_base_url(), '/') . $path;
        }

        return $path;
    }
}

function bjiks_fetch_submission_rows(mysqli $conn): array {
    if (!$conn instanceof mysqli || $conn->connect_error) {
        return [];
    }

    $sql = "SELECT m.*,
            COALESCE(
                NULLIF(TRIM(CONCAT(COALESCE(a.given_name, ''), ' ', COALESCE(a.family_name, ''))), ''),
                u.full_name,
                'Unknown Author'
            ) AS author_name,
            COALESCE(a.email, u.email) AS author_email,
            (SELECT COUNT(*) FROM reviews r WHERE r.manuscript_id = m.id) AS review_count,
            (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id) AS assigned_count,
            (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id AND ra.status = 'completed') AS completed_count,
            (SELECT r.recommendation FROM reviews r WHERE r.manuscript_id = m.id ORDER BY r.review_date DESC LIMIT 1) AS latest_recommendation
            FROM manuscripts m
            LEFT JOIN authors a ON m.author_id = a.id
            LEFT JOIN users u ON m.author_id = u.id
            ORDER BY m.submission_date DESC";

    $result = @$conn->query($sql);
    if (!$result) {
        $fallback = @$conn->query("
            SELECT m.*,
                'Unknown Author' AS author_name,
                '' AS author_email,
                0 AS review_count,
                0 AS assigned_count,
                0 AS completed_count,
                NULL AS latest_recommendation
            FROM manuscripts m
            ORDER BY m.submission_date DESC
        ");
        $result = $fallback ?: false;
    }

    $rows = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function bjiks_fetch_active_reviewers(mysqli $conn): array {
    $result = $conn->query("
        SELECT id, full_name, email
        FROM reviewers
        WHERE status IN ('active', 'approved')
          AND LOWER(TRIM(email)) <> 'editorial.board@bjiks.system'
          AND UPPER(TRIM(user_id)) <> 'BJIKS-EDITORIAL'
        ORDER BY full_name ASC
    ");
    $reviewers = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $reviewers[] = $row;
        }
    }
    return $reviewers;
}

function bjiks_stage_filter_from_stage_class(string $stageClass): string {
    if ($stageClass === 'reviews_partial') {
        return 'reviews_received';
    }
    if (in_array($stageClass, ['accepted', 'rejected', 'revision_required'], true)) {
        return 'decided';
    }
    return $stageClass;
}

function bjiks_filter_submission_rows(array $rows, string $stageFilter): array {
    $filtered = [];
    foreach ($rows as $row) {
        $stage = bjiks_admin_manuscript_stage($row);
        $rowFilter = bjiks_stage_filter_from_stage_class($stage['class']);
        if ($stageFilter !== 'all' && $rowFilter !== $stageFilter) {
            continue;
        }
        $filtered[] = [
            'manuscript' => $row,
            'stage' => $stage,
            'row_filter' => $rowFilter,
        ];
    }
    return $filtered;
}

/**
 * Reviewer assignment share links keyed by manuscript internal id.
 *
 * @param array<int, int> $manuscriptIds
 * @return array<int, array<int, array{reviewer_id:int,name:string,email:string,status:string,url:string}>>
 */
function bjiks_fetch_assignment_share_links(mysqli $conn, array $manuscriptIds): array {
    require_once dirname(__DIR__, 2) . '/public/includes/url-helpers.php';

    $manuscriptIds = array_values(array_unique(array_filter(array_map('intval', $manuscriptIds))));
    if ($manuscriptIds === []) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($manuscriptIds), '?'));
    $types = str_repeat('i', count($manuscriptIds));
    $sql = "
        SELECT ra.id AS assignment_id, ra.manuscript_id, ra.reviewer_id, ra.status,
               rev.full_name AS reviewer_name, rev.email AS reviewer_email
        FROM reviewer_assignments ra
        LEFT JOIN reviewers rev ON rev.id = ra.reviewer_id
        WHERE ra.manuscript_id IN ($placeholders)
        ORDER BY ra.id ASC
    ";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }

    $stmt->bind_param($types, ...$manuscriptIds);
    $stmt->execute();
    $result = $stmt->get_result();
    $links = [];
    while ($row = $result->fetch_assoc()) {
        $msId = (int) $row['manuscript_id'];
        $links[$msId][] = [
            'assignment_id' => (int) $row['assignment_id'],
            'reviewer_id' => (int) $row['reviewer_id'],
            'name' => trim((string) ($row['reviewer_name'] ?? 'Reviewer')),
            'email' => trim((string) ($row['reviewer_email'] ?? '')),
            'status' => (string) ($row['status'] ?? ''),
            'url' => bjiks_reviewer_assignment_share_url($msId),
        ];
    }
    $stmt->close();

    return $links;
}

/**
 * Submitted files for a manuscript row (author upload fields).
 *
 * @return array<int, array{type:string,label:string,path:string,url:string,ext:string}>
 */
function bjiks_manuscript_submission_files(array $manuscript): array {
    $id = (string) ($manuscript['manuscript_id'] ?? '');
    $fields = [
        'title' => ['label' => 'Title Page', 'column' => 'title_file'],
        'manuscript' => ['label' => 'Manuscript', 'column' => 'manuscript_file'],
        'supplementary' => ['label' => 'Supplementary', 'column' => 'supplementary_file'],
        'copyright' => ['label' => 'Copyright Form', 'column' => 'copyright_file'],
        'revised' => ['label' => 'Revised Article', 'column' => 'revised_article_file'],
    ];

    if (!function_exists('bjiks_web_base_path')) {
        require_once dirname(__DIR__, 2) . '/public/includes/url-helpers.php';
    }
    $webBase = bjiks_web_base_path();
    $downloadBase = ($webBase === '' ? '' : $webBase) . '/admin/backend/submissions/download.php';

    $files = [];
    foreach ($fields as $type => $meta) {
        $path = trim((string) ($manuscript[$meta['column']] ?? ''));
        if ($path === '') {
            continue;
        }
        $files[] = [
            'type' => $type,
            'label' => $meta['label'],
            'path' => $path,
            'url' => $downloadBase . '?id=' . urlencode($id) . '&type=' . urlencode($type),
            'ext' => strtoupper((string) pathinfo($path, PATHINFO_EXTENSION)),
        ];
    }

    return $files;
}
