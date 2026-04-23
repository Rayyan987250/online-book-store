<?php
require_once '../../backend/controllers/OrderController.php';
require_once '../../backend/models/Cart.php';

$orderController = new OrderController();

// Handle POST for placing order
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderController->placeOrder();
}

$data = $orderController->checkout();

$items = $data['items'];
$total = $data['total'];
$flash = $data['flash'];
$error = $data['error'] ?? null;

// Restore previously submitted values after a validation redirect.
$savedValues    = $_SESSION['form_values'] ?? [];
unset($_SESSION['form_values']);
$savedName    = htmlspecialchars($savedValues['customerName'] ?? '');
$savedAddress = htmlspecialchars($savedValues['address']      ?? '');

// Get cart count for header
$cart = new Cart();
$cartCount = $cart->itemCount();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Online Book Store</title>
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
            <a href="?page=home">Home</a> / 
            <a href="?page=cart">Cart</a> / 
            <span>Checkout</span>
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
                <a href="?page=cart" class="btn-primary">Go to Cart</a>
            </div>
        <?php else: ?>
            <h2>Checkout</h2>

            <section class="order-summary">
                <h3>Order Summary</h3>
                <?php foreach ($items as $item): ?>
                    <div class="summary-item">
                        <span><?php echo htmlspecialchars($item['title']); ?> (×<?php echo $item['quantity']; ?>)</span>
                        <span>$<?php echo htmlspecialchars(number_format($item['price'] * $item['quantity'], 2)); ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="summary-total">
                    <strong>Total: $<?php echo htmlspecialchars(number_format($total, 2)); ?></strong>
                </div>
            </section>

            <section class="checkout-form">
                <h3>Shipping Information</h3>
                <form method="POST" action="?page=checkout" class="needs-loading">
                    <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                    <label for="customer_name">Full Name:</label>
                    <input type="text" id="customer_name" name="customer_name" value="<?php echo $savedName; ?>" required>

                    <label for="address">Address:</label>
                    <textarea id="address" name="address" required><?php echo $savedAddress; ?></textarea>

                    <button type="submit" class="btn-primary"><i class="fas fa-check"></i> Place Order</button>
                </form>
            </section>
        <?php endif; ?>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>