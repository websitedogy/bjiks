let abstractQuill = null;
let editorCommentsQuill = null;

/* ── FILE RULES (per slot) ───────────────────────────── */
const MB = 1024 * 1024;
const DOC_WORD_APPLE = ['doc', 'docx', 'pages', 'rtf', 'rtfd'];

const FILE_RULES = {
  titleFile: {
    label: 'Title File',
    required: true,
    maxMb: 10,
    extensions: DOC_WORD_APPLE,
    preview: 'titlePreview',
    nameId: 'titleFileName',
    statusId: 'titleStatus',
    dropId: 'titleDrop',
    feedbackId: 'titleFeedback',
    badgeId: 'titleBadge'
  },
  msFile: {
    label: 'Manuscript File',
    required: true,
    maxMb: 20,
    extensions: DOC_WORD_APPLE,
    preview: 'msPreview',
    nameId: 'msFileName',
    statusId: 'msStatus',
    dropId: 'msDrop',
    feedbackId: 'msFeedback',
    badgeId: 'msBadge'
  },
  suppFile: {
    label: 'Supplementary File',
    required: false,
    maxMb: 50,
    extensions: null, // any type
    preview: 'suppPreview',
    nameId: 'suppFileName',
    statusId: 'suppStatus',
    dropId: 'suppDrop',
    feedbackId: 'suppFeedback',
    badgeId: 'suppBadge'
  },
  copyrightFile: {
    label: 'Copyright File',
    required: false,
    maxMb: 10,
    extensions: ['pdf', 'doc', 'docx'],
    preview: 'copyrightPreview',
    nameId: 'copyrightFileName',
    statusId: 'copyrightStatus',
    dropId: 'copyrightDrop',
    feedbackId: 'copyrightFeedback',
    badgeId: 'copyrightBadge'
  },
  revisedFile: {
    label: 'Revised Article File',
    required: false,
    maxMb: 20,
    extensions: DOC_WORD_APPLE,
    preview: 'revisedPreview',
    nameId: 'revisedFileName',
    statusId: 'revisedStatus',
    dropId: 'revisedDrop',
    feedbackId: 'revisedFeedback',
    badgeId: 'revisedBadge'
  }
};

const fileState = {};
Object.keys(FILE_RULES).forEach(function (key) {
  fileState[key] = { status: 'idle', message: '' }; // idle | pending | accepted | rejected
});

function getExt(name) {
  // "Dr. Name .doc" / "file.DOC" → "doc"
  const cleaned = String(name || '').trim().replace(/\s+\./g, '.');
  const parts = cleaned.toLowerCase().split('.');
  return parts.length > 1 ? parts.pop().trim() : '';
}

function formatMb(bytes) {
  return (bytes / MB).toFixed(2);
}

function clearInputFiles(input) {
  input.value = '';
  try {
    const dt = new DataTransfer();
    input.files = dt.files;
  } catch (e) { /* ignore */ }
}

