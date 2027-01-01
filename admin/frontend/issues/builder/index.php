<?php
/**
 * BJIKS Admin Manual Article Page Builder
 * No-code structured form builder that generates the exact BJIKS article-view.php HTML/CSS.
 */

session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../../login/');
    exit;
}

require_once __DIR__ . '/../../../includes/db.php';
require_once __DIR__ . '/../../../includes/page-content-helpers.php';
require_once dirname(__DIR__, 4) . '/public/includes/article-id-helpers.php';
require_once dirname(__DIR__, 4) . '/public/includes/issue-helpers.php';

bjiks_ensure_issue_status_schema($conn);

$issue_id = isset($_GET['issue_id']) ? (int) $_GET['issue_id'] : 0;

if ($issue_id <= 0) {
    $_SESSION['error'] = 'No issue ID provided';
    header('Location: ../list/');
    exit;
}

$issue = null;
try {
    $stmt = $conn->prepare('SELECT * FROM issues WHERE id = ?');
    $stmt->bind_param('i', $issue_id);
    $stmt->execute();
    $issue = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$issue) {
        $_SESSION['error'] = 'Issue not found';
        header('Location: ../list/');
        exit;
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Error loading issue: ' . $e->getMessage();
    header('Location: ../list/');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $page_content = trim((string) ($_POST['page_content'] ?? ''));
        $save_action = trim((string) ($_POST['save_action'] ?? ''));
        $requested_status = trim((string) ($_POST['status'] ?? 'draft'));
        if (!in_array($requested_status, ['draft', 'published', 'scheduled'], true)) {
            throw new InvalidArgumentException('Choose a valid publication status.');
        }

        $existing_status = (string) ($issue['status'] ?? 'draft');
        $existing_published_at = $issue['published_at'] ?? null;
        $published_at = $existing_published_at;

        if ($save_action === 'publish_now') {
            $status = 'published';
            $now_result = $conn->query("SELECT DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s') AS db_now");
            $published_at = (string) ($now_result->fetch_assoc()['db_now'] ?? '');
            if ($published_at === '') {
                throw new RuntimeException('Could not determine the publication time.');
            }
        } elseif ($save_action === 'save_changes') {
            if ($existing_status === 'draft') {
                $status = 'draft';
                $published_at = null;
            } elseif (in_array($existing_status, ['scheduled', 'published', 'archived'], true)) {
                $status = $existing_status;
            } else {
                throw new InvalidArgumentException('This article is not available for content-only saving.');
            }
        } elseif ($save_action === 'reschedule' || $requested_status === 'scheduled') {
            $scheduled_input = trim((string) ($_POST['scheduled_at_utc'] ?? ''));
            $scheduled_at = DateTime::createFromFormat('!Y-m-d\TH:i:s', $scheduled_input, new DateTimeZone('UTC'));
            $date_errors = DateTime::getLastErrors();
            if (
                !$scheduled_at
                || ($date_errors !== false && ($date_errors['warning_count'] > 0 || $date_errors['error_count'] > 0))
                || $scheduled_at->format('Y-m-d\TH:i:s') !== $scheduled_input
            ) {
                throw new InvalidArgumentException('Enter a valid scheduled publication date and time.');
            }

            $scheduled_utc = $scheduled_at->format('Y-m-d H:i:s');
            $stmt = $conn->prepare("
                SELECT DATE_FORMAT(CONVERT_TZ(?, '+00:00', @@session.time_zone), '%Y-%m-%d %H:%i:%s') AS scheduled_at,
                       ? > UTC_TIMESTAMP() AS is_future
            ");
            $stmt->bind_param('ss', $scheduled_utc, $scheduled_utc);
            $stmt->execute();
            $schedule_check = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            $published_at = (string) ($schedule_check['scheduled_at'] ?? '');
            if ($published_at === '' || (int) ($schedule_check['is_future'] ?? 0) !== 1) {
                throw new InvalidArgumentException('Scheduled publication time must be in the future.');
            }
            $status = 'scheduled';
        } elseif ($requested_status === 'published') {
            $status = 'published';
            $now_result = $conn->query("SELECT DATE_FORMAT(NOW(), '%Y-%m-%d %H:%i:%s') AS db_now");
            $published_at = (string) ($now_result->fetch_assoc()['db_now'] ?? '');
            if (
                $existing_status === 'published'
                && $existing_published_at !== null
                && (string) $existing_published_at <= $published_at
            ) {
                $published_at = (string) $existing_published_at;
            }
        } else {
            $status = 'draft';
            $published_at = null;
        }

        $stmt = $conn->prepare('UPDATE issues SET page_content = ?, status = ?, published_at = ? WHERE id = ?');
        $stmt->bind_param('sssi', $page_content, $status, $published_at, $issue_id);
        $stmt->execute();
        $stmt->close();

        if ($status === 'published') {
            bjiks_sync_archived_issues($conn);
        }

        $_SESSION['success'] = $save_action === 'publish_now'
            ? 'Scheduled article published successfully!'
            : ($save_action === 'save_changes'
            ? 'Article changes saved successfully!'
            : ($save_action === 'reschedule' || $requested_status === 'scheduled'
            ? 'Article page saved and scheduled successfully!'
            : ($requested_status === 'published'
                ? 'Article page saved and published successfully!'
                : 'Article page saved as draft successfully!')));
        header('Location: ./?issue_id=' . $issue_id);
        exit;
    } catch (Exception $e) {
        $_SESSION['error'] = 'Error saving page content: ' . $e->getMessage();
    }
}

