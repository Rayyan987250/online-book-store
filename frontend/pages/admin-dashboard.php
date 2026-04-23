<?php
require_once '../../backend/controllers/AdminController.php';

$adminController = new AdminController();

// Handle logout (action comes through the URL, before require_admin blocks it)
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    $adminController->logout();
}

// Handle POST for updating status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $adminController->updateOrderStatus();
}

$data = $adminController->dashboard();

$orders = $data['orders'];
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
    <title>Admin Dashboard - Online Book Store</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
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
            <form method="GET" action="?page=admin-dashboard">
                <input type="hidden" name="page" value="admin-dashboard">
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search orders by customer name or ID...">
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </section>

        <h2>Orders</h2>

        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <p>No orders found<?php echo $search ? ' for "' . htmlspecialchars($search) . '"' : ''; ?>.</p>
            </div>
        <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($order['id']); ?></td>
                            <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                            <td>$<?php echo htmlspecialchars($order['total_price']); ?></td>
                            <td><span class="status-badge status-<?php echo htmlspecialchars($order['status']); ?>"><?php echo htmlspecialchars(ucfirst($order['status'])); ?></span></td>
                            <td><?php echo htmlspecialchars(date('Y-m-d H:i', strtotime($order['order_date']))); ?></td>
                            <td>
                                <form method="POST" action="?page=admin-dashboard" style="display:inline;">
                                    <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status">
                                        <option value="pending" <?php if ($order['status'] === 'pending') echo 'selected'; ?>>Pending</option>
                                        <option value="confirmed" <?php if ($order['status'] === 'confirmed') echo 'selected'; ?>>Confirmed</option>
                                        <option value="cancelled" <?php if ($order['status'] === 'cancelled') echo 'selected'; ?>>Cancelled</option>
                                    </select>
                                    <button type="submit"><i class="fas fa-save"></i> Update</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <section class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?page=admin-dashboard&search=<?php echo urlencode($search); ?>&p=<?php echo $i; ?>" 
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