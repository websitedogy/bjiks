<?php
/**
 * Author, reviewer Help & Support, and public contact form messages for admin.
 */

function bjiks_support_author_categories(): array
{
    return [
        'submission' => 'Manuscript Submission',
        'revision' => 'Revision / Resubmission',
        'status' => 'Submission Status',
        'technical' => 'Technical Issue',
        'publication' => 'Publication & APC',
        'general' => 'General Inquiry',
    ];
}

function bjiks_support_reviewer_categories(): array
{
    return [
        'assignment' => 'Review Assignment',
        'evaluation' => 'Evaluation Form / Submission',
        'deadline' => 'Deadline Extension',
        'technical' => 'Technical Issue',
        'confidentiality' => 'Confidentiality / Ethics',
        'general' => 'General Inquiry',
    ];
}

function bjiks_support_contact_categories(): array
{
    return [
        'manuscript' => 'Manuscript Submission',
        'editorial' => 'Editorial Inquiry',
        'review' => 'Peer Review',
        'publication' => 'Publication Process',
        'technical' => 'Technical Support',
        'general' => 'General Inquiry',
    ];
}

function bjiks_support_category_label(string $source_type, string $category): string
{
    if ($source_type === 'reviewer') {
        $map = bjiks_support_reviewer_categories();
    } elseif ($source_type === 'contact') {
        $map = bjiks_support_contact_categories();
    } else {
        $map = bjiks_support_author_categories();
    }

    return $map[$category] ?? ucfirst(str_replace('_', ' ', $category));
}

function bjiks_support_source_label(string $source_type): string
{
    if ($source_type === 'reviewer') {
        return 'Reviewer';
    }
    if ($source_type === 'contact') {
        return 'Contact';
    }
    return 'Author';
}

