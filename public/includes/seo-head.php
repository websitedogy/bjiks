<?php
require_once __DIR__ . '/url-helpers.php';

$seo = $seo ?? [];
$title = (string) ($seo['page_title'] ?? 'BJIKS');
$description = (string) ($seo['meta_description'] ?? 'Bharat Journal of Integrated Knowledge Systems');
$keywords = (string) ($seo['meta_keywords'] ?? 'BJIKS, Integrated Knowledge Systems');
if ($keywords === '' && !empty($seo['focus_keyword'])) {
    $keywords = (string) $seo['focus_keyword'];
    if (!empty($seo['secondary_keywords'])) {
        $keywords .= ', ' . $seo['secondary_keywords'];
    }
}

$canonical = trim((string) ($seo['canonical_url'] ?? ''));
if ($canonical === '') {
    $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
    $script = preg_replace('#^/bjiks(?=/|$)#i', '', $script) ?? $script;
    $canonical = bjiks_normalize_public_url(ltrim($script, '/'));
} else {
    $canonical = bjiks_normalize_public_url($canonical);
}

$ogImage = trim((string) ($seo['og_image'] ?? ''));
if ($ogImage === '') {
    $ogImage = 'public/assets/images/logo.jpeg';
}
$ogImage = bjiks_normalize_public_url($ogImage);

$ogType = (string) ($seo['og_type'] ?? 'website');
$twitterCard = (string) ($seo['twitter_card'] ?? 'summary_large_image');
$robots = (($seo['robots_index'] ?? 'index') === 'noindex') ? 'noindex, nofollow' : 'index, follow';
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?>">
<?php if ($keywords !== ''): ?>
<meta name="keywords" content="<?php echo htmlspecialchars($keywords, ENT_QUOTES, 'UTF-8'); ?>">
<?php endif; ?>
<meta name="robots" content="<?php echo htmlspecialchars($robots, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="canonical" href="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:title" content="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:type" content="<?php echo htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:url" content="<?php echo htmlspecialchars($canonical, ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:card" content="<?php echo htmlspecialchars($twitterCard, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:title" content="<?php echo htmlspecialchars($title, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:description" content="<?php echo htmlspecialchars($description, ENT_QUOTES, 'UTF-8'); ?>">
<meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
