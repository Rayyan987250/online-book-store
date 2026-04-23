<?php
require_once '../../backend/config/config.php';
require_once '../../backend/helpers/session.php';

session_boot();

$flash = flash_get();

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (admin_login($username, $password)) {
        redirect(APP_URL . '?page=admin-dashboard');
    } else {
        flash_set('error', 'Invalid credentials.');
        redirect(APP_URL . '?page=admin-login');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Online Book Store</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <h1><i class="fas fa-user-shield"></i> Admin Login</h1>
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

        <section class="login-form">
            <form method="POST" action="?page=admin-login">
                <input type="hidden" name="_csrf_token" value="<?php echo csrf_token(); ?>">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit"><i class="fas fa-sign-in-alt"></i> Login</button>
            </form>
        </section>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>