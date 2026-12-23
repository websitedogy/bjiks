<?php
/**
 * Cloudflare R2 configuration (S3-compatible).
 * All R2 code lives under /r2 — do not scatter credentials elsewhere.
 *
 * Required .env keys when enabled:
 *   R2_ENABLED=1
 *   R2_ACCOUNT_ID=
 *   R2_ACCESS_KEY_ID=
 *   R2_SECRET_ACCESS_KEY=
 *   R2_BUCKET=
 *   R2_PUBLIC_BASE_URL=   (public CDN / r2.dev URL, no trailing slash)
 *
 * Optional:
 *   R2_ENDPOINT=          (default https://{ACCOUNT_ID}.r2.cloudflarestorage.com)
 *   R2_REGION=auto
 *   R2_KEY_PREFIX=bjiks   (object key prefix, no leading/trailing slash required)
 */

if (!function_exists('bjiks_r2_project_root')) {
    function bjiks_r2_project_root(): string
    {
        return dirname(__DIR__);
    }
}

if (!function_exists('bjiks_r2_load_env')) {
    function bjiks_r2_load_env(): void
    {
        static $loaded = false;
        if ($loaded) {
            return;
        }
        $loaded = true;

        $envFile = bjiks_r2_project_root() . '/.env';
        if (!is_file($envFile) || !is_readable($envFile)) {
            return;
        }

        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $parts = explode('=', $line, 2);
            if (count($parts) !== 2) {
                continue;
            }
            $key = trim($parts[0]);
            $value = trim($parts[1]);
            if ($key === '') {
                continue;
            }
            if (
                (str_starts_with($value, '"') && str_ends_with($value, '"'))
                || (str_starts_with($value, "'") && str_ends_with($value, "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            if (getenv($key) === false) {
                putenv($key . '=' . $value);
            }
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
            }
            if (!array_key_exists($key, $_SERVER)) {
                $_SERVER[$key] = $value;
            }
        }
    }
}

if (!function_exists('bjiks_r2_env')) {
    function bjiks_r2_env(string $key, string $default = ''): string
    {
        bjiks_r2_load_env();
        $value = getenv($key);
        if ($value === false || $value === null || $value === '') {
            $value = $_ENV[$key] ?? $_SERVER[$key] ?? $default;
        }
        return trim((string) $value);
    }
}

if (!function_exists('bjiks_r2_config')) {
    /**
     * @return array{
     *   enabled:bool,
     *   account_id:string,
     *   access_key:string,
     *   secret_key:string,
     *   bucket:string,
     *   endpoint:string,
     *   region:string,
     *   public_base_url:string,
     *   key_prefix:string
     * }
     */
    function bjiks_r2_config(): array
    {
        static $cfg = null;
        if (is_array($cfg)) {
            return $cfg;
        }

        $accountId = bjiks_r2_env('R2_ACCOUNT_ID');
        $endpoint = bjiks_r2_env('R2_ENDPOINT');
        if ($endpoint === '' && $accountId !== '') {
            $endpoint = 'https://' . $accountId . '.r2.cloudflarestorage.com';
        }
        $endpoint = rtrim($endpoint, '/');

        $enabledRaw = strtolower(bjiks_r2_env('R2_ENABLED', '0'));
        $enabledFlag = in_array($enabledRaw, ['1', 'true', 'yes', 'on'], true);

        $accessKey = bjiks_r2_env('R2_ACCESS_KEY_ID');
        $secretKey = bjiks_r2_env('R2_SECRET_ACCESS_KEY');
        $bucket = bjiks_r2_env('R2_BUCKET');

        $cfg = [
            'enabled' => $enabledFlag
                && $accountId !== ''
                && $accessKey !== ''
                && $secretKey !== ''
                && $bucket !== ''
                && $endpoint !== '',
            'account_id' => $accountId,
            'access_key' => $accessKey,
            'secret_key' => $secretKey,
            'bucket' => $bucket,
            'endpoint' => $endpoint,
            'region' => bjiks_r2_env('R2_REGION', 'auto') ?: 'auto',
            'public_base_url' => rtrim(bjiks_r2_env('R2_PUBLIC_BASE_URL'), '/'),
            'key_prefix' => trim(bjiks_r2_env('R2_KEY_PREFIX', 'bjiks'), '/'),
        ];

        return $cfg;
    }
}

if (!function_exists('bjiks_r2_enabled')) {
    function bjiks_r2_enabled(): bool
    {
        return bjiks_r2_config()['enabled'] === true;
    }
}
