<?php
/**
 * Session Helper
 * Centralises session start, admin auth guards, flash messages, and CSRF tokens.
 */

require_once __DIR__ . '/../config/config.php';

// ─── Rate-Limit Constants ─────────────────────────────────────────────────────
define('LOGIN_MAX_ATTEMPTS', 5);          // max failures before lockout
define('LOGIN_LOCKOUT_SECONDS', 900);     // 15-minute lockout window

/**
 * Start a secure session (call once at the top of every page).
 */
function session_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name(SESSION_NAME);

    session_set_cookie_params([
        'lifetime' => 0,               // cookie dies when browser closes
        'path'     => '/',
        'secure'   => false,           // set true when HTTPS is available
        'httponly' => true,            // JS cannot read the cookie
        'samesite' => 'Strict',
    ]);

    session_start();

    // Regenerate ID periodically to reduce session fixation risk.
    if (empty($_SESSION['_initiated'])) {
        session_regenerate_id(true);
        $_SESSION['_initiated'] = true;
    }

    // Expire idle admin sessions.
    if (isset($_SESSION['admin_logged_in'])) {
        $idle = time() - ($_SESSION['last_activity'] ?? time());
        if ($idle > SESSION_LIFETIME) {
            session_destroy_clean();
            redirect(APP_URL . '?page=admin-login');
        }
        $_SESSION['last_activity'] = time();
    }
}

/**
 * Require the user to be logged in as admin; redirect to login otherwise.
 */
function require_admin(): void
{
    session_boot();
    if (empty($_SESSION['admin_logged_in'])) {
        redirect(APP_URL . '?page=admin-login');
    }
}

/**
 * Validate credentials and log the admin in.
 * Returns true on success, false on bad credentials.
 * Enforces a lockout after LOGIN_MAX_ATTEMPTS failures.
 */
function admin_login(string $username, string $password): bool
{
    session_boot();

    // ── Check lockout ────────────────────────────────────────────────────────
    $attempts  = $_SESSION['_login_attempts']  ?? 0;
    $lockedAt  = $_SESSION['_login_locked_at'] ?? 0;

    if ($attempts >= LOGIN_MAX_ATTEMPTS) {
        $secondsLeft = LOGIN_LOCKOUT_SECONDS - (time() - $lockedAt);
        if ($secondsLeft > 0) {
            // Still locked — tell the caller how long remains via flash.
            $minutes = (int)ceil($secondsLeft / 60);
            flash_set('error', "Too many failed attempts. Try again in {$minutes} minute(s).");
            return false;
        }
        // Lockout expired — reset counters.
        unset($_SESSION['_login_attempts'], $_SESSION['_login_locked_at']);
    }

    // ── Verify credentials ───────────────────────────────────────────────────
    if ($username === ADMIN_USERNAME && password_verify($password, ADMIN_PASSWORD_HASH)) {
        // Success: clear failure counters and start authenticated session.
        unset($_SESSION['_login_attempts'], $_SESSION['_login_locked_at']);
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['last_activity']   = time();
        return true;
    }

    // ── Record failure ───────────────────────────────────────────────────────
    $_SESSION['_login_attempts'] = ($attempts + 1);
    if ($_SESSION['_login_attempts'] >= LOGIN_MAX_ATTEMPTS) {
        $_SESSION['_login_locked_at'] = time();
    }
    return false;
}

/**
 * Log the admin out and destroy the session.
 */
function admin_logout(): void
{
    session_boot();
    session_destroy_clean();
}

/**
 * Fully destroy the current session.
 */
function session_destroy_clean(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

// ─── Flash Messages ──────────────────────────────────────────────────────────

/**
 * Store a one-time message (survives exactly one redirect).
 *
 * @param string $type  'success' | 'error' | 'warning' | 'info'
 */
function flash_set(string $type, string $message): void
{
    session_boot();
    $_SESSION['_flash'][$type][] = $message;
}

/**
 * Retrieve and clear all flash messages.
 *
 * @return array<string, string[]>
 */
function flash_get(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

// ─── CSRF ─────────────────────────────────────────────────────────────────────

/**
 * Generate (or return existing) CSRF token for the current session.
 */
function csrf_token(): string
{
    session_boot();
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Emit a hidden <input> carrying the CSRF token.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars(csrf_token()) . '">';
}

/**
 * Verify the submitted token; die on mismatch.
 */
function csrf_verify(): void
{
    $submitted = $_POST['_csrf_token'] ?? '';
    if (!hash_equals(csrf_token(), $submitted)) {
        http_response_code(403);
        die('Invalid request token. Please go back and try again.');
    }
}

// ─── Utility ─────────────────────────────────────────────────────────────────

/**
 * Safe redirect (prevents header-injection via newlines).
 */
function redirect(string $url): never
{
    $safe = preg_replace('/[\r\n]/', '', $url);
    header('Location: ' . $safe);
    exit;
}