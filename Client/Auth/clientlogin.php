<?php
session_start();

// Sample approved clients (will be database later)
$approved_clients = [
    [
        'id' => 1,
        'facility_name' => 'Hospital A',
        'facility_type' => 'Hospital',
        'email' => 'admin@hospitala.com',
        'password' => 'hospitalA123',
        'manager_name' => 'Dr. Ahmed Khan',
        'status' => 'approved'
    ],
    [
        'id' => 2,
        'facility_name' => 'Bank A',
        'facility_type' => 'Bank',
        'email' => 'admin@banka.com',
        'password' => 'bankA456',
        'manager_name' => 'Banking Manager',
        'status' => 'approved'
    ]
];

$login_error = '';

// Check if login is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'login') {
    $email = htmlspecialchars($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Check credentials (will use database later)
    $client_found = false;
    foreach ($approved_clients as $client) {
        if ($client['email'] === $email && $password === $client['password']) {
            $client_found = true;
            $_SESSION['client_logged_in'] = true;
            $_SESSION['client_id'] = $client['id'];
            $_SESSION['manager_name'] = $client['manager_name'];
            $_SESSION['facility_name'] = $client['facility_name'];
            $_SESSION['facility_type'] = $client['facility_type'];

            header('Location: ../Dashboard/index.php');
            exit;
        }
    }

    if (!$client_found) {
        $login_error = 'Invalid email or password. Please check your credentials and try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Login - Connector Portal</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="../client.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../../index.php">Home</a>
            <a href="../../UserAuth/userlogin.php">Login</a>
            <a href="../../Header/aboutus.php">About us</a>
            <a href="../../Header/contactus.php">Contact us</a>
        </nav>
    </header>

    <main>
        <div class="auth-container">
            <h2>Facility Manager Login</h2>
            
            <?php if (!empty($login_error)): ?>
                <div style="background-color: #ffebee; color: #c62828; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #c62828;">
                    <strong>⚠ Login Failed:</strong><br>
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>

            <div style="background-color: #e8f5e9; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #27ae60; font-size: 0.9rem;">
                <strong>📌 Demo Credentials:</strong><br>
                Email: <code>admin@hospitala.com</code><br>
                Password: <code>hospitalA123</code>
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

                <button type="submit" class="submit-button">Login to Dashboard</button>

                <p class="toggle-text">Don't have an account? <a href="clientregister.php">Register here</a></p>
                <p class="forgot-password"><a href="#">Forgot password?</a></p>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Connector. All rights reserved.</p>
    </footer>
</body>
</html>