$existing_html = (string) ($issue['page_content'] ?? '');
$saved_builder_data = null;
$has_custom_html = false;

if (trim($existing_html) !== '') {
    if (preg_match('/<script[^>]*id=["\']bjiks-builder-data["\'][^>]*>(.*?)<\/script>/is', $existing_html, $m)) {
        $decoded = json_decode(html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8'), true);
        if (is_array($decoded)) {
            $saved_builder_data = $decoded;
        }
    }
    if ($saved_builder_data === null) {
        $has_custom_html = true;
    }
}

$public_code = bjiks_article_public_id($conn, $issue);
$vol = (string) ($issue['volume'] ?? '1');
$iss = (string) ($issue['issue'] ?? '1');
$doi_suffix = trim((string) ($issue['doi_suffix'] ?? ''));
if ($doi_suffix !== '') {
    $clean_suffix = ltrim($doi_suffix, '.');
    if (stripos($clean_suffix, '10.67511/') === 0) {
        $default_doi = $clean_suffix;
    } elseif (stripos($clean_suffix, 'bjiks.') === 0) {
        $default_doi = '10.67511/' . $clean_suffix;
    } else {
        $default_doi = '10.67511/bjiks.' . $clean_suffix;
    }
} else {
    $default_doi = '10.67511/bjiks.v' . (int) $vol . 'i' . (int) $iss . '.' . $public_code;
}

$pdf_file = trim((string) ($issue['pdf_file'] ?? ''));
$default_pdf_url = '';
if ($pdf_file !== '') {
    $clean_pdf = ltrim(str_replace('\\', '/', $pdf_file), '/');
    if (strpos($clean_pdf, 'uploads/pdfs/') !== 0) {
        $clean_pdf = 'uploads/pdfs/' . $clean_pdf;
    }
    $default_pdf_url = $clean_pdf;
}

$pub_date_raw = trim((string) ($issue['published_at'] ?? $issue['created_at'] ?? ''));
$pub_ts = $pub_date_raw !== '' ? strtotime($pub_date_raw) : time();
if ($pub_ts === false) {
    $pub_ts = time();
}

$defaults = [
    'public_code' => $public_code,
    'title' => (string) ($issue['title'] ?? ''),
    'volume' => $vol,
    'issue' => $iss,
    'month_range' => 'January - March',
    'year' => date('Y', $pub_ts),
    'doi' => $default_doi,
    'article_class' => 'Research',
    'first_page' => '',
    'last_page' => '',
    'pub_date_iso' => date('Y/m/d', $pub_ts),
    'authors' => [
        [
            'name' => (string) ($issue['author_name'] ?? ''),
            'citation_name' => '',
            'orcid_url' => '',
            'affiliation' => '',
            'sup' => '',
        ],
    ],
    'editors' => [
        [
            'name' => '',
            'university' => '',
            'scholar_url' => '',
        ],
    ],
    'reviewers' => [
        [
            'name' => '',
            'university' => '',
            'scholar_url' => '',
        ],
    ],
    'corresponding_email' => '',
    'date_received' => '',
    'date_revised' => '',
    'date_accepted' => '',
    'date_published' => date('F d, Y', $pub_ts),
    'pdf_url' => $default_pdf_url,
    'abstract' => (string) ($issue['excerpt'] ?? ''),
    'keywords' => (string) ($issue['meta_keywords'] ?? ''),
    'body_mode' => 'sections',
    'sections' => [
        [
            'heading' => '1. Introduction',
            'anchor' => 'introduction',
            'mode' => 'text',
            'content' => '',
        ],
    ],
    'raw_body_html' => '',
    'conflict_of_interest' => 'The authors declare that the research was conducted in the absence of any commercial or financial relationships that could be construed as a potential conflict of interest.',
    'funding_statement' => 'This research received no specific grant or financial assistance from any funding agency in the public, commercial, or not-for-profit sectors. The study was conducted as an independent scholarly endeavor.',
    'acknowledgement' => '',
    'authors_contribution' => '',
    'ai_declaration' => '',
    'ethical_statement' => '',
    'references_mode' => 'rich',
    'references_rich' => '',
    'references_lines' => '',
    'references_html' => '',
    'apa_citation' => '',
    'copyright_year' => date('Y', $pub_ts),
];

$initial_data = $saved_builder_data ? array_merge($defaults, $saved_builder_data) : $defaults;
$issue_status = (string) ($issue['status'] ?? 'draft');
$is_draft_article = $issue_status === 'draft';
$upload_url = '../../../backend/issues/upload-image.php';
$preview_url = '../preview/?issue_id=' . $issue_id;
$editor_url = '../editor/?issue_id=' . $issue_id;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual Page Builder - <?php echo htmlspecialchars((string) $issue['title'], ENT_QUOTES, 'UTF-8'); ?> - BJIKS Admin</title>
    <?php include __DIR__ . '/../../../includes/favicon.php'; ?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/page-builder.css?v=20261228">
</head>
<body>
    <?php include __DIR__ . '/../../../includes/navbar.php'; ?>

    <div class="admin-container">
        <?php include __DIR__ . '/../../../includes/sidebar.php'; ?>

        <main class="main-content">

            <div class="content-header">
                <div class="header-top-row">
                    <div>
                        <h1 class="content-title">
                            <i class="material-icons">tune</i> Manual Article Page Builder
                        </h1>
                        <div class="issue-info">
                            <strong>Article:</strong> <?php echo htmlspecialchars((string) $issue['title'], ENT_QUOTES, 'UTF-8'); ?>
                            &nbsp;·&nbsp;
                            <span style="color:var(--text-mid)">
                                Volume <?php echo htmlspecialchars($vol, ENT_QUOTES, 'UTF-8'); ?>,
                                Issue <?php echo htmlspecialchars($iss, ENT_QUOTES, 'UTF-8'); ?>
                                (Code: <code>?<?php echo htmlspecialchars($public_code, ENT_QUOTES, 'UTF-8'); ?></code>)
                            </span>
                        </div>
                    </div>
                    <div class="header-actions">
                        <a href="<?php echo htmlspecialchars($editor_url, ENT_QUOTES, 'UTF-8'); ?>" class="btn btn-secondary">
                            <i class="fas fa-code"></i> Code Editor
                        </a>
                        <button type="button" class="btn btn-info" onclick="openPreview()">
                            <i class="fas fa-external-link-alt"></i> Live Preview
                        </button>
                    </div>
                </div>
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
            <?php if ($has_custom_html): ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    This article currently has custom HTML saved from the Code Editor. Publishing or scheduling from this Manual Builder will replace the HTML with the structured template below.
                </div>
            <?php endif; ?>

            <form method="POST" id="builderForm" onsubmit="return prepBuilderSave();">
                <input type="hidden" name="page_content" id="generated-page-content">

                <!-- 1. Banner & Publication Info -->
                <section class="builder-card">
                    <div class="card-header">
                        <h2><i class="fas fa-heading"></i> 1. Banner &amp; Publication Details</h2>
                        <span class="card-hint">Top navy banner, meta strip &amp; Google Scholar indexing tags</span>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="f-title">Article Title <span class="req">*</span></label>
                            <input type="text" id="f-title" class="form-control" required>
                        </div>

                        <div class="grid-4">
                            <div class="form-group">
                                <label for="f-volume">Volume No</label>
                                <input type="text" id="f-volume" class="form-control" placeholder="1">
                            </div>
                            <div class="form-group">
                                <label for="f-issue">Issue No</label>
                                <input type="text" id="f-issue" class="form-control" placeholder="1">
                            </div>
                            <div class="form-group">
                                <label for="f-month-range">Month Range</label>
                                <input type="text" id="f-month-range" class="form-control" placeholder="January - March">
                            </div>
                            <div class="form-group">
                                <label for="f-year">Year</label>
                                <input type="text" id="f-year" class="form-control" placeholder="2026">
                            </div>
                        </div>

                        <div class="grid-4">
                            <div class="form-group">
                                <label for="f-doi">DOI</label>
                                <input type="text" id="f-doi" class="form-control" placeholder="10.67511/bjiks.v1i1.1106">
                            </div>
                            <div class="form-group">
                                <label for="f-article-class">Article Class</label>
                                <input type="text" id="f-article-class" class="form-control" placeholder="Research">
                            </div>
                            <div class="form-group">
                                <label for="f-first-page">First Page (Scholar)</label>
                                <input type="text" id="f-first-page" class="form-control" placeholder="47">
                            </div>
                            <div class="form-group">
                                <label for="f-last-page">Last Page (Scholar)</label>
                                <input type="text" id="f-last-page" class="form-control" placeholder="55">
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="f-public-code">Public Article Code (URL &amp; Metrics ID)</label>
                                <input type="text" id="f-public-code" class="form-control" placeholder="1106">
                            </div>
                            <div class="form-group">
                                <label for="f-pub-date-iso">Scholar Publication Date (YYYY/MM/DD)</label>
                                <input type="text" id="f-pub-date-iso" class="form-control" placeholder="2026/03/30">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 2. Authors & Affiliations -->
                <section class="builder-card">
                    <div class="card-header">
                        <h2><i class="fas fa-user-graduate"></i> 2. Authors &amp; Affiliations</h2>
                        <button type="button" class="btn btn-sm btn-gold" onclick="addAuthorRow()">
                            <i class="fas fa-plus"></i> Add Author
                        </button>
                    </div>
                    <div class="card-body">
                        <div id="authors-list" class="repeater-list"></div>
                    </div>
                </section>

                <!-- 3. Left Sidebar Details -->
                <section class="builder-card">
                    <div class="card-header">
                        <h2><i class="fas fa-columns"></i> 3. Left Sidebar (Editors, Reviewers, Dates &amp; PDF)</h2>
                        <span class="card-hint">Shown in the left column next to the article</span>
                    </div>
                    <div class="card-body">
                        <div class="sub-block">
                            <div class="sub-block-header">
                                <h3>Edited By</h3>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="addPersonRow('editors')">
                                    <i class="fas fa-plus"></i> Add Editor
                                </button>
                            </div>
                            <div id="editors-list" class="repeater-list"></div>
                        </div>

                        <div class="sub-block">
                            <div class="sub-block-header">
                                <h3>Reviewed By</h3>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="addPersonRow('reviewers')">
                                    <i class="fas fa-plus"></i> Add Reviewer
                                </button>
                            </div>
                            <div id="reviewers-list" class="repeater-list"></div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <label for="f-corresponding-email">Corresponding Author Email</label>
                                <input type="email" id="f-corresponding-email" class="form-control" placeholder="author@example.com">
                            </div>
                            <div class="form-group">
                                <label for="builderPdfInput">Full Article PDF</label>
                                <div class="upload-inline">
                                    <input type="file" id="builderPdfInput" accept="application/pdf,.pdf">
                                    <button type="button" class="btn btn-sm btn-primary" id="builderPdfUploadBtn">
                                        <i class="fas fa-upload"></i> Upload PDF
                                    </button>
                                </div>
                                <input type="hidden" id="f-pdf-url">
                                <div id="builderPdfStatus" class="upload-status" role="status" aria-live="polite"></div>
                            </div>
                        </div>

                        <div class="grid-4">
                            <div class="form-group">
                                <label for="f-date-received">Received Date</label>
                                <input type="text" id="f-date-received" class="form-control" placeholder="Jan 15, 2026">
                            </div>
                            <div class="form-group">
                                <label for="f-date-revised">Revised Date</label>
                                <input type="text" id="f-date-revised" class="form-control" placeholder="Feb 10, 2026">
                            </div>
                            <div class="form-group">
                                <label for="f-date-accepted">Accepted Date</label>
                                <input type="text" id="f-date-accepted" class="form-control" placeholder="March 05, 2026">
                            </div>
                            <div class="form-group">
                                <label for="f-date-published">Published Date</label>
                                <input type="text" id="f-date-published" class="form-control" placeholder="March 30, 2026">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 4. Abstract & Keywords -->
                <section class="builder-card">
                    <div class="card-header">
                        <h2><i class="fas fa-align-left"></i> 4. Abstract &amp; Keywords</h2>
                        <span class="card-hint">Self-hosted rich text editor</span>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Abstract</label>
                            <div id="abstract-rich-host"></div>
                        </div>
                        <div class="form-group">
                            <label for="f-keywords">Keywords</label>
                            <input type="hidden" id="f-keywords">
                            <div id="keyword-editor" class="keyword-editor" role="group" aria-label="Keywords">
                                <input type="text" id="f-keyword-entry" class="keyword-entry" placeholder="e.g. distributed systems, consensus" autocomplete="off">
                            </div>
                        </div>
                    </div>
                </section>

                <!-- 5. Main Article Content -->
                <section class="builder-card">
                    <div class="card-header">
                        <h2><i class="fas fa-file-alt"></i> 5. Main Article Content</h2>
                        <div class="mode-switch">
                            <button type="button" class="mode-btn active" data-body-mode="sections" onclick="setBodyMode('sections', this)">
                                <i class="fas fa-list-ol"></i> Manual Sections (Rich Editor)
                            </button>
                            <button type="button" class="mode-btn" data-body-mode="html" onclick="setBodyMode('html', this)">
                                <i class="fas fa-code"></i> Paste Body HTML (Long Content)
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="body-mode-sections">
                            <p class="helper-note">
                                Add section titles and rich content. Section titles are optional for sub-sections and sub-sub-sections. Use <strong>Add Sub-section</strong> and <strong>Add Sub-sub-section</strong> to build a hierarchy inside any section.
                            </p>
                            <div id="sections-list" class="repeater-list"></div>
                            <button type="button" class="btn btn-gold" onclick="addSectionRow()">
                                <i class="fas fa-plus"></i> Add New Section
                            </button>
                        </div>

                        <div id="body-mode-html" style="display:none;">
                            <p class="helper-note">
                                Paste only the article body HTML (e.g. <code>&lt;section id="introduction"&gt;...&lt;/section&gt;</code>). Header, banner, sidebar, styles, abstract, references, and citation box are automatically wrapped around it.
                            </p>
                            <div class="form-group">
                                <label for="f-raw-body-html">Body HTML Content</label>
                                <textarea id="f-raw-body-html" class="form-control code-textarea" rows="16" placeholder="<section id=&quot;introduction&quot;>&#10;    <h2>1. Introduction</h2>&#10;    <p>...</p>&#10;</section>"></textarea>
                            </div>
                        </div>

                        <!-- Quick Image Uploader -->
                        <div class="image-helper-box">
                            <div class="image-helper-head">
                                <strong><i class="fas fa-image"></i> Article Images Helper</strong>
                                <div class="upload-inline">
                                    <input type="file" id="builderImageInput" accept="image/png,image/jpeg,image/webp,image/gif,image/bmp">
                                    <button type="button" class="btn btn-sm btn-primary" id="builderImageUploadBtn">
                                        <i class="fas fa-upload"></i> Upload Image
                                    </button>
                                </div>
                            </div>
                            <div id="builderImageStatus" class="upload-status"></div>
                            <div id="builderImageList" class="image-chip-list"></div>
                        </div>
                    </div>
                </section>

                <!-- 6. Back Matter, References & Citation -->
                <section class="builder-card">
                    <div class="card-header">
                        <h2><i class="fas fa-book"></i> 6. Statements, References &amp; Citation</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="f-conflict">Conflict of Interest</label>
                                <textarea id="f-conflict" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="f-funding">Funding Statement</label>
                                <textarea id="f-funding" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="f-acknowledgement">Acknowledgement (optional)</label>
                                <textarea id="f-acknowledgement" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="f-contribution">Authors' Contribution (optional)</label>
                                <textarea id="f-contribution" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="grid-2">
                            <div class="form-group">
                                <label for="f-ai-declaration">AI Declaration (optional)</label>
                                <textarea id="f-ai-declaration" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label for="f-ethical-statement">Ethical Statement (optional)</label>
                                <textarea id="f-ethical-statement" class="form-control" rows="3"></textarea>
                            </div>
                        </div>

                        <div class="sub-block">
                            <div class="sub-block-header">
                                <h3>References</h3>
                                <div class="mode-switch">
                                    <button type="button" class="mode-btn active" data-ref-mode="rich" onclick="setReferencesMode('rich', this)">
                                        Rich Editor
                                    </button>
                                    <button type="button" class="mode-btn" data-ref-mode="lines" onclick="setReferencesMode('lines', this)">
                                        One Per Line
                                    </button>
                                    <button type="button" class="mode-btn" data-ref-mode="html" onclick="setReferencesMode('html', this)">
                                        Raw HTML
                                    </button>
                                </div>
                            </div>
                            <div id="ref-mode-rich">
                                <p class="helper-note">Format references neatly with Italic book/journal titles and links. Each paragraph becomes one reference item.</p>
                                <div id="references-rich-host"></div>
                            </div>
                            <div id="ref-mode-lines" style="display:none;">
                                <p class="helper-note">Enter one reference per line. Optional anchor ID format: <code>Aloysius1997|Aloysius, G. (1997). ...</code></p>
                                <textarea id="f-references-lines" class="form-control" rows="7" placeholder="Aloysius, G. (1997). Nationalism without a nation in India. Oxford University Press."></textarea>
                            </div>
                            <div id="ref-mode-html" style="display:none;">
                                <textarea id="f-references-html" class="form-control code-textarea" rows="7" placeholder="<p id=&quot;Aloysius1997&quot;>Aloysius, G. (1997). <em>Nationalism without a nation in India</em>. Oxford University Press.</p>"></textarea>
                            </div>
                        </div>

                        <div class="grid-2">
                            <div class="form-group">
                                <div class="label-with-action">
                                    <label for="f-apa">How to Cite (APA)</label>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="autoGenerateApa()">
                                        <i class="fas fa-magic"></i> Auto-Fill APA
                                    </button>
                                </div>
                                <textarea id="f-apa" class="form-control" rows="3" placeholder="Author, A. (2026). Title..."></textarea>
                            </div>
                            <div class="form-group">
                                <label for="f-copyright-year">Copyright Year</label>
                                <input type="text" id="f-copyright-year" class="form-control" placeholder="2026">
                            </div>
                        </div>
                    </div>
                </section>

                <div class="sticky-save-bar">
                    <a href="../list/" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Issues
                    </a>
                    <div class="save-bar-right">
                        <span id="builderAutosaveStatus" role="status" aria-live="polite" style="font-size:13px;color:#526174;">
                            All changes saved
                        </span>
                        <button type="button" class="btn btn-info" onclick="openPreview()">
                            <i class="fas fa-external-link-alt"></i> Live Preview
                        </button>
                        <input type="hidden" name="save_action" id="builderSaveAction" value="save_changes">
                        <button type="submit" class="btn btn-success" id="builderManualSaveButton">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <?php if ($is_draft_article): ?>
                            <select id="builderPublicationStatus" name="status" class="builder-publication-dropdown" aria-label="Publish action">
                                <option value="published" selected>Publish Now</option>
                                <option value="scheduled">Schedule</option>
                            </select>
                        <?php else: ?>
                            <?php if ($issue_status === 'scheduled' || $issue_status === 'published'): ?>
                                <?php if ($issue_status === 'scheduled'): ?>
                                    <button type="button" class="btn btn-success" id="builderPublishNowButton">
                                        <i class="fas fa-paper-plane"></i> Publish Now
                                    </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-secondary" id="builderRescheduleButton">
                                    <i class="fas fa-calendar-alt"></i> Reschedule
                                </button>
                            <?php endif; ?>
                        <?php endif; ?>
                        <input type="hidden" name="scheduled_at_utc" id="builderScheduledAtUtc">
                    </div>
                </div>
            </form>

            <div class="publication-modal-backdrop" id="schedulePublicationModal" aria-hidden="true">
                <div class="publication-modal" role="dialog" aria-modal="true" aria-labelledby="scheduleModalTitle">
                    <div class="publication-modal-header">
                        <h3 id="scheduleModalTitle">Schedule Publication</h3>
                        <button type="button" class="publication-modal-close" id="scheduleModalClose" aria-label="Close">&times;</button>
                    </div>
                    <div class="publication-modal-body">
                        <label for="builderScheduledAt">Publish Date &amp; Time</label>
                        <input type="datetime-local" id="builderScheduledAt" class="form-control"
                               data-scheduled-value="<?php echo htmlspecialchars((string) ($issue['published_at'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                        <small>Uses your browser's local time.</small>
                    </div>
                    <div class="publication-modal-footer">
                        <button type="button" class="btn btn-secondary" id="scheduleModalCancel">Cancel</button>
                        <button type="button" class="btn btn-success" id="scheduleModalConfirm">
                            <i class="fas fa-calendar-check"></i> Schedule
                        </button>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        window.BJIKS_PAGE_BUILDER = {
            issueId: <?php echo (int) $issue_id; ?>,
            uploadUrl: <?php echo json_encode($upload_url); ?>,
            pdfUploadUrl: <?php echo json_encode('../../../backend/issues/upload-pdf.php'); ?>,
            autosaveUrl: <?php echo json_encode('../../../backend/issues/autosave-builder.php'); ?>,
            previewUrl: <?php echo json_encode($preview_url); ?>,
            webBasePath: <?php echo json_encode(bjiks_web_base_path()); ?>,
            initialData: <?php echo json_encode($initial_data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>
        };
    </script>
    <script src="./assets/vendor/tinymce/tinymce.min.js"></script>
    <script src="./assets/js/page-builder.js?v=20270101-5"></script>
</body>
</html>
