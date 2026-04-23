<?php
/**
 * CartController
 * Handles all shopping cart interactions:
 *   - View cart
 *   - Add item
 *   - Update quantity
 *   - Remove item
 *
 * All POST actions verify the CSRF token and redirect back with flash messages.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../helpers/session.php';
require_once __DIR__ . '/../helpers/validator.php';
require_once __DIR__ . '/../helpers/sanitizer.php';

class CartController
{
    private Cart $cart;
    private Book $bookModel;

    public function __construct()
    {
        session_boot();
        $this->cart      = new Cart();
        $this->bookModel = new Book();
    }

    // ─── Actions ──────────────────────────────────────────────────────────────

    /**
     * Display the cart page.
     * Returns data for rendering.
     *
     * @return array
     */
    public function index(): array
    {
        $items = $this->cart->getItems();
        $total = $this->cart->total();
        $flash = flash_get();

        return [
            'items' => $items,
            'total' => $total,
            'flash' => $flash
        ];
    }

    /**
     * POST /cart/add
     * Adds a book to the cart. Expects: book_id, quantity (optional).
     *
     * @return void
     */
    public function add(): void
    {
        csrf_verify();

        $bookId   = (int)($_POST['book_id']  ?? 0);
        $quantity = max(1, min(99, (int)($_POST['quantity'] ?? 1))); // Limit 1-99

        $book = $this->bookModel->findById($bookId);

        if (!$book) {
            flash_set('error', 'Book not found.');
            redirect(APP_URL);
        }

        $this->cart->add($book, $quantity);
        flash_set('success', '"' . Sanitizer::escape($book['title']) . '" added to your cart.');

        // Redirect back to wherever the user came from (book detail or home).
        $referrer = $_SERVER['HTTP_REFERER'] ?? APP_URL;
        redirect($referrer);
    }

    /**
     * POST /cart/update
     * Updates the quantity of an item. Expects: book_id, quantity.
     * If quantity is 0 or less, the item is removed.
     *
     * @return void
     */
    public function update(): void
    {
        csrf_verify();

        $bookId   = (int)($_POST['book_id']  ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);

        $this->cart->updateQuantity($bookId, $quantity);

        if ($quantity <= 0) {
            flash_set('info', 'Item removed from cart.');
        } else {
            flash_set('success', 'Cart updated.');
        }

        redirect(APP_URL . '?page=cart');
    }

    /**
     * POST /cart/remove
     * Removes a single item. Expects: book_id.
     *
     * @return void
     */
    public function remove(): void
    {
        csrf_verify();

        $bookId = (int)($_POST['book_id'] ?? 0);
        $this->cart->remove($bookId);
        flash_set('info', 'Item removed from cart.');

        redirect(APP_URL . '?page=cart');
    }
}