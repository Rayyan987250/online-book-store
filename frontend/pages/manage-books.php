<?php
require_once '../../backend/controllers/AdminController.php';

$adminController = new AdminController();

// Handle POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';
    if ($action === 'delete') {
        $adminController->deleteBook();
    }
}

$data = $adminController->manageBooks();

$books = $data['books'];
$totalPages = $data['totalPages'];
$currentPage = $data['currentPage'];
$search = $data['search'];
$flash = $data['flash'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-book-open"></i> Manage Books</h1>
        <nav>
            <a href="?page=admin-dashboard"><i class="fas fa-list"></i> Orders</a>
            <a href="?page=manage-books"><i class="fas fa-book"></i> Books</a>
            <a href="?page=add-book"><i class="fas fa-plus"></i> Add Book</a>
            <a href="?page=admin-dashboard&action=logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <main>
        <?php if (!empty($flash)): ?>
            <?php foreach ($flash as $type => $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="flash-message <?php echo htmlspecialchars($type); ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <section class="search-section">
            <form method="GET" action="?page=manage-books">
                <input type="hidden" name="page" value="manage-books">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search books by title or author...">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </section>

        <h2>All Books</h2>

        <?php if (empty($books)): ?>
            <div class="empty-state">
                <p>No books found<?php echo $search ? ' for "' . htmlspecialchars($search) . '"' : ''; ?>.</p>
                <a href="?page=add-book" class="btn-primary"><i class="fas fa-plus"></i> Add Your First Book</a>
            </div>
        <?php else: ?>
            <table class="orders-table books-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Price</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['id']); ?></td>
                            <td>
                                <img src="<?php echo $book['image'] ? htmlspecialchars(UPLOAD_URL . $book['image']) : '../images/placeholder.svg'; ?>" 
                                     alt="<?php echo htmlspecialchars($book['title']); ?>" 
                                     class="book-thumbnail">
                            </td>
                            <td><?php echo htmlspecialchars($book['title']); ?></td>
                            <td><?php echo htmlspecialchars($book['author']); ?></td>
                            <td>$<?php echo htmlspecialchars($book['price']); ?></td>
                            <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($book['created_at']))); ?></td>
                            <td class="action-buttons">
                                <a href="?page=edit-book&id=<?php echo $book['id']; ?>" class="btn-edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form method="POST" action="?page=manage-books&action=delete" style="display:inline;" class="delete-form">
                                    <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                                    <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                    <button type="submit" class="btn-danger"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <section class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=manage-books&search=<?php echo urlencode($search); ?>&p=<?php echo $i; ?>" 
                           <?php if ($i == $currentPage) echo 'class="active"'; ?>>
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
