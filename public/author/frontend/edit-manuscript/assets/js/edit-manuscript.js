/* ── WORD COUNT ───────────────────────────────────────── */
function countWords(textarea, countId, maxWords) {
  const text = textarea.value.trim();
  const words = text ? text.split(/\s+/).length : 0;
  document.getElementById(countId).textContent = words;
}

/* ── FILE HANDLING ─────────────────────────────────────── */
function handleFile(input, previewId, nameId) {
  const file = input.files[0];
  if (file) {
    document.getElementById(previewId).classList.add('show');
    document.getElementById(nameId).textContent = file.name;
  }
}

function removeFile(inputId, previewId) {
  document.getElementById(inputId).value = '';
  document.getElementById(previewId).classList.remove('show');
}

document.querySelectorAll('.file-drop').forEach(function(el) {
  el.addEventListener('click', function(e) {
    if (e.target.tagName === 'INPUT') return;
    const inputId = el.dataset.input;
    if (inputId) document.getElementById(inputId).click();
  });
  el.addEventListener('dragover', function(e) {
    e.preventDefault();
    el.classList.add('dragover');
  });
  el.addEventListener('dragleave', function() {
    el.classList.remove('dragover');
  });
  el.addEventListener('drop', function(e) {
    e.preventDefault();
    el.classList.remove('dragover');
    const targetInput = el.querySelector('input[type="file"]');
    if (!targetInput || !e.dataTransfer.files.length) return;
    targetInput.files = e.dataTransfer.files;
    handleFile(targetInput, el.dataset.preview, el.dataset.name);
  });
});

/* ── FORM VALIDATION ─────────────────────────────────── */
document.getElementById('editForm').addEventListener('submit', function(e) {
  const title = document.getElementById('articleTitle').value.trim();
  const abstract = document.getElementById('abstractText').value.trim();
  const keywords = document.getElementById('keywords').value.trim();
  
  if (!title || !abstract || !keywords) {
    e.preventDefault();
    alert('Please fill in all required fields.');
    return false;
  }
  
  // Check abstract word count
  const abstractWords = abstract.split(/\s+/).length;
  if (abstractWords > 250) {
    e.preventDefault();
    alert('Abstract must be 250 words or less.');
    return false;
  }
});

// Initialize word count on page load
countWords(document.getElementById('abstractText'), 'abstractCount', 250);

/* ── MOBILE MENU ─────────────────────────────────────── */
const menuToggle = document.getElementById('menuToggle');
const sidebar = document.getElementById('sidebar');

if (menuToggle) {
  menuToggle.addEventListener('click', function() {
    sidebar.classList.toggle('open');
  });

  document.addEventListener('click', function(e) {
    if (window.innerWidth <= 992 && 
        !sidebar.contains(e.target) && 
        !menuToggle.contains(e.target) &&
        sidebar.classList.contains('open')) {
      sidebar.classList.remove('open');
    }
  });
}