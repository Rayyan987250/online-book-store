<?php
/**
 * AdminController
 * Handles admin operations: login, dashboard, order management, book management.
 * All dependencies are auto-loaded by index.php.
 */

class AdminController
{
    private Order $orderModel;
    private Book $bookModel;

    public function __construct()
    {
        session_boot();
        require_admin();
        $this->orderModel = new Order();
        $this->bookModel = new Book();
    }

    /**
     * Log the admin out and redirect to login page.
     */
    public function logout(): never
    {
        admin_logout();
        redirect(APP_URL . '?page=admin-login');
    }

    /**
     * Admin dashboard: list all orders with pagination.
     */
    public function dashboard(): array
    {
        $page = max(1, (int)($_GET['p'] ?? 1));
        $perPage = 20;
        $search = Sanitizer::sanitizeString($_GET['search'] ?? '');
        $search = Sanitizer::limitLength($search, 100);
        
        $orders = $this->orderModel->getPaginated($page, $perPage, $search);
        $flash = flash_get();

        return [
            'orders' => $orders['orders'],
            'totalPages' => $orders['pages'],
            'currentPage' => $page,
            'search' => $search,
            'flash' => $flash
        ];
    }

    /**
     * Manage books page: list all books with pagination.
     */
    public function manageBooks(): array
    {
        $page = max(1, (int)($_GET['p'] ?? 1));
        $perPage = 20;
        $search = Sanitizer::sanitizeString($_GET['search'] ?? '');
        $search = Sanitizer::limitLength($search, 100);
        
        $result = $this->bookModel->getPaginated($page, $perPage, $search);
        $flash = flash_get();

        return [
            'books' => $result['books'],
            'totalPages' => $result['pages'],
            'currentPage' => $page,
            'search' => $search,
            'flash' => $flash
        ];
    }

    /**
     * Show edit book form.
     */
    public function editBookForm(): array
    {
        $bookId = (int)($_GET['id'] ?? 0);
        $book = $this->bookModel->findById($bookId);
        
        if (!$book) {
            flash_set('error', 'Book not found.');
            redirect(APP_URL . '?page=manage-books');
        }
        
        $flash = flash_get();
        return ['book' => $book, 'flash' => $flash];
    }

    /**
     * Update an existing book.
     */
    public function updateBook(): void
    {
        csrf_verify();

        $bookId = (int)($_POST['book_id'] ?? 0);
        $book = $this->bookModel->findById($bookId);
        
        if (!$book) {
            flash_set('error', 'Book not found.');
            redirect(APP_URL . '?page=manage-books');
        }

        $validator = new Validator();
        $validator->required('title', $_POST['title'] ?? '', 'Title')
                  ->length('title', $_POST['title'] ?? '', 1, 255)
                  ->required('author', $_POST['author'] ?? '', 'Author')
                  ->length('author', $_POST['author'] ?? '', 1, 255)
                  ->required('price', $_POST['price'] ?? '', 'Price')
                  ->positiveNumber('price', $_POST['price'] ?? '', 'Price')
                  ->required('description', $_POST['description'] ?? '', 'Description')
                  ->length('description', $_POST['description'] ?? '', 1, 1000);

        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $validator->image('image', $_FILES['image'], ALLOWED_IMAGE_TYPES, MAX_IMAGE_SIZE);
        }

        if (!$validator->isValid()) {
            flash_set('error', 'Validation failed: ' . implode(', ', $validator->getErrors()));
            redirect(APP_URL . '?page=edit-book&id=' . $bookId);
        }

        $title       = Sanitizer::sanitizeString($_POST['title']);
        $author      = Sanitizer::sanitizeString($_POST['author']);
        $price       = Sanitizer::sanitizeFloat($_POST['price']);
        $description = Sanitizer::sanitizeString($_POST['description']);
        $image       = null;

