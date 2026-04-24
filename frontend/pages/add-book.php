<?php
/**
 * Add Book View.
 * POST is handled by index.php before this file is included.
 */
$adminController = new AdminController();
// Ensure admin is authenticated (AdminController constructor calls require_admin)
$flash = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Admin</title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-plus-circle"></i> Add New Book</h1>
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
            <span>Add Book</span>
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
            <form method="POST" enctype="multipart/form-data" action="?page=add-book">
                <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">

                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>

                <label for="author">Author:</label>
                <input type="text" id="author" name="author" required>

                <label for="price">Price:</label>
                <input type="number" step="0.01" id="price" name="price" required>

                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>

                <label for="image">Image:</label>
                <input type="file" id="image" name="image" accept="image/*">

                <button type="submit"><i class="fas fa-plus"></i> Add Book</button>
            </form>
        </section>
    </main>

    <script src="<?php echo APP_URL; ?>/js/script.js"></script>
</body>
</html>