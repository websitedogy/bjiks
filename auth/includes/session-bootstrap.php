<?php

if (!function_exists('bjiks_web_base_path')) {
    /**
     * Web URL prefix for this install.
     * - Local XAMPP: /bjiks  (script under /bjiks/...)
     * - Live public_html: '' (script under /auth, /public, /admin, /index.php)
     * Optional .env override: WEB_BASE_PATH=/bjiks  or  WEB_BASE_PATH=  (empty = root)
     */
    function bjiks_web_base_path(): string
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }

        // Optional explicit override (supports empty = domain root)
        $envKey = 'WEB_BASE_PATH';
        $hasEnv = array_key_exists($envKey, $_ENV)
            || array_key_exists($envKey, $_SERVER)
            || (getenv($envKey) !== false);
        if ($hasEnv) {
            $raw = $_ENV[$envKey] ?? $_SERVER[$envKey] ?? getenv($envKey);
            $raw = trim(str_replace('\\', '/', (string) $raw));
            if ($raw === '' || $raw === '/') {
                return $cached = '';
            }
            return $cached = '/' . trim($raw, '/');
        }

        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        // /bjiks/auth/... → /bjiks | /auth/... → '' (domain root / public_html)
        if (preg_match('#^(.*?)/(?:auth|public|admin)(?:/|$)#', $script, $m)) {
            return $cached = rtrim($m[1], '/');
        }
        $dir = str_replace('\\', '/', dirname($script));
        return $cached = ($dir === '/' || $dir === '\\' || $dir === '.') ? '' : rtrim($dir, '/');
    }
}

if (!function_exists('bjiks_portal_session_cookie_path')) {
    function bjiks_portal_session_cookie_path(): string
    {
        $webBase = bjiks_web_base_path();
        return ($webBase === '') ? '/' : $webBase . '/';
    }
}

if (!defined('BJIKS_PORTAL_SESSION_NAME')) {
    define('BJIKS_PORTAL_SESSION_NAME', 'BJIKS_PORTAL');
}

if (!function_exists('bjiks_start_portal_session')) {
    function bjiks_start_portal_session(bool $force_new = false): void
    {
        $currentName = session_name();

        if (session_status() === PHP_SESSION_ACTIVE && $currentName !== BJIKS_PORTAL_SESSION_NAME) {
            session_write_close();
        }

        if ($force_new && session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
        }

        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        if (session_status() !== PHP_SESSION_NONE) {
            @session_write_close();
        }

        session_name(BJIKS_PORTAL_SESSION_NAME);

        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['HTTP_HOST']) && str_contains(strtolower((string) $_SERVER['HTTP_HOST']), 'bjiks.org'));

        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => bjiks_portal_session_cookie_path(),
            'secure'   => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        session_start();
    }
}

if (!function_exists('bjiks_ensure_portal_session')) {
    function bjiks_ensure_portal_session(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE && session_name() === BJIKS_PORTAL_SESSION_NAME) {
            return;
        }
        bjiks_start_portal_session(false);
    }
}
