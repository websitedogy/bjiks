<?php

if (!function_exists('bjiks_admin_table_exists')) {
    function bjiks_admin_table_exists(mysqli $conn, string $table): bool
    {
        $check = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");

        return $check && $check->num_rows > 0;
    }
}

function bjiks_admin_delete_reviewer(mysqli $conn, int $reviewer_id): array
{
    if ($reviewer_id <= 0) {
        return ['ok' => false, 'message' => 'Invalid reviewer selected.'];
    }

    $stmt = $conn->prepare('SELECT id, full_name, email FROM reviewers WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Database error. Please try again.'];
    }

    $stmt->bind_param('i', $reviewer_id);
    $stmt->execute();
    $reviewer = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$reviewer) {
        return ['ok' => false, 'message' => 'Reviewer not found.'];
    }

    $reviewer_name = trim((string) ($reviewer['full_name'] ?? ''));
    if ($reviewer_name === '') {
        $reviewer_name = trim((string) ($reviewer['email'] ?? 'Reviewer'));
    }

    $conn->begin_transaction();

    try {
        $tables = [
            ['reviewer_assignments', 'DELETE FROM reviewer_assignments WHERE reviewer_id = ?'],
            ['reviews', 'DELETE FROM reviews WHERE reviewer_id = ?'],
            ['reviewer_support_requests', 'DELETE FROM reviewer_support_requests WHERE reviewer_id = ?'],
        ];

        foreach ($tables as [$table, $sql]) {
            if (!bjiks_admin_table_exists($conn, $table)) {
                continue;
            }

            $del = $conn->prepare($sql);
            if (!$del) {
                throw new RuntimeException('Could not prepare delete for ' . $table . '.');
            }
            $del->bind_param('i', $reviewer_id);
            if (!$del->execute()) {
                $del->close();
                throw new RuntimeException('Could not delete related records from ' . $table . '.');
            }
            $del->close();
        }

        $delete_reviewer = $conn->prepare('DELETE FROM reviewers WHERE id = ? LIMIT 1');
        if (!$delete_reviewer) {
            throw new RuntimeException('Could not prepare reviewer delete.');
        }
        $delete_reviewer->bind_param('i', $reviewer_id);
        if (!$delete_reviewer->execute() || $delete_reviewer->affected_rows === 0) {
            $delete_reviewer->close();
            throw new RuntimeException('Could not delete reviewer.');
        }
        $delete_reviewer->close();

        $conn->commit();

        return [
            'ok' => true,
            'message' => 'Reviewer "' . $reviewer_name . '" deleted successfully.',
        ];
    } catch (Throwable $e) {
        $conn->rollback();

        return ['ok' => false, 'message' => 'Failed to delete reviewer. ' . $e->getMessage()];
    }
}
