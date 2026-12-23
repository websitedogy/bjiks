<?php
/**
 * Minimal S3-compatible client for Cloudflare R2 (SigV4).
 * No AWS SDK / Composer required.
 */

require_once __DIR__ . '/config.php';

if (!function_exists('bjiks_r2_hmac')) {
    function bjiks_r2_hmac(string $key, string $data): string
    {
        return hash_hmac('sha256', $data, $key, true);
    }
}

if (!function_exists('bjiks_r2_hash_hex')) {
    function bjiks_r2_hash_hex(string $data): string
    {
        return hash('sha256', $data);
    }
}

if (!function_exists('bjiks_r2_normalize_key')) {
    function bjiks_r2_normalize_key(string $key): string
    {
        $key = str_replace('\\', '/', $key);
        $key = ltrim($key, '/');
        // Strip accidental local "uploads/" duplication handled by storage layer.
        return $key;
    }
}

if (!function_exists('bjiks_r2_signing_key')) {
    function bjiks_r2_signing_key(string $secret, string $dateStamp, string $region, string $service): string
    {
        $kDate = bjiks_r2_hmac('AWS4' . $secret, $dateStamp);
        $kRegion = bjiks_r2_hmac($kDate, $region);
        $kService = bjiks_r2_hmac($kRegion, $service);
        return bjiks_r2_hmac($kService, 'aws4_request');
    }
}

if (!function_exists('bjiks_r2_request')) {
    /**
     * Low-level signed HTTP request to R2.
     *
     * @param array<string,string> $headers Extra headers (Content-Type, Content-MD5, …)
     * @return array{ok:bool,status:int,body:string,error:?string,headers:array<string,string>}
     */
    function bjiks_r2_request(
        string $method,
        string $objectKey,
        string $body = '',
        array $headers = [],
        array $query = []
    ): array {
        $cfg = bjiks_r2_config();
        if (!$cfg['enabled']) {
            return [
                'ok' => false,
                'status' => 0,
                'body' => '',
                'error' => 'R2 is not enabled or credentials are incomplete.',
                'headers' => [],
            ];
        }

        $objectKey = bjiks_r2_normalize_key($objectKey);
        $bucket = $cfg['bucket'];
        $region = $cfg['region'] ?: 'auto';
        $service = 's3';
        $accessKey = $cfg['access_key'];
        $secretKey = $cfg['secret_key'];

        $endpointHost = parse_url($cfg['endpoint'], PHP_URL_HOST);
        if (!is_string($endpointHost) || $endpointHost === '') {
            return [
                'ok' => false,
                'status' => 0,
                'body' => '',
                'error' => 'Invalid R2_ENDPOINT.',
                'headers' => [],
            ];
        }

        // Path-style: https://<account>.r2.cloudflarestorage.com/<bucket>/<key>
        $canonicalUri = '/' . rawurlencode($bucket);
        if ($objectKey !== '') {
            $segments = array_map('rawurlencode', explode('/', $objectKey));
            $canonicalUri .= '/' . implode('/', $segments);
        }

        ksort($query);
        $canonicalQuery = [];
        foreach ($query as $qk => $qv) {
            $canonicalQuery[] = rawurlencode((string) $qk) . '=' . rawurlencode((string) $qv);
        }
        $canonicalQueryString = implode('&', $canonicalQuery);

        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $payloadHash = bjiks_r2_hash_hex($body);

        $headers = array_change_key_case($headers, CASE_LOWER);
        $headers['host'] = $endpointHost;
        $headers['x-amz-content-sha256'] = $payloadHash;
        $headers['x-amz-date'] = $amzDate;
        if (!isset($headers['content-type']) && $body !== '' && strtoupper($method) !== 'GET') {
            $headers['content-type'] = 'application/octet-stream';
        }

        ksort($headers);
        $signedHeaderNames = [];
        $canonicalHeaders = '';
        foreach ($headers as $name => $value) {
            $signedHeaderNames[] = $name;
            $canonicalHeaders .= $name . ':' . trim(preg_replace('/\s+/', ' ', (string) $value)) . "\n";
        }
        $signedHeaders = implode(';', $signedHeaderNames);

        $canonicalRequest = implode("\n", [
            strtoupper($method),
            $canonicalUri,
            $canonicalQueryString,
            $canonicalHeaders,
            $signedHeaders,
            $payloadHash,
        ]);

        $credentialScope = $dateStamp . '/' . $region . '/' . $service . '/aws4_request';
        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $credentialScope,
            bjiks_r2_hash_hex($canonicalRequest),
        ]);

        $signature = hash_hmac(
            'sha256',
            $stringToSign,
            bjiks_r2_signing_key($secretKey, $dateStamp, $region, $service)
        );

        $authorization = 'AWS4-HMAC-SHA256 Credential=' . $accessKey . '/' . $credentialScope
            . ', SignedHeaders=' . $signedHeaders
            . ', Signature=' . $signature;

        $url = $cfg['endpoint'] . $canonicalUri;
        if ($canonicalQueryString !== '') {
            $url .= '?' . $canonicalQueryString;
        }

        $curlHeaders = ['Authorization: ' . $authorization];
        foreach ($headers as $name => $value) {
            $curlHeaders[] = $name . ': ' . $value;
        }

        if (!function_exists('curl_init')) {
            return [
                'ok' => false,
                'status' => 0,
                'body' => '',
                'error' => 'PHP curl extension is required for R2.',
                'headers' => [],
            ];
        }

        $ch = curl_init($url);
        if ($ch === false) {
            return [
                'ok' => false,
                'status' => 0,
                'body' => '',
                'error' => 'Could not init curl.',
                'headers' => [],
            ];
        }

        $responseHeaders = [];
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => strtoupper($method),
            CURLOPT_HTTPHEADER => $curlHeaders,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => 120,
            CURLOPT_FOLLOWLOCATION => false,
        ]);

        if (in_array(strtoupper($method), ['PUT', 'POST'], true)) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $raw = curl_exec($ch);
        $errno = curl_errno($ch);
        $error = $errno ? curl_error($ch) : null;
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if ($raw === false) {
            return [
                'ok' => false,
                'status' => 0,
                'body' => '',
                'error' => $error ?: 'R2 request failed.',
                'headers' => [],
            ];
        }

        $rawHeaders = substr($raw, 0, $headerSize);
        $responseBody = substr($raw, $headerSize);
        foreach (explode("\r\n", (string) $rawHeaders) as $line) {
            if (strpos($line, ':') === false) {
                continue;
            }
            [$hn, $hv] = explode(':', $line, 2);
            $responseHeaders[strtolower(trim($hn))] = trim($hv);
        }

        $ok = $status >= 200 && $status < 300;
        return [
            'ok' => $ok,
            'status' => $status,
            'body' => (string) $responseBody,
            'error' => $ok ? null : ('R2 HTTP ' . $status . ($responseBody !== '' ? ': ' . substr($responseBody, 0, 300) : '')),
            'headers' => $responseHeaders,
        ];
    }
}

