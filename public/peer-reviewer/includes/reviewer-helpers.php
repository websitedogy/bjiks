<?php

/**
 * Reviewer portal helpers — assignment-scoped access only.
 */

if (!function_exists('bjiks_reviewer_is_active_status')) {
    function bjiks_reviewer_is_active_status(?string $status): bool
    {
        return in_array(strtolower(trim((string) $status)), ['active', 'approved'], true);
    }
}

if (!function_exists('bjiks_fetch_reviewer_by_id')) {
    function bjiks_fetch_reviewer_by_id(mysqli $conn, int $reviewer_id): ?array
    {
        if ($reviewer_id <= 0) {
            return null;
        }

        $stmt = $conn->prepare("
            SELECT id, prefix, full_name, designation, academic_qualifications, affiliation,
                   area_of_specialization, research_interests, research_experience, scholar_profile,
                   email, mobile, country, user_id, status, registration_date
            FROM reviewers
            WHERE id = ?
            LIMIT 1
        ");
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $reviewer_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }
}

if (!function_exists('bjiks_reviewer_has_assignment')) {
    function bjiks_reviewer_has_assignment(mysqli $conn, int $reviewer_id, int $manuscript_internal_id): bool
    {
        if ($reviewer_id <= 0 || $manuscript_internal_id <= 0) {
            return false;
        }

        $stmt = $conn->prepare("
            SELECT id
            FROM reviewer_assignments
            WHERE reviewer_id = ? AND manuscript_id = ?
            LIMIT 1
        ");
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param('ii', $reviewer_id, $manuscript_internal_id);
        $stmt->execute();
        $exists = (bool) $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $exists;
    }
}

if (!function_exists('bjiks_fetch_reviewer_assignments')) {
    /**
     * Manuscripts assigned to exactly one reviewer account.
     */
    function bjiks_fetch_reviewer_assignments(mysqli $conn, int $reviewer_id): array
    {
        if ($reviewer_id <= 0) {
            return [];
        }

        $sql = "
            SELECT m.*, ra.status AS assignment_status, ra.deadline, ra.id AS assignment_id
            FROM reviewer_assignments ra
            INNER JOIN manuscripts m ON m.id = ra.manuscript_id
            WHERE ra.reviewer_id = ?
            ORDER BY m.submission_date DESC, ra.id DESC
        ";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $reviewer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }
}

if (!function_exists('bjiks_fetch_reviewer_manuscript')) {
    function bjiks_fetch_reviewer_manuscript(mysqli $conn, int $reviewer_id, int $manuscript_internal_id): ?array
    {
        if ($reviewer_id <= 0 || $manuscript_internal_id <= 0) {
            return null;
        }

        $sql = "
            SELECT m.*, ra.status AS assignment_status, ra.deadline, ra.id AS assignment_id
            FROM reviewer_assignments ra
            INNER JOIN manuscripts m ON m.id = ra.manuscript_id
            WHERE ra.reviewer_id = ? AND m.id = ?
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('ii', $reviewer_id, $manuscript_internal_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }
}

if (!function_exists('bjiks_fetch_reviewer_reviews')) {
    /**
     * Completed peer reviews submitted by this reviewer.
     *
     * @return array<int, array<string, mixed>>
     */
    function bjiks_fetch_reviewer_reviews(mysqli $conn, int $reviewer_id): array
    {
        if ($reviewer_id <= 0) {
            return [];
        }

        $sql = "
            SELECT r.*,
                   m.manuscript_id AS ms_code,
                   m.title,
                   m.article_type,
                   m.submission_date
            FROM reviews r
            INNER JOIN manuscripts m ON m.id = r.manuscript_id
            WHERE r.reviewer_id = ?
            ORDER BY r.review_date DESC, r.review_id DESC
        ";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $reviewer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();

        return $rows;
    }
}

if (!function_exists('bjiks_fetch_reviewer_review')) {
    function bjiks_fetch_reviewer_review(mysqli $conn, int $reviewer_id, string $review_id): ?array
    {
        if ($reviewer_id <= 0 || $review_id === '') {
            return null;
        }

        $sql = "
            SELECT r.*,
                   m.manuscript_id AS ms_code,
                   m.title,
                   m.article_type,
                   m.submission_date
            FROM reviews r
            INNER JOIN manuscripts m ON m.id = r.manuscript_id
            WHERE r.reviewer_id = ? AND r.review_id = ?
            LIMIT 1
        ";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('is', $reviewer_id, $review_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $row ?: null;
    }
}
