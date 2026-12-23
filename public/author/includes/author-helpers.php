<?php

/**
 * Keep author-visible manuscript.status aligned with assignments.
 * Submitted until a reviewer is assigned; then under_review.
 */
function bjiks_sync_author_manuscript_statuses(mysqli $conn): void
{
    $conn->query("
        UPDATE manuscripts m
        SET m.status = 'submitted'
        WHERE m.status = 'under_review'
          AND (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id) = 0
    ");

    $conn->query("
        UPDATE manuscripts m
        SET m.status = 'under_review'
        WHERE m.status = 'submitted'
          AND (SELECT COUNT(*) FROM reviewer_assignments ra WHERE ra.manuscript_id = m.id) > 0
    ");
}

/**
 * Remap legacy manuscripts that stored users.id into authors.id (by email).
 */
function bjiks_repair_legacy_manuscript_authors(mysqli $conn): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $sql = "
        SELECT m.id, m.author_id, u.email AS legacy_user_email
        FROM manuscripts m
        INNER JOIN users u ON m.author_id = u.id
        LEFT JOIN authors owner ON owner.id = m.author_id
            AND LOWER(TRIM(owner.email)) = LOWER(TRIM(u.email))
        WHERE owner.id IS NULL
    ";

    $result = $conn->query($sql);
    if (!$result) {
        return;
    }

    $findAuthor = $conn->prepare(
        "SELECT id FROM authors WHERE LOWER(TRIM(email)) = ? LIMIT 1"
    );
    $update = $conn->prepare(
        "UPDATE manuscripts SET author_id = ? WHERE id = ?"
    );

    if (!$findAuthor || !$update) {
        $result->free();
        return;
    }

    while ($row = $result->fetch_assoc()) {
        $candidates = [strtolower(trim($row['legacy_user_email']))];

        // Handle common legacy typo: websitedoy@gmail.com vs websitedogy@gmail.com
        $normalized = str_replace('doy@', 'dogy@', $candidates[0]);
        if ($normalized !== $candidates[0]) {
            $candidates[] = $normalized;
        }

        $correctAuthorId = null;
        foreach ($candidates as $email) {
            $findAuthor->bind_param('s', $email);
            $findAuthor->execute();
            $author = $findAuthor->get_result()->fetch_assoc();
            if ($author) {
                $correctAuthorId = (int) $author['id'];
                break;
            }
        }

        if ($correctAuthorId !== null && $correctAuthorId !== (int) $row['author_id']) {
            $manuscriptPk = (int) $row['id'];
            $update->bind_param('ii', $correctAuthorId, $manuscriptPk);
            $update->execute();
        }
    }

    $findAuthor->close();
    $update->close();
    $result->free();
}

/**
 * Fetch manuscripts belonging to the logged-in author only.
 */
function bjiks_fetch_author_manuscripts(mysqli $conn, int $authorId, string $authorEmail): array
{
    bjiks_repair_legacy_manuscript_authors($conn);
    bjiks_sync_author_manuscript_statuses($conn);

    $sql = "
        SELECT m.*
        FROM manuscripts m
        INNER JOIN authors a ON m.author_id = a.id
        WHERE a.id = ? AND LOWER(TRIM(a.email)) = LOWER(TRIM(?))
        ORDER BY m.submission_date DESC
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }

    $stmt->bind_param('is', $authorId, $authorEmail);
    $stmt->execute();
    $result = $stmt->get_result();

    $manuscripts = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $manuscripts[] = $row;
        }
    }

    $stmt->close();
    return $manuscripts;
}

/**
 * Fetch a single manuscript if it belongs to the logged-in author.
 */
function bjiks_fetch_author_manuscript(mysqli $conn, string $manuscriptId, int $authorId, string $authorEmail): ?array
{
    bjiks_repair_legacy_manuscript_authors($conn);
    bjiks_sync_author_manuscript_statuses($conn);

    $sql = "
        SELECT m.*
        FROM manuscripts m
        INNER JOIN authors a ON m.author_id = a.id
        WHERE m.manuscript_id = ? AND a.id = ? AND LOWER(TRIM(a.email)) = LOWER(TRIM(?))
        LIMIT 1
    ";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }

    $stmt->bind_param('sis', $manuscriptId, $authorId, $authorEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    $manuscript = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    return $manuscript ?: null;
}

/**
 * Paginate an array of items (e.g. manuscripts).
 *
 * @return array{items: array, page: int, per_page: int, total: int, total_pages: int}
 */
function bjiks_paginate_items(array $items, int $page = 1, int $perPage = 5): array
{
    $total = count($items);
    $perPage = max(1, $perPage);
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;

    return [
        'items' => array_slice($items, $offset, $perPage),
        'page' => $page,
        'per_page' => $perPage,
        'total' => $total,
        'total_pages' => $totalPages,
    ];
}
