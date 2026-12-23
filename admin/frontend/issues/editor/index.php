<?php
/**
 * BJIKS Admin Page Editor
 * Code editor for creating HTML pages with CSS and JS support
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/page-content-helpers.php';

$issue_id = isset($_GET['issue_id']) ? (int) $_GET['issue_id'] : 0;

if ($issue_id <= 0) {
    $_SESSION['error'] = 'No issue ID provided';
    header('Location: ../list/');
    exit;
}

$issue = null;
$editor_content = '';
try {
    $stmt = $conn->prepare('SELECT id, title, volume, issue, page_content FROM issues WHERE id = ?');
    $stmt->bind_param('i', $issue_id);
    $stmt->execute();
    $issue = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$issue) {
        $_SESSION['error'] = 'Issue not found';
        header('Location: ../list/');
        exit;
    }

    $editor_content = $issue['page_content'] ?? '';
} catch (Exception $e) {
    $_SESSION['error'] = 'Error loading issue: ' . $e->getMessage();
    header('Location: ../list/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $page_content = trim((string) ($_POST['page_content'] ?? ''));

        $stmt = $conn->prepare('UPDATE issues SET page_content = ? WHERE id = ?');
        $stmt->bind_param('si', $page_content, $issue_id);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success'] = 'Page content saved successfully!';
        header('Location: ./?issue_id=' . $issue_id);
        exit;
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error saving page content: ' . $e->getMessage();
    }
}

$upload_url = '../../../backend/issues/upload-image.php';
$preview_url = '../preview/?issue_id=' . $issue_id;
$export_url = '../../../backend/issues/export-pdf.php?issue_id=' . $issue_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Editor - <?php echo htmlspecialchars((string) $issue['title'], ENT_QUOTES, 'UTF-8'); ?> - BJIKS Admin</title>
    <?php include __DIR__ . '/../../../includes/favicon.php'; ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/monokai.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/page-editor.css">
</head>
<body>
    <?php include __DIR__ . '/../../../includes/navbar.php'; ?>

    <div class="admin-container">
        <?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

        <main class="main-content">

            <div class="content-header">
                <h1 class="content-title">
                    <i class="material-icons">code</i> Page Editor
                </h1>
                <?php if ($issue): ?>
                <div class="issue-info">
                    <strong>Article:</strong> <?php echo htmlspecialchars((string) $issue['title'], ENT_QUOTES, 'UTF-8'); ?>
                    &nbsp;·&nbsp;
                    <span style="color:var(--text-mid)">
                        Volume <?php echo htmlspecialchars((string) ($issue['volume'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?>,
                        Issue <?php echo htmlspecialchars((string) ($issue['issue'] ?? '—'), ENT_QUOTES, 'UTF-8'); ?>
                    </span>
                </div>
                <p style="margin-top:10px;font-size:13px;color:var(--text-mid);">
                    Use the <strong>Add Images</strong> tab to upload images and copy the path into your HTML code. All page content is edited in one place.
                </p>
                <?php endif; ?>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars((string) $_SESSION['success'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars((string) $_SESSION['error'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>

            <div class="editor-card">

                <div class="editor-topbar">
                    <div class="editor-topbar-title">
                        <i class="fas fa-file-code"></i> Page Content Editor
                    </div>
                    <div class="tab-group">
                        <button type="button" class="tab-btn active" onclick="switchTab('content', this)">
                            <i class="fas fa-code"></i> Content
                        </button>
                        <button type="button" class="tab-btn" onclick="switchTab('images', this)">
                            <i class="fas fa-image"></i> Add Images
                        </button>
                    </div>
                    <button type="button" class="preview-toggle-btn" onclick="openPreview()">
                        <i class="fas fa-external-link-alt"></i> Live Preview
                    </button>
                </div>

                <div class="template-row" id="template-row">
                    <span class="template-label">Templates</span>
                    <button type="button" class="tpl-btn" onclick="loadTemplate('basic')">
                        <i class="fas fa-file"></i> Basic HTML
                    </button>
                    <button type="button" class="tpl-btn" onclick="loadTemplate('article')">
                        <i class="fas fa-newspaper"></i> Article
                    </button>
                    <button type="button" class="tpl-btn" onclick="loadTemplate('landing')">
                        <i class="fas fa-home"></i> Landing Page
                    </button>
                </div>

                <div class="split-pane">
                    <div class="editor-side">

                        <div class="code-panel active" id="panel-content">
                            <div class="content-editor-wrap">
                                <div class="single-editor-shell">
                                    <textarea id="editor-content"><?php echo htmlspecialchars((string) $editor_content, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="code-panel" id="panel-images">
                            <div class="images-panel">
                                <div class="images-panel-head">
                                    <h3><i class="fas fa-image"></i> Add Images</h3>
                                    <p>Upload an image, copy the path, and paste it into your HTML. Example: <code>&lt;img src="PATH_HERE" alt="Description"&gt;</code></p>
                                </div>
                                <div class="image-upload-row">
                                    <input type="file" id="pageImageInput" accept="image/jpeg,image/png,image/webp,image/gif">
                                    <button type="button" class="btn btn-gold btn-sm" id="pageImageUploadBtn">
                                        <i class="fas fa-upload"></i> Upload Image
                                    </button>
                                    <span class="upload-status" id="pageImageStatus"></span>
                                </div>
                                <div class="image-list" id="pageImageList"></div>
                                <div class="images-empty" id="pageImagesEmpty">No images uploaded yet.</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="action-bar">
                    <form method="POST" id="save-form" style="display:inline;">
                        <input type="hidden" name="page_content" id="save-content">
                        <button type="submit" class="btn btn-navy" onclick="prepSave()">
                            <i class="fas fa-save"></i> Save Page
                        </button>
                    </form>

                    <a href="<?php echo htmlspecialchars($export_url, ENT_QUOTES, 'UTF-8'); ?>"
                       class="btn btn-pdf"
                       id="exportPdfBtn"
                       target="_blank"
                       title="Download the saved page content as PDF">
                        <i class="fas fa-file-pdf"></i> Export as PDF
                    </a>

                    <button type="button" class="btn btn-teal" onclick="openPreview()">
                        <i class="fas fa-eye"></i> Live Preview
                    </button>

                    <a href="../list/" class="btn btn-gray">
                        <i class="fas fa-arrow-left"></i> Back to Issues
                    </a>
                </div>
            </div>

        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/css/css.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/addon/edit/closetag.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/addon/edit/closebrackets.min.js"></script>
    <script>
    window.BJIKS_PAGE_EDITOR = {
        articleId: <?php echo (int) $issue_id; ?>,
        uploadUrl: <?php echo json_encode($upload_url, JSON_UNESCAPED_SLASHES); ?>,
        previewUrl: <?php echo json_encode($preview_url, JSON_UNESCAPED_SLASHES); ?>
    };
    </script>
    <script src="./assets/js/page-editor.js"></script>
</body>
</html>
