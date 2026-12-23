<?php

require_once __DIR__ . '/url-helpers.php';

if (!function_exists('bjiks_seo_ensure_schema')) {
    function bjiks_seo_ensure_schema($conn): void
    {
        // No-op fallback when schema tables are unavailable.
    }
}

if (!function_exists('bjiks_seo_page_path')) {
    /** Relative public path for a page_key (used to build bjiks.org canonicals). */
    function bjiks_seo_page_path(string $page_key): string
    {
        $map = [
            'index' => '/',
            'home' => '/',
            'about' => 'public/pages/about/',
            'editorial' => 'public/pages/editorial-board/',
            'guidelines' => 'public/pages/submission-guidelines/',
            'articles' => 'public/pages/published-articles/',
            'indexing' => 'public/pages/indexing/',
            'submit' => 'public/pages/submit-manuscript/',
            'reviewer' => 'public/pages/reviewer-portal/',
        ];
        return $map[$page_key] ?? '';
    }
}

if (!function_exists('bjiks_default_seo_payload')) {
    function bjiks_default_seo_payload(string $page_key): array
    {
        $defaults = [
            'index' => ['title' => 'BJIKS | Bharat Journal of Integrated Knowledge Systems', 'h1' => 'Bharat Journal of Integrated Knowledge Systems', 'desc' => 'Peer-reviewed open-access journal by RASA.'],
            'home' => ['title' => 'BJIKS | Bharat Journal of Integrated Knowledge Systems', 'h1' => 'Bharat Journal of Integrated Knowledge Systems', 'desc' => 'Peer-reviewed open-access journal by RASA.'],
            'about' => ['title' => 'About BJIKS', 'h1' => 'About BJIKS', 'desc' => 'About Bharat Journal of Integrated Knowledge Systems.'],
            'editorial' => ['title' => 'Editorial Board | BJIKS', 'h1' => 'Editorial Board', 'desc' => 'Meet the editorial leadership and board of BJIKS.'],
            'guidelines' => ['title' => 'Submission Guidelines | BJIKS', 'h1' => 'Submission Guidelines', 'desc' => 'Submission instructions and policy guidance for BJIKS.'],
            'articles' => ['title' => 'Published Articles | BJIKS', 'h1' => 'Published Articles', 'desc' => 'Explore current issues and published articles in BJIKS.'],
            'indexing' => ['title' => 'Indexing | BJIKS', 'h1' => 'Indexing & Discoverability', 'desc' => 'BJIKS indexing partners and discoverability services.'],
            'submit' => ['title' => 'Submit Manuscript | BJIKS', 'h1' => 'Submit Manuscript', 'desc' => 'Submit your research manuscript to BJIKS.'],
            'reviewer' => ['title' => 'Reviewer Portal | BJIKS', 'h1' => 'Reviewer Portal', 'desc' => 'Peer reviewer access for BJIKS manuscripts.'],
        ];

        $entry = $defaults[$page_key] ?? ['title' => 'BJIKS', 'h1' => 'BJIKS', 'desc' => 'Bharat Journal of Integrated Knowledge Systems'];
        $path = bjiks_seo_page_path($page_key);
        $canonical = $path === '' ? bjiks_site_base_url() . '/' : bjiks_normalize_public_url($path);

        return [
            'page_title' => $entry['title'],
            'meta_description' => $entry['desc'],
            'meta_keywords' => 'BJIKS, Integrated Knowledge Systems, Social Sciences',
            'h1_heading' => $entry['h1'],
            'canonical_url' => $canonical,
            'og_image' => bjiks_normalize_public_url('public/assets/images/logo.jpeg'),
            'og_type' => 'website',
            'twitter_card' => 'summary_large_image',
            'robots_index' => 'index',
        ];
    }
}

if (!function_exists('bjiks_load_page_seo')) {
    function bjiks_load_page_seo($conn, string $page_key): array
    {
        $fallback = bjiks_default_seo_payload($page_key);

        if (!$conn || !($conn instanceof mysqli)) {
            return $fallback;
        }

        try {
            $stmt = $conn->prepare('SELECT * FROM site_pages WHERE page_key = ? LIMIT 1');
            if (!$stmt) {
                return $fallback;
            }
            $stmt->bind_param('s', $page_key);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if (!$row) {
                return $fallback;
            }

            $canonical = trim((string) ($row['canonical_url'] ?? ''));
            if ($canonical === '') {
                $canonical = $fallback['canonical_url'];
            } else {
                $canonical = bjiks_normalize_public_url($canonical);
            }

            $og = trim((string) ($row['og_image'] ?? ''));
            if ($og === '') {
                $og = $fallback['og_image'];
            } else {
                $og = bjiks_normalize_public_url($og);
            }

            return [
                'page_title' => trim((string) ($row['page_title'] ?? '')) ?: $fallback['page_title'],
                'meta_description' => trim((string) ($row['meta_description'] ?? '')) ?: $fallback['meta_description'],
                'meta_keywords' => trim((string) ($row['secondary_keywords'] ?? $row['meta_keywords'] ?? '')) ?: $fallback['meta_keywords'],
                'focus_keyword' => trim((string) ($row['focus_keyword'] ?? '')),
                'secondary_keywords' => trim((string) ($row['secondary_keywords'] ?? '')),
                'h1_heading' => trim((string) ($row['h1_heading'] ?? '')) ?: $fallback['h1_heading'],
                'canonical_url' => $canonical,
                'og_image' => $og,
                'og_type' => 'website',
                'twitter_card' => 'summary_large_image',
                'robots_index' => (($row['robots_index'] ?? 'index') === 'noindex') ? 'noindex' : 'index',
            ];
        } catch (Throwable $e) {
            return $fallback;
        }
    }
}