function setFileUi(inputId, status, message, fileName) {
  const rules = FILE_RULES[inputId];
  if (!rules) return;

  fileState[inputId] = { status: status, message: message || '' };

  const preview = document.getElementById(rules.preview);
  const nameEl = document.getElementById(rules.nameId);
  const statusEl = document.getElementById(rules.statusId);
  const drop = document.getElementById(rules.dropId);
  const feedback = document.getElementById(rules.feedbackId);
  const badge = document.getElementById(rules.badgeId);
  const slot = document.querySelector('.file-slot[data-slot="' + inputId + '"]');
  const btn = slot ? slot.querySelector('.btn-file-submit') : null;

  if (nameEl) nameEl.textContent = fileName || '';
  if (statusEl) statusEl.textContent = message || '';

  if (preview) {
    preview.classList.remove('show', 'is-accepted', 'is-rejected', 'is-pending');
    if (status === 'accepted' || status === 'rejected' || status === 'pending' || status === 'uploading') {
      preview.classList.add('show');
      preview.classList.add('is-' + (status === 'uploading' ? 'pending' : status));
    }
  }

  if (drop) {
    drop.classList.remove('is-accepted', 'is-rejected', 'is-pending');
    if (status === 'accepted' || status === 'rejected' || status === 'pending' || status === 'uploading') {
      drop.classList.add('is-' + (status === 'uploading' ? 'pending' : status));
    }
  }

  if (slot) {
    slot.classList.remove('slot-accepted', 'slot-rejected');
    if (status === 'accepted') slot.classList.add('slot-accepted');
    if (status === 'rejected') slot.classList.add('slot-rejected');
  }

  if (badge) {
    if (status === 'accepted') {
      badge.textContent = 'SERVER ACCEPTED';
      badge.className = 'file-badge is-accepted';
    } else if (status === 'rejected') {
      badge.textContent = 'REJECTED';
      badge.className = 'file-badge is-rejected';
    } else if (status === 'uploading') {
      badge.textContent = 'VERIFYING';
      badge.className = 'file-badge is-pending';
    } else if (status === 'pending') {
      badge.textContent = 'READY';
      badge.className = 'file-badge is-pending';
    } else {
      badge.textContent = '';
      badge.className = 'file-badge';
    }
  }

  if (feedback) {
    if (status === 'accepted' || status === 'rejected') {
      feedback.hidden = false;
      feedback.className = 'file-feedback is-' + status;
      feedback.textContent = message || (status === 'accepted' ? 'File accepted.' : 'File rejected.');
    } else {
      feedback.hidden = true;
      feedback.className = 'file-feedback';
      feedback.textContent = '';
    }
  }

  if (btn) {
    btn.classList.remove('is-accepted', 'is-rejected', 'is-pending');
    if (status === 'accepted') {
      btn.textContent = 'Server Accepted ✓';
      btn.classList.add('is-accepted');
      btn.disabled = true;
    } else if (status === 'rejected') {
      btn.textContent = 'Rejected — choose another file';
      btn.classList.add('is-rejected');
      btn.disabled = false;
    } else if (status === 'uploading') {
      btn.textContent = 'Checking on server…';
      btn.classList.add('is-pending');
      btn.disabled = true;
    } else if (status === 'pending') {
      btn.textContent = 'Submit ' + rules.label + ' to server';
      btn.classList.add('is-pending');
      btn.disabled = false;
    } else {
      btn.textContent = 'Submit ' + rules.label + ' to server';
      btn.disabled = true;
    }
  }

  if ((status === 'accepted' || status === 'rejected') && slot) {
    try {
      slot.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } catch (e) { /* ignore */ }
  }

  checkCompliance();
}

function showFormError(message) {
  const banner = document.getElementById('formErrorBanner');
  if (!banner) {
    alert(message);
    return;
  }
  banner.hidden = false;
  banner.textContent = message;
  try {
    banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
  } catch (e) { /* ignore */ }
}

function clearFormError() {
  const banner = document.getElementById('formErrorBanner');
  if (!banner) return;
  banner.hidden = true;
  banner.textContent = '';
}

function validateFile(inputId, file) {
  const rules = FILE_RULES[inputId];
  if (!rules || !file) {
    return { ok: false, message: 'No file selected.' };
  }

  let ext = getExt(file.name);
  const maxBytes = rules.maxMb * MB;

  // MIME fallback for Word .doc when extension is missing/odd
  const mime = String(file.type || '').toLowerCase();
  if ((!ext || (rules.extensions && rules.extensions.indexOf(ext) === -1)) && mime) {
    if (mime === 'application/msword' || mime === 'application/vnd.ms-word') {
      ext = 'doc';
    } else if (mime.indexOf('wordprocessingml') !== -1) {
      ext = 'docx';
    } else if (mime === 'application/rtf' || mime === 'text/rtf') {
      ext = 'rtf';
    }
  }

  if (rules.extensions && rules.extensions.length) {
    if (!ext || rules.extensions.indexOf(ext) === -1) {
      if (ext === 'pdf') {
        return {
          ok: false,
          message: 'Rejected: PDF is not allowed. Use .doc, .docx, .pages, or .rtf.'
        };
      }
      return {
        ok: false,
        message: 'Rejected: .' + (ext || '?') + ' is not allowed. Accepted: .' + rules.extensions.join(', .')
      };
    }
  }

  if (file.size > maxBytes) {
    return {
      ok: false,
      message: 'Rejected: file is ' + formatMb(file.size) + ' MB (max ' + rules.maxMb + ' MB).'
    };
  }

  if (file.size <= 0) {
    return { ok: false, message: 'Rejected: empty file.' };
  }

  return {
    ok: true,
    message: 'Selected: ' + file.name + ' (' + formatMb(file.size) + ' MB) — click Submit to verify on server'
  };
}

/* Select file → pending only. Accepted comes from server. */
function onFilePicked(inputId) {
  const input = document.getElementById(inputId);
  const rules = FILE_RULES[inputId];
  if (!input || !rules) return;

  // Clear any previous server temp for this slot
  clearServerTemp(inputId);

  if (!input.files || !input.files.length) {
    setFileUi(inputId, 'idle', '', '');
    return;
  }

  const file = input.files[0];
  const result = validateFile(inputId, file);

  if (!result.ok) {
    clearInputFiles(input);
    setFileUi(inputId, 'rejected', result.message, file.name);
    return;
  }

  setFileUi(inputId, 'pending', result.message, file.name);
}

