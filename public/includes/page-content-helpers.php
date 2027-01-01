<?php

require_once __DIR__ . '/url-helpers.php';

function bjiks_page_image_dir(int $articleId): string
{
    return dirname(__DIR__, 2) . '/uploads/issues/' . $articleId;
}

function bjiks_page_image_public_path(int $articleId, string $filename): string
{
    return 'uploads/issues/' . $articleId . '/' . ltrim($filename, '/');
}

function bjiks_page_image_web_url(int $articleId, string $filename): string
{
    $base = bjiks_web_base_path();
    $prefix = $base === '' ? '' : $base;

    return $prefix . '/' . bjiks_page_image_public_path($articleId, $filename);
}

function bjiks_list_page_images(int $articleId): array
{
    $dir = bjiks_page_image_dir($articleId);
    if (!is_dir($dir)) {
        return [];
    }

    $images = [];
    $patterns = ['*.jpg', '*.jpeg', '*.png', '*.webp', '*.gif'];
    $files = [];
    foreach ($patterns as $pattern) {
        foreach (glob($dir . '/' . $pattern, GLOB_NOSORT) ?: [] as $path) {
            $files[] = $path;
        }
    }

    sort($files);
    foreach ($files as $path) {
        $name = basename($path);
        $images[] = [
            'name' => $name,
            'path' => bjiks_page_image_public_path($articleId, $name),
            'url'  => bjiks_page_image_web_url($articleId, $name),
        ];
    }

    return $images;
}

function bjiks_handle_page_image_upload(int $articleId): array
{
    if ($articleId <= 0) {
        return ['ok' => false, 'error' => 'Invalid article ID.'];
    }

    if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Please choose an image file to upload.'];
    }

    $file = $_FILES['image'];
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : $file['type'];
    if ($finfo) {
        finfo_close($finfo);
    }

    if (!in_array($mime, $allowed, true)) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, WebP, or GIF images are allowed.'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image must be under 5 MB.'];
    }

    $ext = match ($mime) {
        'image/webp' => 'webp',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        default      => 'jpg',
    };

    $dir = bjiks_page_image_dir($articleId);
    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return ['ok' => false, 'error' => 'Could not create upload folder.'];
    }

    $name = 'img_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Failed to save uploaded image.'];
    }

    $path = bjiks_page_image_public_path($articleId, $name);

    return [
        'ok'   => true,
        'name' => $name,
        'path' => $path,
        'url'  => bjiks_page_image_web_url($articleId, $name),
    ];
}

function bjiks_build_page_editor_document(string $html, string $css = '', string $js = ''): string
{
    $markup = trim((string) $html);
    if ($markup === '') {
        $markup = '<div></div>';
    }

    $cssBlock = $css !== '' ? "<style>\n{$css}\n</style>" : '';
    $jsBlock = $js !== '' ? "<script>\n{$js}\n</script>" : '';

    if (preg_match('/<html\b/i', $markup) || preg_match('/<body\b/i', $markup)) {
        $document = $markup;

        if ($cssBlock !== '' && stripos($document, '</head>') !== false) {
            $document = str_ireplace('</head>', $cssBlock . "\n</head>", $document, 1);
        } elseif ($cssBlock !== '') {
            if (preg_match('/<head[^>]*>/i', $document)) {
                $document = preg_replace('/<head([^>]*)>/i', '<head$1>' . "\n" . $cssBlock, $document, 1);
            } else {
                $document = preg_replace('/<html([^>]*)>/i', '<html$1><head>' . "\n" . $cssBlock . "\n</head>", $document, 1);
            }
        }

        if ($jsBlock !== '' && stripos($document, '</body>') !== false) {
            $document = str_ireplace('</body>', $jsBlock . "\n</body>", $document, 1);
        } elseif ($jsBlock !== '') {
            if (preg_match('/<body[^>]*>/i', $document)) {
                $document = preg_replace('/<body([^>]*)>/i', '<body$1>' . "\n" . $jsBlock, $document, 1);
            } else {
                $document = preg_replace('/<\/html>/i', $jsBlock . "\n</html>", $document, 1);
            }
        }

        return $document;
    }

    $headMarkup = '';
    if ($cssBlock !== '') {
        $headMarkup = "    <style>\n" . $css . "\n    </style>";
    }

    $bodyMarkup = $markup;
    if ($jsBlock !== '') {
        $bodyMarkup .= "\n\n" . $jsBlock;
    }

    return "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">\n"
        . ($headMarkup !== '' ? $headMarkup . "\n" : '')
        . "</head>\n<body>\n"
        . $bodyMarkup
        . "\n</body>\n</html>";
}

