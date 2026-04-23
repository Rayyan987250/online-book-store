<?php
/**
 * Cart Model
 * Session-based shopping cart.
 * No database writes — cart lives in $_SESSION until checkout.
 *
 * Cart structure in session:
 *   $_SESSION['cart'] = [
 *     book_id => [
 *       'id'       => int,
 *       'title'    => string,
 *       'author'   => string,
 *       'price'    => float,
 *       'image'    => string|null,
 *       'quantity' => int,
 *     ],
 *     ...
 *   ]
 */

require_once __DIR__ . '/../../backend/helpers/session.php';

class Cart
{
    private const SESSION_KEY = 'cart';

    public function __construct()
    {
        session_boot();
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }
    }

    // ─── Read ─────────────────────────────────────────────────────────────────

    /**
     * Return all items currently in the cart.
     *
     * @return array<int, array>
     */
    public function getItems(): array
    {
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Return the number of distinct titles in the cart.
     */
    public function itemCount(): int
    {
        return count($_SESSION[self::SESSION_KEY]);
    }

    /**
     * Return the total quantity across all items.
     */
    public function totalQuantity(): int
    {
        return array_sum(array_column($_SESSION[self::SESSION_KEY], 'quantity'));
    }

    /**
     * Calculate the total price of all items.
     */
    public function total(): float
    {
        $total = 0.0;
        foreach ($_SESSION[self::SESSION_KEY] as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return round($total, 2);
    }

    /**
     * Return true if the cart contains no items.
     */
    public function isEmpty(): bool
    {
        return empty($_SESSION[self::SESSION_KEY]);
    }

    // ─── Write ────────────────────────────────────────────────────────────────

    /**
     * Add a book to the cart, or increment its quantity if already present.
     */
    public function add(array $book, int $quantity = 1): void
    {
        $id = (int)$book['id'];
        if (isset($_SESSION[self::SESSION_KEY][$id])) {
            $_SESSION[self::SESSION_KEY][$id]['quantity'] += $quantity;
        } else {
            $_SESSION[self::SESSION_KEY][$id] = [
                'id'       => $id,
                'title'    => $book['title'],
                'author'   => $book['author'],
                'price'    => (float)$book['price'],
                'image'    => $book['image'] ?? null,
                'quantity' => $quantity,
            ];
        }
    }

    /**
     * Set the quantity for a specific book.
     * Removes the item if quantity reaches zero.
     */
    public function updateQuantity(int $bookId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->remove($bookId);
            return;
        }
        if (isset($_SESSION[self::SESSION_KEY][$bookId])) {
            $_SESSION[self::SESSION_KEY][$bookId]['quantity'] = $quantity;
        }
    }

    /**
     * Remove a single book from the cart.
     */
    public function remove(int $bookId): void
    {
        unset($_SESSION[self::SESSION_KEY][$bookId]);
    }

    /**
     * Empty the entire cart (called after successful checkout).
     */
    public function clear(): void
    {
        $_SESSION[self::SESSION_KEY] = [];
    }
}