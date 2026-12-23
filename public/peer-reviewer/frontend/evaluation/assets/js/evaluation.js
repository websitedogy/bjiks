const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const quillEditors = {};

        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
            });
        }
        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            });
        }

        function allEthicsChecked() {
            return ['ethics_conflict', 'ethics_expertise', 'ethics_confidentiality', 'ethics_objectivity', 'ethics_timeliness']
                .every(id => document.getElementById(id)?.checked);
        }

        function recommendationSelected() {
            return document.querySelector('input[name="recommendation"]:checked') !== null;
        }

        function updateEthicsStyles() {
            document.querySelectorAll('[data-ethics]').forEach(item => {
                const cb = item.querySelector('input[type="checkbox"]');
                item.classList.toggle('checked', cb && cb.checked);
            });
        }

        function updateRecStyles() {
            document.querySelectorAll('[data-rec]').forEach(item => {
                const radio = item.querySelector('input[type="radio"]');
                item.classList.toggle('selected', radio && radio.checked);
            });
        }

        function initReviewWysiwyg(textareaId, containerId) {
            const textarea = document.getElementById(textareaId);
            const container = document.getElementById(containerId);
            if (!textarea || !container || typeof Quill === 'undefined') return;

            const quill = new Quill(container, {
                theme: 'snow',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            quill.root.innerHTML = textarea.value || '';
            quill.on('text-change', () => {
                textarea.value = quill.root.innerHTML.trim();
                updateForm();
            });
            quillEditors[textareaId] = quill;
        }

        function updateProgress() {
            let pct = 0;
            const ethicsCount = ['ethics_conflict', 'ethics_expertise', 'ethics_confidentiality', 'ethics_objectivity', 'ethics_timeliness']
                .filter(id => document.getElementById(id)?.checked).length;
            pct += (ethicsCount / 5) * 40;

            if (document.getElementById('editor_comments')?.value.trim() || document.getElementById('author_comments')?.value.trim()) {
                pct += 20;
            }
            if (recommendationSelected()) pct += 40;

            const fill = document.getElementById('progressFill');
            const label = document.getElementById('progressLabel');
            if (fill) fill.style.width = pct + '%';
            if (label) label.textContent = Math.round(pct) + '% complete';

            const stepEthics = document.getElementById('stepEthics');
            const stepSummary = document.getElementById('stepSummary');
            const stepFeedback = document.getElementById('stepFeedback');
            const stepDecision = document.getElementById('stepDecision');

            if (stepEthics) stepEthics.className = 'progress-step' + (ethicsCount === 5 ? ' done' : (ethicsCount > 0 ? ' active' : ''));
            if (stepSummary) stepSummary.className = 'progress-step' + (ethicsCount === 5 ? ' done' : '');
            if (stepFeedback) stepFeedback.className = 'progress-step' + ((document.getElementById('editor_comments')?.value.trim() || document.getElementById('author_comments')?.value.trim()) ? ' done' : '');
            if (stepDecision) stepDecision.className = 'progress-step' + (recommendationSelected() ? ' done' : '');
        }

        function updateForm() {
            updateEthicsStyles();
            updateRecStyles();
            updateProgress();

            const ready = allEthicsChecked() && recommendationSelected();
            const btn = document.getElementById('submitBtn');
            const hint = document.getElementById('submitHint');

            if (btn) btn.disabled = !ready;
            if (hint) {
                if (ready) {
                    hint.innerHTML = 'All required fields complete. You may now <strong>submit your evaluation</strong>.';
                } else if (!allEthicsChecked()) {
                    hint.innerHTML = 'Please confirm all <strong>ethics disclosures</strong> to continue.';
                } else {
                    hint.innerHTML = 'Select an <strong>editorial recommendation</strong> to enable submission.';
                }
            }
        }

        document.querySelectorAll('[data-ethics]').forEach(item => {
            item.addEventListener('click', (e) => {
                if (e.target.tagName !== 'INPUT') {
                    const cb = item.querySelector('input[type="checkbox"]');
                    if (cb && !cb.disabled) {
                        cb.checked = !cb.checked;
                        updateForm();
                    }
                }
            });
        });

        initReviewWysiwyg('editor_comments', 'editor_comments_wysiwyg');
        initReviewWysiwyg('author_comments', 'author_comments_wysiwyg');
        updateForm();