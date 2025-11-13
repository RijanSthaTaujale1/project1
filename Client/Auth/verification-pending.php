<?php
session_start();

$email = htmlspecialchars($_GET['email'] ?? '');

// Check if there's recent registration data
if (empty($_SESSION['client_temp'])) {
    header('Location: clientregister.php');
    exit;
}

$facility_name = $_SESSION['client_temp']['facility_name'];
$facility_type = $_SESSION['client_temp']['facility_type'];
$registered_at = $_SESSION['client_temp']['registered_at'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Pending - Connector Portal</title>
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
        <div class="verification-container">
            <div class="verification-icon">⏳</div>
            
            <h2>Facility Registration Submitted</h2>
            
            <p>
                Your facility registration for <strong><?php echo $facility_name; ?></strong> 
                (<?php echo $facility_type; ?>) has been submitted and is awaiting verification.
            </p>

            <div class="verification-status">
                <strong>Status: PENDING VERIFICATION</strong><br>
                <small>Your document has been received and will be reviewed manually</small>
            </div>

            <div style="background-color: #f0f8ff; padding: 20px; border-radius: 6px; margin: 20px 0; text-align: left;">
                <h3 style="color: #4a90e2; margin-top: 0;">What happens next?</h3>
                <ol style="color: #666; line-height: 1.8;">
                    <li><strong>Document Review (24 hours)</strong> - Our team will review the facility document/license you submitted</li>
                    <li><strong>Approval Decision</strong> - You will receive an email at <strong><?php echo $email; ?></strong> with the approval status</li>
                    <li><strong>Account Activation</strong> - Once approved, you can log in with your credentials</li>
                    <li><strong>Start Managing</strong> - Access your facility dashboard and manage tickets, staff, and complaints</li>
                </ol>
            </div>

            <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <strong style="color: #856404;">📧 Check Your Email</strong><br>
                <small style="color: #856404;">
                    Please check your email at <strong><?php echo $email; ?></strong> for notifications about your account status.
                    If you don't receive an email within 24 hours, please contact support.
                </small>
            </div>

            <div style="background-color: #e8f5e9; border-left: 4px solid #27ae60; padding: 15px; border-radius: 6px; margin: 20px 0;">
                <strong style="color: #2e7d32;">✓ Facility Details</strong><br>
                <small style="color: #2e7d32;">
                    <strong>Facility:</strong> <?php echo $facility_name; ?><br>
                    <strong>Type:</strong> <?php echo $facility_type; ?><br>
                    <strong>Submitted:</strong> <?php echo $registered_at; ?><br>
                    <strong>Email:</strong> <?php echo $email; ?>
                </small>
            </div>

            <p style="color: #999; font-size: 0.9rem; margin-top: 30px;">
                <strong>Typical approval time:</strong> 24 hours<br>
                <strong>Support email:</strong> support@connector.local
            </p>

            <a href="../../index.php" style="display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #4a90e2; color: white; text-decoration: none; border-radius: 6px; font-weight: bold;">
                Return to Home
            </a>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Connector. All rights reserved.</p>
    </footer>
</body>
</html>
