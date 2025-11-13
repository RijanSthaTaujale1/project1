<?php
session_start();

// Super admin credentials (will be database later)
$super_admin = [
    'email' => 'admin@connector.com',
    'password' => 'admin123',
    'name' => 'System Administrator'
];

$login_error = '';

// Check if login is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'login') {
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check credentials
    if ($email === $super_admin['email'] && $password === $super_admin['password']) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_name'] = $super_admin['name'];
        $_SESSION['admin_email'] = $super_admin['email'];

        header('Location: ../System/index.php');
        exit;
    } else {
        $login_error = 'Invalid email or password. Admin credentials not valid.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Connector Portal</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../../index.php">Home</a>
            <a href="../../UserAuth/userlogin.php">User/Client Login</a>
            <a href="../../Header/contactus.php">Contact</a>
        </nav>
    </header>

    <main>
        <div class="auth-container">
            <h2>System Administrator Login</h2>
            
            <?php if (!empty($login_error)): ?>
                <div style="background-color: #ffebee; color: #c62828; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #c62828;">
                    <strong>⚠ Login Failed:</strong><br>
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>

            <div style="background-color: #e8f5e9; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #27ae60; font-size: 0.9rem;">
                <strong>📌 Demo Admin Credentials:</strong><br>
                Email: <code>admin@connector.com</code><br>
                Password: <code>admin123</code>
            </div>

            <form method="POST" class="auth-form active">
                <input type="hidden" name="action" value="login">

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" 
                        value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox"> Remember me
                    </label>
                </div>

                <button type="submit" class="submit-button">Login to Admin Panel</button>

                <p class="toggle-text">
                    Are you a facility manager? <a href="../../UserAuth/userlogin.php">Switch to Client Login</a>
                </p>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Connector. All rights reserved.</p>
    </footer>
</body>
</html>
