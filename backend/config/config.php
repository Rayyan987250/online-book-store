<?php
/**
 * Application Configuration
 * Central place for all app-wide constants.
 * Change these values to match your environment.
 */

// ─── Database ────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'online_book_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ─── Application ─────────────────────────────────────────────────────────────
define('APP_NAME', 'Online Book Store');

// Auto-detect APP_URL so styles, scripts, and redirects work regardless of
// whether the app runs under Apache (any subdirectory), a VirtualHost, or the
// PHP built-in server.  Falls back to the hardcoded value during CLI tasks.
if (!defined('APP_URL')) {
    if (PHP_SAPI !== 'cli' && isset($_SERVER['HTTP_HOST'])) {
        $__protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
        $__host     = $_SERVER['HTTP_HOST'];
        // dirname() of SCRIPT_NAME gives the directory the entry-point lives in
        // e.g. /online-book-store/public  –or–  '' when at the domain root.
        $__dir      = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
        define('APP_URL', $__protocol . '://' . $__host . $__dir);
        unset($__protocol, $__host, $__dir);
    } else {
        define('APP_URL', 'http://localhost/online-book-store/public');
    }
}

define('APP_VERSION', '1.0');

// ─── Paths ────────────────────────────────────────────────────────────────────
define('ROOT_PATH', dirname(__DIR__, 2));          // project root
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads/');   // cover image storage
define('UPLOAD_URL', APP_URL . '/uploads/');             // public URL to uploads

// ─── Admin ────────────────────────────────────────────────────────────────────
// Credentials are validated in AdminController — never store plaintext passwords.
// Use `php -r "echo password_hash('yourpassword', PASSWORD_BCRYPT);"` to generate.
define('ADMIN_USERNAME', 'admin');
// Default login: admin / password  — change before going live!
// Generate a new hash: php -r "echo password_hash('yourpassword', PASSWORD_BCRYPT);"
define('ADMIN_PASSWORD_HASH', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

// ─── Session ──────────────────────────────────────────────────────────────────
define('SESSION_LIFETIME', 1800);   // seconds — 30 minutes of inactivity
define('SESSION_NAME', 'obs_session');

// ─── Pagination ───────────────────────────────────────────────────────────────
define('BOOKS_PER_PAGE', 12);

// ─── Image Upload ─────────────────────────────────────────────────────────────
define('MAX_IMAGE_SIZE', 2 * 1024 * 1024);                          // 2 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);