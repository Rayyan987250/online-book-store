<?php
/**
 * BookController
 * Handles all customer-facing book interactions:
 *   - Homepage catalog with search + pagination
 *   - Individual book detail page
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../helpers/session.php';
require_once __DIR__ . '/../helpers/validator.php';
require_once __DIR__ . '/../helpers/sanitizer.php';

class BookController
{
    private Book $bookModel;

    public function __construct()
    {
        $this->bookModel = new Book();
    }

    // ─── Actions ──────────────────────────────────────────────────────────────

    /**
     * Home page: paginated catalog with optional search.
     * Returns data for rendering.
     *
     * @return array
     */
    public function index(): array
    {
        session_boot();

        $search = Sanitizer::sanitizeString($_GET['search'] ?? '');
        $search = Sanitizer::limitLength($search, 100); // Limit search to 100 chars
        $page   = max(1, (int)($_GET['p'] ?? 1));

        $result = $this->bookModel->getPaginated($page, BOOKS_PER_PAGE, $search);

        $books       = $result['books'];
        $totalPages  = $result['pages'];
        $currentPage = $page;
        $flash       = flash_get();

        return [
            'books' => $books,
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'search' => $search,
            'flash' => $flash
        ];
    }

    /**
     * Book detail page.
     * Expects GET ?id=<book_id>
     * Returns data for rendering.
     *
     * @return array
     */
    public function show(): array
    {
        session_boot();

        $id   = (int)($_GET['id'] ?? 0);
        $book = $this->bookModel->findById($id);

        if (!$book) {
            return ['error' => 'Book not found', 'book' => null, 'flash' => flash_get()];
        }

        $flash = flash_get();
        return ['book' => $book, 'flash' => $flash];
    }
}