function bjiks_support_table_exists(mysqli $conn, string $table): bool
{
    $stmt = $conn->prepare('
        SELECT 1
        FROM information_schema.tables
        WHERE table_schema = DATABASE() AND table_name = ?
        LIMIT 1
    ');
    if (!$stmt) {
        return false;
    }
    $stmt->bind_param('s', $table);
    $stmt->execute();
    $exists = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    return $exists;
}

function bjiks_support_request_count(mysqli $conn): int
{
    $total = 0;
    if (bjiks_support_table_exists($conn, 'author_support_requests')) {
        $r = $conn->query('SELECT COUNT(*) AS c FROM author_support_requests');
        if ($r) {
            $total += (int) $r->fetch_assoc()['c'];
        }
    }
    if (bjiks_support_table_exists($conn, 'reviewer_support_requests')) {
        $r = $conn->query('SELECT COUNT(*) AS c FROM reviewer_support_requests');
        if ($r) {
            $total += (int) $r->fetch_assoc()['c'];
        }
    }
    if (bjiks_support_table_exists($conn, 'contact_messages')) {
        $r = $conn->query('SELECT COUNT(*) AS c FROM contact_messages');
        if ($r) {
            $total += (int) $r->fetch_assoc()['c'];
        }
    }

    return $total;
}

/**
 * @return array{rows: array<int, array<string, mixed>>, total: int}
 */
function bjiks_fetch_support_requests(mysqli $conn, string $type = 'all', string $search = '', int $page = 1, int $per_page = 15): array
{
    $page = max(1, $page);
    $per_page = max(5, min(50, $per_page));
    $offset = ($page - 1) * $per_page;
    $search = trim($search);

    $parts = [];

    $author_exists = bjiks_support_table_exists($conn, 'author_support_requests');
    $reviewer_exists = bjiks_support_table_exists($conn, 'reviewer_support_requests');
    $contact_exists = bjiks_support_table_exists($conn, 'contact_messages');

    if ($author_exists && ($type === 'all' || $type === 'author')) {
        $parts[] = "
            SELECT 'author' AS source_type, id, author_id AS user_id,
                   author_name AS person_name, author_email AS person_email,
                   category, subject, message, created_at
            FROM author_support_requests
        ";
    }

    if ($reviewer_exists && ($type === 'all' || $type === 'reviewer')) {
        $parts[] = "
            SELECT 'reviewer' AS source_type, id, reviewer_id AS user_id,
                   reviewer_name AS person_name, reviewer_email AS person_email,
                   category, subject, message, created_at
            FROM reviewer_support_requests
        ";
    }

    if ($contact_exists && ($type === 'all' || $type === 'contact')) {
        $parts[] = "
            SELECT 'contact' AS source_type, id, 0 AS user_id,
                   full_name AS person_name, email AS person_email,
                   category, subject, message, created_at
            FROM contact_messages
        ";
    }

    if ($parts === []) {
        return ['rows' => [], 'total' => 0];
    }

    $union = implode(' UNION ALL ', $parts);
    $where = '';
    $params = [];
    $types = '';

    if ($search !== '') {
        $like = '%' . $search . '%';
        $where = ' WHERE (person_name LIKE ? OR person_email LIKE ? OR subject LIKE ? OR message LIKE ? OR category LIKE ?)';
        $params = array_fill(0, 5, $like);
        $types = 'sssss';
    }

    $count_sql = 'SELECT COUNT(*) AS c FROM (' . $union . ') AS combined' . $where;
    $total = 0;
    if ($types !== '') {
        $stmt = $conn->prepare($count_sql);
        if ($stmt) {
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $total = (int) ($stmt->get_result()->fetch_assoc()['c'] ?? 0);
            $stmt->close();
        }
    } else {
        $r = $conn->query($count_sql);
        if ($r) {
            $total = (int) $r->fetch_assoc()['c'];
        }
    }

    $list_sql = 'SELECT * FROM (' . $union . ') AS combined' . $where . ' ORDER BY created_at DESC LIMIT ? OFFSET ?';
    $rows = [];

    if ($types !== '') {
        $stmt = $conn->prepare($list_sql);
        if ($stmt) {
            $bind_types = $types . 'ii';
            $bind_params = array_merge($params, [$per_page, $offset]);
            $stmt->bind_param($bind_types, ...$bind_params);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $stmt->close();
        }
    } else {
        $stmt = $conn->prepare($list_sql);
        if ($stmt) {
            $stmt->bind_param('ii', $per_page, $offset);
            $stmt->execute();
            $result = $stmt->get_result();
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            $stmt->close();
        }
    }

    return ['rows' => $rows, 'total' => $total];
}

function bjiks_fetch_support_request(mysqli $conn, string $source_type, int $id): ?array
{
    if ($id <= 0) {
        return null;
    }

    if ($source_type === 'author' && bjiks_support_table_exists($conn, 'author_support_requests')) {
        $stmt = $conn->prepare('
            SELECT id, author_id AS user_id, author_name AS person_name, author_email AS person_email,
                   category, subject, message, created_at
            FROM author_support_requests WHERE id = ? LIMIT 1
        ');
    } elseif ($source_type === 'reviewer' && bjiks_support_table_exists($conn, 'reviewer_support_requests')) {
        $stmt = $conn->prepare('
            SELECT id, reviewer_id AS user_id, reviewer_name AS person_name, reviewer_email AS person_email,
                   category, subject, message, created_at
            FROM reviewer_support_requests WHERE id = ? LIMIT 1
        ');
    } elseif ($source_type === 'contact' && bjiks_support_table_exists($conn, 'contact_messages')) {
        $stmt = $conn->prepare('
            SELECT id, 0 AS user_id, full_name AS person_name, email AS person_email,
                   category, subject, message, created_at
            FROM contact_messages WHERE id = ? LIMIT 1
        ');
    } else {
        return null;
    }

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$row) {
        return null;
    }

    $row['source_type'] = $source_type;

    return $row;
}

/**
 * @return array<int, array<string, mixed>>
 */
function bjiks_fetch_recent_support_requests(mysqli $conn, int $limit = 5): array
{
    $data = bjiks_fetch_support_requests($conn, 'all', '', 1, max(1, min(10, $limit)));

    return $data['rows'];
}
