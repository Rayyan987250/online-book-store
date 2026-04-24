<?php
/**
 * Order Confirmation View.
 * Classes auto-loaded by index.php.
 */
$orderController = new OrderController();
$data    = $orderController->confirmation();
$orderId = $data['orderId'] ?? null;
$order   = $data['order']  ?? null;
$items   = $data['items']  ?? [];
$error   = $data['error']  ?? null;
$flash   = $data['flash'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Online Book Store</title>
    <link rel="stylesheet" href="<?php echo APP_URL; ?>/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-book"></i> Online Book Store</h1>
        <nav>
            <a href="?page=home"><i class="fas fa-home"></i> Home</a>
            <a href="?page=cart"><i class="fas fa-shopping-cart"></i> Cart</a>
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

        <?php if ($error): ?>
            <section class="error">
                <h2>No Order Found</h2>
                <p><?php echo htmlspecialchars($error); ?></p>
                <a href="?page=cart">Go to Cart</a>
            </section>
        <?php elseif ($orderId && $order): ?>
            <section class="confirmation">
                <h2>Order Confirmed!</h2>
                <p>Thank you for your order, <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>!</p>
                <p>Your order ID is: <strong>#<?php echo htmlspecialchars($orderId); ?></strong></p>
                <p>Total: <strong>$<?php echo htmlspecialchars($order['total_price']); ?></strong></p>
                <p>Status: <strong><?php echo htmlspecialchars(ucfirst($order['status'])); ?></strong></p>
                
                <?php if (!empty($items)): ?>
                    <h3>Order Items:</h3>
                    <div class="order-items-list">
                        <?php foreach ($items as $item): ?>
                            <div class="order-item">
                                <span><?php echo htmlspecialchars($item['title']); ?> by <?php echo htmlspecialchars($item['author']); ?></span>
                                <span>Qty: <?php echo htmlspecialchars($item['quantity']); ?> × $<?php echo htmlspecialchars($item['unit_price']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <p>You will receive an email confirmation shortly.</p>
                <a href="?page=home" class="btn-primary"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
            </section>
        <?php else: ?>
            <section class="error">
                <h2>No Order Found</h2>
                <p>It seems you haven't placed an order yet.</p>
                <a href="?page=cart">Go to Cart</a>
            </section>
        <?php endif; ?>
    </main>

    <script src="<?php echo APP_URL; ?>/js/script.js"></script>
</body>
</html>