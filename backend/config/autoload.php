<?php
/**
 * Autoloader
 * Maps class names to their file paths so every file can drop manual require_once calls.
 * Add a new entry here whenever you create a new class.
 */

$classMap = [
    // ── Config / DB ───────────────────────────────────────────────────────
    'Database'          => __DIR__ . '/database.php',

    // ── Models ────────────────────────────────────────────────────────────
    'Book'              => __DIR__ . '/../models/Book.php',
    'Cart'              => __DIR__ . '/../models/Cart.php',
    'Order'             => __DIR__ . '/../models/Order.php',

    // ── Controllers ───────────────────────────────────────────────────────
    'BookController'    => __DIR__ . '/../controllers/BookController.php',
    'CartController'    => __DIR__ . '/../controllers/CartController.php',
    'OrderController'   => __DIR__ . '/../controllers/OrderController.php',
    'AdminController'   => __DIR__ . '/../controllers/AdminController.php',

    // ── Helpers ───────────────────────────────────────────────────────────
    'Validator'         => __DIR__ . '/../helpers/validator.php',
    'Sanitizer'         => __DIR__ . '/../helpers/sanitizer.php',
];

spl_autoload_register(function (string $className) use ($classMap): void {
    if (isset($classMap[$className]) && file_exists($classMap[$className])) {
        require_once $classMap[$className];
    }
});
