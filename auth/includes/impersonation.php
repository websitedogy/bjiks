<?php

/**
 * One-time admin → portal impersonation tokens.
 */

if (!function_exists('bjiks_impersonation_ensure_schema')) {
    function bjiks_impersonation_ensure_schema(mysqli $conn): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $done = true;

        $conn->query("
            CREATE TABLE IF NOT EXISTS impersonation_tokens (
                token_hash CHAR(64) NOT NULL PRIMARY KEY,
                role VARCHAR(20) NOT NULL,
                user_id INT NOT NULL,
                admin_id INT NULL,
                expires_at DATETIME NOT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_impersonation_expires (expires_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
}

if (!function_exists('bjiks_impersonation_create_token')) {
    function bjiks_impersonation_create_token(
        mysqli $conn,
        string $role,
        int $user_id,
        ?int $admin_id = null,
        int $ttl_seconds = 120
    ): ?string {
        bjiks_impersonation_ensure_schema($conn);

        $role = strtolower(trim($role));
        if ($user_id <= 0 || !in_array($role, ['author', 'reviewer'], true)) {
            return null;
        }

        // Clean expired tokens occasionally.
        $conn->query('DELETE FROM impersonation_tokens WHERE expires_at < NOW()');

        $token = bin2hex(random_bytes(32));
        $hash = hash('sha256', $token);
        $ttl = max(30, $ttl_seconds);
        $admin_id = $admin_id ?? 0;

        $stmt = $conn->prepare('
            INSERT INTO impersonation_tokens (token_hash, role, user_id, admin_id, expires_at)
            VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL ? SECOND))
        ');
        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('ssiii', $hash, $role, $user_id, $admin_id, $ttl);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok ? $token : null;
    }
}

if (!function_exists('bjiks_impersonation_redeem_token')) {
    /**
     * @return array{role:string,user_id:int,admin_id:?int}|null
     */
    function bjiks_impersonation_redeem_token(mysqli $conn, string $token): ?array
    {
        bjiks_impersonation_ensure_schema($conn);

        $token = trim($token);
        if ($token === '' || strlen($token) < 32) {
            return null;
        }

        $hash = hash('sha256', $token);
        $stmt = $conn->prepare('
            SELECT role, user_id, admin_id
            FROM impersonation_tokens
            WHERE token_hash = ?
              AND expires_at >= NOW()
            LIMIT 1
        ');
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

        $del = $conn->prepare('DELETE FROM impersonation_tokens WHERE token_hash = ?');
        if ($del) {
            $del->bind_param('s', $hash);
            $del->execute();
            $del->close();
        }

        return [
            'role' => (string) $row['role'],
            'user_id' => (int) $row['user_id'],
            'admin_id' => isset($row['admin_id']) ? (int) $row['admin_id'] : null,
        ];
    }
}
