<?php
require_once '../../backend/controllers/CartController.php';
require_once '../../backend/models/Cart.php';

$cartController = new CartController();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_GET['action'] ?? '';
    if ($action === 'add') {
        $cartController->add();
    } elseif ($action === 'update') {
        $cartController->update();
    } elseif ($action === 'remove') {
        $cartController->remove();
    }
}

$data = $cartController->index();

$items = $data['items'];
$total = $data['total'];
$flash = $data['flash'];

// Get cart count for header
$cart = new Cart();
$cartCount = $cart->itemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Online Book Store</title>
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
            <a href="?page=home">Home</a> / <span>Shopping Cart</span>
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

        <h2>Your Shopping Cart</h2>

        <?php if (empty($items)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart fa-3x"></i>
                <h3>Your cart is empty</h3>
                <p>Add some books to get started!</p>
                <a href="?page=home" class="btn-primary"><i class="fas fa-book"></i> Browse Books</a>
            </div>
        <?php else: ?>
            <section class="cart-items">
                <?php foreach ($items as $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo $item['image'] ? htmlspecialchars(UPLOAD_URL . $item['image']) : '../images/placeholder.svg'; ?>" 
                             alt="<?php echo htmlspecialchars($item['title']); ?>"
                             loading="lazy">
                        <div class="item-info">
                            <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                            <p class="author">By <?php echo htmlspecialchars($item['author']); ?></p>
                            <p class="price">$<?php echo htmlspecialchars(number_format($item['price'], 2)); ?> each</p>
                        </div>
                        <form method="POST" action="?page=cart&action=update" class="quantity-form">
                            <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="book_id" value="<?php echo $item['id']; ?>">
                            <label>Qty: <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="0" max="99"></label>
                            <button type="submit"><i class="fas fa-sync"></i> Update</button>
                        </form>
                        <form method="POST" action="?page=cart&action=remove" class="remove-form">
                            <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="book_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn-danger"><i class="fas fa-trash"></i> Remove</button>
                        </form>
                        <p class="subtotal">Subtotal: $<?php echo htmlspecialchars(number_format($item['price'] * $item['quantity'], 2)); ?></p>
                    </div>
                <?php endforeach; ?>
            </section>

            <section class="cart-total">
                <h3>Total: $<?php echo htmlspecialchars(number_format($total, 2)); ?></h3>
                <a href="?page=checkout" class="checkout-btn"><i class="fas fa-credit-card"></i> Proceed to Checkout</a>
            </section>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>