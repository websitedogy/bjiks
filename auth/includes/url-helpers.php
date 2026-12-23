<?php

if (!function_exists('bjiks_sanitize_portal_return_url')) {
    function bjiks_sanitize_portal_return_url(?string $path, string $default = '../frontend/login.php'): string
    {
        $path = trim((string) $path);
        if ($path === '' || preg_match('#^https?://#i', $path) || str_contains($path, "\0")) {
            return $default;
        }

        // Allow site-root absolute return paths: /public/pages/... or /bjiks/public/...
        if (str_starts_with($path, '/')) {
            $base = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
            if ($base !== '' && !str_starts_with($path, $base . '/') && $path !== $base) {
                return $default;
            }
            if (str_contains($path, '..')) {
                return $default;
            }
            return $path;
        }

        // Allow relative returns used by auth/public forms.
        return $path;
    }
}

if (!function_exists('bjiks_sanitize_reviewer_redirect')) {
    function bjiks_sanitize_reviewer_redirect(?string $path): string
    {
        $default = 'public/peer-reviewer/frontend/dashboard/';
        $path = trim((string) $path);
        if ($path === '' || preg_match('#^https?://#i', $path) || str_contains($path, '..')) {
            return $default;
        }
        $path = ltrim(str_replace('\\', '/', $path), '/');
        if (str_starts_with($path, 'public/peer-reviewer/')) {
            return $path;
        }
        // Legacy reviewer filenames → modular dashboard.
        $file = basename(strtok($path, '?') ?: '');
        $legacy = [
            'reviewer-dashboard.php',
            'reviewer-evaluation.php',
            'update-password.php',
            'reviewer.php',
            'my-reviews.php',
            'help-support.php',
        ];
        if (in_array($file, $legacy, true)) {
            return $default;
        }
        if (str_starts_with($path, 'public/pages/reviewer-portal')) {
            return $default;
        }
        return $default;
    }
}

if (!function_exists('bjiks_reviewer_login_page_with_next')) {
    function bjiks_reviewer_login_page_with_next(?string $next = null): string
    {
        $next = bjiks_sanitize_reviewer_redirect($next);
        return 'login.php?next=' . rawurlencode($next);
    }
}
