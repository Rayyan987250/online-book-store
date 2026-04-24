<?php
/**
 * Application Entry Point
 * - Bootstraps config, autoloading, and session.
 * - Dispatches POST actions centrally (no view file should redirect on its own).
 * - Includes the correct view template.
 */

require_once __DIR__ . '/../backend/config/config.php';
require_once __DIR__ . '/../backend/config/autoload.php';
require_once __DIR__ . '/../backend/helpers/session.php';
require_once __DIR__ . '/../backend/helpers/validator.php';
require_once __DIR__ . '/../backend/helpers/sanitizer.php';

// ── Start session ─────────────────────────────────────────────────────────────
session_boot();

// ── Read & sanitize page name ─────────────────────────────────────────────────
$page = $_GET['page'] ?? 'home';
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

$allowedPages = [
    'home', 'book-details',
    'cart', 'checkout', 'confirmation',
    'admin-login', 'admin-dashboard',
    'add-book', 'manage-books', 'edit-book',
];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

// ── Centralised POST / action dispatch ────────────────────────────────────────
// All state-changing requests are handled HERE before any view is rendered.
// Views only display data — they never redirect.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = Sanitizer::sanitizeString($_GET['action'] ?? '');

    switch ($page) {

        // ── Cart mutations ────────────────────────────────────────────────
        case 'cart':
            $ctrl = new CartController();
            match ($action) {
                'add'    => $ctrl->add(),
                'update' => $ctrl->update(),
                'remove' => $ctrl->remove(),
                default  => redirect(APP_URL . '?page=cart'),
            };
            break;

        // ── Checkout / place order ────────────────────────────────────────
        case 'checkout':
            (new OrderController())->placeOrder();
            break;

        // ── Admin: order status ───────────────────────────────────────────
        case 'admin-dashboard':
            if (isset($_POST['order_id'])) {
                (new AdminController())->updateOrderStatus();
            }
            break;

        // ── Admin: add book ───────────────────────────────────────────────
        case 'add-book':
            (new AdminController())->addBook();
            break;

        // ── Admin: edit book ──────────────────────────────────────────────
        case 'edit-book':
            (new AdminController())->updateBook();
            break;

        // ── Admin: delete book ────────────────────────────────────────────
        case 'manage-books':
            if ($action === 'delete') {
                (new AdminController())->deleteBook();
            }
            break;

        // ── Admin login ───────────────────────────────────────────────────
        case 'admin-login':
            csrf_verify();
            $username = Sanitizer::sanitizeString($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';   // plain — verified by password_verify()

            if (admin_login($username, $password)) {
                redirect(APP_URL . '?page=admin-dashboard');
            } else {
                flash_set('error', 'Invalid credentials.');
                redirect(APP_URL . '?page=admin-login');
            }
            break;
    }
}

// ── Admin logout (GET action) ─────────────────────────────────────────────────
if ($page === 'admin-dashboard' && ($_GET['action'] ?? '') === 'logout') {
    admin_logout();
    redirect(APP_URL . '?page=admin-login');
}

// ── Render view ───────────────────────────────────────────────────────────────
$pageFile = __DIR__ . "/../frontend/pages/{$page}.php";

if (file_exists($pageFile)) {
    include $pageFile;
} else {
    include __DIR__ . '/../frontend/pages/home.php';
}