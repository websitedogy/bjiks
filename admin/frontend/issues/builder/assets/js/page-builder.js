(function () {
    const cfg = window.BJIKS_PAGE_BUILDER || {};
    const ISSUE_ID = Number(cfg.issueId || 0);
    const UPLOAD_URL = cfg.uploadUrl || '';
    const PDF_UPLOAD_URL = cfg.pdfUploadUrl || '';
    const AUTOSAVE_URL = cfg.autosaveUrl || '';
    const PREVIEW_URL = cfg.previewUrl || '';
    const WEB_BASE_PATH = String(cfg.webBasePath || '').replace(/\/+$/, '');
    const init = cfg.initialData || {};

    let state = {
        authors: Array.isArray(init.authors) && init.authors.length ? init.authors : [{ name: '', citation_name: '', orcid_url: '', affiliation: '', sup: '' }],
        editors: Array.isArray(init.editors) && init.editors.length ? init.editors : [{ name: '', university: '', scholar_url: '' }],
        reviewers: Array.isArray(init.reviewers) && init.reviewers.length ? init.reviewers : [{ name: '', university: '', scholar_url: '' }],
        sections: Array.isArray(init.sections) && init.sections.length
            ? init.sections.map(normalizeSectionNode)
            : [normalizeSectionNode({ heading: '1. Introduction', anchor: 'introduction', mode: 'rich', content: '' })],
        body_mode: init.body_mode === 'html' ? 'html' : 'sections',
        references_mode: (init.references_mode === 'lines' || init.references_mode === 'html') ? init.references_mode : 'rich',
    };

    let abstractRte = null;
    let referencesRte = null;
    let sectionRtes = {};
    let rteCounter = 0;
    let autosaveReady = false;
    let autosaveRevision = 0;
    let autosavedRevision = 0;
    let autosaveTimer = null;
    let autosaveQueue = Promise.resolve();

    function pageImageUrl(image) {
        if (image && image.url) return String(image.url);
        const path = String(image && image.path || '').replace(/^\/+/, '');
        return path ? WEB_BASE_PATH + '/' + path : '';
    }

    function normalizePageImageUrls(html) {
        return String(html || '').replace(
            /(<img\b[^>]*?\bsrc\s*=\s*)(["'])((?:\.{1,2}\/)*)(uploads\/issues\/\d+\/[^"']+)\2/gi,
            function (_match, attr, quote, _relativePrefix, imagePath) {
                return attr + quote + pageImageUrl({ path: imagePath }) + quote;
            }
        );
    }

    function esc(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function svgSizeStyle(widthValue, heightValue) {
        const width = String(widthValue || '').trim();
        const height = String(heightValue || '').trim();
        const isValidDimension = function (value) {
            return !value || (/^\d+(?:\.\d+)?$/.test(value) && Number(value) > 0 && Number(value) <= 5000);
        };
        if (!isValidDimension(width) || !isValidDimension(height)) return null;

        return 'max-width:100%;' +
            (width ? 'width:' + Number(width) + 'px;' : '') +
            (height ? 'height:' + Number(height) + 'px;' : 'height:auto;');
    }

    function normalizeSectionNode(section) {
        const node = Object.assign({}, section || {});
        node.heading = String(node.heading || '');
        node.anchor = String(node.anchor || '');
        node.mode = node.mode === 'html' ? 'html' : 'rich';
        node.content = String(node.content || '');
        node.subsections = Array.isArray(node.subsections) ? node.subsections.map(normalizeSectionNode) : [];
        return node;
    }

    function stripTags(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = String(html || '');
        return (tmp.textContent || tmp.innerText || '').replace(/\s+/g, ' ').trim();
    }

    function slugify(str) {
        return String(str || '')
            .toLowerCase()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '') || 'section';
    }

    function val(id) {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }

    function setVal(id, v) {
        const el = document.getElementById(id);
        if (el) el.value = v == null ? '' : String(v);
    }

    function initKeywordEditor() {
        const editor = document.getElementById('keyword-editor');
        const entry = document.getElementById('f-keyword-entry');
        const hidden = document.getElementById('f-keywords');
        if (!editor || !entry || !hidden) return;

        let keywords = [];

        function syncHidden() {
            if (hidden) hidden.value = keywords.join(', ');
        }

        function render() {
            editor.querySelectorAll('.keyword-chip').forEach(function (chip) {
                chip.remove();
            });

            keywords.forEach(function (keyword, index) {
                const chip = document.createElement('span');
                chip.className = 'keyword-chip';

                const label = document.createElement('span');
                label.textContent = keyword;

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'keyword-remove';
                remove.setAttribute('aria-label', 'Remove ' + keyword);
                remove.textContent = '\u00d7';
                remove.addEventListener('click', function () {
                    keywords.splice(index, 1);
                    syncHidden();
                    render();
                    entry.focus();
                });

                chip.appendChild(label);
                chip.appendChild(remove);
                editor.insertBefore(chip, entry);
            });

            syncHidden();
        }

        function addKeywords(raw) {
            String(raw || '')
                .split(/[,;]/)
                .map(function (keyword) { return keyword.trim(); })
                .filter(function (keyword, index, all) {
                    if (!keyword) return false;
                    const lower = keyword.toLowerCase();
                    return all.findIndex(function (item) {
                        return item.toLowerCase() === lower;
                    }) === index && !keywords.some(function (existing) {
                        return existing.toLowerCase() === lower;
                    });
                })
                .forEach(function (keyword) {
                    keywords.push(keyword);
                });
            entry.value = '';
            render();
        }

        String(hidden.value || '')
            .split(/[,;]/)
            .map(function (keyword) { return keyword.trim(); })
            .filter(Boolean)
            .forEach(function (keyword) {
                if (!keywords.some(function (item) { return item.toLowerCase() === keyword.toLowerCase(); })) {
                    keywords.push(keyword);
                }
            });
        render();

        entry.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ',') {
                event.preventDefault();
                addKeywords(entry.value);
            } else if (event.key === 'Backspace' && !entry.value && keywords.length) {
                keywords.pop();
                syncHidden();
                render();
            }
        });

        entry.addEventListener('paste', function (event) {
            const pasted = event.clipboardData ? event.clipboardData.getData('text') : '';
            if (/[,;]/.test(pasted)) {
                event.preventDefault();
                addKeywords(entry.value + pasted);
            }
        });

        entry.addEventListener('blur', function () {
            if (entry.value.trim()) addKeywords(entry.value);
        });

        editor.addEventListener('click', function (event) {
            if (event.target === editor) entry.focus();
        });
    }

    function textBlockToHtml(text) {
        const lines = String(text || '').replace(/\r\n/g, '\n').split('\n');
        const out = [];
        let buf = [];

        function flushPara() {
            if (!buf.length) return;
            const joined = buf.join(' ').trim();
            if (joined) {
                out.push('<p>' + esc(joined) + '</p>');
            }
            buf = [];
        }

        lines.forEach(function (line) {
            const trimmed = line.trim();
            if (trimmed === '') {
                flushPara();
            } else if (trimmed.startsWith('#### ')) {
                flushPara();
                out.push('<h4>' + esc(trimmed.slice(5).trim()) + '</h4>');
            } else if (trimmed.startsWith('### ')) {
                flushPara();
                out.push('<h3>' + esc(trimmed.slice(4).trim()) + '</h3>');
            } else {
                buf.push(trimmed);
            }
        });
        flushPara();
        return out.join('\n');
    }

    function ensureHtml(raw) {
        const s = String(raw || '').trim();
        if (!s) return '';
        if (/<[a-z][a-z0-9:-]*\b[^>]*>/i.test(s)) {
            return s;
        }
        return textBlockToHtml(s);
    }

    function normalizeReferenceSpacing(root, editorMode, removeEmpty) {
        root.querySelectorAll('p, li').forEach(function (entry) {
            if (removeEmpty && !entry.textContent.trim() && !entry.querySelector('img, table, svg')) {
                entry.remove();
                return;
            }

            [
                'margin', 'margin-block', 'margin-block-start', 'margin-block-end',
                'margin-top', 'margin-right', 'margin-bottom', 'margin-left',
                'padding', 'padding-block', 'padding-block-start', 'padding-block-end',
                'padding-top', 'padding-right', 'padding-bottom', 'padding-left',
                'line-height', 'text-indent', 'text-align', 'white-space',
            ].forEach(function (property) {
                entry.style.removeProperty(property);
            });
            entry.style.margin = '0 0 0.65em';
            entry.style.lineHeight = '1.6';
            entry.style.textAlign = 'left';

            if (editorMode && entry.tagName === 'P') {
                entry.style.paddingLeft = '35px';
                entry.style.textIndent = '-35px';
            }
        });
    }

    function normalizeRichLinkStyles(root) {
        root.querySelectorAll('a').forEach(function (anchor) {
            anchor.style.removeProperty('color');
            anchor.querySelectorAll('[style]').forEach(function (child) {
                child.style.removeProperty('color');
            });
        });
    }

    function normalizeArticleTypography(root) {
        function hasOfficeFormatting(element) {
            let current = element;
            while (current) {
                const classes = typeof current.className === 'string' ? current.className : '';
                const inlineStyle = current.getAttribute('style') || '';
                if (/\bMso[A-Za-z0-9_-]*/i.test(classes) || /\bmso-[\w-]+\s*:/i.test(inlineStyle)) {
                    return true;
                }
                if (current === root) break;
                current = current.parentElement;
            }
            return false;
        }

        const styledElements = Array.from(root.querySelectorAll('[style]'));
        if (root.nodeType === 1 && root.hasAttribute('style')) {
            styledElements.unshift(root);
        }
        styledElements.forEach(function (element) {
            if (!hasOfficeFormatting(element)) return;

            ['font-family', 'font-size', 'line-height'].forEach(function (property) {
                element.style.removeProperty(property);
            });
            if (!element.getAttribute('style').trim()) {
                element.removeAttribute('style');
            }
        });

        const fontElements = Array.from(root.querySelectorAll('font[face], font[size]'));
        if (root.nodeType === 1 && root.matches('font[face], font[size]')) {
            fontElements.unshift(root);
        }
        fontElements.forEach(function (element) {
            if (!hasOfficeFormatting(element)) return;
            element.removeAttribute('face');
            element.removeAttribute('size');
        });
    }

    function normalizeArticleTypographyHtml(html) {
        const container = document.createElement('div');
        container.innerHTML = String(html || '');
        normalizeArticleTypography(container);
        return container.innerHTML;
    }

    /**
     * Self-hosted TinyMCE Rich Text Editor with full formatting, tables, lists, links, images & code view
     */
    function createRichEditor(hostEl, opts) {
        const options = opts || {};
        const minHeight = options.minHeight || 260;
        const editorId = 'bjiks-rte-' + (++rteCounter);
        let initialHtml = normalizePageImageUrls(ensureHtml(options.initialHtml || ''));
        const richContentContainer = document.createElement('div');
        richContentContainer.innerHTML = initialHtml;
        normalizeRichLinkStyles(richContentContainer);
        if (options.normalizeTypography) {
            normalizeArticleTypography(richContentContainer);
        }
        initialHtml = richContentContainer.innerHTML;
        if (options.compactParagraphs) {
            normalizeReferenceSpacing(richContentContainer, true, false);
            initialHtml = richContentContainer.innerHTML;
        }

        hostEl.innerHTML = '';
        const ta = document.createElement('textarea');
        ta.id = editorId;
        ta.className = 'form-control';
        ta.value = initialHtml;
        hostEl.appendChild(ta);

        function reportEditorInitFailure(error) {
            if (error) {
                console.error('Rich editor failed to initialize:', error);
            }
        }

        if (typeof window.tinymce !== 'undefined') {
            const initPromise = window.tinymce.init({
                selector: '#' + editorId,
                base_url: './assets/vendor/tinymce',
                suffix: '.min',
                height: minHeight,
                menubar: 'file edit view insert format tools table help',
                branding: false,
                promotion: false,
                relative_urls: false,
                remove_script_host: false,
                convert_urls: false,
                extended_valid_elements: 'svg[*],defs[*],marker[*],path[*],rect[*],line[*],circle[*],ellipse[*],polyline[*],polygon[*],g[*],text[*],tspan[*],linearGradient[*],radialGradient[*],stop[*],clipPath[*],use[*],title[*],desc[*],figure[*],figcaption[*]',
                paste_data_images: true,
                paste_webkit_styles: 'all',
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'wordcount'
                ],
                toolbar:
                    'undo redo | blocks fontsize | bold italic underline strikethrough | ' +
                    'forecolor backcolor | alignleft aligncenter alignright alignjustify | ' +
                    'bullist numlist outdent indent | link citation image table customtable flowchart bargraph blockquote charmap | ' +
                    'removeformat code fullscreen',
                content_style:
                    "body { font-family: 'Libre Baskerville', Georgia, serif; font-size: 14px; line-height: 1.6; color: #2c3e50; } " +
                    (options.compactParagraphs ? "p, li { margin: 0 0 0.65em; line-height: 1.6; text-align: left; } " : '') +
                    "h2, h3, h4 { color: #1A2A44; } " +
                    "a, a *, a.citation, a.citation * { color: #0056b3 !important; text-decoration: none; font-weight: 500; } " +
                    "table { width: 100%; border-collapse: collapse; margin: 16px 0; } " +
                    "th, td { border: 1px solid #d5d0bc; padding: 8px 10px; text-align: left; } " +
                    "th { background: #1A2A44; color: #fff; }",
                placeholder: options.placeholder || 'Start typing...',
                images_upload_handler: function (blobInfo) {
                    return new Promise(function (resolve, reject) {
                        if (!UPLOAD_URL) {
                            reject('Upload URL not configured');
                            return;
                        }
                        const fd = new FormData();
                        fd.append('issue_id', String(ISSUE_ID));
                        fd.append('image', blobInfo.blob(), blobInfo.filename());
                        fetch(UPLOAD_URL, { method: 'POST', body: fd })
                            .then(function (res) { return res.json(); })
                            .then(function (data) {
                                const image = data && data.image ? data.image : data;
                                const imageUrl = data && data.ok ? pageImageUrl(image) : '';
                                if (imageUrl) {
                                    resolve(imageUrl);
                                } else {
                                    reject((data && data.error) || 'Image upload failed');
                                }
                            })
                            .catch(function (err) {
                                reject('Upload error: ' + err.message);
                            });
                    });
                },
                setup: function (editor) {
                    editor.ui.registry.addButton('customtable', {
                        text: 'Custom Table',
                        tooltip: 'Insert a table with custom rows and columns',
                        onAction: function () {
                            editor.execCommand('mceInsertTableDialog');
                        }
                    });
                    editor.on('PastePostProcess', function (event) {
                        normalizeRichLinkStyles(event.node);
                        if (options.normalizeTypography) {
                            normalizeArticleTypography(event.node);
                        }
                        if (options.compactParagraphs) {
                            normalizeReferenceSpacing(event.node, true, true);
                        }
                        scheduleBuilderAutosave();
                    });
                    editor.ui.registry.addButton('citation', {
                        text: 'Cite',
                        tooltip: 'Insert Interlinked Citation (#RefId)',
                        onAction: function () {
                            const refText = prompt('Citation display text (e.g. Deshpande, 2011):', '');
                            if (!refText || !refText.trim()) return;
                            const refId = prompt('Reference Anchor ID (e.g. Deshpande2011):', refText.replace(/[^a-zA-Z0-9]/g, ''));
                            if (!refId || !refId.trim()) return;
                            editor.insertContent('<a href="#' + esc(refId.trim()) + '" class="citation">' + esc(refText.trim()) + '</a>');
                        }
                    });
                    editor.ui.registry.addButton('flowchart', {
                        text: 'Flowchart',
                        tooltip: 'Insert No-Code SVG Flowchart',
                        onAction: function () {
                            editor.windowManager.open({
                                title: 'Insert Flowchart',
                                size: 'large',
                                body: {
                                    type: 'panel',
                                    items: [
                                        {
                                            type: 'input',
                                            name: 'caption',
                                            label: 'Figure Caption',
                                            placeholder: 'Figure 1: Research & Community Resilience Flowchart',
                                        },
                                        {
                                            type: 'input',
                                            name: 'width',
                                            label: 'Width (px, optional)',
                                            placeholder: 'Auto',
                                        },
                                        {
                                            type: 'input',
                                            name: 'height',
                                            label: 'Height (px, optional)',
                                            placeholder: 'Auto',
                                        },
                                        {
                                            type: 'textarea',
                                            name: 'steps',
                                            label: 'Steps (one per line: Title | Subtitle)',
                                            placeholder: 'Field Survey | (N = 320)\nQuantitative & | Qualitative Coding\nResilience Index | Modeling\nPolicy | Recommendations',
                                        },
                                    ],
                                },
                                initialData: {
                                    caption: 'Figure 1: Process Flowchart',
                                    steps: 'Field Survey | (N = 320)\nQuantitative & | Qualitative Coding\nResilience Index | Modeling\nPolicy | Recommendations',
                                },
                                buttons: [
                                    { type: 'cancel', name: 'cancel', text: 'Cancel' },
                                    { type: 'submit', name: 'insert', text: 'Insert Flowchart', primary: true },
                                ],
                                onSubmit: function (api) {
                                    const d = api.getData();
                                    const sizeStyle = svgSizeStyle(d.width, d.height);
                                    if (sizeStyle === null) {
                                        editor.notificationManager.open({
                                            text: 'Width and height must be positive numbers up to 5000 pixels.',
                                            type: 'error',
                                        });
                                        return;
                                    }
                                    const lines = String(d.steps || '').split(/\r?\n/).map(function (l) { return l.trim(); }).filter(Boolean);
                                    if (!lines.length) { api.close(); return; }
                                    const boxW = 155, boxH = 66, gap = 26, padX = 12, padY = 14;
                                    const totalW = padX * 2 + lines.length * boxW + (lines.length - 1) * gap;
                                    const totalH = padY * 2 + boxH;
                                    let svgInner = '<defs><marker id="bjiksArrow" markerWidth="8" markerHeight="8" refX="7" refY="3.5" orient="auto"><path d="M0,0 L8,3.5 L0,7 Z" fill="#1A2A44"/></marker></defs>';
                                    lines.forEach(function (line, i) {
                                        const parts = line.split('|');
                                        const t1 = esc((parts[0] || '').trim());
                                        const t2 = esc((parts[1] || '').trim());
                                        const x = padX + i * (boxW + gap);
                                        const cx = x + boxW / 2;
                                        svgInner += '<rect x="' + x + '" y="' + padY + '" width="' + boxW + '" height="' + boxH + '" rx="6" fill="#1A2A44" stroke="#a67e33" stroke-width="2"/>';
                                        if (t2) {
                                            svgInner += '<text x="' + cx + '" y="' + (padY + 27) + '" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="11.5" font-weight="700">' + t1 + '</text>';
                                            svgInner += '<text x="' + cx + '" y="' + (padY + 46) + '" text-anchor="middle" fill="#f0d078" font-family="Montserrat, sans-serif" font-size="10.5">' + t2 + '</text>';
                                        } else {
                                            svgInner += '<text x="' + cx + '" y="' + (padY + 37) + '" text-anchor="middle" fill="#ffffff" font-family="Montserrat, sans-serif" font-size="11.5" font-weight="700">' + t1 + '</text>';
                                        }
                                        if (i < lines.length - 1) {
                                            const ax1 = x + boxW + 2;
                                            const ax2 = x + boxW + gap - 4;
                                            const ay = padY + boxH / 2;
                                            svgInner += '<line x1="' + ax1 + '" y1="' + ay + '" x2="' + ax2 + '" y2="' + ay + '" stroke="#1A2A44" stroke-width="2" marker-end="url(#bjiksArrow)"/>';
                                        }
                                    });
                                    const capHtml = d.caption && d.caption.trim() ? '<figcaption>' + esc(d.caption.trim()) + '</figcaption>' : '';
                                    editor.insertContent('<figure><svg viewBox="0 0 ' + totalW + ' ' + totalH + '" style="' + sizeStyle + '" xmlns="http://www.w3.org/2000/svg">' + svgInner + '</svg>' + capHtml + '</figure><p></p>');
                                    api.close();
                                }
                            });
                        }
                    });
                    editor.ui.registry.addButton('bargraph', {
                        text: 'Graph',
                        tooltip: 'Insert No-Code SVG Bar Graph',
                        onAction: function () {
                            editor.windowManager.open({
                                title: 'Insert Bar Graph',
                                size: 'large',
                                body: {
                                    type: 'panel',
                                    items: [
                                        {
                                            type: 'input',
                                            name: 'caption',
                                            label: 'Figure Caption',
                                            placeholder: 'Figure 2: Sectoral Participation & Adaptive Capacity Index (%)',
                                        },
                                        {
                                            type: 'input',
                                            name: 'width',
                                            label: 'Width (px, optional)',
                                            placeholder: 'Auto',
                                        },
                                        {
                                            type: 'input',
                                            name: 'height',
                                            label: 'Height (px, optional)',
                                            placeholder: 'Auto',
                                        },
                                        {
                                            type: 'input',
                                            name: 'unit',
                                            label: 'Value Suffix (e.g. %)',
                                            placeholder: '%',
                                        },
                                        {
                                            type: 'textarea',
                                            name: 'bars',
                                            label: 'Bars (one per line: Label | Numeric Value)',
                                            placeholder: 'SHG Participation | 74\nDigital Literacy | 62\nCredit Access | 68\nSkill Training | 55',
                                        },
                                    ],
                                },
                                initialData: {
                                    caption: 'Figure 2: Comparative Bar Graph',
                                    unit: '%',
                                    bars: 'SHG Participation | 74\nDigital Literacy | 62\nCredit Access | 68\nSkill Training | 55',
                                },
                                buttons: [
                                    { type: 'cancel', name: 'cancel', text: 'Cancel' },
                                    { type: 'submit', name: 'insert', text: 'Insert Graph', primary: true },
                                ],
                                onSubmit: function (api) {
                                    const d = api.getData();
                                    const sizeStyle = svgSizeStyle(d.width, d.height);
                                    if (sizeStyle === null) {
                                        editor.notificationManager.open({
                                            text: 'Width and height must be positive numbers up to 5000 pixels.',
                                            type: 'error',
                                        });
                                        return;
                                    }
                                    const rows = String(d.bars || '').split(/\r?\n/).map(function (l) {
                                        const parts = l.split('|');
                                        const label = (parts[0] || '').trim();
                                        const num = parseFloat((parts[1] || '0').trim());
                                        return label && !isNaN(num) ? { label: label, value: num } : null;
                                    }).filter(Boolean);
                                    if (!rows.length) { api.close(); return; }
                                    const maxVal = Math.max.apply(null, rows.map(function (r) { return r.value; }).concat([1]));
                                    const barW = 68, gap = 34, padL = 44, padR = 24, padT = 26, padB = 46, chartH = 140;
                                    const totalW = Math.max(360, padL + padR + rows.length * barW + (rows.length - 1) * gap);
                                    const totalH = padT + chartH + padB;
                                    const unit = esc((d.unit || '').trim());
                                    let svgInner = '<line x1="' + padL + '" y1="' + (padT + chartH) + '" x2="' + (totalW - padR) + '" y2="' + (padT + chartH) + '" stroke="#1A2A44" stroke-width="1.5"/>';
                                    svgInner += '<line x1="' + padL + '" y1="' + padT + '" x2="' + padL + '" y2="' + (padT + chartH) + '" stroke="#1A2A44" stroke-width="1.5"/>';
                                    rows.forEach(function (r, i) {
                                        const bh = Math.max(4, Math.round((r.value / maxVal) * (chartH - 12)));
                                        const x = padL + 16 + i * (barW + gap);
                                        const y = padT + chartH - bh;
                                        const fill = i % 2 === 0 ? '#1A2A44' : '#a67e33';
                                        svgInner += '<rect x="' + x + '" y="' + y + '" width="' + barW + '" height="' + bh + '" rx="3" fill="' + fill + '"/>';
                                        svgInner += '<text x="' + (x + barW / 2) + '" y="' + (y - 6) + '" text-anchor="middle" fill="#1A2A44" font-family="Montserrat, sans-serif" font-size="11" font-weight="700">' + esc(r.value) + unit + '</text>';
                                        svgInner += '<text x="' + (x + barW / 2) + '" y="' + (padT + chartH + 18) + '" text-anchor="middle" fill="#2c3e50" font-family="Montserrat, sans-serif" font-size="10.5">' + esc(r.label) + '</text>';
                                    });
                                    const capHtml = d.caption && d.caption.trim() ? '<figcaption>' + esc(d.caption.trim()) + '</figcaption>' : '';
                                    editor.insertContent('<figure><svg viewBox="0 0 ' + totalW + ' ' + totalH + '" style="' + sizeStyle + '" xmlns="http://www.w3.org/2000/svg">' + svgInner + '</svg>' + capHtml + '</figure><p></p>');
                                    api.close();
                                }
                            });
                        }
                    });
                    editor.on('change input undo redo keyup', function () {
                        if (typeof options.onChange === 'function') {
                            options.onChange(editor.getContent());
                        }
                        scheduleBuilderAutosave();
                    });
                },
            });
            if (initPromise && typeof initPromise.catch === 'function') {
                initPromise.catch(reportEditorInitFailure);
            }
        } else {
            reportEditorInitFailure(new Error('TinyMCE script is unavailable.'));
        }

        return {
            id: editorId,
            getHtml: function () {
                if (typeof window.tinymce !== 'undefined') {
                    const inst = window.tinymce.get(editorId);
                    if (inst) {
                        return inst.getContent().trim();
                    }
                }
                return ta.value.trim();
            },
            destroy: function () {
                if (typeof window.tinymce !== 'undefined') {
                    const inst = window.tinymce.get(editorId);
                    if (inst) {
                        inst.remove();
                    }
                }
            },
        };
    }

    function populateStaticFields() {
        setVal('f-title', init.title);
        setVal('f-volume', init.volume);
        setVal('f-issue', init.issue);
        setVal('f-month-range', init.month_range);
        setVal('f-year', init.year);
        setVal('f-doi', init.doi);
        setVal('f-article-class', init.article_class);
        setVal('f-first-page', init.first_page);
        setVal('f-last-page', init.last_page);
        setVal('f-public-code', init.public_code);
        setVal('f-pub-date-iso', init.pub_date_iso);
        setVal('f-corresponding-email', init.corresponding_email);
        setVal('f-pdf-url', init.pdf_url);
        setVal('f-date-received', init.date_received);
        setVal('f-date-revised', init.date_revised);
        setVal('f-date-accepted', init.date_accepted);
        setVal('f-date-published', init.date_published);
        setVal('f-keywords', init.keywords);
        setVal('f-raw-body-html', init.raw_body_html);
        setVal('f-conflict', init.conflict_of_interest);
        setVal('f-funding', init.funding_statement);
        setVal('f-acknowledgement', init.acknowledgement);
        setVal('f-contribution', init.authors_contribution);
        setVal('f-ai-declaration', init.ai_declaration);
        setVal('f-ethical-statement', init.ethical_statement);
        setVal('f-references-lines', init.references_lines);
        setVal('f-references-html', init.references_html);
        setVal('f-apa', init.apa_citation);
        setVal('f-copyright-year', init.copyright_year);
    }

    function renderAuthors() {
        const box = document.getElementById('authors-list');
        box.innerHTML = '';
        state.authors.forEach(function (a, idx) {
            const item = document.createElement('div');
            item.className = 'repeater-item';
            item.innerHTML =
                '<div class="repeater-item-head">' +
                    '<span class="repeater-badge">Author #' + (idx + 1) + '</span>' +
                    '<div class="repeater-controls">' +
                        (state.authors.length > 1 ? '<button type="button" class="btn btn-sm btn-danger" onclick="removeAuthorRow(' + idx + ')"><i class="fas fa-trash"></i></button>' : '') +
                    '</div>' +
                '</div>' +
                '<div class="grid-4">' +
                    '<div class="form-group"><label>Given Name</label><input type="text" class="form-control" value="' + esc(a.name) + '" oninput="updateAuthor(' + idx + ',\'name\',this.value)"></div>' +
                    '<div class="form-group"><label>Family Name</label><input type="text" class="form-control" value="' + esc(a.citation_name) + '" oninput="updateAuthor(' + idx + ',\'citation_name\',this.value)"></div>' +
                    '<div class="form-group"><label>ORCID URL (optional)</label><input type="text" class="form-control" value="' + esc(a.orcid_url) + '" oninput="updateAuthor(' + idx + ',\'orcid_url\',this.value)"></div>' +
                    '<div class="form-group"><label>Superscript # (optional)</label><input type="text" class="form-control" value="' + esc(a.sup) + '" oninput="updateAuthor(' + idx + ',\'sup\',this.value)"></div>' +
                '</div>' +
                '<div class="form-group" style="margin-bottom:0;"><label>Affiliation / Department &amp; University</label><input type="text" class="form-control" value="' + esc(a.affiliation) + '" oninput="updateAuthor(' + idx + ',\'affiliation\',this.value)"></div>';
            box.appendChild(item);
        });
    }

    function renderPeople(type) {
        const listId = type === 'editors' ? 'editors-list' : 'reviewers-list';
        const label = type === 'editors' ? 'Editor' : 'Reviewer';
        const box = document.getElementById(listId);
        box.innerHTML = '';
        state[type].forEach(function (p, idx) {
            const item = document.createElement('div');
            item.className = 'repeater-item';
            item.innerHTML =
                '<div class="repeater-item-head">' +
                    '<span class="repeater-badge">' + label + ' #' + (idx + 1) + '</span>' +
                    '<div class="repeater-controls">' +
                        (state[type].length > 1 ? '<button type="button" class="btn btn-sm btn-danger" onclick="removePersonRow(\'' + type + '\',' + idx + ')"><i class="fas fa-trash"></i></button>' : '') +
                    '</div>' +
                '</div>' +
                '<div class="grid-3" style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">' +
                    '<div class="form-group" style="margin-bottom:0;"><label>Name</label><input type="text" class="form-control" value="' + esc(p.name) + '" oninput="updatePerson(\'' + type + '\',' + idx + ',\'name\',this.value)" placeholder="Dr. Srinivas Katherasala"></div>' +
                    '<div class="form-group" style="margin-bottom:0;"><label>University / Institution</label><input type="text" class="form-control" value="' + esc(p.university) + '" oninput="updatePerson(\'' + type + '\',' + idx + ',\'university\',this.value)" placeholder="Osmania University"></div>' +
                    '<div class="form-group" style="margin-bottom:0;"><label>Google Scholar URL (optional)</label><input type="text" class="form-control" value="' + esc(p.scholar_url) + '" oninput="updatePerson(\'' + type + '\',' + idx + ',\'scholar_url\',this.value)" placeholder="Auto-search if blank"></div>' +
                '</div>';
            box.appendChild(item);
        });
    }

    function syncAndDestroySectionRtes() {
        Object.keys(sectionRtes).forEach(function (idx) {
            const rte = sectionRtes[idx];
            if (rte) {
                const node = getSectionNode(idx);
                if (node && node.mode !== 'html') {
                    node.content = rte.getHtml();
                }
                rte.destroy();
            }
        });
        sectionRtes = {};
    }

    function getSectionNode(path) {
        const parts = String(path).split('.').filter(Boolean).map(Number);
        let nodeList = state.sections;
        let node = null;
        parts.forEach(function (part, index) {
            node = nodeList[part];
            if (index < parts.length - 1 && node) nodeList = node.subsections || [];
        });
        return node || null;
    }

    function getSectionParent(path) {
        const parts = String(path).split('.').filter(Boolean).map(Number);
        if (parts.length === 1) return { list: state.sections, index: parts[0] };
        const parentPath = parts.slice(0, -1).join('.');
        const parent = getSectionNode(parentPath);
        return parent ? { list: parent.subsections, index: parts[parts.length - 1] } : null;
    }

    function renderSectionNode(node, path, level) {
        const item = document.createElement('div');
        item.className = 'repeater-item section-node section-level-' + level;
        const isHtml = node.mode === 'html';
        const levelName = level === 0 ? 'Section' : (level === 1 ? 'Sub-section' : 'Sub-sub-section');
        const headingLabel = level === 0 ? 'Section Heading' : levelName + ' Title (optional)';

        item.innerHTML =
            '<div class="repeater-item-head">' +
                '<span class="repeater-badge">' + levelName + '</span>' +
                '<div class="repeater-controls">' +
                    '<select class="form-control" style="width:auto;padding:4px 8px;font-size:12px;" onchange="updateSection(\'' + path + '\',\'mode\',this.value)">' +
                        '<option value="rich"' + (!isHtml ? ' selected' : '') + '>Rich Editor</option>' +
                        '<option value="html"' + (isHtml ? ' selected' : '') + '>Raw HTML</option>' +
                    '</select>' +
                    (level < 2 ? '<button type="button" class="btn btn-sm btn-gold" onclick="addSubsection(\'' + path + '\')"><i class="fas fa-plus"></i> Add ' + (level === 0 ? 'Sub-section' : 'Sub-sub-section') + '</button>' : '') +
                    ((level > 0 || state.sections.length > 1) ? '<button type="button" class="btn btn-sm btn-danger" title="Remove" onclick="removeSectionRow(\'' + path + '\')"><i class="fas fa-trash"></i></button>' : '') +
                '</div>' +
            '</div>' +
            '<div class="grid-2">' +
                '<div class="form-group"><label>' + headingLabel + '</label><input type="text" class="form-control" value="' + esc(node.heading) + '" oninput="updateSection(\'' + path + '\',\'heading\',this.value)" placeholder="' + (level === 0 ? '1. Introduction' : 'Optional title') + '"></div>' +
                '<div class="form-group"><label>Anchor ID (optional)</label><input type="text" class="form-control" value="' + esc(node.anchor) + '" oninput="updateSection(\'' + path + '\',\'anchor\',this.value)" placeholder="' + (level === 0 ? 'introduction' : 'optional-anchor') + '"></div>' +
            '</div>' +
            '<div class="form-group section-content-group" style="margin-bottom:0;">' +
                '<label>' + (isHtml ? levelName + ' HTML Content' : levelName + ' Content') + '</label>' +
                '<div class="section-editor-host"></div>' +
            '</div>' +
            '<div class="subsections-list"></div>';

        const host = item.querySelector('.section-editor-host');
        if (isHtml) {
            const ta = document.createElement('textarea');
            ta.className = 'form-control code-textarea';
            ta.rows = level === 0 ? 10 : 7;
            ta.placeholder = '<p>HTML content...</p>';
            ta.value = node.content || '';
            ta.addEventListener('input', function () { node.content = ta.value; });
            host.appendChild(ta);
        }

        const subsectionList = item.querySelector('.subsections-list');
        (node.subsections || []).forEach(function (child, childIndex) {
            subsectionList.appendChild(renderSectionNode(child, path + '.' + childIndex, level + 1));
        });
        return item;
    }

    function renderSections() {
        syncAndDestroySectionRtes();
        const box = document.getElementById('sections-list');
        box.innerHTML = '';
        state.sections.forEach(function (section, index) {
            box.appendChild(renderSectionNode(section, String(index), 0));
        });
        initSectionRichEditors(state.sections, box, '', 0);
    }

    function initSectionRichEditors(nodes, container, parentPath, level) {
        nodes.forEach(function (node, index) {
            const path = parentPath ? parentPath + '.' + index : String(index);
            const item = container.children[index];
            if (!item) return;

            if (node.mode !== 'html') {
                const host = item.querySelector('.section-editor-host');
                if (host) {
                    const levelName = level === 0 ? 'section' : (level === 1 ? 'sub-section' : 'sub-sub-section');
                    sectionRtes[path] = createRichEditor(host, {
                        minHeight: level === 0 ? 300 : 220,
                        placeholder: 'Write ' + levelName + ' content here...',
                        initialHtml: node.content || '',
                        normalizeTypography: true,
                        onChange: function (html) { node.content = html; },
                    });
                }
            }

            const subsectionList = item.querySelector('.subsections-list');
            if (subsectionList) {
                initSectionRichEditors(node.subsections || [], subsectionList, path, level + 1);
            }
        });
    }

    window.addAuthorRow = function () {
        state.authors.push({ name: '', citation_name: '', orcid_url: '', affiliation: '', sup: String(state.authors.length + 1) });
        renderAuthors();
    };
    window.removeAuthorRow = function (idx) {
        state.authors.splice(idx, 1);
        renderAuthors();
    };
    window.updateAuthor = function (idx, key, value) {
        state.authors[idx][key] = value;
    };

    window.addPersonRow = function (type) {
        state[type].push({ name: '', university: '', scholar_url: '' });
        renderPeople(type);
    };
    window.removePersonRow = function (type, idx) {
        state[type].splice(idx, 1);
        renderPeople(type);
    };
    window.updatePerson = function (type, idx, key, value) {
        state[type][idx][key] = value;
    };

    window.addSectionRow = function () {
        syncAndDestroySectionRtes();
        state.sections.push(normalizeSectionNode({ heading: '', anchor: '', mode: 'rich', content: '' }));
        renderSections();
    };
    window.addSubsection = function (path) {
        syncAndDestroySectionRtes();
        const node = getSectionNode(path);
        if (!node || (String(path).split('.').length >= 3)) return;
        node.subsections = Array.isArray(node.subsections) ? node.subsections : [];
        node.subsections.push(normalizeSectionNode({ heading: '', anchor: '', mode: 'rich', content: '' }));
        renderSections();
    };
    window.removeSectionRow = function (path) {
        syncAndDestroySectionRtes();
        const parent = getSectionParent(path);
        if (parent) parent.list.splice(parent.index, 1);
        renderSections();
    };
    window.updateSection = function (path, key, value) {
        const node = getSectionNode(path);
        if (!node) return;
        if (key === 'mode') {
            syncAndDestroySectionRtes();
            node[key] = value;
            renderSections();
        } else {
            node[key] = value;
        }
    };
    window.moveSection = function (idx, dir) {
        const target = idx + dir;
        if (target < 0 || target >= state.sections.length) return;
        syncAndDestroySectionRtes();
        const tmp = state.sections[idx];
        state.sections[idx] = state.sections[target];
        state.sections[target] = tmp;
        renderSections();
    };

    window.setBodyMode = function (mode) {
        state.body_mode = mode === 'html' ? 'html' : 'sections';
        document.querySelectorAll('[data-body-mode]').forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-body-mode') === state.body_mode);
        });
        document.getElementById('body-mode-sections').style.display = state.body_mode === 'sections' ? 'block' : 'none';
        document.getElementById('body-mode-html').style.display = state.body_mode === 'html' ? 'block' : 'none';
    };

    window.setReferencesMode = function (mode) {
        state.references_mode = (mode === 'lines' || mode === 'html') ? mode : 'rich';
        document.querySelectorAll('[data-ref-mode]').forEach(function (b) {
            b.classList.toggle('active', b.getAttribute('data-ref-mode') === state.references_mode);
        });
        document.getElementById('ref-mode-rich').style.display = state.references_mode === 'rich' ? 'block' : 'none';
        document.getElementById('ref-mode-lines').style.display = state.references_mode === 'lines' ? 'block' : 'none';
        document.getElementById('ref-mode-html').style.display = state.references_mode === 'html' ? 'block' : 'none';
    };

    window.autoGenerateApa = function () {
        const names = state.authors
            .map(function (a) { return (a.citation_name || a.name || '').trim(); })
            .filter(Boolean)
            .join(', ');
        const year = val('f-year') || '2026';
        const title = val('f-title');
        const vol = val('f-volume') || '1';
        const iss = val('f-issue') || '1';
        const fp = val('f-first-page');
        const lp = val('f-last-page');
        const pages = fp && lp ? ', ' + fp + '-' + lp : '';
        const doi = val('f-doi');
        const doiPart = doi ? ', https://doi.org/' + doi : '';
        const apa = (names ? names + ' ' : '') + '(' + year + '). ' + title + '. Bharat Journal of Integrated Knowledge Systems, ' + vol + '(' + iss + ')' + pages + doiPart;
        setVal('f-apa', apa);
    };

    function collectData() {
        function syncNodeRtes(nodes) {
            nodes.forEach(function (node) {
                Object.keys(sectionRtes).forEach(function (path) {
                    if (getSectionNode(path) === node && node.mode !== 'html') {
                        node.content = sectionRtes[path].getHtml();
                    }
                });
                syncNodeRtes(node.subsections || []);
            });
        }
        syncNodeRtes(state.sections);

        return {
            public_code: val('f-public-code') || '1101',
            title: val('f-title'),
            volume: val('f-volume') || '1',
            issue: val('f-issue') || '1',
            month_range: val('f-month-range'),
            year: val('f-year'),
            doi: val('f-doi'),
            article_class: val('f-article-class') || 'Research',
            first_page: val('f-first-page'),
            last_page: val('f-last-page'),
            pub_date_iso: val('f-pub-date-iso'),
            authors: state.authors,
            editors: state.editors,
            reviewers: state.reviewers,
            corresponding_email: val('f-corresponding-email'),
            date_received: val('f-date-received'),
            date_revised: val('f-date-revised'),
            date_accepted: val('f-date-accepted'),
            date_published: val('f-date-published'),
            pdf_url: val('f-pdf-url'),
            abstract: abstractRte ? abstractRte.getHtml() : '',
            keywords: val('f-keywords'),
            body_mode: state.body_mode,
            sections: state.sections,
            raw_body_html: document.getElementById('f-raw-body-html').value,
            conflict_of_interest: val('f-conflict'),
            funding_statement: val('f-funding'),
            acknowledgement: val('f-acknowledgement'),
            authors_contribution: val('f-contribution'),
            ai_declaration: val('f-ai-declaration'),
            ethical_statement: val('f-ethical-statement'),
            references_mode: state.references_mode,
            references_rich: referencesRte ? referencesRte.getHtml() : '',
            references_lines: document.getElementById('f-references-lines').value,
            references_html: document.getElementById('f-references-html').value,
            apa_citation: val('f-apa'),
            copyright_year: val('f-copyright-year') || new Date().getFullYear().toString(),
        };
    }

    function buildArticleHtml(d) {
        const code = d.public_code || '1101';
        const canonicalUrl = 'https://www.bjiks.org/article-view.php?' + encodeURIComponent(code);
        const doiUrl = d.doi ? 'https://doi.org/' + d.doi : '#';
        const pdfDownloadUrl = pdfHref(d.pdf_url);
        const plainAbstract = stripTags(d.abstract);
        const abstractHtml = normalizeArticleTypographyHtml(ensureHtml(d.abstract));

        function getAuthorDisplayName(author) {
            const givenName = String(author.name || '').trim();
            const familyName = String(author.citation_name || '').trim();
            const givenParts = givenName.toLowerCase().split(/\s+/).filter(Boolean);
            const familyParts = familyName.toLowerCase().split(/\s+/).filter(Boolean);
            const alreadyIncludesFamily = familyParts.length > 0
                && familyParts.length <= givenParts.length
                && familyParts.every(function (part, index) {
                    return part === givenParts[givenParts.length - familyParts.length + index];
                });
            return familyName && !alreadyIncludesFamily
                ? [givenName, familyName].filter(Boolean).join(' ')
                : givenName || familyName;
        }

        const metaAuthors = d.authors
            .filter(function (a) { return a.name.trim() !== ''; })
            .map(function (a) {
                const cit = (a.citation_name || a.name).trim();
                return '<meta name="citation_author" content="' + esc(cit) + '">';
            })
            .join('\n    ');

        const bannerAuthors = d.authors
            .filter(function (a) { return getAuthorDisplayName(a) !== ''; })
            .map(function (a) {
                const displayName = getAuthorDisplayName(a);
                const orcidHref = a.orcid_url.trim()
                    ? a.orcid_url.trim()
                    : 'https://orcid.org/orcid-search/search?searchQuery=' + encodeURIComponent(displayName);
                const supHtml = a.sup.trim() ? '<sup>' + esc(a.sup.trim()) + '</sup>' : '';
                return '<a href="' + esc(orcidHref) + '" target="_blank" class="author-name">' + esc(displayName) + supHtml + '</a>\n' +
                    '            <a href="' + esc(orcidHref) + '" target="_blank">\n' +
                    '                <img src="https://orcid.org/assets/vectors/orcid.logo.icon.svg" class="orcid-icon" alt="ORCID icon">\n' +
                    '            </a>';
            })
            .join(' &nbsp;&nbsp; ');

        const bannerAffiliations = d.authors
            .filter(function (a) { return a.affiliation.trim() !== ''; })
            .map(function (a) {
                const supHtml = a.sup.trim() ? '<sup>' + esc(a.sup.trim()) + '</sup> ' : '';
                return supHtml + esc(a.affiliation.trim()) + ' <br>';
            })
            .join('\n            ');

        const metaParts = [
            'Volume No: ' + esc(d.volume),
            'Issue No: ' + esc(d.issue),
            d.month_range ? esc(d.month_range) : '',
            d.year ? esc(d.year) : '',
            d.doi ? 'DOI: ' + esc(d.doi) : '',
        ].filter(Boolean).join(' | ');

        function renderPersonBlock(label, list) {
            return list
                .filter(function (p) { return p.name.trim() !== ''; })
                .map(function (p) {
                    const href = p.scholar_url.trim()
                        ? p.scholar_url.trim()
                        : 'https://scholar.google.com/scholar?q=' + encodeURIComponent(p.name.trim());
                    return '        <div class="side-item">\n' +
                        '            <span class="side-label">' + esc(label) + '</span>\n' +
                        '            <span class="side-value"><a href="' + esc(href) + '" target="_blank" class="scholar-link">' + esc(p.name.trim()) + '</a></span>\n' +
                        (p.university.trim() ? '            <span class="side-value">' + esc(p.university.trim()) + '</span>\n' : '') +
                        '        </div>';
                })
                .join('\n');
        }

        const editorsHtml = renderPersonBlock('Edited by', d.editors);
        const reviewersHtml = renderPersonBlock('Reviewed by', d.reviewers);

        const dateItems = [
            ['Received', d.date_received],
            ['Revised', d.date_revised],
            ['Accepted', d.date_accepted],
            ['Published', d.date_published],
        ].filter(function (pair) { return pair[1].trim() !== ''; })
            .map(function (pair) {
                return '        <div class="side-item">\n' +
                    '            <span class="side-label">' + esc(pair[0]) + '</span>\n' +
                    '            <span class="side-value">' + esc(pair[1].trim()) + '</span>\n' +
                    '        </div>';
            }).join('\n');

        let bodyHtml = '';
        if (d.body_mode === 'html') {
            bodyHtml = d.raw_body_html || '';
        } else {
            function buildSectionNodeHtml(node, level) {
                const id = node.anchor.trim() || slugify(node.heading);
                const headingTag = level === 0 ? 'h2' : (level === 1 ? 'h3' : 'h4');
                const heading = node.heading.trim()
                    ? '            <' + headingTag + '>' + esc(node.heading.trim()) + '</' + headingTag + '>\n'
                    : '';
                const content = ensureHtml(node.content);
                const children = (node.subsections || [])
                    .filter(function (child) {
                        return child.heading.trim() !== '' || child.content.trim() !== '' || (child.subsections || []).length;
                    })
                    .map(function (child) { return buildSectionNodeHtml(child, level + 1); })
                    .join('\n\n');
                const childIndent = level === 0 ? '            ' : '                ';
                return '        <section id="' + esc(id) + '">\n' +
                    heading +
                    (content ? childIndent + content + '\n' : '') +
                    (children ? '            ' + children + '\n' : '') +
                    '        </section>';
            }

            bodyHtml = d.sections
                .filter(function (s) {
                    return s.heading.trim() !== '' || s.content.trim() !== '' || (s.subsections || []).length;
                })
                .map(function (s) { return buildSectionNodeHtml(s, 0); })
                .join('\n\n');
        }

        const statements = [
            ['Conflict of Interest', d.conflict_of_interest],
            ['Funding Statement', d.funding_statement],
            ['Acknowledgement', d.acknowledgement],
            ['Authors\u2019 Contribution', d.authors_contribution],
            ['AI Declaration', d.ai_declaration],
            ['Ethical Statement', d.ethical_statement],
        ].filter(function (pair) { return pair[1].trim() !== ''; })
            .map(function (pair) {
                return '        <section id="' + esc(slugify(pair[0])) + '">\n' +
                    '            <h3>' + esc(pair[0]) + '</h3>\n' +
                    '            <p>' + esc(pair[1].trim()) + '</p>\n' +
                    '        </section>';
            }).join('\n\n');

        function processReferencesRichHtml(rawHtml) {
            const container = document.createElement('div');
            container.innerHTML = ensureHtml(rawHtml);
            normalizeReferenceSpacing(container, false, true);
            container.querySelectorAll('p, li').forEach(function (el) {
                const txt = (el.textContent || '').trim();
                const bracketMatch = txt.match(/^\[([A-Za-z0-9_-]+)\]\s*(.+)$/);
                const pipeMatch = !bracketMatch ? txt.match(/^([A-Za-z0-9_-]{2,40})\|(.+)$/) : null;
                if (bracketMatch) {
                    el.id = bracketMatch[1];
                    el.innerHTML = el.innerHTML.replace(/^\s*\[[A-Za-z0-9_-]+\]\s*/, '');
                } else if (pipeMatch) {
                    el.id = pipeMatch[1];
                    el.innerHTML = el.innerHTML.replace(/^\s*[A-Za-z0-9_-]{2,40}\|/, '');
                }
            });
            // Auto-linkify bare URLs (https://...) that are not already inside <a>
            const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT, null);
            const textNodes = [];
            let node;
            while ((node = walker.nextNode())) {
                if (node.parentElement && node.parentElement.tagName !== 'A' && /https?:\/\/[^\s<]+/i.test(node.nodeValue)) {
                    textNodes.push(node);
                }
            }
            textNodes.forEach(function (tn) {
                const span = document.createElement('span');
                span.innerHTML = esc(tn.nodeValue).replace(/(https?:\/\/[^\s<]+)/gi, function (m) {
                    const cleanUrl = m.replace(/[.,;)\]]+$/, '');
                    const trail = m.slice(cleanUrl.length);
                    return '<a href="' + cleanUrl + '" target="_blank" rel="noopener" style="color:#0056b3;text-decoration:underline;">' + cleanUrl + '</a>' + trail;
                });
                tn.parentNode.replaceChild(span, tn);
            });
            return container.innerHTML;
        }

        let referencesSection = '';
        if (d.references_mode === 'rich' && d.references_rich.trim() !== '') {
            referencesSection = '        <section id="references" style="margin: 40px 0; font-family: \'Libre Baskerville\', serif; border-top: 2px solid var(--rasa-navy); padding-top: 30px;">\n' +
                '            <h2 style="color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px;">References</h2>\n' +
                '            <div style="padding-left: 35px; text-indent: -35px; line-height: 1.6; text-align: left; font-size: 1rem;">\n' +
                '                ' + processReferencesRichHtml(d.references_rich) + '\n' +
                '            </div>\n' +
                '        </section>';
        } else if (d.references_mode === 'html' && d.references_html.trim() !== '') {
            referencesSection = '        <section id="references" style="margin: 40px 0; font-family: \'Libre Baskerville\', serif; border-top: 2px solid var(--rasa-navy); padding-top: 30px;">\n' +
                '            <h2 style="color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px;">References</h2>\n' +
                '            <div style="padding-left: 35px; text-indent: -35px; line-height: 1.6; text-align: left; font-size: 1rem;">\n' +
                '                ' + d.references_html.trim() + '\n' +
                '            </div>\n' +
                '        </section>';
        } else if (d.references_lines.trim() !== '') {
            const refItems = d.references_lines
                .replace(/\r\n/g, '\n')
                .split('\n')
                .map(function (l) { return l.trim(); })
                .filter(Boolean)
                .map(function (line) {
                    const pipeIdx = line.indexOf('|');
                    if (pipeIdx > 0 && pipeIdx < 40 && !line.slice(0, pipeIdx).includes(' ')) {
                        const refId = line.slice(0, pipeIdx).trim();
                        const refText = line.slice(pipeIdx + 1).trim();
                        return '                <p id="' + esc(refId) + '" style="margin:0 0 0.65em;line-height:1.6;text-align:left;">' + esc(refText) + '</p>';
                    }
                    return '                <p style="margin:0 0 0.65em;line-height:1.6;text-align:left;">' + esc(line) + '</p>';
                }).join('\n');
            referencesSection = '        <section id="references" style="margin: 40px 0; font-family: \'Libre Baskerville\', serif; border-top: 2px solid var(--rasa-navy); padding-top: 30px;">\n' +
                '            <h2 style="color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 25px;">References</h2>\n' +
                    '            <div style="padding-left: 35px; text-indent: -35px; line-height: 1.6; text-align: left; font-size: 1rem;">\n' +
                refItems + '\n' +
                '            </div>\n' +
                '        </section>';
        }

        function normalizeCitationAuthor(value) {
            return String(value || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/\bet\s+al\.?/gi, '')
                .replace(/\b(and|see|e\.g\.|for example)\b/gi, ' ')
                .replace(/[^\p{L}\p{N}]+/gu, ' ')
                .trim()
                .replace(/\s+/g, ' ')
                .toLowerCase();
        }

        function extractReferenceAuthors(authorText) {
            return authorText.split(/\s*&\s*|\s+\band\b\s+/i)
                .map(function (part, index) {
                    const cleaned = part.trim().replace(/[.,;:()\s]+$/, '');
                    return index === 0 || cleaned.includes(',')
                        ? cleaned.split(',')[0].trim()
                        : cleaned;
                })
                .filter(Boolean)
                .map(normalizeCitationAuthor);
        }

        const referenceRecords = [];
        if (referencesSection) {
            const referencesRoot = document.createElement('div');
            referencesRoot.innerHTML = referencesSection;
            const referenceSectionNode = referencesRoot.querySelector('#references');
            if (referenceSectionNode) {
                const usedReferenceIds = new Set();
                const referenceNodes = Array.from(referenceSectionNode.querySelectorAll('p, li'))
                    .filter(function (entry) {
                        return !entry.querySelector('p, li') && (entry.textContent || '').trim() !== '';
                    });

                referenceNodes.forEach(function (entry, index) {
                    const text = (entry.textContent || '').trim();
                    const yearMatch = text.match(/\b((?:18|19|20|21)\d{2}[a-z]?)\b/i);
                    if (!yearMatch) return;

                    const authorText = text.slice(0, yearMatch.index)
                        .replace(/^\s*(?:\[\d+\]|\d+[.)])\s*/, '')
                        .replace(/[.(\s]+$/, '')
                        .trim();
                    const authors = extractReferenceAuthors(authorText);
                    if (!authors.length) return;

                    let referenceId = entry.id;
                    if (!/^[A-Za-z][A-Za-z0-9_-]*$/.test(referenceId) || usedReferenceIds.has(referenceId)) {
                        referenceId = 'bjiks-ref-' + slugify(authors.join('-') + '-' + yearMatch[1]) + '-' + (index + 1);
                        while (usedReferenceIds.has(referenceId)) {
                            referenceId += '-ref';
                        }
                        entry.id = referenceId;
                    }
                    usedReferenceIds.add(referenceId);
                    referenceRecords.push({
                        id: referenceId,
                        authors: authors,
                        year: yearMatch[1].toLowerCase(),
                    });
                });
            }
            referencesSection = referencesRoot.innerHTML;
        }
        referencesSection = normalizeArticleTypographyHtml(referencesSection);

        function findCitationReference(citationText) {
            const yearMatch = citationText.match(/\b((?:18|19|20|21)\d{2}[a-z]?)\b/i);
            if (!yearMatch) return null;

            const authorText = citationText.slice(0, yearMatch.index).trim().replace(/[.,;:()\s]+$/, '');
            const citationAuthors = extractReferenceAuthors(authorText);
            if (!citationAuthors.length) return null;
            const isEtAlCitation = /\bet\s+al\.?/i.test(authorText);

            return referenceRecords.find(function (reference) {
                return reference.year === yearMatch[1].toLowerCase()
                    && citationAuthors[0] === reference.authors[0]
                    && (isEtAlCitation || citationAuthors.length === 1
                        || (citationAuthors.length === reference.authors.length
                            && citationAuthors.every(function (author, index) {
                                return author === reference.authors[index];
                            })));
            }) || null;
        }

        function linkInlineCitations(html) {
            if (!referenceRecords.length || !html) return html;

            const container = document.createElement('div');
            container.innerHTML = html;
            const walker = document.createTreeWalker(container, NodeFilter.SHOW_TEXT, null);
            const textNodes = [];
            let textNode;
            while ((textNode = walker.nextNode())) {
                const parent = textNode.parentElement;
                if (
                    parent
                    && !parent.closest('a, script, style, code, pre')
                    && /\([^()]{1,180}\b(?:18|19|20|21)\d{2}[a-z]?[^()]*\)/i.test(textNode.nodeValue)
                ) {
                    textNodes.push(textNode);
                }
            }

            const citationPattern = /\(([^()]{1,180}\b(?:18|19|20|21)\d{2}[a-z]?[^()]*)\)/gi;
            textNodes.forEach(function (sourceNode) {
                const sourceText = sourceNode.nodeValue;
                const fragment = document.createDocumentFragment();
                let cursor = 0;
                let match;
                let hasLinkedCitation = false;

                while ((match = citationPattern.exec(sourceText))) {
                    fragment.appendChild(document.createTextNode(sourceText.slice(cursor, match.index)));
                    fragment.appendChild(document.createTextNode('('));

                    match[1].split(/(;)/).forEach(function (part) {
                        if (part === ';') {
                            fragment.appendChild(document.createTextNode(part));
                            return;
                        }

                        const leadingSpace = (part.match(/^\s*/) || [''])[0];
                        const trailingSpace = (part.match(/\s*$/) || [''])[0];
                        const citationText = part.slice(leadingSpace.length, part.length - trailingSpace.length || undefined);
                        const reference = citationText ? findCitationReference(citationText) : null;
                        if (!reference) {
                            fragment.appendChild(document.createTextNode(part));
                            return;
                        }

                        if (leadingSpace) fragment.appendChild(document.createTextNode(leadingSpace));
                        const link = document.createElement('a');
                        link.className = 'citation';
                        link.href = '#' + reference.id;
                        link.textContent = citationText;
                        fragment.appendChild(link);
                        if (trailingSpace) fragment.appendChild(document.createTextNode(trailingSpace));
                        hasLinkedCitation = true;
                    });

                    fragment.appendChild(document.createTextNode(')'));
                    cursor = match.index + match[0].length;
                }

                if (hasLinkedCitation) {
                    fragment.appendChild(document.createTextNode(sourceText.slice(cursor)));
                    sourceNode.parentNode.replaceChild(fragment, sourceNode);
                }
                citationPattern.lastIndex = 0;
            });

            return container.innerHTML;
        }

        bodyHtml = linkInlineCitations(normalizeArticleTypographyHtml(bodyHtml));

        const safeJson = JSON.stringify(d).replace(/<\//g, '<\\/');

        return `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- HIGHWIRE PRESS GOOGLE SCHOLAR TAGS -->
    <meta name="citation_title" content="${esc(d.title)}">
    ${metaAuthors}
    ${d.pub_date_iso ? `<meta name="citation_publication_date" content="${esc(d.pub_date_iso)}">` : ''}
    <meta name="citation_journal_title" content="Bharat Journal of Integrated Knowledge Systems">
    <meta name="citation_publisher" content="Refined-Research &amp; Analytical Support Associates Private Limited">
    <meta name="citation_volume" content="${esc(d.volume)}">
    <meta name="citation_issue" content="${esc(d.issue)}">
    ${d.first_page ? `<meta name="citation_firstpage" content="${esc(d.first_page)}">` : ''}
    ${d.last_page ? `<meta name="citation_lastpage" content="${esc(d.last_page)}">` : ''}
    <meta name="citation_issn" content="3139-4248">
    ${d.doi ? `<meta name="citation_doi" content="${esc(d.doi)}">` : ''}
    ${pdfDownloadUrl ? `<meta name="citation_pdf_url" content="${esc(pdfDownloadUrl)}">` : ''}
    <meta name="citation_abstract_html_url" content="${esc(canonicalUrl)}">
    <meta name="citation_language" content="en">
    <meta name="citation_publisher_ringgold" content="857209">
    <meta name="citation_publisher_isni" content="0000 0005 3173 3941">
    <meta name="citation_publisher_isni_url" content="https://isni.org/isni/0000000531733941">

    <title>${esc(d.title)} | BJIKS</title>
    <meta name="description" content="${esc(plainAbstract)}">
    ${d.keywords ? `<meta name="keywords" content="${esc(d.keywords)}">` : ''}

    <meta property="og:title" content="${esc(d.title)}">
    <meta property="og:description" content="${esc(plainAbstract)}">
    <meta property="og:url" content="${esc(canonicalUrl)}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Bharat Journal of Integrated Knowledge Systems">

    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --rasa-gold: #a67e33;
            --rasa-navy: #1A2A44;
            --bg-light: #f9f9f9;
            --text-dark: #2c3e50;
            --orcid-green: #A6CE39;
        }
        body { font-family: 'Libre Baskerville', serif; line-height: 1.3; color: var(--text-dark); background-color: var(--bg-light); margin: 0; padding: 0; }
        header { background-color: white; padding: 20px 10%; border-bottom: 3px solid var(--rasa-gold); display: flex; align-items: center; justify-content: space-between; }
        .logo-box { display: flex; align-items: center; }
        .journal-box { background-color: var(--rasa-navy); padding: 15px 25px; border-radius: 4px; text-align: right; color: white; }
        .journal-title { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 1.2rem; margin: 0; letter-spacing: 1px; color: var(--rasa-gold) !important; }
        .issn-text { font-size: 0.8rem; color: var(--rasa-gold); }
        .article-banner { background-color: var(--rasa-navy); padding: 40px 10%; text-align: center; }
        .article-banner h1 { font-size: 1.8rem; margin: 0 0 30px 0; font-family: 'Montserrat', sans-serif; text-transform: uppercase; letter-spacing: 0.5px; color: #FFFFFF; line-height: 1.4; }
        .author-name { color: white; text-decoration: none; transition: 0.3s; }
        .orcid-icon { width: 18px; vertical-align: middle; margin-left: 5px; }
        .meta-strip { color: white; font-size: 0.9rem; margin-top: 25px; font-family: 'Montserrat', sans-serif; opacity: 0.9; }
        .container { display: grid; grid-template-columns: 280px 1fr; gap: 40px; padding: 40px 10%; }
        aside { font-family: 'Montserrat', sans-serif; font-size: 0.85rem; border-right: 1px solid #ddd; padding-right: 20px; }
        .citation, .citation:visited, .citation *, main a, main a:visited, main a * { color: #0056b3 !important; text-decoration: none; font-weight: 500; }
        .citation:hover, .citation:hover *, main a:hover, main a:hover * { color: var(--rasa-gold) !important; text-decoration: underline; }
        section#references a { color: #0056b3; text-decoration: underline; word-break: break-word; }
        section#references a:hover { color: var(--rasa-gold); }
        main table { width: 100%; border-collapse: collapse; margin: 22px 0; font-family: 'Montserrat', sans-serif; font-size: 0.88rem; }
        main th, main td { border: 1px solid #ddd; padding: 10px 12px; text-align: left; }
        main th { background-color: var(--rasa-navy); color: #ffffff; font-weight: 600; }
        main tr:nth-child(even) td { background-color: #faf9f5; }
        main figure { margin: 26px 0; padding: 18px; background: #fcfbf7; border: 1px solid #e6dec8; border-radius: 6px; text-align: center; }
        main figcaption { margin-top: 10px; font-family: 'Montserrat', sans-serif; font-size: 0.82rem; color: #555; font-style: italic; }
        html { scroll-behavior: smooth; }
        section#references p:target, section#references li:target { background-color: #fffde7; border-left: 3px solid var(--rasa-gold); padding-left: 5px; }
        .download-box { margin-top: 25px; padding-top: 20px; border-top: 1px solid #ddd; }
        .btn-download { display: flex; align-items: center; justify-content: center; gap: 10px; background-color: var(--rasa-gold); color: var(--rasa-navy) !important; text-decoration: none; padding: 12px; border-radius: 4px; font-weight: 700; font-family: 'Montserrat', sans-serif; font-size: 0.8rem; text-transform: uppercase; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border: 1px solid var(--rasa-gold); }
        .btn-download:hover { background-color: var(--rasa-navy); color: white !important; border-color: var(--rasa-navy); text-decoration: none; }
        .oa-badge { display: inline-block; margin-top: 10px; font-size: 0.7rem; color: var(--rasa-gold); font-weight: 700; }
        .side-item { margin-bottom: 20px; }
        .side-label { font-weight: 700; color: var(--rasa-navy); text-transform: uppercase; font-size: 0.75rem; }
        .side-value { color: #555; display: block; margin-top: 3px; }
        main { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .abstract-section { background: #fffdf5; padding: 25px; border-left: 5px solid var(--rasa-gold); margin-bottom: 30px; }
        h2 { border-bottom: 2px solid var(--rasa-gold); display: inline-block; padding-bottom: 5px; color: var(--rasa-navy); margin-top: 40px; }
        h3 { color: var(--rasa-navy); margin-top: 30px; border-left: 3px solid var(--rasa-gold); padding-left: 10px; }
        .keywords { font-style: italic; margin-top: 10px; font-size: 0.9rem; }
        .scholar-link { color: #0056b3; text-decoration: none; font-weight: 500; }
        section { margin-bottom: 40px; text-align: justify; }
        @media (max-width: 900px) {
            .container { grid-template-columns: 1fr; }
            aside { border-right: none; border-bottom: 1px solid #ddd; padding-bottom: 20px; }
        }
    </style>
</head>
<body>

<header>
    <div class="logo-box" style="display: flex; align-items: center; gap: 20px;">
        <img src="${esc(pageImageUrl({ path: 'public/assets/images/logo.jpeg' }))}" alt="RASA Logo" style="height: 100px; width: auto;">
        <div style="font-family: 'Montserrat', sans-serif; font-weight: 700; font-size:44px; color: #a37c33; letter-spacing: 4px; text-transform: uppercase;">RASA</div>
    </div>
    <div class="journal-box">
        <p class="journal-title">Bharat Journal of Integrated Knowledge Systems</p>
        <span class="issn-text">ISSN: 3139-4248 (Online)</span>
    </div>
</header>

<div class="article-banner">
    <h1>${esc(d.title)}</h1>
    <div style="text-align: center; font-family: 'Montserrat', sans-serif;">
        <div style="font-size: 1.3rem; font-weight: 700; color: #FFFFFF; letter-spacing: 1px; margin-bottom: 10px;">
            ${bannerAuthors}
        </div>
        <div style="font-size: 0.9rem; color: rgba(255, 255, 255, 0.9); line-height: 1.5; font-style: italic;">
            ${bannerAffiliations}
        </div>
    </div>
    <div class="meta-strip">${metaParts}</div>
    <div class="meta-strip"><strong>Article Class: ${esc(d.article_class)}</strong>.</div>
</div>

<div class="container">
    <aside>
${editorsHtml}
${reviewersHtml}
${d.corresponding_email ? `        <div class="side-item">\n            <span class="side-label">Corresponding Author</span>\n            <span class="side-value">${esc(d.corresponding_email)}</span>\n        </div>` : ''}
        <hr>
${dateItems}

        <div class="download-box">
${pdfDownloadUrl ? `            <a href="${esc(pdfDownloadUrl)}" class="btn-download" download>
                <svg style="width:20px; height:20px;" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M14,2H6A2,2 0 0,0 4,4V20A2,2 0 0,0 6,22H18A2,2 0 0,0 20,20V8L14,2M18,20H6V4H13V9H18V20Z"/>
                </svg>
                Download Full PDF
            </a>` : ''}

            <div class="bjiks-metrics-panel" style="font-family: 'Montserrat', sans-serif; max-width: 100%; margin: 25px auto; border: 1px solid var(--rasa-gold); padding: 20px 10px; background-color: rgba(26, 42, 68, 0.05); border-radius: 4px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);">
                <div style="margin-bottom: 15px; text-align: center;">
                    <a href="${esc(canonicalUrl)}" style="display: inline-flex; align-items: center; justify-content: center; gap: 8px; background-color: #0056b3; color: white !important; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: 700; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; transition: background-color 0.3s ease; border: 1px solid #0056b3; width: calc(100% - 20px); box-sizing: border-box;">
                        <svg style="width:16px; height:16px;" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M5,3C3.89,3 3,3.89 3,5V19C3,20.11 3.89,21 5,21H19C20.11,21 21,20.11 21,19V5C21,3.89 20.11,3 19,3H5M5,5H19V19H5V5M7,7V9H17V7H7M7,11V13H17V11H7M7,15V17H14V15H7Z" />
                        </svg>
                        View Full Text (HTML)
                    </a>
                </div>
                <div style="display: flex; flex-wrap: wrap; justify-content: space-around; align-items: center; text-align: center;">
                    <div style="flex: 1; min-width: 100px; padding: 5px;">
                        <span style="display: block; font-size: 10px; font-weight: 700; color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 0.5px;">Article Views</span>
                        <span id="view-count-${esc(code)}" style="display: block; margin-top: 8px; font-size: 20px; font-weight: 700; color: var(--rasa-gold);">...</span>
                    </div>
                    <div style="flex: 1; min-width: 100px; padding: 5px; border-left: 1px solid rgba(166, 126, 51, 0.4);">
                        <span style="display: block; font-size: 10px; font-weight: 700; color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 0.5px;">Downloads</span>
                        <span id="download-count-${esc(code)}" style="display: block; margin-top: 8px; font-size: 20px; font-weight: 700; color: var(--rasa-navy);">...</span>
                    </div>
                    <div style="flex: 1; min-width: 100px; padding: 5px; border-left: 1px solid rgba(166, 126, 51, 0.4);">
                        <span style="display: block; font-size: 10px; font-weight: 700; color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 0.5px;">Citations</span>
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; margin-top: 6px;">
                            <span id="citation-count-${esc(code)}" style="font-size: 20px; font-weight: 700; color: var(--rasa-navy); line-height: 1;">—</span>
                            <span style="font-size: 8px; font-weight: 700; background-color: var(--rasa-gold); color: var(--rasa-navy); padding: 2px 4px; border-radius: 2px; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px;">Crossref</span>
                        </div>
                    </div>
                    <div style="flex: 1; min-width: 100px; padding: 5px; border-left: 1px solid rgba(166, 126, 51, 0.4);">
                        <span style="display: block; font-size: 10px; font-weight: 700; color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 0.5px;">Citations</span>
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; margin-top: 6px;">
                            <span id="gs-citation-count-${esc(code)}" style="font-size: 20px; font-weight: 700; color: var(--rasa-navy); line-height: 1;">—</span>
                            <span style="font-size: 8px; font-weight: 700; background-color: #4285F4; color: white; padding: 2px 4px; border-radius: 2px; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 4px;">G-Scholar</span>
                        </div>
                    </div>
                </div>
                <div style="margin-top: 18px; padding-top: 12px; border-top: 1px dashed rgba(166, 126, 51, 0.3); font-size: 11px; color: #555; text-align: left; padding-left: 5px; line-height: 1.6;">
                    <div style="margin-bottom: 12px;">
                        <span style="font-weight: 700; color: var(--rasa-navy); display: block; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px; margin-bottom: 4px;">Journal Index</span>
                        <a href="https://scholar.google.com/citations?user=DSOOxqMAAAAJ&hl=en" target="_blank" style="color: #0056b3; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; word-break: break-all;">
                            BJIKS Google Scholar Profile
                        </a>
                    </div>
                    ${d.doi ? `<div>
                        <span style="font-weight: 700; color: var(--rasa-navy); display: block; text-transform: uppercase; font-size: 10px; letter-spacing: 0.5px; margin-bottom: 4px;">Digital Object Identifier (DOI)</span>
                        <a href="${esc(doiUrl)}" target="_blank" style="color: #0056b3; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; word-break: break-all;">
                            ${esc(doiUrl)}
                        </a>
                    </div>` : ''}
                </div>
            </div>
        </div>

        <script>
            (function() {
                const doiString = ${JSON.stringify(d.doi || '')};
                async function fetchCrossrefCitations() {
                    if (!doiString) return;
                    try {
                        const res = await fetch('https://api.crossref.org/works/' + encodeURIComponent(doiString));
                        if (res.ok) {
                            const payload = await res.json();
                            var cEl = document.getElementById('citation-count-${esc(code)}');
                            if (cEl) cEl.innerText = Number(payload.message['is-referenced-by-count'] || 0).toLocaleString();
                        }
                    } catch (e) {}
                }
                fetchCrossrefCitations();

                // Ensure #citation links scroll smoothly on the current article page even when <base href> is injected
                document.addEventListener('click', function (e) {
                    var link = e.target && e.target.closest ? e.target.closest('a[href^="#"]') : null;
                    if (!link) return;
                    var hash = link.getAttribute('href');
                    if (!hash || hash === '#') return;
                    var target = document.getElementById(hash.slice(1));
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', window.location.pathname + window.location.search + hash);
                        }
                    }
                });
            })();
        <\/script>

        <div class="bjiks-oa-container" style="font-family: 'Montserrat', sans-serif; width: 100%; margin: 15px 0; border: 1px solid rgba(26, 42, 68, 0.15); border-left: 4px solid var(--rasa-gold); padding: 15px; background-color: rgba(26, 42, 68, 0.02); border-radius: 4px; box-sizing: border-box; clear: both;">
            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                <span class="oa-badge" style="display: inline-flex; align-items: center; gap: 6px; background-color: #2e7d32; color: #ffffff; font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 3px; text-transform: uppercase; letter-spacing: 0.5px;">Open Access</span>
                <span style="font-size: 11px; font-weight: 600; color: var(--rasa-navy); text-transform: uppercase; letter-spacing: 0.5px;">Statement</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 12px; line-height: 1.5; color: #333333;">
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px;">
                    <a rel="license" href="http://creativecommons.org/licenses/by/4.0/" target="_blank" style="display: inline-block;">
                        <img alt="Creative Commons License" style="border-width:0; display: block; height: 25px;" src="https://i.creativecommons.org/l/by/4.0/88x31.png" />
                    </a>
                    <span style="font-weight: 500; color: #555555;">Licensed under a <a rel="license" href="http://creativecommons.org/licenses/by/4.0/" target="_blank" style="color: #0056b3; text-decoration: none; font-weight: 600;">CC Attribution 4.0 International License</a>.</span>
                </div>
                <div style="font-size: 11px; color: #555555; border-top: 1px solid rgba(0,0,0,0.08); padding-top: 10px; text-align: justify;">
                    <strong>Copyright &copy; Authors.</strong> All articles published in <em>Bharat Journal of Integrated Knowledge Systems</em> (a subsidiary of <em>Refined-Research &amp; Analytical Support Associates Private Limited</em>) are distributed under a CC BY 4.0 license. Authors retain copyright ownership while permitting global readers to download, reuse, and distribute the work, provided original credit is properly cited.
                </div>
            </div>
        </div>
    </aside>

    <main>
        <div class="abstract-section">
            <h2>Abstract</h2>
            ${abstractHtml}
            ${d.keywords ? `<div class="keywords"><strong>Keywords:</strong> ${esc(d.keywords)}</div>` : ''}
        </div>

${bodyHtml}

${statements}

${referencesSection}

        ${d.apa_citation ? `<div class="citation-box" style="background: #eee; padding: 15px; font-size: 0.85rem; margin: 20px 0; border-radius: 4px; font-family: 'Montserrat', sans-serif;">
            <strong>How to Cite (APA):</strong> <br>
            ${esc(d.apa_citation)}
        </div>` : ''}

        <div class="license-box" style="font-size: 0.8rem; color: #777; border-top: 1px solid #eee; padding-top: 15px; font-family: 'Montserrat', sans-serif;">
            <p>&copy; ${esc(d.copyright_year)} The Author(s). Published by RASA. This is a gold open access publication under the terms of the <a href="http://creativecommons.org/licenses/by/4.0/" target="_blank">CC BY 4.0</a> license.</p>
        </div>
    </main>
</div>

<script type="application/json" id="bjiks-builder-data">${safeJson}<\/script>
</body>
</html>`;
    }

    function setAutosaveStatus(message, isError) {
        const status = document.getElementById('builderAutosaveStatus');
        if (!status) return;
        status.textContent = message;
        status.style.color = isError ? '#b42318' : '#526174';
    }

    function buildAutosavePayload() {
        if (typeof window.tinymce !== 'undefined') {
            window.tinymce.triggerSave();
        }
        const data = collectData();
        const formData = new FormData();
        formData.append('issue_id', String(ISSUE_ID));
        formData.append('title', data.title);
        formData.append('page_content', buildArticleHtml(data));
        return formData;
    }

    function flushBuilderAutosave() {
        clearTimeout(autosaveTimer);
        if (!autosaveRevision || autosavedRevision >= autosaveRevision) {
            return autosaveQueue;
        }

        const saveTask = autosaveQueue.then(async function () {
            if (autosavedRevision >= autosaveRevision) return;
            const revision = autosaveRevision;
            setAutosaveStatus('Saving changes...', false);

            try {
                const response = await fetch(AUTOSAVE_URL, {
                    method: 'POST',
                    body: buildAutosavePayload(),
                });
                let result;
                try {
                    result = await response.json();
                } catch (_error) {
                    throw new Error('Autosave returned an unreadable response.');
                }
                if (!response.ok || !result.ok) {
                    throw new Error(result.error || 'Could not autosave changes.');
                }

                autosavedRevision = revision;
                if (autosavedRevision === autosaveRevision) {
                    setAutosaveStatus('All changes saved', false);
                } else {
                    setAutosaveStatus('Changes pending...', false);
                    autosaveTimer = setTimeout(flushBuilderAutosave, 250);
                }
            } catch (error) {
                setAutosaveStatus(error.message || 'Autosave failed. Please try again.', true);
                throw error;
            }
        });
        autosaveQueue = saveTask.catch(function () {});
        return saveTask;
    }

    function scheduleBuilderAutosave() {
        if (!autosaveReady) return;
        autosaveRevision += 1;
        setAutosaveStatus('Unsaved changes', false);
        clearTimeout(autosaveTimer);
        autosaveTimer = setTimeout(function () {
            flushBuilderAutosave().catch(function (error) {
                console.error('Builder autosave failed:', error);
            });
        }, 800);
    }

    function initBuilderAutosave() {
        const form = document.getElementById('builderForm');
        if (!form || !AUTOSAVE_URL) return;

        form.addEventListener('input', scheduleBuilderAutosave);
        form.addEventListener('change', scheduleBuilderAutosave);
        form.addEventListener('click', function (event) {
            const button = event.target.closest('button');
            if (
                button
                && button.type !== 'submit'
                && button.id !== 'builderImageUploadBtn'
                && button.id !== 'builderPdfUploadBtn'
            ) {
                scheduleBuilderAutosave();
            }

            const link = event.target.closest('a');
            if (link && link.target !== '_blank' && autosaveRevision > autosavedRevision) {
                event.preventDefault();
                const destination = link.href;
                flushBuilderAutosave().then(function () {
                    window.location.assign(destination);
                }).catch(function (error) {
                    console.error('Could not save builder changes before navigating:', error);
                    setAutosaveStatus('Save failed. Please retry before leaving.', true);
                });
            }
        });
        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented || form.dataset.autosaveResubmit === 'true') return;
            if (event.submitter && event.submitter.id === 'builderManualSaveButton') {
                event.preventDefault();
                flushBuilderAutosave().catch(function (error) {
                    console.error('Autosave failed before manual save; submitting the manual save instead:', error);
                }).then(function () {
                    form.submit();
                });
                return;
            }
            event.preventDefault();
            const submitter = event.submitter;
            flushBuilderAutosave().then(function () {
                form.dataset.autosaveResubmit = 'true';
                if (submitter && typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submitter);
                } else if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
                form.dataset.autosaveResubmit = 'false';
            }).catch(function (error) {
                console.error('Could not save builder changes before submit:', error);
                setAutosaveStatus('Save failed. Please retry before publishing.', true);
            });
        });
        document.addEventListener('visibilitychange', function () {
            if (document.visibilityState === 'hidden' && autosaveRevision > autosavedRevision) {
                flushBuilderAutosave().catch(function (error) {
                    console.error('Builder autosave failed while leaving the page:', error);
                });
            }
        });
        autosaveReady = true;
    }

    window.prepBuilderSave = function () {
        if (typeof window.tinymce !== 'undefined') {
            window.tinymce.triggerSave();
        }
        const status = document.getElementById('builderPublicationStatus');
        const scheduledAt = document.getElementById('builderScheduledAt');
        const scheduledAtUtc = document.getElementById('builderScheduledAtUtc');
        const saveAction = document.getElementById('builderSaveAction');
        scheduledAtUtc.value = '';
        if ((status && status.value === 'scheduled') || (saveAction && saveAction.value === 'reschedule')) {
            const localDate = new Date(scheduledAt.value);
            if (!scheduledAt.value || Number.isNaN(localDate.getTime()) || localDate.getTime() <= Date.now()) {
                return false;
            }
            scheduledAtUtc.value = localDate.toISOString().slice(0, 19);
        }
        const data = collectData();
        document.getElementById('generated-page-content').value = buildArticleHtml(data);
        return true;
    };

    window.openPreview = function () {
        if (!PREVIEW_URL) return;
        window.open(PREVIEW_URL, '_blank', 'width=1200,height=800,scrollbars=yes,resizable=yes');
    };

    function initBuilderPublicationControl() {
        const status = document.getElementById('builderPublicationStatus');
        const modal = document.getElementById('schedulePublicationModal');
        const scheduledAt = document.getElementById('builderScheduledAt');
        const scheduledAtUtc = document.getElementById('builderScheduledAtUtc');
        const closeButton = document.getElementById('scheduleModalClose');
        const cancelButton = document.getElementById('scheduleModalCancel');
        const confirmButton = document.getElementById('scheduleModalConfirm');
        const rescheduleButton = document.getElementById('builderRescheduleButton');
        const publishNowButton = document.getElementById('builderPublishNowButton');
        const saveAction = document.getElementById('builderSaveAction');
        const form = document.getElementById('builderForm');
        if (!modal || !scheduledAt || !scheduledAtUtc || !form) return;

        const scheduledValue = scheduledAt.getAttribute('data-scheduled-value');
        if (scheduledValue) {
            const date = new Date(String(scheduledValue).replace(' ', 'T'));
            if (!Number.isNaN(date.getTime())) {
                const pad = function (value) { return String(value).padStart(2, '0'); };
                scheduledAt.value =
                    date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate()) +
                    'T' + pad(date.getHours()) + ':' + pad(date.getMinutes());
            }
        }

        function openScheduleModal(clearExistingTime) {
            const minimum = new Date(Date.now() + 5 * 60 * 1000);
            const pad = function (value) { return String(value).padStart(2, '0'); };
            const minimumValue =
                minimum.getFullYear() + '-' + pad(minimum.getMonth() + 1) + '-' + pad(minimum.getDate()) +
                'T' + pad(minimum.getHours()) + ':' + pad(minimum.getMinutes());
            scheduledAt.min = minimumValue;
            if (clearExistingTime) {
                scheduledAt.value = '';
            } else if (!scheduledAt.value) {
                scheduledAt.value = minimumValue;
            }
            scheduledAt.required = true;
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
            scheduledAt.focus();
        }

        function closeScheduleModal() {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            if (status) status.value = 'published';
            if (saveAction) saveAction.value = 'save_changes';
        }

        if (status) {
            status.addEventListener('change', function () {
                if (saveAction) saveAction.value = '';
                if (status.value === 'scheduled') {
                    openScheduleModal(false);
                } else {
                    scheduledAtUtc.value = '';
                    form.requestSubmit();
                }
            });
        }

        rescheduleButton && rescheduleButton.addEventListener('click', function () {
            if (saveAction) saveAction.value = 'reschedule';
            openScheduleModal(true);
        });

        publishNowButton && publishNowButton.addEventListener('click', function () {
            if (!window.confirm('Publish this scheduled article now?')) return;
            if (saveAction) saveAction.value = 'publish_now';
            form.requestSubmit();
        });

        closeButton && closeButton.addEventListener('click', closeScheduleModal);
        cancelButton && cancelButton.addEventListener('click', closeScheduleModal);
        modal.addEventListener('click', function (event) {
            if (event.target === modal) closeScheduleModal();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('open')) closeScheduleModal();
        });

        confirmButton && confirmButton.addEventListener('click', function () {
            if (!scheduledAt.reportValidity()) return;
            const localDate = new Date(scheduledAt.value);
            if (Number.isNaN(localDate.getTime()) || localDate.getTime() <= Date.now()) {
                scheduledAt.setCustomValidity('Choose a future date and time.');
                scheduledAt.reportValidity();
                scheduledAt.setCustomValidity('');
                return;
            }
            scheduledAtUtc.value = localDate.toISOString().slice(0, 19);
            if (saveAction) saveAction.value = 'reschedule';
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
            form.requestSubmit();
        });
    }

    function setUploadStatus(msg, type) {
        const el = document.getElementById('builderImageStatus');
        if (!el) return;
        el.textContent = msg;
        el.className = 'upload-status' + (type ? ' ' + type : '');
    }

    function pdfHref(path) {
        const value = String(path || '').trim();
        if (/^https?:\/\//i.test(value)) return value;
        return pageImageUrl({ path: value });
    }

    function setPdfUploadStatus(message, type) {
        const status = document.getElementById('builderPdfStatus');
        if (!status) return;
        status.textContent = '';
        status.className = 'upload-status' + (type ? ' ' + type : '');
        if (message) {
            const label = document.createElement('span');
            label.textContent = message;
            status.appendChild(label);
        }

        const path = val('f-pdf-url');
        if (path) {
            const link = document.createElement('a');
            link.href = pdfHref(path);
            link.target = '_blank';
            link.rel = 'noopener';
            link.textContent = path.split(/[\\/]/).pop();
            status.appendChild(link);
        }
    }

    async function loadImages() {
        if (!UPLOAD_URL) return;
        try {
            const res = await fetch(UPLOAD_URL + '?issue_id=' + ISSUE_ID);
            const data = await res.json();
            if (!data.ok) return;
            const list = document.getElementById('builderImageList');
            list.innerHTML = '';
            (data.images || []).forEach(function (img) {
                const chip = document.createElement('div');
                chip.className = 'image-chip';
                chip.innerHTML =
                    '<img src="' + esc(pageImageUrl(img)) + '" alt="' + esc(img.name) + '">' +
                    '<span>' + esc(img.name) + '</span>' +
                    '<button type="button" class="btn btn-sm btn-secondary">Copy &lt;img&gt;</button>';
                chip.querySelector('button').addEventListener('click', function () {
                    const tag = '<img src="' + pageImageUrl(img) + '" alt="' + img.name + '" style="max-width:100%;height:auto;">';
                    navigator.clipboard && navigator.clipboard.writeText(tag);
                    setUploadStatus('Copied <img> tag for ' + img.name, 'success');
                });
                list.appendChild(chip);
            });
        } catch (e) {}
    }

    const upBtn = document.getElementById('builderImageUploadBtn');
    if (upBtn) {
        upBtn.addEventListener('click', async function () {
            const input = document.getElementById('builderImageInput');
            if (!input.files || !input.files[0]) {
                setUploadStatus('Please choose an image first.', 'error');
                return;
            }
            const fd = new FormData();
            fd.append('issue_id', String(ISSUE_ID));
            fd.append('image', input.files[0]);
            setUploadStatus('Uploading...', '');
            upBtn.disabled = true;
            try {
                const res = await fetch(UPLOAD_URL, { method: 'POST', body: fd });
                const data = await res.json();
                if (!data.ok) {
                    setUploadStatus(data.error || 'Upload failed.', 'error');
                } else {
                    input.value = '';
                    setUploadStatus('Image uploaded! Click Copy <img> below to insert in HTML.', 'success');
                    await loadImages();
                }
            } catch (e) {
                setUploadStatus('Upload failed.', 'error');
            } finally {
                upBtn.disabled = false;
            }
        });
    }

    const pdfUploadBtn = document.getElementById('builderPdfUploadBtn');
    if (pdfUploadBtn) {
        pdfUploadBtn.addEventListener('click', async function () {
            const input = document.getElementById('builderPdfInput');
            if (!input.files || !input.files[0]) {
                setPdfUploadStatus('Choose a PDF file first. ', 'error');
                return;
            }

            const formData = new FormData();
            formData.append('issue_id', String(ISSUE_ID));
            formData.append('pdf_file', input.files[0]);
            pdfUploadBtn.disabled = true;
            setPdfUploadStatus('Uploading PDF...', '');
            try {
                const response = await fetch(PDF_UPLOAD_URL, {
                    method: 'POST',
                    body: formData,
                });
                let result;
                try {
                    result = await response.json();
                } catch (_error) {
                    throw new Error('PDF upload returned an unreadable response.');
                }
                if (!response.ok || !result.ok) {
                    throw new Error(result.error || 'Could not upload the PDF.');
                }

                setVal('f-pdf-url', result.pdf_url);
                input.value = '';
                setPdfUploadStatus('PDF uploaded: ', 'success');
                scheduleBuilderAutosave();
            } catch (error) {
                setPdfUploadStatus(error.message || 'PDF upload failed. Please try again. ', 'error');
                console.error('PDF upload failed:', error);
            } finally {
                pdfUploadBtn.disabled = false;
            }
        });
    }

    // Initialize UI
    populateStaticFields();
    initKeywordEditor();
    initBuilderPublicationControl();

    const absHost = document.getElementById('abstract-rich-host');
    if (absHost) {
        abstractRte = createRichEditor(absHost, {
            minHeight: 240,
            placeholder: 'Enter the full abstract...',
            initialHtml: init.abstract || '',
            normalizeTypography: true,
        });
    }

    const refHost = document.getElementById('references-rich-host');
    if (refHost) {
        referencesRte = createRichEditor(refHost, {
            minHeight: 260,
            placeholder: 'Enter references...',
            initialHtml: init.references_rich || '',
            compactParagraphs: true,
            normalizeTypography: true,
        });
    }

    renderAuthors();
    renderPeople('editors');
    renderPeople('reviewers');
    renderSections();
    setBodyMode(state.body_mode);
    setReferencesMode(state.references_mode);
    initBuilderAutosave();
    setPdfUploadStatus(
        val('f-pdf-url') ? 'Current PDF: ' : 'No PDF uploaded yet. ',
        val('f-pdf-url') ? 'success' : ''
    );
    loadImages();
})();
