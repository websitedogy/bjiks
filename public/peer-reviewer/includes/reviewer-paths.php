<?php
require_once dirname(__DIR__, 3) . '/auth/includes/session-bootstrap.php';
if (!function_exists('bjiks_web_base_path')) {
    require_once dirname(__DIR__, 3) . '/auth/includes/url-helpers.php';
}

$webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
$frontend_base = '../';
$backend_base = '../../backend/';
$includes_asset_base = '../../includes/';
$reviewer_logout_href = $webBase . '/auth/backend/logout.php';
$reviewer_login_href = $webBase . '/auth/frontend/login.php';
$journal_home_href = ($webBase === '' ? '' : $webBase) . '/index.php';
$reviewer_dashboard_href = $webBase . '/public/peer-reviewer/frontend/dashboard/';