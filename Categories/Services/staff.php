<?php
// Universal Staff Availability System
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

// Sample staff data - Will be replaced with database queries
$staff_members = [
    [
        'id' => 1,
        'name' => 'John Smith',
        'role' => 'Manager',
        'available' => true,
        'shift' => '9:00 AM - 5:00 PM'
    ],
    [
        'id' => 2,
        'name' => 'Sarah Johnson',
        'role' => 'Customer Service',
        'available' => true,
        'shift' => '9:00 AM - 5:00 PM'
    ],
    [
        'id' => 3,
        'name' => 'Mike Chen',
        'role' => 'Teller / Officer',
        'available' => false,
        'shift' => '9:00 AM - 5:00 PM'
    ],
    [
        'id' => 4,
        'name' => 'Emily Rodriguez',
        'role' => 'Cashier',
        'available' => true,
        'shift' => '10:00 AM - 6:00 PM'
    ],
    [
        'id' => 5,
        'name' => 'David Wilson',
        'role' => 'Support Staff',
        'available' => false,
        'shift' => '2:00 PM - 10:00 PM'
    ],
    [
        'id' => 6,
        'name' => 'Lisa Anderson',
        'role' => 'Receptionist',
        'available' => true,
        'shift' => '8:00 AM - 4:00 PM'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($facility_name); ?> - Staff</title>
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
            <a href="ticket.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>">🎫 Ticket</a>
            <a href="staff.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>" class="active">👥 Staff</a>
            <a href="complaint.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>">💬 Complaint</a>
        </div>

        <!-- Staff Container -->
        <div class="staff-container">
            <div style="margin-bottom: 30px;">
                <h2 style="margin-bottom: 10px; color: #2c3e50;">Staff Availability</h2>
                <p style="color: #7f8c8d;">
                    <?php 
                    $available_count = count(array_filter($staff_members, function($staff) { return $staff['available']; }));
                    echo "Currently: <strong>$available_count out of " . count($staff_members) . " staff available</strong>";
                    ?>
                </p>
            </div>

            <!-- Staff Grid -->
            <div class="staff-grid">
                <?php foreach ($staff_members as $staff): ?>
                    <div class="staff-card">
                        <h3><?php echo htmlspecialchars($staff['name']); ?></h3>
                        <p class="staff-role">📍 <?php echo htmlspecialchars($staff['role']); ?></p>
                        <p>
                            <strong>Shift:</strong><br>
                            <span style="font-size: 13px; color: #666;"><?php echo htmlspecialchars($staff['shift']); ?></span>
                        </p>
                        <span class="staff-status <?php echo $staff['available'] ? 'available' : 'unavailable'; ?>">
                            <?php echo $staff['available'] ? '✓ Available' : '✗ Unavailable'; ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Information Section -->
            <div style="background-color: #ecf0f1; padding: 20px; border-radius: 6px; margin-top: 30px;">
                <h3 style="margin-bottom: 15px; color: #2c3e50;">ℹ️ Staff Information</h3>
                <ul style="line-height: 1.8; color: #555;">
                    <li><strong>Available Staff:</strong> Ready to serve and assist customers</li>
                    <li><strong>Unavailable Staff:</strong> Currently busy, on break, or off-duty</li>
                    <li><strong>Shift Times:</strong> Shows the working hours of each staff member</li>
                    <li><strong>Real-time Updates:</strong> This information updates automatically throughout the day</li>
                </ul>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Connector Portal. All rights reserved.</p>
    </footer>

    <script>
        // Auto-refresh staff availability every 30 seconds
        setInterval(function() {
            // This will be replaced with AJAX call to get real-time data from database
            location.reload();
        }, 30000);
    </script>
</body>
</html>
