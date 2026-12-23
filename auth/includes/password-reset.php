<?php
/**
 * Password reset for authors / reviewers.
 * Creates password_reset_tokens on first use. Emails via PHP mail().
 */

if (!function_exists('bjiks_password_reset_ensure_table')) {
    function bjiks_password_reset_ensure_table(mysqli $conn): bool
    {
        $sql = "CREATE TABLE IF NOT EXISTS password_reset_tokens (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            account_table VARCHAR(32) NOT NULL,
            account_id INT UNSIGNED NOT NULL,
            email VARCHAR(255) NOT NULL,
            role VARCHAR(32) NOT NULL,
            token_hash CHAR(64) NOT NULL,
            expires_at DATETIME NOT NULL,
            used_at DATETIME NULL DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY uq_token_hash (token_hash),
            KEY idx_account (account_table, account_id),
            KEY idx_expires (expires_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

        return (bool) $conn->query($sql);
    }
}

if (!function_exists('bjiks_password_reset_normalize_token')) {
    function bjiks_password_reset_normalize_token(string $raw): string
    {
        $token = strtolower(trim($raw));
        if ($token === '' || !preg_match('/^[a-f0-9]{64}$/', $token)) {
            return '';
        }
        return $token;
    }
}

if (!function_exists('bjiks_password_reset_find_account')) {
    function bjiks_password_reset_find_account(mysqli $conn, string $identifier): ?array
    {
        $identifier = trim($identifier);
        if ($identifier === '') {
            return null;
        }

        foreach (['authors' => 'author', 'reviewers' => 'reviewer'] as $table => $role) {
            $stmt = $conn->prepare(
                "SELECT id, email, user_id FROM {$table}
                 WHERE LOWER(TRIM(email)) = LOWER(?)
                 LIMIT 1"
            );
            if (!$stmt) {
                continue;
            }
            $stmt->bind_param('s', $identifier);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($row) {
                $row['role'] = $role;
                $row['table'] = $table;
                return $row;
            }
        }

        return null;
    }
}

if (!function_exists('bjiks_password_reset_create_token')) {
    function bjiks_password_reset_create_token(mysqli $conn, array $account): ?string
    {
        if (!bjiks_password_reset_ensure_table($conn)) {
            return null;
        }

        $table = (string) ($account['table'] ?? '');
        $id = (int) ($account['id'] ?? 0);
        $email = trim((string) ($account['email'] ?? ''));
        $role = (string) ($account['role'] ?? '');

        if (!in_array($table, ['authors', 'reviewers'], true) || $id <= 0 || $email === '') {
            return null;
        }

        // Invalidate unused tokens for this account.
        $invalidate = $conn->prepare(
            "UPDATE password_reset_tokens
             SET used_at = NOW()
             WHERE account_table = ? AND account_id = ? AND used_at IS NULL"
        );
        if ($invalidate) {
            $invalidate->bind_param('si', $table, $id);
            $invalidate->execute();
            $invalidate->close();
        }

        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour

        $stmt = $conn->prepare(
            "INSERT INTO password_reset_tokens
                (account_table, account_id, email, role, token_hash, expires_at)
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('sissss', $table, $id, $email, $role, $hash, $expires);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok ? $token : null;
    }
}

if (!function_exists('bjiks_password_reset_build_link')) {
    function bjiks_password_reset_build_link(string $token): string
    {
        if (!function_exists('bjiks_web_base_path')) {
            $helpers = dirname(__DIR__, 2) . '/public/includes/url-helpers.php';
            if (is_file($helpers)) {
                require_once $helpers;
            }
        }

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');

        $site = trim((string) (getenv('SITE_URL') ?: ($_ENV['SITE_URL'] ?? '')));
        if ($site !== '' && !preg_match('#localhost|127\.0\.0\.1#i', $site)) {
            $baseUrl = rtrim($site, '/');
        } else {
            $webBase = function_exists('bjiks_web_base_path') ? bjiks_web_base_path() : '';
            $baseUrl = $scheme . '://' . $host . ($webBase === '' ? '' : $webBase);
        }

        return $baseUrl . '/auth/frontend/reset-password.php?token=' . rawurlencode($token);
    }
}

if (!function_exists('bjiks_password_reset_send_email')) {
    function bjiks_password_reset_send_email(array $account, string $token): bool
    {
        $email = trim((string) ($account['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $link = bjiks_password_reset_build_link($token);
        $subject = 'BJIKS password reset';
        $body = "Hello,\n\n"
            . "We received a request to reset your BJIKS portal password.\n\n"
            . "Reset link (valid for 1 hour):\n{$link}\n\n"
            . "If you did not request this, you can ignore this email.\n\n"
            . "— BJIKS\n";

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: BJIKS <noreply@bjiks.org>',
            'Reply-To: editor.bjiks@rasaedu.org',
            'X-Mailer: PHP/' . PHP_VERSION,
        ];

        return (bool) @mail($email, $subject, $body, implode("\r\n", $headers));
    }
}

if (!function_exists('bjiks_password_reset_find_token')) {
    function bjiks_password_reset_find_token(mysqli $conn, string $token): ?array
    {
        $token = bjiks_password_reset_normalize_token($token);
        if ($token === '') {
            return null;
        }
        if (!bjiks_password_reset_ensure_table($conn)) {
            return null;
        }

        $hash = hash('sha256', $token);
        $stmt = $conn->prepare(
            "SELECT id, account_table, account_id, email, role, expires_at, used_at
             FROM password_reset_tokens
             WHERE token_hash = ?
             LIMIT 1"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('s', $hash);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$row) {
            return null;
        }
        if (!empty($row['used_at'])) {
            return null;
        }
        if (strtotime((string) $row['expires_at']) < time()) {
            return null;
        }

        return [
            'token_id' => (int) $row['id'],
            'id' => (int) $row['account_id'],
            'table' => (string) $row['account_table'],
            'email' => (string) $row['email'],
            'role' => (string) $row['role'],
        ];
    }
}

if (!function_exists('bjiks_password_reset_consume_token')) {
    function bjiks_password_reset_consume_token(mysqli $conn, string $token): ?array
    {
        $row = bjiks_password_reset_find_token($conn, $token);
        if (!$row) {
            return null;
        }
        $tokenId = (int) ($row['token_id'] ?? 0);
        if ($tokenId > 0) {
            $stmt = $conn->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ? LIMIT 1');
            if ($stmt) {
                $stmt->bind_param('i', $tokenId);
                $stmt->execute();
                $stmt->close();
            }
        }
        return $row;
    }
}

if (!function_exists('bjiks_password_reset_update_password')) {
    /**
     * @return array{ok:bool,message:string}
     */
    function bjiks_password_reset_update_password(mysqli $conn, array $account, string $password): array
    {
        $table = $account['table'] ?? '';
        $id = (int) ($account['id'] ?? 0);
        $password = (string) $password;

        if (!in_array($table, ['authors', 'reviewers'], true) || $id <= 0) {
            return ['ok' => false, 'message' => 'Invalid reset session. Please request a new link.'];
        }
        if (strlen($password) < 8) {
            return ['ok' => false, 'message' => 'Password must be at least 8 characters.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE {$table} SET password = ? WHERE id = ? LIMIT 1");
        if (!$stmt) {
            return ['ok' => false, 'message' => 'Could not update password. Please try again.'];
        }
        $stmt->bind_param('si', $hash, $id);
        $ok = $stmt->execute();
        $stmt->close();

        if (!$ok) {
            return ['ok' => false, 'message' => 'Could not update password. Please try again.'];
        }

        $tokenId = (int) ($account['token_id'] ?? 0);
        if ($tokenId > 0) {
            $mark = $conn->prepare('UPDATE password_reset_tokens SET used_at = NOW() WHERE id = ? LIMIT 1');
            if ($mark) {
                $mark->bind_param('i', $tokenId);
                $mark->execute();
                $mark->close();
            }
        }

        return ['ok' => true, 'message' => 'Your password has been updated. You can now sign in.'];
    }
}