if (!function_exists('bjiks_issue_to_seo')) {
    function bjiks_issue_to_seo(array $issue): array
    {
        $title = trim((string) ($issue['meta_title'] ?? ''));
        if ($title === '') {
            $title = trim((string) ($issue['title'] ?? 'Article')) . ' — BJIKS';
        }

        $desc = trim((string) ($issue['meta_description'] ?? ''));
        if ($desc === '') {
            $desc = trim((string) ($issue['excerpt'] ?? ''));
        }
        if ($desc === '') {
            $desc = mb_substr(strip_tags((string) ($issue['page_content'] ?? '')), 0, 160);
        }

        $canonical = trim((string) ($issue['canonical_url'] ?? ''));
        if ($canonical === '') {
            $id = (int) ($issue['id'] ?? 0);
            $code = '';
            if (function_exists('bjiks_article_public_id') && isset($GLOBALS['conn']) && $GLOBALS['conn'] instanceof mysqli && $id > 0) {
                $code = bjiks_article_public_id($GLOBALS['conn'], $issue);
            }
            if ($code === '' && $id > 0) {
                $code = (string) $id;
            }
            $canonical = $code !== ''
                ? 'article-view.php?' . rawurlencode($code)
                : 'public/pages/published-articles/';
        }

        $og = trim((string) ($issue['og_image'] ?? ''));
        if ($og === '') {
            $og = 'public/assets/images/logo.jpeg';
        }

        return [
            'page_title' => $title,
            'meta_description' => $desc,
            'meta_keywords' => trim((string) ($issue['meta_keywords'] ?? 'BJIKS, research article')),
            'h1_heading' => trim((string) ($issue['title'] ?? 'Article')),
            'canonical_url' => bjiks_normalize_public_url($canonical),
            'og_image' => bjiks_normalize_public_url($og),
            'og_type' => 'article',
            'twitter_card' => 'summary_large_image',
            'robots_index' => (($issue['robots_index'] ?? 'index') === 'noindex') ? 'noindex' : 'index',
        ];
    }
}

if (!function_exists('bjiks_inject_seo_into_html')) {
    function bjiks_inject_seo_into_html(string $html, array $seo): string
    {
        $title = htmlspecialchars((string) ($seo['page_title'] ?? 'BJIKS'), ENT_QUOTES, 'UTF-8');
        $desc = htmlspecialchars((string) ($seo['meta_description'] ?? ''), ENT_QUOTES, 'UTF-8');
        $keywords = htmlspecialchars((string) ($seo['meta_keywords'] ?? ''), ENT_QUOTES, 'UTF-8');
        $canonical = htmlspecialchars(bjiks_normalize_public_url((string) ($seo['canonical_url'] ?? '')), ENT_QUOTES, 'UTF-8');
        $ogImage = htmlspecialchars(bjiks_normalize_public_url((string) ($seo['og_image'] ?? 'public/assets/images/logo.jpeg')), ENT_QUOTES, 'UTF-8');
        $ogType = htmlspecialchars((string) ($seo['og_type'] ?? 'article'), ENT_QUOTES, 'UTF-8');
        $robots = (($seo['robots_index'] ?? 'index') === 'noindex') ? 'noindex, nofollow' : 'index, follow';

        $fragment = "<title>{$title}</title>\n"
            . "<meta name=\"description\" content=\"{$desc}\">\n"
            . "<meta name=\"keywords\" content=\"{$keywords}\">\n"
            . "<meta name=\"robots\" content=\"{$robots}\">\n"
            . ($canonical !== '' ? "<link rel=\"canonical\" href=\"{$canonical}\">\n" : '')
            . "<meta property=\"og:title\" content=\"{$title}\">\n"
            . "<meta property=\"og:description\" content=\"{$desc}\">\n"
            . "<meta property=\"og:type\" content=\"{$ogType}\">\n"
            . ($canonical !== '' ? "<meta property=\"og:url\" content=\"{$canonical}\">\n" : '')
            . ($ogImage !== '' ? "<meta property=\"og:image\" content=\"{$ogImage}\">\n" : '')
            . "<meta name=\"twitter:card\" content=\"summary_large_image\">\n"
            . "<meta name=\"twitter:title\" content=\"{$title}\">\n"
            . "<meta name=\"twitter:description\" content=\"{$desc}\">\n"
            . ($ogImage !== '' ? "<meta name=\"twitter:image\" content=\"{$ogImage}\">\n" : '');

        if (preg_match('/<head[^>]*>/i', $html)) {
            return preg_replace('/<head([^>]*)>/i', '<head$1>' . "\n" . $fragment, $html, 1) ?? $html;
        }

        return '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"/>'
            . $fragment
            . '</head><body>' . $html . '</body></html>';
    }
}
