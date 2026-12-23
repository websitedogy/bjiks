<?php
/**
 * BJIKS Export PDF
 * File location : public_html/admin/../../backend/issues/export-pdf.php
 * Dompdf location: public_html/vendor/dompdf/dompdf/autoload.inc.php
 */

session_start();

// ── Auth check ────────────────────────────────────────────────
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    die('Access denied.');
}

// ── Load Dompdf (manual install — shared hosting) ─────────────
// From: public_html/admin/  →  go up one level  →  public_html/vendor/dompdf/dompdf/
$autoload = dirname(__DIR__, 3) . '/vendor/dompdf/dompdf/autoload.inc.php';

if (!file_exists($autoload)) {
    die('
        <h2 style="font-family:sans-serif;color:#c0392b;">Dompdf not found.</h2>
        <p style="font-family:sans-serif;">
            Expected path: <code style="background:#eee;padding:4px 8px;border-radius:4px;">
            public_html/vendor/dompdf/dompdf/autoload.inc.php
            </code>
        </p>
    ');
}

require_once $autoload;

use Dompdf\Dompdf;
use Dompdf\Options;

// ── DB ────────────────────────────────────────────────────────
require_once __DIR__ . '/../../includes/db.php';

// ── Get issue ─────────────────────────────────────────────────
$issue_id = isset($_GET['issue_id']) ? (int)$_GET['issue_id'] : 0;

if (!$issue_id) {
    die('No issue ID provided.');
}

try {
    $stmt = $conn->prepare("SELECT id, title, page_content FROM issues WHERE id = ?");
    $stmt->execute([$issue_id]);
    $result = $stmt->get_result();
    $issue  = $result->fetch_assoc();
} catch (Exception $e) {
    die('Database error: ' . htmlspecialchars($e->getMessage()));
}

if (!$issue) {
    die('Issue not found.');
}

if (empty(trim($issue['page_content']))) {
    die('This issue has no page content to export. Please add content in the Page Editor first.');
}

// ── Build the HTML to render ──────────────────────────────────
$saved_html = $issue['page_content'];

$is_full_document = stripos($saved_html, '<html') !== false;

if ($is_full_document) {
    $html_to_render = $saved_html;
} else {
    $html_to_render = '<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; color: #222; margin: 30px; }
  h1,h2,h3 { color: #002147; }
  a { color: #002147; text-decoration: none; }
  table { width: 100%; border-collapse: collapse; }
  th, td { border: 1px solid #ccc; padding: 6px 10px; }
</style>
</head>
<body>' . $saved_html . '</body>
</html>';
}

// ── Dompdf configuration ──────────────────────────────────────
$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', false);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html_to_render);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// ── Safe filename ─────────────────────────────────────────────
$safe_title = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $issue['title']);
$safe_title = substr($safe_title, 0, 60);
$filename   = 'BJIKS_' . $safe_title . '_' . date('Ymd') . '.pdf';

// ── Stream to browser ─────────────────────────────────────────
$dompdf->stream($filename, [
    'Attachment' => true,
]);
exit;