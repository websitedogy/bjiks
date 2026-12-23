<?php
require_once __DIR__ . '/../../includes/author-auth.php';

// Get manuscript ID from URL parameter
$manuscript_id = isset($_GET['id']) ? $_GET['id'] : '';

if (empty($manuscript_id)) {
    header('Location: ../submissions/');
    exit;
}

$manuscript = ($conn && $author_email !== '')
    ? bjiks_fetch_author_manuscript($conn, $manuscript_id, $author_id, $author_email)
    : null;

if (!$manuscript) {
    header('Location: ../submissions/');
    exit;
}

$edit_error = '';
$error_key = trim((string) ($_GET['error'] ?? ''));
$error_messages = [
    'missing_fields' => 'Please fill in all required fields.',
    'upload_failed' => 'File upload failed. Please try again.',
    'invalid_file' => 'Invalid file type. Please upload an allowed document format (.doc, .docx, .pdf, .rtf, .pages, .tex).',
    'file_too_large' => 'One of the files is too large. Please upload a smaller file.',
    'missing_files' => 'Please attach the required manuscript files.',
    'update_failed' => 'Could not update the manuscript. Please try again.',
];
if (!empty($_SESSION['edit_manuscript_error'])) {
    $edit_error = (string) $_SESSION['edit_manuscript_error'];
    unset($_SESSION['edit_manuscript_error']);
} elseif ($error_key !== '' && isset($error_messages[$error_key])) {
    $edit_error = $error_messages[$error_key];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Edit Manuscript – BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<link rel="stylesheet" href="./assets/css/edit-manuscript.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <?php 
            $page_title = 'Edit Manuscript';
            include __DIR__ . '/../../includes/navbar.php'; 
        ?>        

            <!-- MAIN FORM -->
            <div class="main-wrap">
<?php if ($edit_error !== ''): ?>
  <div class="login-error" role="alert" style="margin:0 0 16px;padding:12px 14px;background:#fdecea;color:#b83232;border:1px solid #f5c2c0;border-radius:8px;">
    <?php echo htmlspecialchars($edit_error, ENT_QUOTES, 'UTF-8'); ?>
  </div>
<?php endif; ?>
<form id="editForm" novalidate action="../../backend/edit-manuscript/process.php" method="POST" enctype="multipart/form-data">
  <input type="hidden" name="manuscript_id" value="<?php echo htmlspecialchars($manuscript['manuscript_id']); ?>">

  <!-- STEP 1: CLASSIFICATION -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">1</div>
      <div>
        <div class="step-title">Article Classification</div>
        <div class="step-subtitle">Type of article (cannot be changed after submission)</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="form-group">
        <label class="form-label">Type of Article</label>
        <select class="form-select" id="articleType" name="articleType" disabled>
          <option value="research" <?php echo $manuscript['article_type'] === 'research' ? 'selected' : ''; ?>>Research Article</option>
          <option value="review" <?php echo $manuscript['article_type'] === 'review' ? 'selected' : ''; ?>>Review Article</option>
          <option value="case" <?php echo $manuscript['article_type'] === 'case' ? 'selected' : ''; ?>>Case Studies</option>
          <option value="short" <?php echo $manuscript['article_type'] === 'short' ? 'selected' : ''; ?>>Short Communication</option>
          <option value="resubmit" <?php echo $manuscript['article_type'] === 'resubmit' ? 'selected' : ''; ?>>Re-Submission</option>
        </select>
        <small style="color:var(--text-light);font-size:11px;">Article type cannot be modified after submission</small>
      </div>
    </div>
  </div>

  <!-- STEP 2: METADATA -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">2</div>
      <div>
        <div class="step-title">Metadata Entry</div>
        <div class="step-subtitle">Update details about your article</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="form-group">
        <label class="form-label">Article Title <span class="req">*</span></label>
        <input type="text" class="form-control" id="articleTitle" name="articleTitle"
               value="<?php echo e($manuscript['title']); ?>"
               placeholder="Enter the full title of your manuscript" required/>
      </div>

      <div class="form-group">
        <label class="form-label">Abstract <span class="req">*</span> <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Max 250 words)</span></label>
        <textarea class="form-control" id="abstractText" name="abstractText" rows="6"
                  placeholder="Provide a concise summary of your research — background, methods, results, and conclusion..." required
                  oninput="countWords(this,'abstractCount',250)"><?php echo e($manuscript['abstract']); ?></textarea>
        <div class="word-count">Words: <span id="abstractCount"><?php echo str_word_count($manuscript['abstract']); ?></span> / 250</div>
      </div>

      <div class="form-group">
        <label class="form-label">Keywords <span class="req">*</span> <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Separate by commas)</span></label>
        <input type="text" class="form-control" id="keywords" name="keywords"
               value="<?php echo e($manuscript['keywords']); ?>"
               placeholder="e.g. social sciences, qualitative research, policy analysis" required/>
      </div>

      <div class="form-group">
        <label class="form-label">Comments to the Editor <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <textarea class="form-control" id="editorComments" name="editorComments" rows="4"
                  placeholder="Any confidential notes for the Editor-in-Chief..."><?php echo e($manuscript['editor_comments'] ?? ''); ?></textarea>
      </div>
    </div>
  </div>

  <!-- STEP 3: FILE UPLOAD -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">3</div>
      <div>
        <div class="step-title">File Upload</div>
        <div class="step-subtitle">Update title page, manuscript, and supporting documents</div>
      </div>
    </div>
    <div class="step-card-body">
      <?php $ms_id = (string) $manuscript['manuscript_id']; ?>

      <div class="form-group">
        <label class="form-label">Title File</label>
        <?php if (!empty($manuscript['title_file'])): ?>
        <p class="current-file">
          Current:
          <a href="../../backend/download/manuscript.php?id=<?php echo urlencode($ms_id); ?>&amp;type=title" target="_blank" rel="noopener">
            <?php echo e(basename($manuscript['title_file'])); ?>
          </a>
        </p>
        <?php else: ?>
        <p class="current-file empty">No title file uploaded yet.</p>
        <?php endif; ?>
        <div class="file-drop" data-input="titleFile" data-preview="titlePreview" data-name="titleFileName">
          <input type="file" id="titleFile" name="titleFile" accept=".doc,.docx,.pdf,.rtf,.pages,.tex,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" onchange="handleFile(this,'titlePreview','titleFileName')"/>
          <span class="file-icon">📋</span>
          <p>Click or drag &amp; drop to replace title page file</p>
          <small>Accepted: .doc, .docx, .pdf, .rtf, .pages, .tex — Max 10 MB</small>
        </div>
        <div class="file-preview" id="titlePreview">
          <span>📋</span>
          <span id="titleFileName"></span>
          <button type="button" class="remove" onclick="removeFile('titleFile','titlePreview')">×</button>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Manuscript File</label>
        <?php if (!empty($manuscript['manuscript_file'])): ?>
        <p class="current-file">
          Current:
          <a href="../../backend/download/manuscript.php?id=<?php echo urlencode($ms_id); ?>&amp;type=manuscript" target="_blank" rel="noopener">
            <?php echo e(basename($manuscript['manuscript_file'])); ?>
          </a>
        </p>
        <?php else: ?>
        <p class="current-file empty">No manuscript file uploaded yet.</p>
        <?php endif; ?>
        <div class="file-drop" data-input="msFile" data-preview="msPreview" data-name="msFileName">
          <input type="file" id="msFile" name="msFile" accept=".doc,.docx,.pdf,.rtf,.pages,.tex,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" onchange="handleFile(this,'msPreview','msFileName')"/>
          <span class="file-icon">📄</span>
          <p>Click or drag &amp; drop to replace manuscript</p>
          <small>Accepted: .doc, .docx, .pdf, .rtf, .pages, .tex — Max 20 MB</small>
        </div>
        <div class="file-preview" id="msPreview">
          <span>📄</span>
          <span id="msFileName"></span>
          <button type="button" class="remove" onclick="removeFile('msFile','msPreview')">×</button>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Supplementary File <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <?php if (!empty($manuscript['supplementary_file'])): ?>
        <p class="current-file">
          Current:
          <a href="../../backend/download/manuscript.php?id=<?php echo urlencode($ms_id); ?>&amp;type=supplementary" target="_blank" rel="noopener">
            <?php echo e(basename($manuscript['supplementary_file'])); ?>
          </a>
        </p>
        <?php else: ?>
        <p class="current-file empty">No supplementary file uploaded yet.</p>
        <?php endif; ?>
        <div class="file-drop" data-input="suppFile" data-preview="suppPreview" data-name="suppFileName">
          <input type="file" id="suppFile" name="suppFile"
                 onchange="handleFile(this,'suppPreview','suppFileName')"/>
          <span class="file-icon">📎</span>
          <p>Click or drag &amp; drop supplementary data</p>
          <small>Any file type (images, datasets, SPSS, ZIP, etc.) — Max 50 MB</small>
        </div>
        <div class="file-preview" id="suppPreview">
          <span>📎</span>
          <span id="suppFileName"></span>
          <button type="button" class="remove" onclick="removeFile('suppFile','suppPreview')">×</button>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Copyright File <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <?php if (!empty($manuscript['copyright_file'])): ?>
        <p class="current-file">
          Current:
          <a href="../../backend/download/manuscript.php?id=<?php echo urlencode($ms_id); ?>&amp;type=copyright" target="_blank" rel="noopener">
            <?php echo e(basename($manuscript['copyright_file'])); ?>
          </a>
        </p>
        <?php else: ?>
        <p class="current-file empty">No copyright file uploaded yet.</p>
        <?php endif; ?>
        <div class="file-drop" data-input="copyrightFile" data-preview="copyrightPreview" data-name="copyrightFileName">
          <input type="file" id="copyrightFile" name="copyrightFile" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" onchange="handleFile(this,'copyrightPreview','copyrightFileName')"/>
          <span class="file-icon">©️</span>
          <p>Click or drag &amp; drop copyright agreement / declaration</p>
          <small>Accepted: .pdf, .doc, .docx — Max 10 MB</small>
        </div>
        <div class="file-preview" id="copyrightPreview">
          <span>©️</span>
          <span id="copyrightFileName"></span>
          <button type="button" class="remove" onclick="removeFile('copyrightFile','copyrightPreview')">×</button>
        </div>
      </div>

      <div class="form-group" style="margin-bottom:0;">
        <label class="form-label">Revised Article File <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <?php if (!empty($manuscript['revised_article_file'])): ?>
        <p class="current-file">
          Current:
          <a href="../../backend/download/manuscript.php?id=<?php echo urlencode($ms_id); ?>&amp;type=revised" target="_blank" rel="noopener">
            <?php echo e(basename($manuscript['revised_article_file'])); ?>
          </a>
        </p>
        <?php else: ?>
        <p class="current-file empty">No revised article file uploaded yet.</p>
        <?php endif; ?>
        <div class="file-drop" data-input="revisedFile" data-preview="revisedPreview" data-name="revisedFileName">
          <input type="file" id="revisedFile" name="revisedFile" accept=".doc,.docx,.pdf,.rtf,.pages,.tex,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" onchange="handleFile(this,'revisedPreview','revisedFileName')"/>
          <span class="file-icon">📝</span>
          <p>Click or drag &amp; drop revised article (for re-submissions)</p>
          <small>Accepted: .doc, .docx, .pdf, .rtf, .pages, .tex — Max 20 MB</small>
        </div>
        <div class="file-preview" id="revisedPreview">
          <span>📝</span>
          <span id="revisedFileName"></span>
          <button type="button" class="remove" onclick="removeFile('revisedFile','revisedPreview')">×</button>
        </div>
      </div>

    </div>
  </div>

  <!-- SUBMIT -->
  <div class="submit-area">
    <div class="submit-wrap">
      <button type="submit" class="btn-submit">
        <span class="material-icons">save</span>
        Update Manuscript
      </button>
      <a href="../manuscript-detail/?id=<?php echo htmlspecialchars($manuscript['manuscript_id']); ?>" class="btn-cancel">
        <span class="material-icons">cancel</span>
        Cancel
      </a>
      <p class="submit-note">
        Your files and details will be updated. The current status (<?php echo e(str_replace('_', ' ', ucfirst((string) ($manuscript['status'] ?? '')))); ?>) will stay the same.
      </p>
    </div>
  </div>

</form>
</div>

<!-- FOOTER -->
<footer class="page-footer">
  <span>© 2025 BJIKS — Bharat Journal of Integrated Knowledge &amp; Social Sciences</span>
  <div style="display:flex;gap:20px;">
    <a href="#">Author Guidelines</a>
    <a href="#">Editorial Policy</a>
    <a href="#">Contact EIC</a>
  </div>
</footer>

<script src="./assets/js/edit-manuscript.js"></script>
</body>
</html>
