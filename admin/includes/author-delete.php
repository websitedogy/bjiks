<?php

function bjiks_admin_table_exists(mysqli $conn, string $table): bool
{
    $check = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");

    return $check && $check->num_rows > 0;
}

function bjiks_admin_delete_author(mysqli $conn, int $author_id): array
{
    if ($author_id <= 0) {
        return ['ok' => false, 'message' => 'Invalid author selected.'];
    }

    $stmt = $conn->prepare('SELECT id, given_name, family_name, email FROM authors WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Database error. Please try again.'];
    }

    $stmt->bind_param('i', $author_id);
    $stmt->execute();
    $author = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$author) {
        return ['ok' => false, 'message' => 'Author not found.'];
    }

    $author_name = trim((string) (($author['given_name'] ?? '') . ' ' . ($author['family_name'] ?? '')));
    if ($author_name === '') {
        $author_name = trim((string) ($author['email'] ?? 'Author'));
    }

    $conn->begin_transaction();

    try {
        $manuscript_ids = [];
        $ms_stmt = $conn->prepare('SELECT id FROM manuscripts WHERE author_id = ?');
        if (!$ms_stmt) {
            throw new RuntimeException('Could not load author manuscripts.');
        }
        $ms_stmt->bind_param('i', $author_id);
        $ms_stmt->execute();
        $result = $ms_stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $manuscript_ids[] = (int) $row['id'];
        }
        $ms_stmt->close();

        foreach ($manuscript_ids as $manuscript_id) {
            $child_deletes = [
                ['reviews', 'DELETE FROM reviews WHERE manuscript_id = ?'],
                ['reviewer_assignments', 'DELETE FROM reviewer_assignments WHERE manuscript_id = ?'],
            ];

            foreach ($child_deletes as [$table, $sql]) {
                if (!bjiks_admin_table_exists($conn, $table)) {
                    continue;
                }
                $del = $conn->prepare($sql);
                if (!$del) {
                    throw new RuntimeException('Could not prepare delete for ' . $table . '.');
                }
                $del->bind_param('i', $manuscript_id);
                if (!$del->execute()) {
                    $del->close();
                    throw new RuntimeException('Could not delete related records from ' . $table . '.');
                }
                $del->close();
            }

            if (bjiks_admin_table_exists($conn, 'manuscripts')) {
                $del_ms = $conn->prepare('DELETE FROM manuscripts WHERE id = ? LIMIT 1');
                if (!$del_ms) {
                    throw new RuntimeException('Could not prepare manuscript delete.');
                }
                $del_ms->bind_param('i', $manuscript_id);
                if (!$del_ms->execute()) {
                    $del_ms->close();
                    throw new RuntimeException('Could not delete manuscript.');
                }
                $del_ms->close();
            }
        }

        if (bjiks_admin_table_exists($conn, 'author_support_requests')) {
            $del_support = $conn->prepare('DELETE FROM author_support_requests WHERE author_id = ?');
            if ($del_support) {
                $del_support->bind_param('i', $author_id);
                if (!$del_support->execute()) {
                    $del_support->close();
                    throw new RuntimeException('Could not delete author support requests.');
                }
                $del_support->close();
            }
        }

        $delete_author = $conn->prepare('DELETE FROM authors WHERE id = ? LIMIT 1');
        if (!$delete_author) {
            throw new RuntimeException('Could not prepare author delete.');
        }
        $delete_author->bind_param('i', $author_id);
        if (!$delete_author->execute() || $delete_author->affected_rows === 0) {
            $delete_author->close();
            throw new RuntimeException('Could not delete author.');
        }
        $delete_author->close();

        $conn->commit();

        $manuscript_count = count($manuscript_ids);
        $extra = $manuscript_count > 0
            ? ' (' . $manuscript_count . ' manuscript' . ($manuscript_count === 1 ? '' : 's') . ' removed)'
            : '';

        return [
            'ok' => true,
            'message' => 'Author "' . $author_name . '" deleted successfully' . $extra . '.',
        ];
    } catch (Throwable $e) {
        $conn->rollback();

        return ['ok' => false, 'message' => 'Failed to delete author. ' . $e->getMessage()];
    }
}
