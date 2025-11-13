<?php
// Universal Detail/Services Hub Page
// This page serves as the entry point to all services (Ticket, Staff, Complaint)
// Parameters: facility_id, facility_name, facility_type, is_open, province, district, municipality

// Get parameters from URL
$facility_id = isset($_GET['facility_id']) ? intval($_GET['facility_id']) : 0;
$facility_name = isset($_GET['facility_name']) ? htmlspecialchars($_GET['facility_name']) : 'Facility';
$facility_type = isset($_GET['facility_type']) ? htmlspecialchars($_GET['facility_type']) : 'Bank';
$is_open = isset($_GET['is_open']) ? $_GET['is_open'] == '1' : true;
$province = isset($_GET['province']) ? htmlspecialchars($_GET['province']) : '';
$district = isset($_GET['district']) ? htmlspecialchars($_GET['district']) : '';
$municipality = isset($_GET['municipality']) ? htmlspecialchars($_GET['municipality']) : '';

// Sample facility details - Will be replaced with database queries
$facility_details = [
    'phone' => '+977-1-4123456',
    'email' => 'info@facility.com',
    'opening_time' => '9:00 AM',
    'closing_time' => '5:00 PM',
    'working_days' => 'Monday - Friday',
    'website' => 'www.facility.com'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($facility_name); ?> - Services</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="services.css">
    <link rel="stylesheet" href="detail.css">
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
        <div class="service-header" style="margin-bottom: 30px;">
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

        <!-- Status Badge -->
        <div style="text-align: center; margin-bottom: 30px;">
            <span class="status-badge <?php echo $is_open ? 'open' : 'closed'; ?>">
                <?php echo $is_open ? '✓ Currently Open' : '✗ Currently Closed'; ?>
            </span>
        </div>

        <!-- Detail Container -->
        <div class="detail-container">
            <div class="detail-grid">
                <!-- Contact Information -->
                <div class="detail-section">
                    <h3>📞 Contact Information</h3>
                    <p><span class="label">Phone:</span> <?php echo htmlspecialchars($facility_details['phone']); ?></p>
                    <p><span class="label">Email:</span> <?php echo htmlspecialchars($facility_details['email']); ?></p>
                    <p><span class="label">Website:</span> <?php echo htmlspecialchars($facility_details['website']); ?></p>
                </div>

                <!-- Working Hours -->
                <div class="detail-section">
                    <h3>🕐 Working Hours</h3>
                    <p><span class="label">Days:</span> <?php echo htmlspecialchars($facility_details['working_days']); ?></p>
                    <p><span class="label">Opens:</span> <?php echo htmlspecialchars($facility_details['opening_time']); ?></p>
                    <p><span class="label">Closes:</span> <?php echo htmlspecialchars($facility_details['closing_time']); ?></p>
                </div>
            </div>
        </div>

        <!-- Services Hub -->
        <div style="margin-bottom: 30px;">
            <h2 style="text-align: center; margin-bottom: 30px; color: #2c3e50;">Available Services</h2>
            <div class="services-grid">
                <!-- Ticket Service -->
                <a href="ticket.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>" class="service-card ticket">
                    <div class="icon">🎫</div>
                    <h3>Digital Tickets</h3>
                    <p>Get a ticket and check queue status in real-time</p>
                </a>

                <!-- Staff Service -->
                <a href="staff.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>" class="service-card staff">
                    <div class="icon">👥</div>
                    <h3>Staff Directory</h3>
                    <p>View available staff and their current status</p>
                </a>

                <!-- Complaint Service -->
                <a href="complaint.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>" class="service-card complaint">
                    <div class="icon">💬</div>
                    <h3>File a Complaint</h3>
                    <p>Send feedback or report issues with attachments</p>
                </a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Connector Portal. All rights reserved.</p>
    </footer>
</body>
</html>
