<?php
/**
 * High-level R2 storage helpers for BJIKS uploads & images.
 *
 * Keep all R2 logic in this folder. Feature code should only call these helpers:
 *
 *   require_once {project}/r2/bootstrap.php;
 *   $result = bjiks_r2_store_upload($_FILES['pdf'], 'uploads/pdfs', 'issue_123.pdf');
 *
 * DB convention when object is on R2:
 *   r2:uploads/pdfs/issue_123.pdf
 *
 * When R2 is disabled, files stay on local disk under project root and the
 * returned path is the normal relative path (no r2: prefix).
 */

require_once __DIR__ . '/client.php';

if (!defined('BJIKS_R2_PREFIX')) {
    define('BJIKS_R2_PREFIX', 'r2:');
}

if (!function_exists('bjiks_r2_guess_mime')) {
    function bjiks_r2_guess_mime(string $filename, string $fallback = 'application/octet-stream'): string
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $map = [
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'rtf' => 'application/rtf',
            'txt' => 'text/plain',
            'zip' => 'application/zip',
        ];
        return $map[$ext] ?? $fallback;
    }
}

if (!function_exists('bjiks_r2_encode_key_path')) {
    function bjiks_r2_encode_key_path(string $key): string
    {
        $parts = array_map('rawurlencode', explode('/', bjiks_r2_normalize_key($key)));
        return implode('/', $parts);
    }
}

if (!function_exists('bjiks_r2_object_key')) {
    /** Full object key including optional R2_KEY_PREFIX. */
    function bjiks_r2_object_key(string $relativePath): string
    {
        $relativePath = bjiks_r2_normalize_key($relativePath);
        $prefix = bjiks_r2_config()['key_prefix'];
        if ($prefix === '') {
            return $relativePath;
        }
        if (str_starts_with($relativePath, $prefix . '/')) {
            return $relativePath;
        }
        return $prefix . '/' . $relativePath;
    }
}

if (!function_exists('bjiks_r2_is_ref')) {
    function bjiks_r2_is_ref(?string $value): bool
    {
        $value = trim((string) $value);
        return $value !== '' && str_starts_with($value, BJIKS_R2_PREFIX);
    }
}

if (!function_exists('bjiks_r2_ref')) {
    function bjiks_r2_ref(string $relativePath): string
    {
        return BJIKS_R2_PREFIX . bjiks_r2_normalize_key($relativePath);
    }
}

if (!function_exists('bjiks_r2_ref_to_relative')) {
    function bjiks_r2_ref_to_relative(string $value): string
    {
        $value = trim($value);
        if (str_starts_with($value, BJIKS_R2_PREFIX)) {
            return bjiks_r2_normalize_key(substr($value, strlen(BJIKS_R2_PREFIX)));
        }
        return bjiks_r2_normalize_key($value);
    }
}

if (!function_exists('bjiks_r2_public_url')) {
    /** Public CDN / r2.dev URL. Empty if R2_PUBLIC_BASE_URL is unset. */
    function bjiks_r2_public_url(string $pathOrRef): string
    {
        $base = bjiks_r2_config()['public_base_url'];
        if ($base === '') {
            return '';
        }
        $key = bjiks_r2_object_key(bjiks_r2_ref_to_relative($pathOrRef));
        return $base . '/' . bjiks_r2_encode_key_path($key);
    }
}

if (!function_exists('bjiks_r2_local_absolute')) {
    function bjiks_r2_local_absolute(string $relativePath): string
    {
        return bjiks_r2_project_root() . '/' . bjiks_r2_normalize_key($relativePath);
    }
}

