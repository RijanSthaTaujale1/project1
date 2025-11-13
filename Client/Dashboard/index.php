<?php
session_start();

// Check if client is logged in
if (empty($_SESSION['client_logged_in'])) {
    header('Location: ../Auth/clientlogin.php');
    exit;
}

$manager_name = $_SESSION['manager_name'];
$facility_name = $_SESSION['facility_name'];
$facility_type = $_SESSION['facility_type'];
$client_id = $_SESSION['client_id'];

// Sample dashboard data (will be from database later)
$dashboard_stats = [
    'open_tickets' => 12,
    'pending_complaints' => 5,
    'available_staff' => 18,
    'total_staff' => 24
];

$recent_tickets = [
    ['ticket_id' => 'T001', 'user' => 'Ahmad Khan', 'time' => '10:30 AM', 'status' => 'open'],
    ['ticket_id' => 'T002', 'user' => 'Fatima Ali', 'time' => '10:15 AM', 'status' => 'open'],
    ['ticket_id' => 'T003', 'user' => 'Hassan Ahmed', 'time' => '09:45 AM', 'status' => 'serving']
];

$recent_complaints = [
    ['complaint_id' => 'C001', 'type' => 'Service Quality', 'user' => 'Ali Shah', 'date' => '2024-01-15', 'status' => 'pending'],
    ['complaint_id' => 'C002', 'type' => 'Staff', 'user' => 'Maria Khan', 'date' => '2024-01-14', 'status' => 'pending'],
    ['complaint_id' => 'C003', 'type' => 'Facility', 'user' => 'Ahmed Ali', 'date' => '2024-01-13', 'status' => 'resolved']
];

