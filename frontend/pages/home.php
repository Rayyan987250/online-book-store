<?php
/**
 * Home View — customer book catalog.
 * Classes auto-loaded by index.php via autoload.php.
 */
$bookController = new BookController();
$data = $bookController->index();

$books       = $data['books'];
$totalPages  = $data['totalPages'];
$currentPage = $data['currentPage'];
$search      = $data['search'];
$flash       = $data['flash'];

$cart      = new Cart();
$cartCount = $cart->itemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Book Store</title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-book"></i> Online Book Store</h1>
        <nav>
            <a href="?page=home"><i class="fas fa-home"></i> Home</a>
            <a href="?page=cart" class="cart-link">
                <i class="fas fa-shopping-cart"></i> Cart
                <?php if ($cartCount > 0): ?>
                    <span class="cart-badge"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </a>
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
            <form method="GET" action="?page=home">
                <input type="hidden" name="page" value="home">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search books by title or author...">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </section>

        <section class="books-grid">
            <?php if (empty($books)): ?>
                <div class="empty-state">
                    <i class="fas fa-book-open fa-3x"></i>
                    <h3>No books found</h3>
                    <?php if ($search): ?>
                        <p>No results for "<?php echo htmlspecialchars($search); ?>"</p>
                        <a href="?page=home" class="btn-primary">View All Books</a>
                    <?php else: ?>
                        <p>The catalog is currently empty.</p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <div class="book-card">
                        <img src="<?php echo $book['image'] ? htmlspecialchars(UPLOAD_URL . $book['image']) : APP_URL . '/images/placeholder.svg'; ?>" 
                             alt="<?php echo htmlspecialchars($book['title']); ?>"
                             loading="lazy">
                        <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                        <p class="author">By <?php echo htmlspecialchars($book['author']); ?></p>
                        <p class="price">$<?php echo htmlspecialchars(number_format($book['price'], 2)); ?></p>
                        <a href="?page=book-details&id=<?php echo $book['id']; ?>"><i class="fas fa-eye"></i> View Details</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <?php if ($totalPages > 1): ?>
            <section class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=home&search=<?php echo urlencode($search); ?>&p=<?php echo $i; ?>" <?php if ($i == $currentPage) echo 'class="active"'; ?>><?php echo $i; ?></a>
                <?php endfor; ?>
            </section>
        <?php endif; ?>
    </main>

    <script src="<?php echo APP_URL; ?>/js/script.js"></script>
</body>
</html>