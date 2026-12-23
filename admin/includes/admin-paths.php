<?php
/**
 * Resolve admin frontend-relative bases from the current script path.
 */
if (!function_exists('bjiks_admin_init_bases')) {
    function bjiks_admin_init_bases(): void
    {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        // Depth under admin/frontend/ (works for /bjiks/... and domain-root /admin/...)
        // /admin/frontend/dashboard/index.php → depth 1
        // /admin/frontend/submissions/list/index.php → depth 2
        $depth = 1;
        if (preg_match('#/admin/frontend/(.+)/[^/]+\.php$#', $script, $m)) {
            $parts = array_values(array_filter(explode('/', $m[1])));
            $depth = max(1, count($parts));
        }

        $frontendUp = str_repeat('../', $depth);
        $includesUp = str_repeat('../', $depth + 1) . 'includes/';

        if (!isset($GLOBALS['admin_frontend_base'])) {
            $GLOBALS['admin_frontend_base'] = $frontendUp;
        }
        if (!isset($GLOBALS['admin_asset_base'])) {
            $GLOBALS['admin_asset_base'] = $includesUp;
        }
        if (!isset($GLOBALS['admin_backend_base'])) {
            $GLOBALS['admin_backend_base'] = $frontendUp . '../backend/';
        }

        $admin_frontend_base = &$GLOBALS['admin_frontend_base'];
        $admin_asset_base = &$GLOBALS['admin_asset_base'];
        $admin_backend_base = &$GLOBALS['admin_backend_base'];
    }
}

bjiks_admin_init_bases();
$admin_frontend_base = $GLOBALS['admin_frontend_base'];
$admin_asset_base = $GLOBALS['admin_asset_base'];
$admin_backend_base = $GLOBALS['admin_backend_base'];