        // Handle new image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir(UPLOAD_PATH)) {
                mkdir(UPLOAD_PATH, 0755, true);
            }
            $ext      = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fileName = uniqid('book_', true) . '.' . $ext;

            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . $fileName)) {
                // Delete old image if exists
                if ($book['image'] && file_exists(UPLOAD_PATH . $book['image'])) {
                    unlink(UPLOAD_PATH . $book['image']);
                }
                $image = $fileName;
            } else {
                flash_set('warning', 'Failed to upload new image. Book updated with existing image.');
                error_log('[AdminController] Failed to move uploaded file to ' . UPLOAD_PATH . $fileName);
            }
        }

        $this->bookModel->update($bookId, $title, $author, $price, $image, $description);
        flash_set('success', 'Book "' . Sanitizer::escape($title) . '" updated successfully.');

        redirect(APP_URL . '?page=manage-books');
    }

    /**
     * Delete a book.
     * Handles the FK RESTRICT case gracefully — a book cannot be deleted
     * while it is referenced by an existing order (MySQL error 1451).
     */
    public function deleteBook(): void
    {
        csrf_verify();

        $bookId = (int)($_POST['book_id'] ?? 0);

        try {
            $imagePath = $this->bookModel->delete($bookId);
        } catch (PDOException $e) {
            // MySQL error 23000 = integrity constraint violation (FK RESTRICT).
            if ($e->getCode() === '23000') {
                flash_set('error', 'This book cannot be deleted because it is part of an existing order. Update the book details instead.');
            } else {
                error_log('[AdminController] Unexpected error deleting book #' . $bookId . ': ' . $e->getMessage());
                flash_set('error', 'An unexpected error occurred. Please try again.');
            }
            redirect(APP_URL . '?page=manage-books');
        }

        // Delete the cover image file from disk (only reached when DB delete succeeded).
        if ($imagePath && file_exists(UPLOAD_PATH . $imagePath)) {
            unlink(UPLOAD_PATH . $imagePath);
        }

        flash_set('success', 'Book deleted successfully.');
        redirect(APP_URL . '?page=manage-books');
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(): void
    {
        csrf_verify();

        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if (!in_array($status, ['pending', 'confirmed', 'cancelled'])) {
            flash_set('error', 'Invalid status.');
            redirect(APP_URL . '?page=admin-dashboard');
        }

        $this->orderModel->updateStatus($orderId, $status);
        flash_set('success', 'Order status updated.');

        redirect(APP_URL . '?page=admin-dashboard');
    }

    /**
     * Add a new book.
     */
    public function addBook(): void
    {
        csrf_verify();

        $validator = new Validator();
        $validator->required('title', $_POST['title'] ?? '', 'Title')
                  ->length('title', $_POST['title'] ?? '', 1, 255)
                  ->required('author', $_POST['author'] ?? '', 'Author')
                  ->length('author', $_POST['author'] ?? '', 1, 255)
                  ->required('price', $_POST['price'] ?? '', 'Price')
                  ->positiveNumber('price', $_POST['price'] ?? '', 'Price')
                  ->required('description', $_POST['description'] ?? '', 'Description')
                  ->length('description', $_POST['description'] ?? '', 1, 1000);

        if (isset($_FILES['image'])) {
            $validator->image('image', $_FILES['image'], ALLOWED_IMAGE_TYPES, MAX_IMAGE_SIZE);
        }

        if (!$validator->isValid()) {
            flash_set('error', 'Validation failed: ' . implode(', ', $validator->getErrors()));
            redirect(APP_URL . '?page=add-book');
        }

        $title       = Sanitizer::sanitizeString($_POST['title']);
        $author      = Sanitizer::sanitizeString($_POST['author']);
        $price       = Sanitizer::sanitizeFloat($_POST['price']);
        $description = Sanitizer::sanitizeString($_POST['description']);
        $image       = null;

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            if (!is_dir(UPLOAD_PATH)) {
                mkdir(UPLOAD_PATH, 0755, true);
            }
            $ext      = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $fileName = uniqid('book_', true) . '.' . $ext;

            if (move_uploaded_file($_FILES['image']['tmp_name'], UPLOAD_PATH . $fileName)) {
                $image = $fileName;
            } else {
                flash_set('warning', 'Failed to upload image. Book will be added without cover.');
                error_log('[AdminController] Failed to move uploaded file to ' . UPLOAD_PATH . $fileName);
            }
        }

        $bookId = $this->bookModel->create($title, $author, $price, $image, $description);
        flash_set('success', 'Book "' . Sanitizer::escape($title) . '" added successfully.');

        redirect(APP_URL . '?page=manage-books');
    }
}