<?php
// Universal Ticket Management System
// Parameters: facility_id, facility_name, facility_type (hospital, bank, government, etc.)
// Note: Database queries will be added later

// Get parameters from URL
$facility_id = isset($_GET['facility_id']) ? intval($_GET['facility_id']) : 0;
$facility_name = isset($_GET['facility_name']) ? htmlspecialchars($_GET['facility_name']) : 'Facility';
$facility_type = isset($_GET['facility_type']) ? htmlspecialchars($_GET['facility_type']) : 'Bank';
$is_open = isset($_GET['is_open']) ? $_GET['is_open'] == '1' : true;
$province = isset($_GET['province']) ? htmlspecialchars($_GET['province']) : '';
$district = isset($_GET['district']) ? htmlspecialchars($_GET['district']) : '';
$municipality = isset($_GET['municipality']) ? htmlspecialchars($_GET['municipality']) : '';

// Sample ticket data - Will be replaced with database queries
$current_serving = 45;
$total_tickets_today = 150;
$user_ticket = isset($_SESSION['ticket_' . $facility_id]) ? $_SESSION['ticket_' . $facility_id] : null;
$latest_ticket = 45; // This will come from database in future

// Get user's ticket from session if exists
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['get_ticket'])) {
    // Generate ticket number (will be from database in future)
    $next_ticket = $latest_ticket + 1;
    $_SESSION['ticket_' . $facility_id] = $next_ticket;
    $user_ticket = $next_ticket;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($facility_name); ?> - Tickets</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="services.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../../index.php">Home</a>
            <a href="../../UserAuth/userlogin.php">Login</a>
            <a href="../../Header/userprofile.php">Profile</a>
            <a href="../../Header/aboutus.php">About us</a>
            <a href="../../Header/contactus.php">Contact us</a>
        </nav>
    </header>

    <main>
        <button class="back-btn" onclick="history.back()">← Back</button>

        <!-- Service Header with Status -->
        <div class="service-header">
            <div class="status-indicator <?php echo $is_open ? 'open' : 'closed'; ?>">
                <?php echo $is_open ? '●' : '●'; ?>
            </div>
            <div>
                <h1><?php echo htmlspecialchars($facility_name); ?></h1>
                <p class="location-info">
                    <?php 
                    $location_parts = array_filter([$municipality, $district, $province]);
                    echo implode(', ', $location_parts);
                    ?>
                </p>
            </div>
        </div>

        <!-- Service Navigation -->
        <div class="service-nav">
            <a href="ticket.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>" class="active">🎫 Ticket</a>
            <a href="staff.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>">👥 Staff</a>
            <a href="complaint.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>">💬 Complaint</a>
        </div>

        <!-- Ticket Container -->
        <div class="ticket-container">
            <?php if (!$is_open): ?>
                <div class="error-message">
                    ⚠️ This facility is currently closed. You cannot get a ticket at this time.
                </div>
            <?php endif; ?>

            <!-- Current Queue Display -->
            <div class="ticket-section">
                <h2>Current Queue Status</h2>
                <div class="queue-display">
                    <h3>Now Serving Ticket #</h3>
                    <div class="current-serving"><?php echo str_pad($current_serving, 3, '0', STR_PAD_LEFT); ?></div>
                    <div class="queue-status">
                        <?php 
                        $tickets_ahead = max(0, $latest_ticket - $current_serving);
                        echo $tickets_ahead . ' ticket' . ($tickets_ahead != 1 ? 's' : '') . ' ahead';
                        ?>
                    </div>
                </div>
            </div>

            <!-- Get Ticket Section -->
            <div class="ticket-section">
                <h2>Get Your Ticket</h2>
                
                <?php if ($user_ticket): ?>
                    <div class="success-message">
                        ✓ You have successfully obtained a ticket!
                    </div>
                    <div class="current-ticket">
                        <h3>Your Ticket Number</h3>
                        <div class="ticket-number"><?php echo str_pad($user_ticket, 3, '0', STR_PAD_LEFT); ?></div>
                        <p style="margin-top: 15px; color: #7f8c8d; font-size: 14px;">
                            Tickets ahead: <?php echo max(0, $user_ticket - $current_serving); ?>
                        </p>
                    </div>
                    <form method="POST" style="text-align: center;">
                        <button type="submit" name="reset_ticket" class="ticket-button" style="background-color: #e74c3c;">Get Another Ticket</button>
                    </form>
                <?php else: ?>
                    <p style="margin-bottom: 20px; color: #555;">
                        Click the button below to get a digital ticket. Your ticket will be synced with the physical queue system.
                    </p>
                    <form method="POST">
                        <button type="submit" name="get_ticket" class="ticket-button" <?php echo !$is_open ? 'disabled' : ''; ?>>
                            📱 Get Ticket
                        </button>
                    </form>
                <?php endif; ?>
            </div>

            <!-- Information Section -->
            <div class="ticket-section">
                <h2>ℹ️ How It Works</h2>
                <div style="background-color: #ecf0f1; padding: 15px; border-radius: 6px; line-height: 1.6;">
                    <p><strong>1. Get Your Digital Ticket:</strong> Click the "Get Ticket" button to receive a unique ticket number.</p>
                    <p><strong>2. Monitor Queue:</strong> Your ticket number will be called in order. Check the "Current Queue Status" above to see how many tickets are ahead of you.</p>
                    <p><strong>3. Physical Sync:</strong> Your digital ticket is synchronized with the physical queue system at this facility.</p>
                    <p><strong>4. Multiple Tickets:</strong> You can get a new ticket by clicking "Get Another Ticket" after using your current one.</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Connector Portal. All rights reserved.</p>
    </footer>

    <script>
        // Auto-refresh queue display every 10 seconds
        setInterval(function() {
            // This will be replaced with AJAX call to get real-time data from database
            location.reload();
        }, 10000);

        // Handle reset ticket
        document.addEventListener('DOMContentLoaded', function() {
            const resetBtn = document.querySelector('button[name="reset_ticket"]');
            if (resetBtn) {
                resetBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    fetch('<?php echo $_SERVER['PHP_SELF']; ?>?reset=1', {
                        method: 'GET'
                    }).then(() => {
                        location.reload();
                    });
                });
            }
        });
    </script>
</body>
</html>
