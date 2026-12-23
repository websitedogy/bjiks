<?php
/**
 * Legacy alias — redirect to canonical hyphenated URL.
 */
header('Location: forgot-password.php' . (isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== '' ? '?' . $_SERVER['QUERY_STRING'] : ''), true, 301);
exit;
