<?php

if (!function_exists('bjiks_admin_table_exists')) {
    function bjiks_admin_table_exists(mysqli $conn, string $table): bool
    {
        $check = $conn->query("SHOW TABLES LIKE '" . $conn->real_escape_string($table) . "'");

        return $check && $check->num_rows > 0;
    }
}

function bjiks_admin_delete_manuscript_files(array $manuscript): void
{
    $project_root = realpath(__DIR__ . '/../..');
    $uploads_root = realpath(__DIR__ . '/../../uploads');
    if (!$project_root || !$uploads_root) {
        return;
    }

    $paths = [
        $manuscript['title_file'] ?? '',
        $manuscript['manuscript_file'] ?? '',
        $manuscript['supplementary_file'] ?? '',
        $manuscript['copyright_file'] ?? '',
        $manuscript['revised_article_file'] ?? '',
        $manuscript['file_path'] ?? '',
    ];

    foreach ($paths as $relative) {
        $relative = trim((string) $relative);
        if ($relative === '') {
            continue;
        }
        $relative = ltrim(str_replace('\\', '/', $relative), '/');
        $full = realpath($project_root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative));
        if (!$full || strpos(str_replace('\\', '/', $full), str_replace('\\', '/', $uploads_root)) !== 0) {
            continue;
        }
        if (is_file($full)) {
            @unlink($full);
        }
    }
}

function bjiks_admin_delete_manuscript(mysqli $conn, int $manuscript_db_id): array
{
    if ($manuscript_db_id <= 0) {
        return ['ok' => false, 'message' => 'Invalid manuscript selected.'];
    }

    $stmt = $conn->prepare('SELECT * FROM manuscripts WHERE id = ? LIMIT 1');
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Database error. Please try again.'];
    }

    $stmt->bind_param('i', $manuscript_db_id);
    $stmt->execute();
    $manuscript = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$manuscript) {
        return ['ok' => false, 'message' => 'Manuscript not found.'];
    }

    $label = trim((string) ($manuscript['manuscript_id'] ?? 'Manuscript'));

    $conn->begin_transaction();

    try {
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
            $del->bind_param('i', $manuscript_db_id);
            if (!$del->execute()) {
                $del->close();
                throw new RuntimeException('Could not delete related records from ' . $table . '.');
            }
            $del->close();
        }

        $del_ms = $conn->prepare('DELETE FROM manuscripts WHERE id = ? LIMIT 1');
        if (!$del_ms) {
            throw new RuntimeException('Could not prepare manuscript delete.');
        }
        $del_ms->bind_param('i', $manuscript_db_id);
        if (!$del_ms->execute() || $del_ms->affected_rows === 0) {
            $del_ms->close();
            throw new RuntimeException('Could not delete manuscript.');
        }
        $del_ms->close();

        $conn->commit();
        bjiks_admin_delete_manuscript_files($manuscript);

        return [
            'ok' => true,
            'message' => 'Manuscript "' . $label . '" deleted successfully.',
        ];
    } catch (Throwable $e) {
        $conn->rollback();

        return ['ok' => false, 'message' => 'Failed to delete manuscript. ' . $e->getMessage()];
    }
}
