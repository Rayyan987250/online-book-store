<?php
// Bootstrap the application
require_once '../backend/config/config.php';
require_once '../backend/helpers/session.php';

// Initialize session
session_boot();

// Simple router based on 'page' query parameter
$page = $_GET['page'] ?? 'home';

// Sanitize page name (allow only alphanumeric, dash, underscore)
$page = preg_replace('/[^a-zA-Z0-9_-]/', '', $page);

// Default pages
$allowedPages = [
    'home',
    'book-details',
    'cart',
    'checkout',
    'confirmation',
    'admin-login',
    'admin-dashboard',
    'add-book',
    'manage-books',
    'edit-book'
];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

$pageFile = "../frontend/pages/{$page}.php";

if (file_exists($pageFile)) {
    include $pageFile;
} else {
    // Fallback to home if page doesn't exist
    include '../frontend/pages/home.php';
}
?>