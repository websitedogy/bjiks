<?php

if (!function_exists('bjiks_ensure_issue_status_schema')) {
    function bjiks_ensure_issue_status_schema(mysqli $conn): void
    {
        $result = $conn->query("SHOW COLUMNS FROM issues LIKE 'status'");
        if (!$result) {
            throw new RuntimeException('Could not inspect the issues status schema: ' . $conn->error);
        }
        if ($result->num_rows === 0) {
            throw new RuntimeException('The issues table has no status column.');
        }

        $column = $result->fetch_assoc();
        $type = strtolower((string) ($column['Type'] ?? ''));
        if (str_starts_with($type, 'enum') && str_contains($type, "'scheduled'") === false) {
            if (!$conn->query("ALTER TABLE issues MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'draft'")) {
                throw new RuntimeException('Could not extend the issues status column: ' . $conn->error);
            }
            return;
        }

        if (str_starts_with($type, 'enum')) {
            return;
        }

        if (str_starts_with($type, 'varchar')) {
            $match = preg_match('/varchar\((\d+)\)/i', $type, $matches);
            if ($match && (int) $matches[1] < 20) {
                if (!$conn->query("ALTER TABLE issues MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'draft'")) {
                    throw new RuntimeException('Could not widen the issues status column: ' . $conn->error);
                }
            }
        }
    }
}

if (!defined('BJIKS_DOI_PREFIX')) {
    define('BJIKS_DOI_PREFIX', 'https://doi.org/10.67511');
}

if (!function_exists('bjiks_normalize_doi_suffix')) {
    function bjiks_normalize_doi_suffix(?string $suffix): string
    {
        $suffix = trim((string) $suffix);
        if ($suffix === '') {
            return '';
        }

        $suffix = preg_replace('#^https?://(dx\.)?doi\.org/#i', '', $suffix);
        $suffix = preg_replace('#^10\.67511/?#i', '', $suffix);
        $suffix = ltrim((string) $suffix, '/');

        return trim($suffix);
    }
}

if (!function_exists('bjiks_build_doi_url')) {
    function bjiks_build_doi_url(?string $suffix): string
    {
        $suffix = bjiks_normalize_doi_suffix($suffix);
        if ($suffix === '') {
            return '';
        }

        return rtrim(BJIKS_DOI_PREFIX, '/') . '/' . $suffix;
    }
}

if (!function_exists('bjiks_format_period')) {
    function bjiks_format_period(?string $start, ?string $end = null): string
    {
        $startTs = !empty($start) ? strtotime((string) $start) : false;
        $endTs = !empty($end) ? strtotime((string) $end) : false;

        if ($startTs && $endTs) {
            if (date('Y-m', $startTs) === date('Y-m', $endTs)) {
                return date('F Y', $startTs);
            }
            if (date('Y', $startTs) === date('Y', $endTs)) {
                return date('F', $startTs) . ' – ' . date('F Y', $endTs);
            }
            return date('F Y', $startTs) . ' – ' . date('F Y', $endTs);
        }

        if ($startTs) {
            return date('F Y', $startTs);
        }

        if ($endTs) {
            return date('F Y', $endTs);
        }

        return '';
    }
}

if (!function_exists('bjiks_issue_quarter_label')) {
    function bjiks_issue_quarter_label($issue): string
    {
        return match ((int) $issue) {
            1 => 'January – March',
            2 => 'April – June',
            3 => 'July – September',
            4 => 'October – December',
            default => '',
        };
    }
}

if (!function_exists('bjiks_issue_year_from_dates')) {
    function bjiks_issue_year_from_dates(?string $start, ?string $end = null): string
    {
        foreach ([$end, $start] as $date) {
            if (empty($date)) {
                continue;
            }
            $ts = strtotime((string) $date);
            if ($ts) {
                return date('Y', $ts);
            }
        }

        return '';
    }
}

if (!function_exists('bjiks_issue_period_label')) {
    function bjiks_issue_period_label($issue, ?string $periodStart = null, ?string $periodEnd = null, $volume = null): string
    {
        $quarter = bjiks_issue_quarter_label($issue);
        if ($quarter !== '') {
            $volumeInt = (int) $volume;
            $year = $volumeInt > 0
                ? (string) (2025 + $volumeInt)
                : bjiks_issue_year_from_dates($periodStart, $periodEnd);
            return $year !== '' ? $quarter . ' ' . $year : $quarter;
        }

        return bjiks_format_period($periodStart, $periodEnd);
    }
}