if (!function_exists('bjiks_r2_put_contents')) {
    /**
     * Upload raw bytes to R2 (or local disk when R2 disabled).
     *
     * @return array{ok:bool,storage:string,path:string,key:?string,url:?string,error:?string}
     */
    function bjiks_r2_put_contents(
        string $relativePath,
        string $contents,
        string $contentType = 'application/octet-stream'
    ): array {
        $relativePath = bjiks_r2_normalize_key($relativePath);

        if (!bjiks_r2_enabled()) {
            $absolute = bjiks_r2_local_absolute($relativePath);
            $dir = dirname($absolute);
            if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                return [
                    'ok' => false,
                    'storage' => 'local',
                    'path' => $relativePath,
                    'key' => null,
                    'url' => null,
                    'error' => 'Could not create local upload directory.',
                ];
            }
            if (file_put_contents($absolute, $contents) === false) {
                return [
                    'ok' => false,
                    'storage' => 'local',
                    'path' => $relativePath,
                    'key' => null,
                    'url' => null,
                    'error' => 'Could not write local file.',
                ];
            }
            return [
                'ok' => true,
                'storage' => 'local',
                'path' => $relativePath,
                'key' => null,
                'url' => null,
                'error' => null,
            ];
        }

        $key = bjiks_r2_object_key($relativePath);
        $put = bjiks_r2_put_object($key, $contents, $contentType);
        if (!$put['ok']) {
            return [
                'ok' => false,
                'storage' => 'r2',
                'path' => bjiks_r2_ref($relativePath),
                'key' => $key,
                'url' => null,
                'error' => $put['error'] ?? 'R2 put failed.',
            ];
        }

        return [
            'ok' => true,
            'storage' => 'r2',
            'path' => bjiks_r2_ref($relativePath),
            'key' => $key,
            'url' => bjiks_r2_public_url($relativePath) ?: null,
            'error' => null,
        ];
    }
}

if (!function_exists('bjiks_r2_store_upload')) {
    /**
     * Store an uploaded file ($_FILES item) under a directory like uploads/pdfs.
     *
     * @param array{name?:string,type?:string,tmp_name?:string,error?:int,size?:int} $file
     * @return array{ok:bool,storage:string,path:string,key:?string,url:?string,error:?string}
     */
    function bjiks_r2_store_upload(array $file, string $directory, ?string $filename = null): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            return [
                'ok' => false,
                'storage' => 'none',
                'path' => '',
                'key' => null,
                'url' => null,
                'error' => 'Upload error code ' . $error,
            ];
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            return [
                'ok' => false,
                'storage' => 'none',
                'path' => '',
                'key' => null,
                'url' => null,
                'error' => 'Invalid uploaded temp file.',
            ];
        }

        $original = (string) ($file['name'] ?? 'file.bin');
        if ($filename === null || $filename === '') {
            $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
            $ext = preg_replace('/[^a-z0-9]/', '', $ext ?? '') ?: 'bin';
            $filename = bin2hex(random_bytes(8)) . '.' . $ext;
        }

        $directory = trim(str_replace('\\', '/', $directory), '/');
        $relativePath = $directory . '/' . ltrim($filename, '/');
        $mime = (string) ($file['type'] ?? '');
        if ($mime === '') {
            $mime = bjiks_r2_guess_mime($filename);
        }

        $contents = file_get_contents($tmp);
        if ($contents === false) {
            return [
                'ok' => false,
                'storage' => 'none',
                'path' => '',
                'key' => null,
                'url' => null,
                'error' => 'Could not read uploaded temp file.',
            ];
        }

        return bjiks_r2_put_contents($relativePath, $contents, $mime);
    }
}

if (!function_exists('bjiks_r2_store_local_file')) {
    /**
     * @return array{ok:bool,storage:string,path:string,key:?string,url:?string,error:?string}
     */
    function bjiks_r2_store_local_file(string $absoluteSource, string $relativePath, ?string $contentType = null): array
    {
        if (!is_file($absoluteSource)) {
            return [
                'ok' => false,
                'storage' => 'none',
                'path' => '',
                'key' => null,
                'url' => null,
                'error' => 'Source file not found.',
            ];
        }
        $contents = file_get_contents($absoluteSource);
        if ($contents === false) {
            return [
                'ok' => false,
                'storage' => 'none',
                'path' => '',
                'key' => null,
                'url' => null,
                'error' => 'Could not read source file.',
            ];
        }
        return bjiks_r2_put_contents($relativePath, $contents, $contentType ?: bjiks_r2_guess_mime($relativePath));
    }
}

