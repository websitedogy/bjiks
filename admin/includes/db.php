<?php
/**
 * Central admin DB bootstrap — always loads root .env via auth/database/db.php
 * Usage: require_once __DIR__ . '/../../includes/db.php';  (from frontend/{feature}/)
 */
if (!isset($conn) || !($conn instanceof mysqli)) {
    require_once dirname(__DIR__, 2) . '/auth/database/db.php';
}
