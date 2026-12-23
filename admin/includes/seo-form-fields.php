<?php
/**
 * Admin SEO form fields (shared between page_seo.php and current_issues.php).
 * Expects $seo_values array with keys.
 */
$sv = $seo_values ?? [];
$og_preview = trim((string)($sv['og_image'] ?? ''));
$og_href = $og_preview !== '' ? '../' . ltrim(str_replace('\\', '/', $og_preview), '/') : '';
?>
<div class="seo-section">
    <h3 class="seo-section-title"><i class="fas fa-search"></i> SEO Settings <span class="required-badge">Required</span></h3>

    <div class="form-group">
        <label class="form-label">Page Title * <small>(max 70 chars)</small></label>
        <input type="text" name="page_title" class="form-control" required maxlength="70"
               value="<?php echo htmlspecialchars($sv['page_title'] ?? $sv['meta_title'] ?? ''); ?>"
               placeholder="SEO page title for search engines">
    </div>

    <div class="form-group">
        <label class="form-label">Meta Description * <small>(min 50 chars)</small></label>
        <textarea name="meta_description" class="form-control" required rows="3" minlength="50"
                  placeholder="Brief description shown in Google search results"><?php echo htmlspecialchars($sv['meta_description'] ?? ''); ?></textarea>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">Focus Keyword *</label>
            <input type="text" name="focus_keyword" class="form-control" required
                   value="<?php echo htmlspecialchars($sv['focus_keyword'] ?? ''); ?>"
                   placeholder="Primary keyword">
        </div>
        <div class="form-group">
            <label class="form-label">Secondary Keywords</label>
            <input type="text" name="secondary_keywords" class="form-control"
                   value="<?php echo htmlspecialchars($sv['secondary_keywords'] ?? ''); ?>"
                   placeholder="Comma-separated secondary keywords">
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">H1 Heading *</label>
        <input type="text" name="h1_heading" class="form-control" required
               value="<?php echo htmlspecialchars($sv['h1_heading'] ?? ''); ?>"
               placeholder="Main heading displayed on the page">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label class="form-label">Canonical URL</label>
            <input type="url" name="canonical_url" class="form-control"
                   value="<?php echo htmlspecialchars($sv['canonical_url'] ?? ''); ?>"
                   placeholder="https://www.bjiks.org/public/pages/... (auto if empty)">
        </div>
        <div class="form-group">
            <label class="form-label">Index / Noindex *</label>
            <select name="robots_index" class="form-control" required>
                <option value="index" <?php echo ($sv['robots_index'] ?? 'index') === 'index' ? 'selected' : ''; ?>>Index (allow search engines)</option>
                <option value="noindex" <?php echo ($sv['robots_index'] ?? '') === 'noindex' ? 'selected' : ''; ?>>Noindex (hide from search)</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">OG Image</label>
        <input type="file" name="og_image_file" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
        <input type="hidden" name="og_image" value="<?php echo htmlspecialchars($sv['og_image'] ?? ''); ?>">
        <?php if ($og_href !== '' && is_file(dirname(__DIR__) . '/' . ltrim($og_preview, '/'))): ?>
            <div class="og-preview-wrap">
                <img src="<?php echo htmlspecialchars($og_href); ?>" alt="Current OG image" width="120" height="63" loading="lazy">
                <small>Current: <?php echo htmlspecialchars($og_preview); ?></small>
            </div>
        <?php endif; ?>
        <small class="form-hint">Recommended: 1200×630 WebP or JPG, under 2 MB</small>
    </div>
</div>
