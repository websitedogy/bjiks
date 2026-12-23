<?php
/**
 * Editorial Board system reviewer + admin evaluation helpers.
 */

require_once __DIR__ . '/manuscript-status.php';

if (!function_exists('bjiks_ensure_editorial_board_reviewer')) {
    function bjiks_ensure_editorial_board_reviewer(mysqli $conn): int
    {
        $email = 'editorial.board@bjiks.system';
        $stmt = $conn->prepare('SELECT id FROM reviewers WHERE LOWER(TRIM(email)) = LOWER(?) LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($row) {
                return (int) $row['id'];
            }
        }

        $prefix = 'Dr.';
        $full_name = 'Editorial Board';
        $designation = 'Editor-in-Chief / Editorial Board';
        $qualification = 'Editorial Office';
        $affiliation = 'BJIKS Editorial Office';
        $specialization = 'Editorial Decision';
        $research_interests = 'Editorial oversight';
        $research_experience = 0;
        $scholar_profile = 'N/A';
        $mobile = 'N/A';
        $country = 'India';
        $user_id = 'BJIKS-EDITORIAL';
        $password = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $status = 'approved';

        $ins = $conn->prepare("
            INSERT INTO reviewers (
                prefix, full_name, designation, academic_qualifications, affiliation,
                area_of_specialization, research_interests, research_experience, scholar_profile,
                email, mobile, country, user_id, password, status
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$ins) {
            return 0;
        }

        $ins->bind_param(
            'sssssssisssssss',
            $prefix,
            $full_name,
            $designation,
            $qualification,
            $affiliation,
            $specialization,
            $research_interests,
            $research_experience,
            $scholar_profile,
            $email,
            $mobile,
            $country,
            $user_id,
            $password,
            $status
        );

        if (!$ins->execute()) {
            $ins->close();
            // Race: another request may have inserted
            $again = $conn->prepare('SELECT id FROM reviewers WHERE LOWER(TRIM(email)) = LOWER(?) LIMIT 1');
            if ($again) {
                $again->bind_param('s', $email);
                $again->execute();
                $row = $again->get_result()->fetch_assoc();
                $again->close();
                return $row ? (int) $row['id'] : 0;
            }
            return 0;
        }

        $id = (int) $conn->insert_id;
        $ins->close();
        return $id;
    }
}

if (!function_exists('bjiks_is_editorial_board_reviewer')) {
    function bjiks_is_editorial_board_reviewer(array $review): bool
    {
        $email = strtolower(trim((string) ($review['reviewer_email'] ?? '')));
        $userId = strtoupper(trim((string) ($review['reviewer_user_id'] ?? '')));
        $name = strtolower(trim((string) ($review['reviewer_name'] ?? '')));

        return $email === 'editorial.board@bjiks.system'
            || $userId === 'BJIKS-EDITORIAL'
            || $name === 'editorial board';
    }
}

if (!function_exists('bjiks_apply_editorial_decision')) {
    /**
     * Admin/editorial decision applies manuscript status immediately.
     */
    function bjiks_apply_editorial_decision(mysqli $conn, int $manuscript_id, string $recommendation): void
    {
        if ($manuscript_id <= 0) {
            return;
        }
        $new_status = bjiks_recommendation_to_status($recommendation);
        $update = $conn->prepare('UPDATE manuscripts SET status = ? WHERE id = ?');
        if (!$update) {
            return;
        }
        $update->bind_param('si', $new_status, $manuscript_id);
        $update->execute();
        $update->close();
    }
}