function bjiks_extract_page_editor_parts(string $content): array
{
    $raw = trim($content);
    if ($raw === '') {
        return ['html' => '', 'css' => '', 'js' => ''];
    }

    $cssBlocks = [];
    $jsBlocks = [];

    $raw = preg_replace_callback('/<style\b[^>]*>(.*?)<\/style>/is', static function (array $matches) use (&$cssBlocks): string {
        $cssBlocks[] = trim($matches[1]);
        return '';
    }, $raw) ?? $raw;

    $raw = preg_replace_callback('/<script\b[^>]*>(.*?)<\/script>/is', static function (array $matches) use (&$jsBlocks): string {
        $jsBlocks[] = trim($matches[1]);
        return '';
    }, $raw) ?? $raw;

    if (preg_match('/<body\b[^>]*>(.*?)<\/body>/is', $raw, $bodyMatches)) {
        $html = trim($bodyMatches[1]);
    } elseif (preg_match('/<html\b[^>]*>(.*?)<\/html>/is', $raw, $htmlMatches)) {
        $html = trim($htmlMatches[1]);
    } else {
        $html = trim($raw);
    }

    return [
        'html' => $html,
        'css'  => implode("\n\n", $cssBlocks),
        'js'   => implode("\n\n", $jsBlocks),
    ];
}

function bjiks_page_content_base_href(): string
{
    $basePath = bjiks_web_base_path();
    if ($basePath === '' || $basePath === '/') {
        return '/';
    }

    return rtrim($basePath, '/') . '/';
}

function bjiks_inject_page_content_base(string $html): string
{
    $html = preg_replace_callback('/<a\b[^>]*>/i', static function (array $anchorMatch): string {
        $anchor = $anchorMatch[0];
        if (!preg_match('/\bclass\s*=\s*(["\'])(.*?)\1/i', $anchor, $classMatch)) {
            return $anchor;
        }

        $classes = preg_split('/\s+/', trim($classMatch[2])) ?: [];
        if (!in_array('btn-download', $classes, true)) {
            return $anchor;
        }

        return preg_replace_callback('/\bhref\s*=\s*(["\'])(.*?)\1/i', static function (array $hrefMatch): string {
            $href = html_entity_decode($hrefMatch[2], ENT_QUOTES, 'UTF-8');
            $path = preg_replace('#^(?:(?:\./)|(?:\.\./))*#', '', $href) ?? $href;
            $path = ltrim($path, '/');
            if (strpos($path, 'uploads/pdfs/') !== 0) {
                return $hrefMatch[0];
            }

            $basePath = rtrim(bjiks_web_base_path(), '/');
            $normalizedUrl = $basePath . '/' . $path;
            return 'href=' . $hrefMatch[1]
                . htmlspecialchars($normalizedUrl, ENT_QUOTES, 'UTF-8')
                . $hrefMatch[1];
        }, $anchor) ?? $anchor;
    }, $html) ?? $html;

    if (stripos($html, '<base ') !== false) {
        return $html;
    }

    $tag = '<base href="' . htmlspecialchars(bjiks_page_content_base_href(), ENT_QUOTES, 'UTF-8') . '">';

    if (preg_match('/<head[^>]*>/i', $html)) {
        return preg_replace('/<head([^>]*)>/i', '<head$1>' . "\n    " . $tag, $html, 1);
    }

    return "<!DOCTYPE html>\n<html lang=\"en\">\n<head>\n    <meta charset=\"UTF-8\">\n    {$tag}\n</head>\n<body>\n{$html}\n</body>\n</html>";
}
