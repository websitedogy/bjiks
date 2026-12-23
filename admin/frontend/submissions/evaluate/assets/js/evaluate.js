(function () {
  function allEthicsChecked() {
    return ['ethics_conflict', 'ethics_expertise', 'ethics_confidentiality', 'ethics_objectivity', 'ethics_timeliness']
      .every(function (id) {
        var el = document.getElementById(id);
        return el && el.checked;
      });
  }

  function recommendationSelected() {
    return document.querySelector('input[name="recommendation"]:checked') !== null;
  }

  function updateUi() {
    document.querySelectorAll('[data-ethics]').forEach(function (item) {
      var cb = item.querySelector('input[type="checkbox"]');
      item.classList.toggle('checked', !!(cb && cb.checked));
    });
    document.querySelectorAll('[data-rec]').forEach(function (item) {
      var radio = item.querySelector('input[type="radio"]');
      item.classList.toggle('selected', !!(radio && radio.checked));
    });
    var btn = document.getElementById('submitBtn');
    if (btn) {
      btn.disabled = !(allEthicsChecked() && recommendationSelected());
    }
  }

  function initWysiwyg(textareaId, containerId) {
    var textarea = document.getElementById(textareaId);
    var container = document.getElementById(containerId);
    if (!textarea || !container || typeof Quill === 'undefined') return;

    var quill = new Quill(container, {
      theme: 'snow',
      modules: {
        toolbar: [
          ['bold', 'italic', 'underline'],
          [{ list: 'ordered' }, { list: 'bullet' }],
          ['clean']
        ]
      },
      placeholder: textarea.getAttribute('placeholder') || ''
    });

    quill.on('text-change', function () {
      textarea.value = quill.root.innerHTML === '<p><br></p>' ? '' : quill.root.innerHTML;
      updateUi();
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    initWysiwyg('editor_comments', 'editor_comments_wysiwyg');
    initWysiwyg('author_comments', 'author_comments_wysiwyg');

    document.querySelectorAll('#adminEvalForm input').forEach(function (el) {
      el.addEventListener('change', updateUi);
    });

    var form = document.getElementById('adminEvalForm');
    if (form) {
      form.addEventListener('submit', function () {
        var btn = document.getElementById('submitBtn');
        if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<span class="material-icons">hourglass_empty</span> Submitting…';
        }
      });
    }

    updateUi();
  });
})();
