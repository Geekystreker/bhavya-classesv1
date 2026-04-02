<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/admin_auth.php';

admin_start_session();
if (admin_is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (admin_login($username, $password)) {
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Bhavya Classes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main class="section">
        <div class="container" style="max-width: 540px;">
            <div class="card">
                <h1 class="section-title">Admin Login</h1>
                <p class="section-subtitle">Manage courses and videos.</p>
                <p class="status error">Default credentials: <strong>admin</strong> / <strong>ChangeThis@123</strong>. Update this in `includes/admin_auth.php`.</p>
                <?php if ($error !== ''): ?>
                    <p class="status error"><?php echo htmlspecialchars($error); ?></p>
                <?php endif; ?>
                <form method="post" action="login.php">
                    <div class="form-control">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-control">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Login</button>
                    <a class="btn btn-outline" href="../index.php">Back to Website</a>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