$staff_list = [
    ['id' => 1, 'name' => 'Dr. Rani Kumari', 'role' => 'Doctor', 'shift' => '8 AM - 2 PM', 'status' => 'available'],
    ['id' => 2, 'name' => 'Nurse Sara', 'role' => 'Nurse', 'shift' => '2 PM - 8 PM', 'status' => 'unavailable'],
    ['id' => 3, 'name' => 'Mr. Pawan', 'role' => 'Staff', 'shift' => '8 AM - 2 PM', 'status' => 'available'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - Connector Portal</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="../client.css">
</head>
<body>
    <header>
        <h1>Connector - Facility Dashboard</h1>
        <nav>
            <a href="../../index.php">Home</a>
            <a href="../Auth/clientlogin.php">Logout</a>
            <a href="../../Header/contactus.php">Support</a>
        </nav>
    </header>

    <main>
        <div style="background-color: #f0f8ff; padding: 15px 0; margin-bottom: 20px; text-align: center; border-bottom: 2px solid #4a90e2;">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
                <strong style="color: #4a90e2;">👤 <?php echo $manager_name; ?></strong> | 
                <strong style="color: #357abd;">🏢 <?php echo $facility_name; ?></strong> (<?php echo $facility_type; ?>)
                <span style="float: right;">
                    <a href="../Auth/clientlogin.php?logout=true" onclick="if(confirm('Logout from facility dashboard?')) { return true; } else { return false; }" 
                        style="color: #e74c3c; text-decoration: none; font-weight: bold;">Logout</a>
                </span>
            </div>
        </div>

        <div class="dashboard-container">
            <div class="dashboard-header">
                <h2><?php echo $facility_name; ?> Management</h2>
                <div style="font-size: 0.9rem; color: #666;">
                    <strong><?php echo date('D, M d, Y'); ?></strong>
                </div>
            </div>

            <div class="dashboard-nav">
                <button class="nav-btn active" onclick="showSection('overview')">📊 Overview</button>
                <button class="nav-btn" onclick="showSection('tickets')">🎫 Tickets</button>
                <button class="nav-btn" onclick="showSection('staff')">👥 Staff</button>
                <button class="nav-btn" onclick="showSection('complaints')">📝 Complaints</button>
                <button class="nav-btn" onclick="showSection('schedule')">📅 Schedule</button>
                <button class="nav-btn" onclick="showSection('settings')">⚙️ Settings</button>
            </div>

            <!-- Overview Section -->
            <div class="dashboard-section active" id="overview">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">📊 Dashboard Overview</h3>

                <div class="stat-grid">
                    <div class="stat-card">
                        <h3>Open Tickets</h3>
                        <div class="stat-number"><?php echo $dashboard_stats['open_tickets']; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Complaints</h3>
                        <div class="stat-number"><?php echo $dashboard_stats['pending_complaints']; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Available Staff</h3>
                        <div class="stat-number"><?php echo $dashboard_stats['available_staff']; ?>/<?php echo $dashboard_stats['total_staff']; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Staff</h3>
                        <div class="stat-number"><?php echo $dashboard_stats['total_staff']; ?></div>
                    </div>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">Recent Tickets</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Ticket ID</th>
                                <th>User Name</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_tickets as $ticket): ?>
                                <tr>
                                    <td><strong style="color: #4a90e2;"><?php echo $ticket['ticket_id']; ?></strong></td>
                                    <td><?php echo $ticket['user']; ?></td>
                                    <td><?php echo $ticket['time']; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo 'status-' . strtolower($ticket['status']); ?>">
                                            <?php echo ucfirst($ticket['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">Recent Complaints</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Complaint ID</th>
                                <th>Type</th>
                                <th>From</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_complaints as $complaint): ?>
                                <tr>
                                    <td><strong style="color: #4a90e2;"><?php echo $complaint['complaint_id']; ?></strong></td>
                                    <td><?php echo $complaint['type']; ?></td>
                                    <td><?php echo $complaint['user']; ?></td>
                                    <td><?php echo $complaint['date']; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo 'status-' . strtolower($complaint['status']); ?>">
                                            <?php echo ucfirst($complaint['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tickets Section -->
            <div class="dashboard-section" id="tickets">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">🎫 Ticket Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Current Queue</h3>
                        <p>View currently serving ticket and upcoming tickets in the queue.</p>
                        <button onclick="alert('Feature coming soon - Current queue view')">View Queue</button>
                    </div>
                    <div class="management-card">
                        <h3>Update Ticket Status</h3>
                        <p>Mark tickets as serving, completed, no-show, or cancel.</p>
                        <button onclick="alert('Feature coming soon - Update ticket status')">Update Status</button>
                    </div>
                    <div class="management-card">
                        <h3>Ticket History</h3>
                        <p>View completed tickets with details about service time and user.</p>
                        <button onclick="alert('Feature coming soon - Ticket history')">View History</button>
                    </div>
                </div>
            </div>

            <!-- Staff Section -->
            <div class="dashboard-section" id="staff">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">👥 Staff Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Add New Staff</h3>
                        <p>Add a new staff member with role, contact, and shift information.</p>
                        <button onclick="alert('Feature coming soon - Add new staff form')">Add Staff</button>
                    </div>
                    <div class="management-card">
                        <h3>View All Staff</h3>
                        <p>View all staff members with roles, availability, and contact details.</p>
                        <button onclick="alert('Feature coming soon - View all staff list')">View Staff</button>
                    </div>
                    <div class="management-card">
                        <h3>Update Staff Status</h3>
                        <p>Mark staff as available, unavailable, on leave, or remove.</p>
                        <button onclick="alert('Feature coming soon - Update staff status')">Update Status</button>
                    </div>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">Current Staff</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Staff Name</th>
                                <th>Role</th>
                                <th>Shift</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staff_list as $staff): ?>
                                <tr>
                                    <td><strong><?php echo $staff['name']; ?></strong></td>
                                    <td><?php echo $staff['role']; ?></td>
                                    <td><?php echo $staff['shift']; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $staff['status'] === 'available' ? 'status-open' : 'status-pending'; ?>">
                                            <?php echo ucfirst($staff['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Complaints Section -->
            <div class="dashboard-section" id="complaints">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">📝 Complaint Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>View Pending Complaints</h3>
                        <p>See all complaints that require attention and response from your facility.</p>
                        <button onclick="alert('Feature coming soon - Pending complaints list')">View Pending</button>
                    </div>
                    <div class="management-card">
                        <h3>Respond to Complaint</h3>
                        <p>Provide a response or resolution to complaints submitted by users.</p>
                        <button onclick="alert('Feature coming soon - Respond to complaint form')">Respond</button>
                    </div>
                    <div class="management-card">
                        <h3>Complaint History</h3>
                        <p>Access complete history of all complaints with resolutions.</p>
                        <button onclick="alert('Feature coming soon - Complaint history')">View History</button>
                    </div>
                </div>
            </div>

            <!-- Schedule Section -->
            <div class="dashboard-section" id="schedule">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">📅 Schedule Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Update Operating Hours</h3>
                        <p>Set facility opening/closing times and break hours.</p>
                        <button onclick="alert('Feature coming soon - Update operating hours')">Edit Hours</button>
                    </div>
                    <div class="management-card">
                        <h3>Staff Shift Schedule</h3>
                        <p>Manage staff shift timing and allocate resources.</p>
                        <button onclick="alert('Feature coming soon - Staff shift schedule')">Manage Shifts</button>
                    </div>
                    <div class="management-card">
                        <h3>Holiday & Leave</h3>
                        <p>Set facility holidays and staff leave information.</p>
                        <button onclick="alert('Feature coming soon - Holiday and leave management')">Set Holidays</button>
                    </div>
                </div>
            </div>

            <!-- Settings Section -->
            <div class="dashboard-section" id="settings">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">⚙️ Settings</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Edit Facility Info</h3>
                        <p>Update facility name, location, contact information.</p>
                        <button onclick="alert('Feature coming soon - Edit facility info')">Edit Info</button>
                    </div>
                    <div class="management-card">
                        <h3>Account Settings</h3>
                        <p>Change password, update profile, manage notifications.</p>
                        <button onclick="alert('Feature coming soon - Account settings')">Manage Account</button>
                    </div>
                    <div class="management-card">
                        <h3>Support & Help</h3>
                        <p>Get help, contact support, view documentation.</p>
                        <button onclick="alert('Feature coming soon - Support and help')">Get Help</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Connector. All rights reserved.</p>
    </footer>

    <script>
        function showSection(sectionId) {
            // Hide all sections
            const sections = document.querySelectorAll('.dashboard-section');
            sections.forEach(section => section.classList.remove('active'));

            // Hide all nav buttons active state
            const buttons = document.querySelectorAll('.nav-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            // Show selected section
            document.getElementById(sectionId).classList.add('active');

            // Mark button as active
            event.target.classList.add('active');
        }
    </script>
</body>
</html>
