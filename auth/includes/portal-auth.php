<?php

if (!function_exists('bjiks_web_base_path')) {
    require_once __DIR__ . '/session-bootstrap.php';
}

if (!function_exists('bjiks_reviewer_is_active_status')) {
    function bjiks_reviewer_is_active_status(string $status): bool
    {
        $status = strtolower(trim($status));
        return in_array($status, ['active', 'approved', '1', 'enabled'], true) || $status === '';
    }
}

if (!function_exists('bjiks_portal_account_exists')) {
    function bjiks_portal_account_exists(mysqli $conn, string $table, string $identifier): bool
    {
        if (!in_array($table, ['authors', 'reviewers'], true)) {
            return false;
        }
        $stmt = $conn->prepare(
            "SELECT id FROM {$table}
             WHERE LOWER(TRIM(email)) = LOWER(?)
             LIMIT 1"
        );
        if (!$stmt) {
            return false;
        }
        $emailKey = $identifier;
        $stmt->bind_param('s', $emailKey);
        $stmt->execute();
        $exists = (bool) $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $exists;
    }
}

if (!function_exists('bjiks_verify_portal_password')) {
    /**
     * Verify password against bcrypt (preferred) or common legacy formats; upgrade hash when needed.
     */
    function bjiks_verify_portal_password(mysqli $conn, string $table, int $id, string $plain, string $stored): bool
    {
        $stored = (string) $stored;
        $plain = (string) $plain;
        if ($plain === '' || $stored === '') {
            return false;
        }

        $ok = false;
        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon')) {
            $ok = password_verify($plain, $stored);
        } elseif (strlen($stored) === 32 && ctype_xdigit($stored)) {
            $ok = hash_equals(strtolower($stored), md5($plain));
        } elseif (strlen($stored) === 40 && ctype_xdigit($stored)) {
            $ok = hash_equals(strtolower($stored), sha1($plain));
        } else {
            // Legacy plaintext (migration only).
            $ok = hash_equals($stored, $plain);
        }

        if (!$ok) {
            return false;
        }

        $isModern = str_starts_with($stored, '$2y$')
            || str_starts_with($stored, '$2a$')
            || str_starts_with($stored, '$argon');
        if (!$isModern || password_needs_rehash($stored, PASSWORD_DEFAULT)) {
            if (in_array($table, ['authors', 'reviewers'], true) && $id > 0) {
                $newHash = password_hash($plain, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE {$table} SET password = ? WHERE id = ? LIMIT 1");
                if ($stmt) {
                    $stmt->bind_param('si', $newHash, $id);
                    $stmt->execute();
                    $stmt->close();
                }
            }
        }

        return true;
    }
}

if (!function_exists('bjiks_login_author')) {
    function bjiks_login_author(mysqli $conn, string $login_identifier, string $password): array
    {
        $login_identifier = trim($login_identifier);
        $login_identifier = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $login_identifier) ?? $login_identifier;
        if ($login_identifier === '' || $password === '') {
            return ['ok' => false, 'message' => 'Please enter both email and password.'];
        }
        if (!filter_var($login_identifier, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Please enter a valid email address.'];
        }

        $stmt = $conn->prepare(
            "SELECT id, email, password, given_name, family_name, user_id
             FROM authors
             WHERE LOWER(TRIM(email)) = LOWER(?)
             LIMIT 1"
        );
        if (!$stmt) {
            return ['ok' => false, 'message' => 'Database error. Please try again.'];
        }

        $stmt->bind_param('s', $login_identifier);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$user) {
            if (bjiks_portal_account_exists($conn, 'reviewers', $login_identifier)) {
                return ['ok' => false, 'message' => 'This account is registered as a Reviewer. Please use the Reviewer login tab.'];
            }
            return ['ok' => false, 'message' => 'Author account not found. Check your email.'];
        }

        if (!bjiks_verify_portal_password($conn, 'authors', (int) $user['id'], $password, (string) ($user['password'] ?? ''))) {
            return ['ok' => false, 'message' => 'Invalid email or password.'];
        }

        return ['ok' => true, 'message' => 'Login successful.', 'user' => $user];
    }
}