if (!function_exists('bjiks_volume_period_label_from_row')) {
    function bjiks_volume_period_label_from_row(array $row): string
    {
        $minIssue = (int) ($row['min_issue'] ?? 0);
        $maxIssue = (int) ($row['max_issue'] ?? $minIssue);
        $periodStart = $row['period_start'] ?? null;
        $periodEnd = $row['period_end'] ?? null;
        $year = bjiks_issue_year_from_dates($periodStart, $periodEnd);

        if ($minIssue >= 1 && $minIssue <= 4) {
            if ($minIssue === $maxIssue) {
                $label = bjiks_issue_quarter_label($minIssue);
                return $year !== '' ? $label . ' ' . $year : $label;
            }

            $startMonth = match ($minIssue) {
                1 => 'January',
                2 => 'April',
                3 => 'July',
                4 => 'October',
                default => '',
            };
            $endMonth = match ($maxIssue) {
                1 => 'March',
                2 => 'June',
                3 => 'September',
                4 => 'December',
                default => '',
            };

            if ($startMonth !== '' && $endMonth !== '') {
                $range = $startMonth . ' – ' . $endMonth;
                return $year !== '' ? $range . ' ' . $year : $range;
            }
        }

        return bjiks_format_period($periodStart, $periodEnd);
    }
}

if (!function_exists('bjiks_get_latest_published_issue_pair')) {
    function bjiks_get_latest_published_issue_pair(mysqli $conn): ?array
    {
        $sql = "SELECT volume, issue
                FROM issues
                WHERE status = 'published' AND published_at <= NOW()
                  AND volume IS NOT NULL AND volume != ''
                  AND issue IS NOT NULL AND issue != ''
                ORDER BY CAST(volume AS UNSIGNED) DESC, CAST(issue AS UNSIGNED) DESC
                LIMIT 1";
        $res = $conn->query($sql);
        if (!$res || $res->num_rows === 0) {
            return null;
        }
        $row = $res->fetch_assoc();
        return [
            'volume' => (string) ($row['volume'] ?? ''),
            'issue' => (string) ($row['issue'] ?? ''),
        ];
    }
}

if (!function_exists('bjiks_sync_archived_issues')) {
    function bjiks_sync_archived_issues(mysqli $conn): void
    {
        $pair = bjiks_get_latest_published_issue_pair($conn);
        if ($pair === null) {
            return;
        }

        $activeVolumeInt = (int) $pair['volume'];
        $activeIssueInt = (int) $pair['issue'];
        if ($activeVolumeInt <= 0 || $activeIssueInt <= 0) {
            return;
        }

        $stmt = $conn->prepare(
            "UPDATE issues
             SET status = 'archived'
             WHERE status = 'published'
               AND published_at <= NOW()
               AND (
                   CAST(volume AS UNSIGNED) < ?
                   OR (
                       CAST(volume AS UNSIGNED) = ?
                       AND CAST(issue AS UNSIGNED) < ?
                   )
               )"
        );
        if (!$stmt) {
            return;
        }
        $stmt->bind_param('iii', $activeVolumeInt, $activeVolumeInt, $activeIssueInt);
        $stmt->execute();
        $stmt->close();
    }
}

