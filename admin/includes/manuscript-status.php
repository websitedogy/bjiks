<?php

function bjiks_recommendation_to_status(string $recommendation): string {
    $map = [
        'accept' => 'accepted',
        'minor'  => 'revision_required',
        'major'  => 'revision_required',
        'reject' => 'rejected',
    ];
    return $map[$recommendation] ?? 'under_review';
}

function bjiks_review_label_short(?string $recommendation): string {
    $labels = [
        'accept' => 'Accept',
        'minor'  => 'Minor Revision',
        'major'  => 'Major Revision',
        'reject' => 'Reject',
    ];
    return $labels[$recommendation] ?? '';
}

/**
 * Update manuscript status after a reviewer submits. Waits until all assigned
 * reviewers have completed before applying a final editorial status.
 */
function bjiks_update_manuscript_after_review(mysqli $conn, int $manuscript_id, string $recommendation): void {
    $stmt = $conn->prepare("
        SELECT
            COUNT(*) AS total,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed
        FROM reviewer_assignments
        WHERE manuscript_id = ?
    ");
    $stmt->bind_param('i', $manuscript_id);
    $stmt->execute();
    $counts = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    $total = (int) ($counts['total'] ?? 0);
    $completed = (int) ($counts['completed'] ?? 0);

    if ($total === 0 || $completed < $total) {
        return;
    }

    $rec_stmt = $conn->prepare("
        SELECT recommendation
        FROM reviews
        WHERE manuscript_id = ?
        ORDER BY review_date DESC
        LIMIT 1
    ");
    $rec_stmt->bind_param('i', $manuscript_id);
    $rec_stmt->execute();
    $latest = $rec_stmt->get_result()->fetch_assoc();
    $rec_stmt->close();

    $final_rec = $latest['recommendation'] ?? $recommendation;
    $new_status = bjiks_recommendation_to_status($final_rec);

    $update = $conn->prepare('UPDATE manuscripts SET status = ? WHERE id = ?');
    $update->bind_param('si', $new_status, $manuscript_id);
    $update->execute();
    $update->close();
}

/**
 * Clear admin-facing stage label for the submissions dashboard.
 *
 * @return array{label:string, class:string, hint:string, recommendation?:string}
 */
function bjiks_admin_manuscript_stage(array $m): array {
    $assigned  = (int) ($m['assigned_count'] ?? 0);
    $reviews   = (int) ($m['review_count'] ?? 0);
    $completed = (int) ($m['completed_count'] ?? 0);
    $status    = $m['status'] ?? 'submitted';
    $latest    = $m['latest_recommendation'] ?? '';

    if (in_array($status, ['accepted', 'rejected', 'revision_required'], true)) {
        $labels = [
            'accepted'          => 'Accepted',
            'rejected'          => 'Rejected',
            'revision_required' => 'Revision Required',
        ];
        return [
            'label'  => $labels[$status],
            'class'  => $status,
            'hint'   => 'Editorial decision recorded from peer review',
        ];
    }

    if ($reviews > 0) {
        if ($assigned > 0 && $completed < $assigned) {
            return [
                'label'          => "Reviews In Progress ({$completed}/{$assigned})",
                'class'          => 'reviews_partial',
                'hint'           => "{$reviews} review(s) received — waiting for remaining reviewer(s)",
                'recommendation' => $latest,
            ];
        }

        return [
            'label'          => 'Reviews Received',
            'class'          => 'reviews_received',
            'hint'           => $latest
                ? 'Latest recommendation: ' . bjiks_review_label_short($latest) . ' — review and decide'
                : 'Peer review complete — awaiting your editorial decision',
            'recommendation' => $latest,
        ];
    }

    if ($assigned > 0) {
        return [
            'label' => 'Awaiting Review',
            'class' => 'awaiting_review',
            'hint'  => 'Reviewer assigned — evaluation not yet submitted',
        ];
    }

    return [
        'label' => 'New Submission',
        'class' => 'submitted',
        'hint'  => 'No reviewer assigned yet',
    ];
}

function bjiks_admin_dashboard_stats(array $manuscripts): array {
    $stats = [
        'total'            => count($manuscripts),
        'new_submission'   => 0,
        'awaiting_review'  => 0,
        'reviews_received' => 0,
        'decided'          => 0,
    ];

    foreach ($manuscripts as $m) {
        $stage = bjiks_admin_manuscript_stage($m);
        $class = (string) ($stage['class'] ?? '');

        if ($class === 'submitted') {
            $stats['new_submission']++;
        } elseif ($class === 'awaiting_review') {
            $stats['awaiting_review']++;
        } elseif ($class === 'reviews_partial' || $class === 'reviews_received') {
            $stats['reviews_received']++;
        } elseif (in_array($class, ['accepted', 'rejected', 'revision_required'], true)) {
            $stats['decided']++;
        }
    }

    return $stats;
}

/**
 * Keep manuscript.status aligned with reviewer workflow.
 * - submitted + has assignments => under_review
 * - under_review + no assignments => submitted
 * - under_review + all reviews done => final decision status
 */
function bjiks_sync_completed_manuscript_statuses(mysqli $conn): void {
    if (!$conn instanceof mysqli || $conn->connect_error) {
        return;
    }

    // No reviewer assigned yet — stay at submitted (never show under_review early).
    @$conn->query("
        UPDATE manuscripts m
        SET m.status = 'submitted'
        WHERE m.status = 'under_review'
          AND (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id) = 0
    ");

    // Reviewer assigned but status still "submitted" (e.g. after author edit).
    @$conn->query("
        UPDATE manuscripts m
        SET m.status = 'under_review'
        WHERE m.status = 'submitted'
          AND (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id) > 0
    ");

    $result = @$conn->query("
        SELECT m.id
        FROM manuscripts m
        WHERE m.status = 'under_review'
          AND (SELECT COUNT(*) FROM reviews r WHERE r.manuscript_id = m.id) > 0
          AND (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id) > 0
          AND (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id AND ra.status = 'completed')
              = (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id)
    ");

    if (!$result) {
        return;
    }

    while ($row = $result->fetch_assoc()) {
        $id = (int) $row['id'];
        $rec_stmt = $conn->prepare('SELECT recommendation FROM reviews WHERE manuscript_id = ? ORDER BY review_date DESC LIMIT 1');
        if (!$rec_stmt) {
            continue;
        }
        $rec_stmt->bind_param('i', $id);
        if (!$rec_stmt->execute()) {
            $rec_stmt->close();
            continue;
        }
        $latest = $rec_stmt->get_result()->fetch_assoc();
        $rec_stmt->close();

        if (!empty($latest['recommendation'])) {
            bjiks_update_manuscript_after_review($conn, $id, $latest['recommendation']);
        }
    }
}