if (!function_exists('bjiks_r2_delete_path')) {
    /**
     * @return array{ok:bool,error:?string}
     */
    function bjiks_r2_delete_path(string $pathOrRef): array
    {
        $pathOrRef = trim($pathOrRef);
        if ($pathOrRef === '') {
            return ['ok' => true, 'error' => null];
        }

        $relative = bjiks_r2_ref_to_relative($pathOrRef);

        if (bjiks_r2_enabled() && (bjiks_r2_is_ref($pathOrRef) || true)) {
            // When enabled, try R2 delete for any managed relative path.
            if (bjiks_r2_is_ref($pathOrRef) || str_starts_with($relative, 'uploads/')) {
                $del = bjiks_r2_delete_object(bjiks_r2_object_key($relative));
                if (!$del['ok']) {
                    return ['ok' => false, 'error' => $del['error']];
                }
            }
        }

        $local = bjiks_r2_local_absolute($relative);
        if (is_file($local)) {
            @unlink($local);
        }

        return ['ok' => true, 'error' => null];
    }
}

if (!function_exists('bjiks_r2_read')) {
    /**
     * @return array{ok:bool,body:string,content_type:?string,error:?string}
     */
    function bjiks_r2_read(string $pathOrRef): array
    {
        $relative = bjiks_r2_ref_to_relative($pathOrRef);
        $local = bjiks_r2_local_absolute($relative);

        if (bjiks_r2_is_ref($pathOrRef) || (bjiks_r2_enabled() && !is_file($local))) {
            if (!bjiks_r2_enabled()) {
                return ['ok' => false, 'body' => '', 'content_type' => null, 'error' => 'R2 disabled but path is r2: ref.'];
            }
            $get = bjiks_r2_get_object(bjiks_r2_object_key($relative));
            return [
                'ok' => $get['ok'],
                'body' => $get['body'],
                'content_type' => $get['content_type'] ?: bjiks_r2_guess_mime($relative),
                'error' => $get['error'],
            ];
        }

        if (!is_file($local)) {
            return ['ok' => false, 'body' => '', 'content_type' => null, 'error' => 'File not found.'];
        }
        $body = file_get_contents($local);
        if ($body === false) {
            return ['ok' => false, 'body' => '', 'content_type' => null, 'error' => 'Could not read local file.'];
        }
        return [
            'ok' => true,
            'body' => $body,
            'content_type' => bjiks_r2_guess_mime($relative),
            'error' => null,
        ];
    }
}

if (!function_exists('bjiks_r2_resolve_url')) {
    /**
     * Browser URL: public CDN, else presigned GET for private r2: refs, else ''.
     */
    function bjiks_r2_resolve_url(string $pathOrRef, int $presignSeconds = 300): string
    {
        if ($pathOrRef === '') {
            return '';
        }

        if (bjiks_r2_is_ref($pathOrRef) || bjiks_r2_enabled()) {
            $public = bjiks_r2_public_url($pathOrRef);
            if ($public !== '') {
                return $public;
            }
            if (bjiks_r2_is_ref($pathOrRef) && bjiks_r2_enabled()) {
                return bjiks_r2_presign_get_url(
                    bjiks_r2_object_key(bjiks_r2_ref_to_relative($pathOrRef)),
                    $presignSeconds
                );
            }
        }

        return '';
    }
}

if (!function_exists('bjiks_r2_status')) {
    /**
     * @return array{enabled:bool,bucket:string,endpoint:string,public_base_url:string,key_prefix:string}
     */
    function bjiks_r2_status(): array
    {
        $cfg = bjiks_r2_config();
        return [
            'enabled' => $cfg['enabled'],
            'bucket' => $cfg['bucket'],
            'endpoint' => $cfg['endpoint'],
            'public_base_url' => $cfg['public_base_url'],
            'key_prefix' => $cfg['key_prefix'],
        ];
    }
}
