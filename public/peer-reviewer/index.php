<?php
require_once dirname(__DIR__, 2) . '/auth/includes/session-bootstrap.php';
bjiks_ensure_portal_session();
require_once dirname(__DIR__, 2) . '/auth/includes/url-helpers.php';

$webBase = bjiks_web_base_path();
if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'reviewer') {
    header('Location: frontend/dashboard/');
    exit;
}
header('Location: ' . $webBase . '/auth/frontend/login.php?redirect=' . rawurlencode('public/peer-reviewer/frontend/dashboard/'));
exit;