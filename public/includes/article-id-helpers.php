<?php
/**
 * Compact public article IDs: {volume}{issue}{article_no padded to 2 digits}
 * Examples: vol 1, issue 1, article 1 → 1101; vol 1, issue 2, article 2 → 1202
 */

if (!function_exists('bjiks_build_article_compact_code')) {
    function bjiks_build_article_compact_code(string $volume, string $issue, int $article_no): string
    {
        return (string) ((int) $volume)
            . (string) ((int) $issue)
            . str_pad((string) $article_no, 2, '0', STR_PAD_LEFT);
    }
}

if (!function_exists('bjiks_get_article_sequence_no')) {
    /**
     * 1-based position of this article within the same volume+issue
     * (published/archived only, ordered by id ascending).
     */
    function bjiks_get_article_sequence_no(mysqli $conn, array $article): int
    {
        $stmt = $conn->prepare("
            SELECT COUNT(*) AS seq_no
            FROM issues
            WHERE (status = 'archived' OR (status = 'published' AND published_at <= NOW()))
              AND CAST(volume AS CHAR) = ?
              AND CAST(issue AS CHAR) = ?
              AND id <= ?
        ");
        if (!$stmt) {
            return 1;
        }
        $volume = (string) ($article['volume'] ?? '');
        $issue = (string) ($article['issue'] ?? '');
        $id = (int) ($article['id'] ?? 0);
        $stmt->bind_param('ssi', $volume, $issue, $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return max(1, (int) ($row['seq_no'] ?? 1));
    }
}

if (!function_exists('bjiks_article_public_id')) {
    function bjiks_article_public_id(mysqli $conn, array $article): string
    {
        $seq = bjiks_get_article_sequence_no($conn, $article);

        return bjiks_build_article_compact_code(
            (string) ($article['volume'] ?? ''),
            (string) ($article['issue'] ?? ''),
            $seq
        );
    }
}

if (!function_exists('bjiks_resolve_article_by_compact_code')) {
    /**
     * Resolve compact code (e.g. 1101 / 1202) to a full issues row.
     * Tries every volume/issue split of the prefix before the last 2 digits.
     */
    function bjiks_resolve_article_by_compact_code(mysqli $conn, string $compact_code): ?array
    {
        if (!preg_match('/^\d{4,}$/', $compact_code)) {
            return null;
        }

        $article_no = (int) substr($compact_code, -2);
        if ($article_no < 1) {
            return null;
        }

        $prefix = substr($compact_code, 0, -2);
        $prefix_len = strlen($prefix);
        if ($prefix_len < 2) {
            return null;
        }

        for ($i = 1; $i < $prefix_len; $i++) {
            $volume = ltrim(substr($prefix, 0, $i), '0');
            $issue = ltrim(substr($prefix, $i), '0');
            if ($volume === '') {
                $volume = '0';
            }
            if ($issue === '') {
                $issue = '0';
            }

            $stmt = $conn->prepare("
                SELECT *
                FROM issues
                WHERE (status = 'archived' OR (status = 'published' AND published_at <= NOW()))
                  AND CAST(volume AS CHAR) = ?
                  AND CAST(issue AS CHAR) = ?
                ORDER BY id ASC
                LIMIT 1 OFFSET ?
            ");
            if (!$stmt) {
                continue;
            }
            $offset = $article_no - 1;
            $stmt->bind_param('ssi', $volume, $issue, $offset);
            $stmt->execute();
            $article = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($article) {
                return $article;
            }
        }

        return null;
    }
}

if (!function_exists('bjiks_article_view_url')) {
    /**
     * Canonical public article URL: /article-view.php?1201
     * (with web base prefix locally, e.g. /bjiks/article-view.php?1201)
     * $scriptRel is ignored — kept for call-site compatibility.
     */
    function bjiks_article_view_url(
        mysqli $conn,
        array $issue,
        string $scriptRel = 'article-view.php'
    ): string {
        $code = bjiks_article_public_id($conn, $issue);
        $base = '';
        if (function_exists('bjiks_web_base_path')) {
            $base = bjiks_web_base_path();
        } else {
            $sibling = __DIR__ . '/url-helpers.php';
            if (is_file($sibling)) {
                require_once $sibling;
            }
            if (function_exists('bjiks_web_base_path')) {
                $base = bjiks_web_base_path();
            }
        }
        return ($base === '' ? '' : $base) . '/article-view.php?' . rawurlencode($code);
    }
}
