<?php
/**
 * Site favicon — BJIKS logo (include inside <head>).
 */
if (!isset($favicon_href) || $favicon_href === '') {
    $webBase = '';
    if (function_exists('bjiks_web_base_path')) {
        $webBase = bjiks_web_base_path();
    } else {
        $script = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
        if (preg_match('#^(.*?)/(?:auth|public|admin)(?:/|$)#', $script, $m)) {
            $webBase = rtrim($m[1], '/');
        }
    }
    $favicon_href = ($webBase === '' ? '' : $webBase) . '/public/assets/images/logo.jpeg';
}
?>
<link rel="icon" type="image/jpeg" href="<?php echo htmlspecialchars($favicon_href, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="shortcut icon" type="image/jpeg" href="<?php echo htmlspecialchars($favicon_href, ENT_QUOTES, 'UTF-8'); ?>">
<link rel="apple-touch-icon" href="<?php echo htmlspecialchars($favicon_href, ENT_QUOTES, 'UTF-8'); ?>">
