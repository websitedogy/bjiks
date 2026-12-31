<?php
/**
 * BJIKS Admin Page Preview
 * Displays live preview of page content in separate window
 */

require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/page-content-helpers.php';
require_once dirname(__DIR__, 4) . '/public/includes/article-metrics-helpers.php';

// Get issue ID from URL
$issue_id = $_GET['issue_id'] ?? null;

if (!$issue_id) {
    echo '<!DOCTYPE html>
<html><head><title>Error</title><link rel="stylesheet" href="./assets/css/preview-page.css">
</head><body>
    <h1>Error: No issue ID provided</h1>
    <p><a href="javascript:window.close()">Close this window</a></p>
</body></html>';
    exit;
}

// Get issue data
$issue = null;
try {
    $stmt = $conn->prepare("
        SELECT id, title, page_content,
               (status = 'archived' OR (status = 'published' AND published_at <= NOW())) AS is_public
        FROM issues
        WHERE id = ?
    ");
    $stmt->execute([$issue_id]);
    $result = $stmt->get_result();
    $issue = $result->fetch_assoc();
    
    if (!$issue) {
        echo '<!DOCTYPE html>
<html><head><title>Error</title><link rel="stylesheet" href="./assets/css/preview-page.css">
</head><body>
    <h1>Error: Issue not found</h1>
    <p><a href="javascript:window.close()">Close this window</a></p>
</body></html>';
        exit;
    }
} catch (Exception $e) {
    echo '<!DOCTYPE html>
<html><head><title>Error</title><link rel="stylesheet" href="./assets/css/preview-page.css">
</head><body>
    <h1>Error: Database error</h1>
    <p>' . htmlspecialchars($e->getMessage()) . '</p>
    <p><a href="javascript:window.close()">Close this window</a></p>
</body></html>';
    exit;
}

$page_content = $issue['page_content'] ?? '';

// If no content, show simple message
if (empty($page_content) || trim($page_content) === '') {
    echo '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Content - Preview</title>
    

<link rel="stylesheet" href="./assets/css/preview-page.css">
</head>
<body>
    <div class="container">
        <h1>No Content Available</h1>
        <p>This issue doesn\'t have any page content yet. Please add content using the page editor.</p>
        <p><a href="javascript:window.close()">Close Preview</a></p>
    </div>
</body>
</html>';
    exit;
}

// Output the HTML content directly
$page_content = bjiks_inject_page_content_base($page_content);
if (!empty($issue['is_public'])) {
    $page_content = bjiks_inject_article_metrics($page_content, (int) $issue['id']);
}
echo $page_content;
?>
