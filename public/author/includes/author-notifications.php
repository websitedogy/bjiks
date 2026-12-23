<?php

if (!function_exists('bjiks_notification_event_key')) {
    /**
     * Unique key for a manuscript status update notification.
     * Changes when status or event time changes → count increases again.
     */
    function bjiks_notification_event_key(string $manuscriptId, string $status, ?string $eventAt): string
    {
        $ts = $eventAt ? (string) strtotime($eventAt) : '0';
        return $manuscriptId . '|' . $status . '|' . $ts;
    }
}

if (!function_exists('bjiks_get_seen_notification_keys')) {
    function bjiks_get_seen_notification_keys(): array
    {
        $seen = $_SESSION['author_notif_seen'] ?? [];
        return is_array($seen) ? $seen : [];
    }
}

if (!function_exists('bjiks_mark_notification_keys_seen')) {
    function bjiks_mark_notification_keys_seen(array $keys): void
    {
        $seen = bjiks_get_seen_notification_keys();
        foreach ($keys as $key) {
            $key = trim((string) $key);
            if ($key === '') {
                continue;
            }
            $seen[$key] = time();
        }
        // Keep session payload bounded
        if (count($seen) > 200) {
            asort($seen);
            $seen = array_slice($seen, -200, null, true);
        }
        $_SESSION['author_notif_seen'] = $seen;
    }
}

if (!function_exists('bjiks_is_notification_seen')) {
    function bjiks_is_notification_seen(string $key): bool
    {
        $seen = bjiks_get_seen_notification_keys();
        return $key !== '' && isset($seen[$key]);
    }
}
