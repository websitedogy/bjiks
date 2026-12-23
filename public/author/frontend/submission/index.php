<?php
require_once __DIR__ . '/../../includes/author-auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Author Manuscript Submission – BJIKS</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet"/>
<link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet"/>
<link rel="stylesheet" href="./assets/css/submission.css">
</head>
<body>
    <!-- Sidebar -->
    <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Navbar -->
        <?php 
            $page_title = 'Submit Manuscript';
            include __DIR__ . '/../../includes/navbar.php'; 
        ?>        

            <!-- MAIN FORM -->
            <div class="main-wrap">
<form id="authorForm" novalidate action="../../backend/submission/process.php" method="POST" enctype="multipart/form-data">

  <!-- STEP 1: CLASSIFICATION -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">1</div>
      <div>
        <div class="step-title">Article Classification</div>
        <div class="step-subtitle">Select the type of article you are submitting</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="form-group">
        <label class="form-label">Type of Article <span class="req">*</span></label>
        <select class="form-select" id="articleType" name="articleType" required>
          <option value="" disabled selected>— Select article type —</option>
          <option value="research">Research Article</option>
          <option value="review">Review Article</option>
          <option value="case">Case Studies</option>
          <option value="short">Short Communication</option>
          <option value="resubmit">Re-Submission (Requires previous Manuscript ID)</option>
        </select>
      </div>
      <!-- Re-submission ID (shown conditionally) -->
      <div class="form-group" id="prevIdWrap" style="display:none;">
        <label class="form-label">Previous Manuscript ID <span class="req">*</span></label>
        <input type="text" class="form-control" id="prevManuscriptId" name="prevManuscriptId"
               placeholder="e.g. BJIKS-2024-0042" />
      </div>
    </div>
  </div>

  <!-- STEP 2: COMPLIANCE -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">2</div>
      <div>
        <div class="step-title">Ethical &amp; Technical Compliance</div>
        <div class="step-subtitle">All boxes must be checked to proceed</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="compliance-note">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
          <circle cx="8" cy="8" r="7" stroke="#b8960c" stroke-width="1.5"/>
          <path d="M8 5v4M8 11v.5" stroke="#b8960c" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <span>Required declarations before submission. Please ensure all compliance points are affirmed.</span>
      </div>
      <div class="checkbox-list">
        <label class="cb-card compliance-cb">
          <input type="checkbox" name="compliance_original" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I confirm that this manuscript is <strong>original</strong> and has not been published elsewhere.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" name="compliance_consent" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I have obtained <strong>informed consent</strong> from all knowledge-holding community participants/communities involved.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" name="compliance_format" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">The manuscript is formatted according to the <strong>BJIKS Master LaTeX/Word Blueprint</strong>.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" name="compliance_blind" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">All author identities have been <strong>removed</strong> from the "Article Body File" for double-blind review.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" name="compliance_copyright" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I agree to the <strong>BJIKS Open Access (CC BY 4.0)</strong> copyright terms.</span>
        </label>
        <label class="cb-card compliance-cb">
          <input type="checkbox" name="compliance_interest" onchange="toggleCb(this);checkCompliance()"/>
          <span class="cb-card-label">I declare that there are <strong>no competing financial or professional interests</strong>.</span>
        </label>
      </div>
    </div>
  </div>

  <!-- STEP 3: METADATA -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">3</div>
      <div>
        <div class="step-title">Metadata Entry</div>
        <div class="step-subtitle">Provide details about your article</div>
      </div>
    </div>
    <div class="step-card-body">
      <div class="form-group">
        <label class="form-label">Article Title <span class="req">*</span></label>
        <input type="text" class="form-control" id="articleTitle" name="articleTitle"
               placeholder="Enter the full title of your manuscript" required/>
      </div>

      <div class="form-group">
        <label class="form-label">Abstract <span class="req">*</span> <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Max 250 words)</span></label>
        <textarea class="form-control wysiwyg-source" id="abstractText" name="abstractText" rows="6"
                  placeholder="Provide a concise summary of your research — background, methods, results, and conclusion..." required></textarea>
        <div id="abstractWysiwyg" class="wysiwyg-editor"></div>
        <div class="word-count">Words: <span id="abstractCount">0</span> / 250</div>
      </div>

      <div class="form-group">
        <label class="form-label">Keywords <span class="req">*</span> <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Separate by commas)</span></label>
        <input type="text" class="form-control" id="keywords" name="keywords"
               placeholder="e.g. social sciences, qualitative research, policy analysis" required/>
      </div>

      <div class="form-group">
        <label class="form-label">Comments to the Editor <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <textarea class="form-control wysiwyg-source" id="editorComments" name="editorComments" rows="4"
                  placeholder="Any confidential notes for the Editor-in-Chief..."></textarea>
        <div id="editorCommentsWysiwyg" class="wysiwyg-editor"></div>
      </div>
    </div>
  </div>

  <!-- STEP 4: FILE UPLOAD -->
  <div class="step-card">
    <div class="step-card-header">
      <div class="step-num">4</div>
      <div>
        <div class="step-title">File Upload</div>
        <div class="step-subtitle">Each file must be submitted to the server. Green &ldquo;Server Accepted&rdquo; means the server verified the upload (not only your browser).</div>
      </div>
    </div>
    <div class="step-card-body">

      <div class="form-group file-slot" data-slot="titleFile">
        <label class="form-label">Title File <span class="req">*</span></label>
        <div class="file-drop" id="titleDrop" data-input="titleFile" data-preview="titlePreview" data-name="titleFileName" data-status="titleStatus">
          <input type="file" id="titleFile" name="titleFile" accept=".doc,.docx,.DOC,.DOCX,.pages,.rtf,.rtfd,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"/>
          <span class="file-icon">📋</span>
          <p>Click or drag &amp; drop your title page file</p>
          <small>Accepted: .doc, .docx, .pages, .rtf — Max 10 MB (PDF not allowed)</small>
        </div>
        <div class="file-feedback" id="titleFeedback" hidden></div>
        <div class="file-preview" id="titlePreview">
          <span class="file-badge" id="titleBadge"></span>
          <span class="file-meta">
            <span id="titleFileName" class="file-name"></span>
            <span id="titleStatus" class="file-status-text"></span>
          </span>
          <button type="button" class="remove" onclick="removeFile('titleFile')" aria-label="Remove file">×</button>
        </div>
        <button type="button" class="btn-file-submit" data-confirm="titleFile">Submit Title File</button>
      </div>

      <div class="form-group file-slot" data-slot="msFile">
        <label class="form-label">Manuscript File <span class="req">*</span></label>
        <div class="file-drop" id="msDrop" data-input="msFile" data-preview="msPreview" data-name="msFileName" data-status="msStatus">
          <input type="file" id="msFile" name="msFile" accept=".doc,.docx,.DOC,.DOCX,.pages,.rtf,.rtfd,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"/>
          <span class="file-icon">📄</span>
          <p>Click or drag &amp; drop your manuscript</p>
          <small>Accepted: .doc, .docx, .pages, .rtf — Max 20 MB (PDF not allowed)</small>
        </div>
        <div class="file-feedback" id="msFeedback" hidden></div>
        <div class="file-preview" id="msPreview">
          <span class="file-badge" id="msBadge"></span>
          <span class="file-meta">
            <span id="msFileName" class="file-name"></span>
            <span id="msStatus" class="file-status-text"></span>
          </span>
          <button type="button" class="remove" onclick="removeFile('msFile')" aria-label="Remove file">×</button>
        </div>
        <button type="button" class="btn-file-submit" data-confirm="msFile">Submit Manuscript File</button>
      </div>

      <div class="form-group file-slot" data-slot="suppFile">
        <label class="form-label">Supplementary File <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <div class="file-drop" id="suppDrop" data-input="suppFile" data-preview="suppPreview" data-name="suppFileName" data-status="suppStatus">
          <input type="file" id="suppFile" name="suppFile"/>
          <span class="file-icon">📎</span>
          <p>Click or drag &amp; drop supplementary data</p>
          <small>Any file type (images, datasets, SPSS, ZIP, etc.) — Max 50 MB</small>
        </div>
        <div class="file-feedback" id="suppFeedback" hidden></div>
        <div class="file-preview" id="suppPreview">
          <span class="file-badge" id="suppBadge"></span>
          <span class="file-meta">
            <span id="suppFileName" class="file-name"></span>
            <span id="suppStatus" class="file-status-text"></span>
          </span>
          <button type="button" class="remove" onclick="removeFile('suppFile')" aria-label="Remove file">×</button>
        </div>
        <button type="button" class="btn-file-submit" data-confirm="suppFile">Submit Supplementary File</button>
      </div>

      <div class="form-group file-slot" data-slot="copyrightFile">
        <label class="form-label">Copyright File <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <div class="file-drop" id="copyrightDrop" data-input="copyrightFile" data-preview="copyrightPreview" data-name="copyrightFileName" data-status="copyrightStatus">
          <input type="file" id="copyrightFile" name="copyrightFile" accept=".pdf,.doc,.docx,.DOC,.DOCX,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"/>
          <span class="file-icon">©️</span>
          <p>Click or drag &amp; drop copyright agreement / declaration</p>
          <small>Accepted: .pdf, .doc, .docx — Max 10 MB</small>
        </div>
        <div class="file-feedback" id="copyrightFeedback" hidden></div>
        <div class="file-preview" id="copyrightPreview">
          <span class="file-badge" id="copyrightBadge"></span>
          <span class="file-meta">
            <span id="copyrightFileName" class="file-name"></span>
            <span id="copyrightStatus" class="file-status-text"></span>
          </span>
          <button type="button" class="remove" onclick="removeFile('copyrightFile')" aria-label="Remove file">×</button>
        </div>
        <button type="button" class="btn-file-submit" data-confirm="copyrightFile">Submit Copyright File</button>
      </div>

      <div class="form-group file-slot" data-slot="revisedFile" style="margin-bottom:0;">
        <label class="form-label">Revised Article File <span style="font-size:10px;font-weight:400;letter-spacing:0;color:var(--mid);text-transform:none;">(Optional)</span></label>
        <div class="file-drop" id="revisedDrop" data-input="revisedFile" data-preview="revisedPreview" data-name="revisedFileName" data-status="revisedStatus">
          <input type="file" id="revisedFile" name="revisedFile" accept=".doc,.docx,.DOC,.DOCX,.pages,.rtf,.rtfd,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"/>
          <span class="file-icon">📝</span>
          <p>Click or drag &amp; drop revised article (for re-submissions)</p>
          <small>Accepted: .doc, .docx, .pages, .rtf — Max 20 MB (PDF not allowed)</small>
        </div>
        <div class="file-feedback" id="revisedFeedback" hidden></div>
        <div class="file-preview" id="revisedPreview">
          <span class="file-badge" id="revisedBadge"></span>
          <span class="file-meta">
            <span id="revisedFileName" class="file-name"></span>
            <span id="revisedStatus" class="file-status-text"></span>
          </span>
          <button type="button" class="remove" onclick="removeFile('revisedFile')" aria-label="Remove file">×</button>
        </div>
        <button type="button" class="btn-file-submit" data-confirm="revisedFile">Submit Revised File</button>
      </div>

    </div>
  </div>

  <!-- SUBMIT -->
  <div class="submit-area">
    <div class="submit-wrap">
      <div class="form-error-banner" id="formErrorBanner" hidden role="alert"></div>
      <button type="submit" class="btn-submit" id="submitBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M22 2L11 13M22 2L15 22l-4-9-9-4 20-7z"/>
        </svg>
        Submit Manuscript
      </button>
      <p class="submit-note">
        By submitting you affirm all compliance declarations above.<br/>
        You will receive an automated acknowledgement with your Manuscript ID.
      </p>
    </div>
  </div>

</form>
</div>

<!-- SUCCESS MODAL -->
<div class="modal-overlay" id="successModal">
  <div class="modal-box">
    <div class="modal-icon">🎓</div>
    <h2>Submission Successful</h2>
    <p>Thank you for submitting your manuscript to the Bharat Journal of Integrated Knowledge Systems (BJIKS).</p>
    <div class="modal-id" id="generatedId">BJIKS-2025-0000</div>
    <p style="font-size:13px;color:var(--mid);margin-bottom:24px;line-height:1.65;">
      We have successfully received your article. It will now undergo editorial screening, and you will be notified of the status via email shortly. We appreciate your contribution and wish you the best with your research.
    </p>
    <button type="button" class="btn-close-modal" onclick="closeModal()">
      ✓ &nbsp; Done
    </button>
  </div>
</div>

<script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
</div>
    </main>
<script src="./assets/js/submission.js?v=20260801b"></script>
</body>
</html>