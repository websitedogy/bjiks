<?php
/**
 * Indexing partners — helpers for admin + public site.
 * Project root = dirname(__DIR__, 2) from this file (public/includes/).
 */

if (!function_exists('bjiks_indexing_project_root')) {
    function bjiks_indexing_project_root(): string
    {
        return dirname(__DIR__, 2);
    }
}

if (!function_exists('bjiks_ensure_indexing_partners_table')) {
    function bjiks_ensure_indexing_partners_table(mysqli $conn): void
    {
        $conn->query("
            CREATE TABLE IF NOT EXISTS indexing_partners (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(150) NOT NULL DEFAULT '',
                description TEXT NULL,
                image_file VARCHAR(255) NOT NULL,
                url VARCHAR(500) NOT NULL,
                sort_order INT NOT NULL DEFAULT 0,
                status ENUM('active','inactive') NOT NULL DEFAULT 'active',
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $count = $conn->query('SELECT COUNT(*) AS c FROM indexing_partners');
        if ($count && (int) ($count->fetch_assoc()['c'] ?? 0) === 0) {
            $defaults = [
                ['Crossref', 'Crossref provides persistent DOI registration and metadata services for scholarly publications worldwide.', 'public/assets/images/crossref.png', 'https://www.crossref.org/', 1],
                ['DOI', 'The Digital Object Identifier system ensures permanent, resolvable links to published research.', 'public/assets/images/doi.png', 'https://www.doi.org/', 2],
                ['Google Scholar', 'Google Scholar indexes scholarly literature to improve discoverability and citation of published articles.', 'public/assets/images/google.jpg', 'https://scholar.google.com/', 3],
            ];
            $stmt = $conn->prepare(
                'INSERT INTO indexing_partners (name, description, image_file, url, sort_order, status) VALUES (?, ?, ?, ?, ?, ?)'
            );
            if ($stmt) {
                $status = 'active';
                foreach ($defaults as $row) {
                    $sort = $row[4];
                    $stmt->bind_param('ssssis', $row[0], $row[1], $row[2], $row[3], $sort, $status);
                    $stmt->execute();
                }
                $stmt->close();
            }
        }
    }
}

if (!function_exists('bjiks_default_indexing_partners')) {
    function bjiks_default_indexing_partners(): array
    {
        return [
            [
                'name' => 'Crossref',
                'url' => 'https://www.crossref.org/',
                'description' => 'Official DOI registration agency enabling persistent citation links for BJIKS articles.',
                'image_file' => 'public/assets/images/crossref.png',
                'status' => 'active',
                'sort_order' => 1,
            ],
            [
                'name' => 'DOI',
                'url' => 'https://www.doi.org/',
                'description' => 'Digital Object Identifiers provide permanent, resolvable identifiers for published research.',
                'image_file' => 'public/assets/images/doi.png',
                'status' => 'active',
                'sort_order' => 2,
            ],
            [
                'name' => 'Google Scholar',
                'url' => 'https://scholar.google.com/',
                'description' => 'Broad academic discovery platform indexing scholarly literature across disciplines.',
                'image_file' => 'public/assets/images/google.jpg',
                'status' => 'active',
                'sort_order' => 3,
            ],
        ];
    }
}

if (!function_exists('bjiks_get_indexing_partners')) {
    /**
     * @return array<int, array<string, mixed>>
     */
    function bjiks_get_indexing_partners($conn, bool $active_only = true): array
    {
        if (!$conn || !($conn instanceof mysqli)) {
            return bjiks_default_indexing_partners();
        }

        try {
            bjiks_ensure_indexing_partners_table($conn);

            $sql = 'SELECT id, name, description, image_file, url, sort_order, status, created_at, updated_at
                    FROM indexing_partners';
            if ($active_only) {
                $sql .= " WHERE status = 'active'";
            }
            $sql .= ' ORDER BY sort_order ASC, id ASC';

            $result = $conn->query($sql);
            if (!$result) {
                return bjiks_default_indexing_partners();
            }

            $rows = [];
            while ($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
            return $rows !== [] ? $rows : bjiks_default_indexing_partners();
        } catch (Throwable $e) {
            error_log('bjiks_get_indexing_partners: ' . $e->getMessage());
            return bjiks_default_indexing_partners();
        }
    }
}

if (!function_exists('bjiks_indexing_image_href')) {
    /**
     * Build a site-root web path to a partner logo (works from admin + public).
     * $base is ignored when bjiks_web_base_path() is available; kept for call-site compat.
     */
    function bjiks_indexing_image_href(?string $image_file, string $base = ''): string
    {
        $file = trim((string) $image_file);
        if ($file === '') {
            return '';
        }

        if (preg_match('#^(https?:)?//#i', $file)) {
            return $file;
        }

        $file = str_replace('\\', '/', $file);
        $file = preg_replace('#^(\.\./)+#', '', $file) ?? $file;
        $file = ltrim($file, '/');

        if (!str_contains($file, '/')) {
            $file = 'public/assets/images/' . $file;
        }
        if (str_starts_with($file, 'images/')) {
            $file = 'public/assets/' . $file;
        }

        $segments = array_map('rawurlencode', explode('/', $file));
        $encoded = implode('/', $segments);

        if (!function_exists('bjiks_web_base_path')) {
            $bootstrap = bjiks_indexing_project_root() . '/auth/includes/session-bootstrap.php';
            if (is_file($bootstrap)) {
                require_once $bootstrap;
            }
        }

        if (function_exists('bjiks_web_base_path')) {
            $webBase = bjiks_web_base_path();
            return ($webBase === '' ? '' : $webBase) . '/' . $encoded;
        }

        if ($base !== '') {
            return rtrim($base, '/') . '/' . $encoded;
        }

        return '/' . $encoded;
    }
}

if (!function_exists('bjiks_validate_indexing_url')) {
    function bjiks_validate_indexing_url(string $url): bool
    {
        return (bool) filter_var($url, FILTER_VALIDATE_URL);
    }
}

if (!function_exists('bjiks_handle_indexing_image_upload')) {
    function bjiks_handle_indexing_image_upload(array $file): array
    {
        $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $max_size = 3 * 1024 * 1024;

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Please choose an image file to upload.'];
        }
        if (!in_array($file['type'] ?? '', $allowed, true)) {
            return ['ok' => false, 'error' => 'Only JPG, PNG, GIF, or WebP images are allowed.'];
        }
        if (($file['size'] ?? 0) > $max_size) {
            return ['ok' => false, 'error' => 'Image must be smaller than 3MB.'];
        }

        $upload_dir = bjiks_indexing_project_root() . '/uploads/indexing/';
        if (!is_dir($upload_dir) && !mkdir($upload_dir, 0755, true)) {
            return ['ok' => false, 'error' => 'Could not create upload folder.'];
        }

        $ext = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
            return ['ok' => false, 'error' => 'Invalid image file extension.'];
        }

        $filename = 'partner_' . uniqid('', true) . '.' . $ext;
        $dest = $upload_dir . $filename;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
        }

        return ['ok' => true, 'path' => 'uploads/indexing/' . $filename];
    }
}

if (!function_exists('bjiks_delete_indexing_image_file')) {
    function bjiks_delete_indexing_image_file(?string $image_file): void
    {
        $file = trim((string) $image_file);
        if ($file === '') {
            return;
        }

        $file = str_replace('\\', '/', $file);
        $file = ltrim(preg_replace('#^(\.\./)+#', '', $file) ?? $file, '/');

        // Only delete uploaded partners, never static assets
        if (!str_starts_with($file, 'uploads/indexing/')) {
            return;
        }

        $path = bjiks_indexing_project_root() . '/' . $file;
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