function clearServerTemp(inputId) {
  const fd = new FormData();
  fd.append('action', 'clear');
  fd.append('slot', inputId);
  fetch('../../backend/submission/upload-temp.php', { method: 'POST', body: fd, credentials: 'same-origin' })
    .catch(function () { /* ignore */ });
}

function confirmFile(inputId) {
  const input = document.getElementById(inputId);
  const rules = FILE_RULES[inputId];
  if (!input || !rules) return;

  if (!input.files || !input.files.length) {
    setFileUi(inputId, 'rejected', 'Rejected: please choose a file first.', '');
    return;
  }

  const file = input.files[0];
  const local = validateFile(inputId, file);
  if (!local.ok) {
    clearInputFiles(input);
    setFileUi(inputId, 'rejected', local.message, file.name);
    return;
  }

  setFileUi(inputId, 'uploading', 'Uploading to server for verification…', file.name);

  const fd = new FormData();
  fd.append('slot', inputId);
  fd.append('action', 'upload');
  fd.append('file', file, file.name);

  fetch('../../backend/submission/upload-temp.php', {
    method: 'POST',
    body: fd,
    credentials: 'same-origin'
  })
    .then(function (res) { return res.json(); })
    .then(function (data) {
      if (data && data.success) {
        setFileUi(inputId, 'accepted', data.message || ('Server accepted: ' + file.name), file.name);
      } else {
        clearInputFiles(input);
        setFileUi(inputId, 'rejected', (data && data.message) ? data.message : 'Server rejected this file.', file.name);
      }
    })
    .catch(function () {
      clearInputFiles(input);
      setFileUi(inputId, 'rejected', 'Network/server error while verifying file. Please try again.', file.name);
    });
}

window.removeFile = function (inputId) {
  const input = document.getElementById(inputId);
  if (input) clearInputFiles(input);
  clearServerTemp(inputId);
  setFileUi(inputId, 'idle', '', '');
};

/* ── COMPLIANCE CHECK ────────────────────────────────── */
const TOTAL_COMPLIANCE = 6;
function toggleCb(inp) {
  inp.closest('.cb-card').classList.toggle('checked', inp.checked);
}
window.toggleCb = toggleCb;

function isFileAccepted(inputId) {
  return fileState[inputId] && fileState[inputId].status === 'accepted';
}

function checkCompliance() {
  const checked = document.querySelectorAll('.compliance-cb input:checked').length;
  const allGood = (checked === TOTAL_COMPLIANCE)
    && document.getElementById('articleType').value !== ''
    && document.getElementById('articleTitle').value.trim() !== ''
    && document.getElementById('abstractText').value.trim() !== ''
    && document.getElementById('keywords').value.trim() !== ''
    && isFileAccepted('titleFile')
    && isFileAccepted('msFile');
  document.getElementById('submitBtn').classList.toggle('ready', allGood);
}
window.checkCompliance = checkCompliance;

['articleType', 'articleTitle', 'abstractText', 'keywords'].forEach(function (id) {
  const el = document.getElementById(id);
  if (!el) return;
  el.addEventListener('input', checkCompliance);
  el.addEventListener('change', checkCompliance);
});

/* ── RESUBMISSION TOGGLE ─────────────────────────────── */
document.getElementById('articleType').addEventListener('change', function () {
  const wrap = document.getElementById('prevIdWrap');
  wrap.style.display = this.value === 'resubmit' ? 'block' : 'none';
  checkCompliance();
});

/* ── WORD COUNT ──────────────────────────────────────── */
function countWordsFromText(rawText, countId, max) {
  const words = rawText.trim().split(/\s+/).filter(Boolean).length;
  const el2 = document.getElementById(countId);
  el2.textContent = words;
  el2.style.color = words > max ? '#dc3545' : 'var(--navy)';
  el2.closest('.word-count').style.color = words > max ? '#dc3545' : '';
}

function createWysiwyg(textareaId, containerId) {
  const src = document.getElementById(textareaId);
  const target = document.getElementById(containerId);
  if (!src || !target || typeof Quill === 'undefined') return null;

  const quill = new Quill(target, {
    theme: 'snow',
    modules: {
      toolbar: [
        ['bold', 'italic', 'underline'],
        [{ list: 'ordered' }, { list: 'bullet' }],
        ['link'],
        ['clean']
      ]
    },
    placeholder: src.getAttribute('placeholder') || ''
  });

  quill.root.innerHTML = src.value || '';
  quill.on('text-change', function () {
    const html = quill.root.innerHTML.trim();
    const plain = quill.getText().trim();
    src.value = plain === '' ? '' : html;
  });

  return quill;
}

