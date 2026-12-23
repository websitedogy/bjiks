(function () {
    const cfg = window.BJIKS_PAGE_EDITOR || {};
    const ARTICLE_ID = Number(cfg.articleId || 0);
    const UPLOAD_URL = cfg.uploadUrl || '';
    const PREVIEW_URL = cfg.previewUrl || '';

    const CM_OPTS = {
        theme: 'monokai',
        lineNumbers: true,
        autoCloseTags: true,
        autoCloseBrackets: true,
        lineWrapping: true,
        tabSize: 2,
        indentWithTabs: false,
    };

    const contentEd = CodeMirror.fromTextArea(
        document.getElementById('editor-content'),
        Object.assign({}, CM_OPTS, { mode: 'htmlmixed' })
    );

    setTimeout(function () {
        contentEd.refresh();
    }, 50);

    function setUploadStatus(message, type) {
        const el = document.getElementById('pageImageStatus');
        if (!el) return;
        el.textContent = message;
        el.className = 'upload-status' + (type ? ' ' + type : '');
    }

    function buildImageTag(path) {
        return '<img src="' + path + '" alt="Description">';
    }

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    async function copyText(text) {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        const temp = document.createElement('textarea');
        temp.value = text;
        temp.style.position = 'fixed';
        temp.style.left = '-9999px';
        document.body.appendChild(temp);
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
    }

    function renderPageImages(images) {
        const list = document.getElementById('pageImageList');
        const empty = document.getElementById('pageImagesEmpty');
        list.innerHTML = '';

        if (!images.length) {
            empty.style.display = 'block';
            return;
        }

        empty.style.display = 'none';
        images.forEach(function (image) {
            const previewSrc = image.url || image.path;
            const card = document.createElement('div');
            card.className = 'image-path-card';
            card.innerHTML =
                '<img src="' + escapeHtml(previewSrc) + '" alt="' + escapeHtml(image.name) + '">' +
                '<div class="image-path-fields">' +
                    '<div class="image-path-name">' + escapeHtml(image.name) + '</div>' +
                    '<div class="image-path-input-wrap">' +
                        '<input class="image-path-input" type="text" readonly value="' + escapeHtml(image.path) + '">' +
                        '<button type="button" class="btn btn-navy btn-sm copy-path-btn">' +
                            '<i class="fas fa-copy"></i> Copy Path' +
                        '</button>' +
                    '</div>' +
                    '<div class="image-path-hint">' + escapeHtml(buildImageTag(image.path)) + '</div>' +
                '</div>';

            card.querySelector('.copy-path-btn').addEventListener('click', async function () {
                try {
                    await copyText(image.path);
                    setUploadStatus('Path copied. Paste it into your HTML code.', 'success');
                } catch (err) {
                    setUploadStatus('Could not copy path. Please copy manually.', 'error');
                }
            });

            list.appendChild(card);
        });
    }

    async function loadPageImages() {
        try {
            const res = await fetch(UPLOAD_URL + '?issue_id=' + ARTICLE_ID);
            const data = await res.json();
            if (data.ok) {
                renderPageImages(data.images || []);
            }
        } catch (err) {
            setUploadStatus('Could not load uploaded images.', 'error');
        }
    }

    const uploadBtn = document.getElementById('pageImageUploadBtn');
    if (uploadBtn) {
        uploadBtn.addEventListener('click', async function () {
            const input = document.getElementById('pageImageInput');
            if (!input.files || !input.files[0]) {
                setUploadStatus('Please choose an image first.', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('issue_id', String(ARTICLE_ID));
            formData.append('image', input.files[0]);

            setUploadStatus('Uploading...', '');
            uploadBtn.disabled = true;

            try {
                const res = await fetch(UPLOAD_URL, { method: 'POST', body: formData });
                const data = await res.json();
                if (!data.ok) {
                    setUploadStatus(data.error || 'Upload failed.', 'error');
                    return;
                }

                input.value = '';
                setUploadStatus('Image uploaded successfully. Copy the path below.', 'success');
                await loadPageImages();
            } catch (err) {
                setUploadStatus('Upload failed. Please try again.', 'error');
            } finally {
                uploadBtn.disabled = false;
            }
        });
    }

    loadPageImages();

    window.switchTab = function (tab, btn) {
        document.querySelectorAll('.tab-btn').forEach(function (b) {
            b.classList.remove('active');
        });
        btn.classList.add('active');
        document.querySelectorAll('.code-panel').forEach(function (p) {
            p.classList.remove('active');
        });
        document.getElementById('panel-' + tab).classList.add('active');
        document.getElementById('template-row').style.display = tab === 'content' ? 'flex' : 'none';
        setTimeout(function () {
            if (tab === 'content') {
                contentEd.refresh();
            }
        }, 20);
    };

    window.openPreview = function () {
        if (!PREVIEW_URL) return;
        window.open(PREVIEW_URL, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');
    };

    window.prepSave = function () {
        document.getElementById('save-content').value = contentEd.getValue();
    };

    const TEMPLATES = {
        basic: `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic Page</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h1 { color: #333; }
        button { padding: 10px 20px; background: #002147; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to My Page</h1>
        <p>This is a basic HTML page template. Edit this content freely.</p>
        <button>Click Me!</button>
    </div>
</body>
</html>`,

        article: `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article Page</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Georgia, serif; margin: 0; background: #fafafa; color: #222; }
        header { background: #002147; color: #fff; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        header h1 { font-size: 20px; margin: 0; }
        nav ul { list-style: none; display: flex; gap: 20px; margin: 0; padding: 0; }
        nav a { color: #D4AF37; text-decoration: none; font-family: Arial, sans-serif; font-size: 14px; }
        main { max-width: 720px; margin: 40px auto; padding: 0 20px; }
        article h1 { font-size: 32px; margin-bottom: 8px; }
        .meta { color: #888; font-size: 13px; font-family: Arial, sans-serif; margin-bottom: 24px; }
        p { line-height: 1.8; margin-bottom: 16px; }
        footer { text-align: center; padding: 20px; font-size: 12px; color: #999; font-family: Arial, sans-serif; border-top: 1px solid #eee; margin-top: 40px; }
    </style>
</head>
<body>
    <header>
        <h1>My Website</h1>
        <nav><ul><li><a href="#home">Home</a></li><li><a href="#about">About</a></li></ul></nav>
    </header>
    <main>
        <article>
            <h1>Article Title Goes Here</h1>
            <p class="meta">By Author Name &middot; Published on January 1, 2025</p>
            <p>This is the main content of your article.</p>
        </article>
    </main>
    <footer><p>&copy; 2025 My Website.</p></footer>
</body>
</html>`,

        landing: `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, sans-serif; }
        .hero { background: linear-gradient(135deg, #002147, #004080); color: #fff; padding: 80px 20px; text-align: center; }
        .hero h1 { font-size: 42px; margin-bottom: 16px; }
        .cta-btn { padding: 14px 32px; background: #D4AF37; color: #002147; border: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; }
    </style>
</head>
<body>
    <section class="hero">
        <h1>Welcome to Our Service</h1>
        <p>Discover amazing features and solutions for your needs.</p>
        <button class="cta-btn">Get Started</button>
    </section>
</body>
</html>`,
    };

    window.loadTemplate = function (name) {
        if (!TEMPLATES[name]) return;
        if (contentEd.getValue().trim() && !confirm('Replace current content with the template?')) return;
        contentEd.setValue(TEMPLATES[name]);
    };
})();