if (!function_exists('bjiks_r2_put_object')) {
    /**
     * @return array{ok:bool,status:int,error:?string}
     */
    function bjiks_r2_put_object(string $objectKey, string $contents, string $contentType = 'application/octet-stream'): array
    {
        $res = bjiks_r2_request('PUT', $objectKey, $contents, [
            'content-type' => $contentType !== '' ? $contentType : 'application/octet-stream',
            'content-length' => (string) strlen($contents),
        ]);
        return [
            'ok' => $res['ok'],
            'status' => $res['status'],
            'error' => $res['error'],
        ];
    }
}

if (!function_exists('bjiks_r2_get_object')) {
    /**
     * @return array{ok:bool,status:int,body:string,content_type:?string,error:?string}
     */
    function bjiks_r2_get_object(string $objectKey): array
    {
        $res = bjiks_r2_request('GET', $objectKey);
        return [
            'ok' => $res['ok'],
            'status' => $res['status'],
            'body' => $res['body'],
            'content_type' => $res['headers']['content-type'] ?? null,
            'error' => $res['error'],
        ];
    }
}

if (!function_exists('bjiks_r2_delete_object')) {
    /**
     * @return array{ok:bool,status:int,error:?string}
     */
    function bjiks_r2_delete_object(string $objectKey): array
    {
        $res = bjiks_r2_request('DELETE', $objectKey);
        // 404 treated as success for idempotent deletes
        $ok = $res['ok'] || $res['status'] === 404;
        return [
            'ok' => $ok,
            'status' => $res['status'],
            'error' => $ok ? null : $res['error'],
        ];
    }
}

if (!function_exists('bjiks_r2_presign_get_url')) {
    /**
     * Presigned GET URL (private objects / manuscripts).
     */
    function bjiks_r2_presign_get_url(string $objectKey, int $expiresSeconds = 300): string
    {
        $cfg = bjiks_r2_config();
        if (!$cfg['enabled']) {
            return '';
        }

        $expiresSeconds = max(1, min(604800, $expiresSeconds));
        $objectKey = bjiks_r2_normalize_key($objectKey);
        $bucket = $cfg['bucket'];
        $region = $cfg['region'] ?: 'auto';
        $service = 's3';
        $accessKey = $cfg['access_key'];
        $secretKey = $cfg['secret_key'];
        $endpointHost = parse_url($cfg['endpoint'], PHP_URL_HOST);
        if (!is_string($endpointHost) || $endpointHost === '') {
            return '';
        }

        $amzDate = gmdate('Ymd\THis\Z');
        $dateStamp = gmdate('Ymd');
        $credentialScope = $dateStamp . '/' . $region . '/' . $service . '/aws4_request';
        $credential = $accessKey . '/' . $credentialScope;

        $canonicalUri = '/' . rawurlencode($bucket);
        if ($objectKey !== '') {
            $segments = array_map('rawurlencode', explode('/', $objectKey));
            $canonicalUri .= '/' . implode('/', $segments);
        }

        $query = [
            'X-Amz-Algorithm' => 'AWS4-HMAC-SHA256',
            'X-Amz-Credential' => $credential,
            'X-Amz-Date' => $amzDate,
            'X-Amz-Expires' => (string) $expiresSeconds,
            'X-Amz-SignedHeaders' => 'host',
        ];
        ksort($query);
        $canonicalQuery = [];
        foreach ($query as $qk => $qv) {
            $canonicalQuery[] = rawurlencode($qk) . '=' . rawurlencode($qv);
        }
        $canonicalQueryString = implode('&', $canonicalQuery);

        $canonicalHeaders = 'host:' . $endpointHost . "\n";
        $canonicalRequest = implode("\n", [
            'GET',
            $canonicalUri,
            $canonicalQueryString,
            $canonicalHeaders,
            'host',
            'UNSIGNED-PAYLOAD',
        ]);

        $stringToSign = implode("\n", [
            'AWS4-HMAC-SHA256',
            $amzDate,
            $credentialScope,
            bjiks_r2_hash_hex($canonicalRequest),
        ]);

        $signature = hash_hmac(
            'sha256',
            $stringToSign,
            bjiks_r2_signing_key($secretKey, $dateStamp, $region, $service)
        );

        return $cfg['endpoint'] . $canonicalUri . '?' . $canonicalQueryString . '&X-Amz-Signature=' . $signature;
    }
}
