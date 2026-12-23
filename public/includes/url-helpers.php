<?php

if (!function_exists('bjiks_web_base_path')) {
    /**
     * Web URL prefix for this install.
     * - Local XAMPP: /bjiks  (script under /bjiks/...)
     * - Live public_html: '' (script under /auth, /public, /admin, /index.php, /article-view.php)
     * Optional .env override: WEB_BASE_PATH=/bjiks  or  WEB_BASE_PATH=  (empty = root)
     */
    function bjiks_web_base_path(): string
    {
        if (defined('BJIKS_WEB_BASE_PATH')) {
            return (string) BJIKS_WEB_BASE_PATH;
        }

        $envKey = 'WEB_BASE_PATH';
        $hasEnv = array_key_exists($envKey, $_ENV)
            || array_key_exists($envKey, $_SERVER)
            || (getenv($envKey) !== false);
        if ($hasEnv) {
            $raw = $_ENV[$envKey] ?? $_SERVER[$envKey] ?? getenv($envKey);
            $raw = trim(str_replace('\\', '/', (string) $raw));
            if ($raw === '' || $raw === '/') {
                return '';
            }
            return '/' . trim($raw, '/');
        }

        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        // /bjiks/auth/... → /bjiks | /auth/... → '' (domain root)
        if (preg_match('#^(.*?)/(?:auth|public|admin)(?:/|$)#', $script, $m)) {
            return rtrim($m[1], '/');
        }
        // Root scripts: /bjiks/article-view.php → /bjiks | /article-view.php → ''
        $dir = str_replace('\\', '/', dirname($script));
        if ($dir === '/' || $dir === '\\' || $dir === '.') {
            return '';
        }
        // Reject Windows filesystem-looking paths from CLI
        if (preg_match('#^[a-zA-Z]:#', $dir)) {
            return '';
        }
        return rtrim($dir, '/');
    }
}

if (!function_exists('bjiks_site_base_url')) {
    /**
     * Public site origin for SEO / canonical / Open Graph.
     * Always https://www.bjiks.org (never localhost), overridable via .env SITE_URL.
     */
    function bjiks_site_base_url(): string
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        $configured = '';
        if (function_exists('bjiks_env')) {
            $configured = trim(bjiks_env('SITE_URL', ''));
        }
        if ($configured === '') {
            $configured = trim((string) ($_ENV['SITE_URL'] ?? $_SERVER['SITE_URL'] ?? getenv('SITE_URL') ?: ''));
        }
        if ($configured === '' || preg_match('#localhost|127\.0\.0\.1#i', $configured)) {
            $configured = 'https://www.bjiks.org';
        }

        $configured = rtrim($configured, '/');
        $configured = preg_replace('#^https?://bjiks\.org$#i', 'https://www.bjiks.org', $configured) ?? $configured;
        $configured = preg_replace('#^http://www\.bjiks\.org#i', 'https://www.bjiks.org', $configured) ?? $configured;

        return $cached = $configured;
    }
}

if (!function_exists('bjiks_normalize_public_url')) {
    /**
     * Absolute https://www.bjiks.org/... URL for meta tags and public links.
     * Rewrites localhost / 127.0.0.1 / non-www bjiks.org.
     */
    function bjiks_normalize_public_url(string $url): string
    {
        $url = trim(str_replace('\\', '/', $url));
        if ($url === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $url)) {
            // localhost:8080/bjiks/... → https://www.bjiks.org/...
            $url = preg_replace(
                '#^https?://(?:localhost|127\.0\.0\.1)(?::\d+)?(?:/bjiks)?(?=/|$)#i',
                'https://www.bjiks.org',
                $url
            ) ?? $url;
            $url = preg_replace('#^https?://bjiks\.org(/|$)#i', 'https://www.bjiks.org$1', $url) ?? $url;
            $url = preg_replace('#^http://www\.bjiks\.org#i', 'https://www.bjiks.org', $url) ?? $url;
            return $url;
        }

        // Strip accidental local prefix
        $url = preg_replace('#^/?bjiks/#i', '', $url) ?? $url;

        return rtrim(bjiks_site_base_url(), '/') . '/' . ltrim($url, '/');
    }
}

