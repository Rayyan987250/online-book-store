<?php
/**
 * PHP Built-in Server Router
 * Usage (from project root):  php -S localhost:8000 -t public public/router.php
 * Usage (from public/ folder): php -S localhost:8000 router.php
 *
 * Serves static files (css, js, images, uploads) directly and routes
 * everything else through index.php — mirrors what .htaccess does for Apache.
 */

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Serve static assets directly from the public/ document root.
if (preg_match('/\.(css|js|svg|png|jpg|jpeg|webp|gif|ico|woff2?|ttf|eot)$/i', $uri)) {
    return false; // let the built-in server handle the file
}

// Everything else goes through the front controller.
require_once __DIR__ . '/index.php';
