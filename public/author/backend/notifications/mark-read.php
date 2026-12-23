<?php
require_once dirname(__DIR__, 2) . '/includes/author-auth.php';
require_once dirname(__DIR__, 2) . '/includes/author-notifications.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

$raw = file_get_contents('php://input');
$payload = json_decode($raw ?: '', true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$keys = $payload['keys'] ?? [];
if (!is_array($keys)) {
    $keys = [];
}

$keys = array_values(array_filter(array_map(static function ($k) {
    return trim((string) $k);
}, $keys)));

if ($keys === []) {
    echo json_encode(['success' => true, 'unread' => 0, 'marked' => 0]);
    exit;
}

bjiks_mark_notification_keys_seen($keys);

echo json_encode([
    'success' => true,
    'marked' => count($keys),
    'unread' => 0,
]);
