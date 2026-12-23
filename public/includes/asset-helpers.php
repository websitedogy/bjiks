<?php

if (!function_exists('bjiks_asset_url')) {
    function bjiks_asset_url(string $path): string
    {
        $path = ltrim(str_replace('\\', '/', $path), '/');
        if ($path === '') {
            return '';
        }
        return $path;
    }
}

if (!function_exists('bjiks_enqueue_scripts')) {
    function bjiks_enqueue_scripts(array $scripts): string
    {
        $html = '';
        foreach ($scripts as $script) {
            $src = bjiks_asset_url((string) $script);
            if ($src === '') {
                continue;
            }
            $html .= '<script src="' . htmlspecialchars($src, ENT_QUOTES, 'UTF-8') . '"></script>' . PHP_EOL;
        }
        return $html;
    }
}

if (!function_exists('bjiks_responsive_image')) {
    function bjiks_responsive_image(string $primary, string $fallback, string $alt, array $attrs = []): string
    {
        $attrHtml = '';
        foreach ($attrs as $key => $value) {
            $attrHtml .= ' ' . htmlspecialchars((string) $key, ENT_QUOTES, 'UTF-8') . '="' . htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '"';
        }

        $primarySrc = htmlspecialchars(bjiks_asset_url($primary), ENT_QUOTES, 'UTF-8');
        $fallbackSrc = htmlspecialchars(bjiks_asset_url($fallback), ENT_QUOTES, 'UTF-8');
        $altText = htmlspecialchars($alt, ENT_QUOTES, 'UTF-8');

        return '<picture><source srcset="' . $primarySrc . '" type="image/webp"><img src="' . $fallbackSrc . '" alt="' . $altText . '"' . $attrHtml . '></picture>';
    }
}