function initAbstractWysiwyg() {
  abstractQuill = createWysiwyg('abstractText', 'abstractWysiwyg');
  if (!abstractQuill) return;

  countWordsFromText(abstractQuill.getText(), 'abstractCount', 250);
  abstractQuill.on('text-change', function () {
    countWordsFromText(abstractQuill.getText(), 'abstractCount', 250);
    checkCompliance();
  });
}

function initEditorCommentsWysiwyg() {
  editorCommentsQuill = createWysiwyg('editorComments', 'editorCommentsWysiwyg');
}

/* Wire file inputs + per-file submit buttons */
Object.keys(FILE_RULES).forEach(function (inputId) {
  const input = document.getElementById(inputId);
  if (!input) return;
  input.addEventListener('change', function () {
    onFilePicked(inputId);
  });
  setFileUi(inputId, 'idle', '', '');
});

document.querySelectorAll('.btn-file-submit').forEach(function (btn) {
  btn.addEventListener('click', function () {
    const inputId = btn.getAttribute('data-confirm');
    if (inputId) confirmFile(inputId);
  });
});

/* Drag & drop */
document.querySelectorAll('.file-drop').forEach(function (el) {
  el.addEventListener('click', function (e) {
    if (e.target.tagName === 'INPUT' || e.target.closest('.btn-file-submit')) return;
    const inputId = el.dataset.input;
    if (inputId) document.getElementById(inputId).click();
  });
  el.addEventListener('dragover', function (e) {
    e.preventDefault();
    el.classList.add('dragover');
  });
  el.addEventListener('dragleave', function () {
    el.classList.remove('dragover');
  });
  el.addEventListener('drop', function (e) {
    e.preventDefault();
    el.classList.remove('dragover');
    const inputId = el.dataset.input;
    const targetInput = document.getElementById(inputId);
    if (!targetInput || !e.dataTransfer.files.length) return;
    try {
      const dt = new DataTransfer();
      dt.items.add(e.dataTransfer.files[0]);
      targetInput.files = dt.files;
    } catch (err) {
      targetInput.files = e.dataTransfer.files;
    }
    onFilePicked(inputId);
  });
});

/* ── FORM SUBMIT ─────────────────────────────────────── */
document.getElementById('authorForm').addEventListener('submit', function (e) {
  e.preventDefault();
  clearFormError();

  if (!isFileAccepted('titleFile') || !isFileAccepted('msFile')) {
    showFormError('Title File and Manuscript File both must show Server Accepted (green) before submitting.');
    if (!isFileAccepted('titleFile')) {
      const slot = document.querySelector('.file-slot[data-slot="titleFile"]');
      if (slot) setFileUi('titleFile', 'rejected', 'Rejected: Title File must be verified by the server. Choose a file and click Submit.', '');
    } else if (!isFileAccepted('msFile')) {
      setFileUi('msFile', 'rejected', 'Rejected: Manuscript File must be verified by the server. Choose a file and click Submit.', '');
    }
    return;
  }

  const optionalIds = ['suppFile', 'copyrightFile', 'revisedFile'];
  for (let i = 0; i < optionalIds.length; i++) {
    const id = optionalIds[i];
    const input = document.getElementById(id);
    if (input && input.files.length && !isFileAccepted(id)) {
      showFormError('Please fix or remove the ' + FILE_RULES[id].label + ' (still showing error).');
      return;
    }
  }

  const formData = new FormData(this);
  const btn = document.getElementById('submitBtn');
  if (btn) {
    btn.disabled = true;
    btn.style.opacity = '0.7';
  }

  fetch('../../backend/submission/process.php', {
    method: 'POST',
    body: formData
  })
    .then(function (response) { return response.json(); })
    .then(function (data) {
      if (data.success) {
        clearFormError();
        document.getElementById('generatedId').textContent = data.manuscript_id;
        document.getElementById('successModal').classList.add('show');
      } else {
        showFormError(data.message || 'Submission failed. Please try again.');
        if (btn) {
          btn.disabled = false;
          btn.style.opacity = '';
        }
      }
    })
    .catch(function (error) {
      console.error('Error:', error);
      showFormError('Network / server error while submitting. Please try again.');
      if (btn) {
        btn.disabled = false;
        btn.style.opacity = '';
      }
    });
});

function closeModal() {
  window.location.href = '../dashboard/';
}
window.closeModal = closeModal;

/* ── MOBILE MENU TOGGLE ─────────────────────────────── */
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

if (menuToggle && sidebar) {
  menuToggle.addEventListener('click', function () {
    sidebar.classList.toggle('open');
  });

  document.addEventListener('click', function (e) {
    if (window.innerWidth <= 992 &&
      !sidebar.contains(e.target) &&
      !menuToggle.contains(e.target) &&
      sidebar.classList.contains('open')) {
      sidebar.classList.remove('open');
    }
  });
}

initAbstractWysiwyg();
initEditorCommentsWysiwyg();
