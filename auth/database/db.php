<?php
// Centralized DB config from root .env
if (!function_exists('bjiks_load_env_file')) {
    function bjiks_load_env_file(string $file_path): void
    {
        if (!is_file($file_path) || !is_readable($file_path)) {
            return;
        }

        $lines = file($file_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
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
                (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
                (str_starts_with($value, "'") && str_ends_with($value, "'"))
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

if (!function_exists('bjiks_env')) {
    function bjiks_env(string $key, string $default = ''): string
    {
        $value = getenv($key);
        if ($value === false || $value === null || $value === '') {
            return $default;
        }
        return (string) $value;
    }
}

$project_root = dirname(__DIR__, 2);
bjiks_load_env_file($project_root . '/.env');

$host = bjiks_env('DB_HOST', 'localhost');
$port = (int) bjiks_env('DB_PORT', '3306');
$username = bjiks_env('DB_USER', 'root');
$password = bjiks_env('DB_PASS', '');
$database = bjiks_env('DB_NAME', 'bjiks');

// Try to connect with error handling
try {
    $conn = new mysqli($host, $username, $password, $database, $port);
    
    // Check connection
    if ($conn->connect_error) {
        error_log('Database connection failed: ' . $conn->connect_error);
        $conn = null;
    } else {
        // Set charset to utf8mb4 for full Unicode support
        $conn->set_charset("utf8mb4");
        $seo_helper = dirname(__DIR__, 2) . '/public/includes/seo-helpers.php';
        if (is_file($seo_helper)) {
            require_once $seo_helper;
            if (function_exists('bjiks_seo_ensure_schema')) {
                bjiks_seo_ensure_schema($conn);
            }
        }
    }
} catch (Exception $e) {
    $conn = null;
    error_log("Database connection exception: " . $e->getMessage());
}

// Trim and strip tags for database storage. Use e() when outputting to HTML.
function sanitize_input($data) {
    return trim(strip_tags((string) $data));
}

// Safe HTML output — decodes any legacy entities, then escapes for XSS.
function e($text) {
    if ($text === null || $text === '') {
        return '';
    }
    if (is_bool($text) || is_int($text) || is_float($text)) {
        $text = (string) $text;
    } elseif (!is_string($text)) {
        return '';
    }
    return htmlspecialchars(
        html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8'
    );
}

// Function to hash password
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Function to verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}
?>
