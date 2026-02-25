<?php
/**
 * Auth helpers, constants, and upload utilities.
 */

// ---------------------------------------------------------------------------
// Path constants
// ---------------------------------------------------------------------------
define('BASE_PATH', dirname(__DIR__));
define('USERS_CSV',       BASE_PATH . '/data/users.csv');
define('PETS_CSV',        BASE_PATH . '/data/pets.csv');
define('UPLOAD_PROFILES', BASE_PATH . '/uploads/profiles/');
define('UPLOAD_PETS',     BASE_PATH . '/uploads/pets/');

// ---------------------------------------------------------------------------
// Upload validation constants
// ---------------------------------------------------------------------------
define('ALLOWED_IMAGE_EXTS',  ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_IMAGE_MIMES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('MAX_UPLOAD_SIZE',     5 * 1024 * 1024); // 5 MB

// ---------------------------------------------------------------------------
// Session helpers
// ---------------------------------------------------------------------------

/**
 * Redirect to index.php if the user is not logged in.
 */
function require_login(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . base_url('index.php'));
        exit;
    }
}

/**
 * Return the current logged-in user row, or null.
 */
function current_user(): ?array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    require_once __DIR__ . '/db.php';
    return csv_find(USERS_CSV, 'id', (string)$_SESSION['user_id']);
}

/**
 * Build an absolute URL from a relative path.
 */
function base_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    // Determine script base directory relative to document root
    $scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    // Walk up from onboarding/ subdirectory if needed
    $base = rtrim(str_replace('/onboarding', '', $scriptDir), '/');
    return $scheme . '://' . $host . $base . '/' . ltrim($path, '/');
}

// ---------------------------------------------------------------------------
// Upload helper
// ---------------------------------------------------------------------------

/**
 * Handle a file upload from a $_FILES entry.
 * Returns the stored filename on success, or null on failure.
 * Sets $error message on failure.
 */
function handle_upload(array $file, string $destDir, ?string &$error = null): ?string
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Upload error code: ' . $file['error'];
        return null;
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        $error = 'File is too large. Maximum size is 5 MB.';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_IMAGE_EXTS, true)) {
        $error = 'Invalid file type. Allowed: ' . implode(', ', ALLOWED_IMAGE_EXTS);
        return null;
    }

    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, ALLOWED_IMAGE_MIMES, true)) {
        $error = 'Invalid MIME type detected.';
        return null;
    }

    $filename = uniqid('', true) . '.' . $ext;
    $dest     = rtrim($destDir, '/') . '/' . $filename;

    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $error = 'Failed to save the uploaded file.';
        return null;
    }

    return $filename;
}

/**
 * Build the public URL for an uploaded file.
 * $type is 'profiles' or 'pets'.
 */
function upload_url(string $type, string $filename): string
{
    return base_url('uploads/' . $type . '/' . $filename);
}