if (!function_exists('bjiks_find_reviewer_by_login')) {
    function bjiks_find_reviewer_by_login(mysqli $conn, string $login_identifier): ?array
    {
        $login_identifier = trim($login_identifier);
        if ($login_identifier === '') {
            return null;
        }

        $stmt = $conn->prepare(
            "SELECT id, email, password, full_name, user_id, status
             FROM reviewers
             WHERE LOWER(TRIM(email)) = LOWER(?)
             LIMIT 1"
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('s', $login_identifier);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $user ?: null;
    }
}

if (!function_exists('bjiks_login_reviewer')) {
    function bjiks_login_reviewer(mysqli $conn, string $login_identifier, string $password): array
    {
        $login_identifier = trim($login_identifier);
        // Strip zero-width / BOM chars sometimes pasted from emails/docs.
        $login_identifier = preg_replace('/[\x{200B}-\x{200D}\x{FEFF}]/u', '', $login_identifier) ?? $login_identifier;
        if ($login_identifier === '' || $password === '') {
            return ['ok' => false, 'message' => 'Please enter both email and password.'];
        }
        if (!filter_var($login_identifier, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Please enter a valid email address.'];
        }

        $user = bjiks_find_reviewer_by_login($conn, $login_identifier);

        if (!$user) {
            if (bjiks_portal_account_exists($conn, 'authors', $login_identifier)) {
                return ['ok' => false, 'message' => 'This account is registered as an Author. Please use the Author login tab.'];
            }
            return ['ok' => false, 'message' => 'Reviewer account not found. Check your email.'];
        }

        if (!bjiks_verify_portal_password($conn, 'reviewers', (int) $user['id'], $password, (string) ($user['password'] ?? ''))) {
            return ['ok' => false, 'message' => 'Invalid email or password.'];
        }

        if (!bjiks_reviewer_is_active_status((string) ($user['status'] ?? ''))) {
            return ['ok' => false, 'message' => 'Your reviewer account is not active yet. Please wait for admin approval.'];
        }

        return ['ok' => true, 'message' => 'Login successful.', 'user' => $user];
    }
}

if (!function_exists('bjiks_establish_author_session')) {
    function bjiks_establish_author_session(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role'] = 'author';
        $_SESSION['full_name'] = trim(($user['given_name'] ?? '') . ' ' . ($user['family_name'] ?? ''));
        $_SESSION['email'] = $user['email'] ?? '';
        $_SESSION['author_user_id'] = $user['user_id'] ?? '';
        $_SESSION['logged_in'] = true;
    }
}

if (!function_exists('bjiks_establish_reviewer_session')) {
    function bjiks_establish_reviewer_session(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION = [];
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['role'] = 'reviewer';
        $_SESSION['full_name'] = $user['full_name'] ?? '';
        $_SESSION['email'] = $user['email'] ?? '';
        $_SESSION['reviewer_user_id'] = $user['user_id'] ?? '';
        $_SESSION['logged_in'] = true;
    }
}

if (!function_exists('bjiks_sanitize_author_redirect')) {
    function bjiks_sanitize_author_redirect(?string $path): string
    {
        $default = 'public/author/frontend/dashboard/';
        $path = trim((string) $path);
        if ($path === '' || preg_match('#^https?://#i', $path) || str_contains($path, '..')) {
            return $default;
        }
        $path = ltrim(str_replace('\\', '/', $path), '/');
        if (!str_starts_with($path, 'public/author/')) {
            return $default;
        }
        return $path;
    }
}

if (!function_exists('bjiks_portal_post_login_url')) {
    /**
     * Resolve a working post-login destination under the current site structure.
     */
    function bjiks_portal_post_login_url(string $role): string
    {
        $base = bjiks_web_base_path();
        if ($role === 'reviewer') {
            return $base . '/public/peer-reviewer/frontend/dashboard/';
        }
        return $base . '/public/author/frontend/dashboard/';
    }
}
