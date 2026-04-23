<?php
require_once '../../backend/controllers/AdminController.php';

$adminController = new AdminController();

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminController->updateBook();
}

$data = $adminController->editBookForm();
$book = $data['book'];
$flash = $data['flash'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-edit"></i> Edit Book</h1>
        <nav>
            <a href="?page=admin-dashboard"><i class="fas fa-list"></i> Orders</a>
            <a href="?page=manage-books"><i class="fas fa-book"></i> Books</a>
            <a href="?page=add-book"><i class="fas fa-plus"></i> Add Book</a>
            <a href="?page=admin-dashboard&action=logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </header>

    <main>
        <nav class="breadcrumbs">
            <a href="?page=admin-dashboard">Dashboard</a> / 
            <a href="?page=manage-books">Books</a> / 
            <span>Edit Book</span>
        </nav>

        <?php if (!empty($flash)): ?>
            <?php foreach ($flash as $type => $messages): ?>
                <?php foreach ($messages as $message): ?>
                    <div class="flash-message <?php echo htmlspecialchars($type); ?>">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        <?php endif; ?>

        <section class="add-book-form">
            <h2>Edit "<?php echo htmlspecialchars($book['title']); ?>"</h2>
            
            <?php if ($book['image']): ?>
                <div class="current-image">
                    <p><strong>Current Image:</strong></p>
                    <img src="<?php echo htmlspecialchars(UPLOAD_URL . $book['image']); ?>" 
                         alt="<?php echo htmlspecialchars($book['title']); ?>" 
                         style="max-width: 200px; border-radius: 10px;">
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" action="?page=edit-book&id=<?php echo $book['id']; ?>">
                <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">

                <label for="title">Title:</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

                <label for="author">Author:</label>
                <input type="text" id="author" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

                <label for="price">Price:</label>
                <input type="number" step="0.01" id="price" name="price" value="<?php echo htmlspecialchars($book['price']); ?>" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($book['description']); ?></textarea>

                <label for="image">New Image (optional - leave empty to keep current):</label>
                <input type="file" id="image" name="image" accept="image/*">

                <div class="form-actions">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Update Book</button>
                    <a href="?page=manage-books" class="btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                </div>
            </form>
        </section>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>
