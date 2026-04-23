<?php
require_once '../../backend/controllers/BookController.php';
require_once '../../backend/models/Cart.php';

$bookController = new BookController();
$data = $bookController->show();

$book = $data['book'];
$flash = $data['flash'];
$error = $data['error'] ?? null;

// Get cart count for header
$cart = new Cart();
$cartCount = $cart->itemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $book ? htmlspecialchars($book['title']) : 'Book Not Found'; ?> - Online Book Store</title>
    <link rel="stylesheet" href="../css/style.css">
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
        <nav class="breadcrumbs">
            <a href="?page=home">Home</a> / <span><?php echo $book ? htmlspecialchars($book['title']) : 'Book Details'; ?></span>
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

        <?php if ($error): ?>
            <div class="empty-state error-state">
                <i class="fas fa-exclamation-circle fa-3x"></i>
                <h2><?php echo htmlspecialchars($error); ?></h2>
                <a href="?page=home" class="btn-primary">Return to Catalog</a>
            </div>
        <?php elseif ($book): ?>
            <section class="book-detail">
                <img src="<?php echo $book['image'] ? htmlspecialchars(UPLOAD_URL . $book['image']) : '../images/placeholder.svg'; ?>" 
                     alt="<?php echo htmlspecialchars($book['title']); ?>"
                     loading="lazy">
                <div class="book-info">
                    <h2><?php echo htmlspecialchars($book['title']); ?></h2>
                    <p><strong>Author:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                    <p><strong>Price:</strong> $<?php echo htmlspecialchars(number_format($book['price'], 2)); ?></p>
                    <p><strong>Description:</strong> <?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
                    <form method="POST" action="?page=cart&action=add" class="add-to-cart-form">
                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                        <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                        <div class="quantity-selector">
                            <label for="quantity">Quantity:</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="99">
                        </div>
                        <button type="submit" class="btn-primary"><i class="fas fa-cart-plus"></i> Add to Cart</button>
                    </form>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>