if (!function_exists('bjiks_get_published_volume_issue_articles')) {
    function bjiks_get_published_volume_issue_articles(mysqli $conn, $volume, $issue): array
    {
        $volume = (string) $volume;
        $issue = (string) $issue;
        $stmt = $conn->prepare(
            "SELECT id, title, slug, excerpt, author_name, category, published_at, created_at,
                    page_content, data, volume, issue, pdf_file, doi_suffix
             FROM issues
             WHERE status = 'published'
               AND published_at <= NOW()
               AND CAST(volume AS CHAR) = ?
               AND CAST(issue AS CHAR) = ?
             ORDER BY data ASC, published_at ASC, created_at ASC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('ss', $volume, $issue);
        $stmt->execute();
        $result = $stmt->get_result();
        $articles = [];
        while ($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
        $stmt->close();
        return $articles;
    }
}

if (!function_exists('bjiks_get_current_issue_meta')) {
    function bjiks_get_current_issue_meta(mysqli $conn): string
    {
        $pair = bjiks_get_latest_published_issue_pair($conn);
        if ($pair === null) {
            return '';
        }

        $stmt = $conn->prepare(
            "SELECT MIN(NULLIF(data, '')) AS period_start,
                    MAX(NULLIF(data, '')) AS period_end
             FROM issues
             WHERE status = 'published'
               AND published_at <= NOW()
               AND CAST(volume AS CHAR) = ?
               AND CAST(issue AS CHAR) = ?"
        );

        $periodStart = null;
        $periodEnd = null;
        if ($stmt) {
            $stmt->bind_param('ss', $pair['volume'], $pair['issue']);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $periodStart = $row['period_start'] ?? null;
            $periodEnd = $row['period_end'] ?? null;
            $stmt->close();
        }

        $periodLabel = bjiks_issue_period_label($pair['issue'], $periodStart, $periodEnd, $pair['volume']);
        $meta = 'Volume ' . $pair['volume'] . ', Issue ' . $pair['issue'];
        return $periodLabel !== '' ? $meta . ' | ' . $periodLabel : $meta;
    }
}

if (!function_exists('bjiks_get_archived_volumes')) {
    function bjiks_get_archived_volumes(mysqli $conn): array
    {
        $sql = "SELECT volume,
                       COUNT(DISTINCT issue) AS issue_count,
                       COUNT(*) AS article_count,
                       MIN(CAST(issue AS UNSIGNED)) AS min_issue,
                       MAX(CAST(issue AS UNSIGNED)) AS max_issue,
                       MIN(NULLIF(data, '')) AS period_start,
                       MAX(NULLIF(data, '')) AS period_end
                FROM issues
                WHERE status = 'archived'
                  AND volume IS NOT NULL
                  AND volume != ''
                GROUP BY volume
                ORDER BY CAST(volume AS UNSIGNED) DESC";
        $res = $conn->query($sql);
        if (!$res) {
            return [];
        }
        $volumes = [];
        while ($row = $res->fetch_assoc()) {
            $volumes[] = $row;
        }
        return $volumes;
    }
}

if (!function_exists('bjiks_get_archived_volume_issue_groups')) {
    function bjiks_get_archived_volume_issue_groups(mysqli $conn, string $volume): array
    {
        $stmt = $conn->prepare(
            "SELECT issue,
                    COUNT(*) AS article_count,
                    MIN(NULLIF(data, '')) AS period_start,
                    MAX(NULLIF(data, '')) AS period_end
             FROM issues
             WHERE status = 'archived'
               AND CAST(volume AS CHAR) = ?
               AND issue IS NOT NULL
               AND issue != ''
             GROUP BY issue
             ORDER BY CAST(issue AS UNSIGNED) ASC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('s', $volume);
        $stmt->execute();
        $result = $stmt->get_result();
        $groups = [];
        while ($row = $result->fetch_assoc()) {
            $groups[] = $row;
        }
        $stmt->close();
        return $groups;
    }
}

if (!function_exists('bjiks_get_archived_volume_issue_articles')) {
    function bjiks_get_archived_volume_issue_articles(mysqli $conn, string $volume, string $issue): array
    {
        $stmt = $conn->prepare(
            "SELECT id, title, slug, excerpt, author_name, category, published_at, created_at,
                    page_content, data, volume, issue, pdf_file, doi_suffix
             FROM issues
             WHERE status = 'archived'
               AND CAST(volume AS CHAR) = ?
               AND CAST(issue AS CHAR) = ?
             ORDER BY data DESC, published_at DESC, created_at DESC"
        );
        if (!$stmt) {
            return [];
        }
        $stmt->bind_param('ss', $volume, $issue);
        $stmt->execute();
        $result = $stmt->get_result();
        $articles = [];
        while ($row = $result->fetch_assoc()) {
            $articles[] = $row;
        }
        $stmt->close();
        return $articles;
    }
}
