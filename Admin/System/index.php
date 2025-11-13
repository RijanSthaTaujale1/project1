<?php
session_start();

// Check if admin is logged in
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: ../Auth/adminlogin.php');
    exit;
}

$admin_name = $_SESSION['admin_name'];

// Sample system data (will be from database later)
$system_stats = [
    'total_facilities' => 8,
    'total_categories' => 3,
    'total_locations' => 15,
    'pending_approvals' => 3
];

$pending_facilities = [
    ['id' => 1, 'facility_name' => 'Clinic B', 'type' => 'Hospital', 'submitted' => '2024-01-15', 'status' => 'pending'],
    ['id' => 2, 'facility_name' => 'Bank B', 'type' => 'Bank', 'submitted' => '2024-01-14', 'status' => 'pending'],
    ['id' => 3, 'facility_name' => 'Govt Office', 'type' => 'Government', 'submitted' => '2024-01-13', 'status' => 'pending']
];

$facilities = [
    ['id' => 1, 'name' => 'Hospital A', 'type' => 'Hospital', 'location' => 'Kathmandu', 'manager' => 'Dr. Ahmed Khan', 'status' => 'active'],
    ['id' => 2, 'name' => 'Bank A', 'type' => 'Bank', 'location' => 'Lalitpur', 'manager' => 'Banking Manager', 'status' => 'active'],
    ['id' => 3, 'name' => 'Clinic C', 'type' => 'Hospital', 'location' => 'Bhaktapur', 'manager' => 'Dr. Smith', 'status' => 'inactive']
];

$categories = [
    ['id' => 1, 'name' => 'Health', 'description' => 'Hospitals, clinics, and healthcare facilities'],
    ['id' => 2, 'name' => 'Bank', 'description' => 'Banking and financial institutions'],
    ['id' => 3, 'name' => 'Government', 'description' => 'Government offices and authorities']
];

$locations = [
    ['id' => 1, 'province' => 'Bagmati', 'district' => 'Kathmandu', 'municipality' => 'Kathmandu Metropolitan City'],
    ['id' => 2, 'province' => 'Bagmati', 'district' => 'Lalitpur', 'municipality' => 'Lalitpur Metropolitan City'],
    ['id' => 3, 'province' => 'Bagmati', 'district' => 'Bhaktapur', 'municipality' => 'Bhaktapur Municipality']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin System Dashboard - Connector Portal</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="../admin.css">
</head>
<body>
    <header>
        <h1>Connector - System Admin Dashboard</h1>
        <nav>
            <a href="../../index.php">Home</a>
            <a href="../Auth/adminlogin.php">Logout</a>
            <a href="../../Header/contactus.php">Support</a>
        </nav>
    </header>

    <main>
        <div style="background-color: #f0f8ff; padding: 15px 0; margin-bottom: 20px; text-align: center; border-bottom: 2px solid #4a90e2;">
            <div style="max-width: 1200px; margin: 0 auto; padding: 0 15px;">
                <strong style="color: #4a90e2;">👤 <?php echo $admin_name; ?></strong> | 
                <strong style="color: #357abd;">🔐 System Administrator</strong>
                <span style="float: right;">
                    <a href="../Auth/adminlogin.php?logout=true" onclick="if(confirm('Logout from admin panel?')) { return true; } else { return false; }" 
                        style="color: #e74c3c; text-decoration: none; font-weight: bold;">Logout</a>
                </span>
            </div>
        </div>

        <div class="dashboard-container">
            <div class="dashboard-header">
                <h2>System Administration</h2>
                <div style="font-size: 0.9rem; color: #666;">
                    <strong><?php echo date('D, M d, Y'); ?></strong>
                </div>
            </div>

            <div class="dashboard-nav">
                <button class="nav-btn active" onclick="showSection('overview')">📊 Overview</button>
                <button class="nav-btn" onclick="showSection('locations')">📍 Locations</button>
                <button class="nav-btn" onclick="showSection('categories')">🏷️ Categories</button>
                <button class="nav-btn" onclick="showSection('facilities')">🏢 Facilities</button>
                <button class="nav-btn" onclick="showSection('approvals')">✅ Approvals</button>
                <button class="nav-btn" onclick="showSection('reports')">📈 Reports</button>
            </div>

            <!-- Overview Section -->
            <div class="dashboard-section active" id="overview">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">📊 System Overview</h3>

                <div class="stat-grid">
                    <div class="stat-card">
                        <h3>Total Facilities</h3>
                        <div class="stat-number"><?php echo $system_stats['total_facilities']; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Categories</h3>
                        <div class="stat-number"><?php echo $system_stats['total_categories']; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Total Locations</h3>
                        <div class="stat-number"><?php echo $system_stats['total_locations']; ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Pending Approvals</h3>
                        <div class="stat-number"><?php echo $system_stats['pending_approvals']; ?></div>
                    </div>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">⚠️ Pending Facility Approvals</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Facility Name</th>
                                <th>Type</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_facilities as $facility): ?>
                                <tr>
                                    <td><strong style="color: #4a90e2;"><?php echo $facility['facility_name']; ?></strong></td>
                                    <td><?php echo $facility['type']; ?></td>
                                    <td><?php echo $facility['submitted']; ?></td>
                                    <td>
                                        <span class="status-badge status-pending">
                                            <?php echo ucfirst($facility['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button onclick="alert('Feature coming soon - Approve/Reject facility')" style="padding: 4px 8px; background: #27ae60; color: white; border: none; border-radius: 3px; cursor: pointer;">Review</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Locations Section -->
            <div class="dashboard-section" id="locations">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">📍 Location Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Add New Location</h3>
                        <p>Add new province, district, or municipality to the system.</p>
                        <button onclick="alert('Feature coming soon - Add location form')">Add Location</button>
                    </div>
                    <div class="management-card">
                        <h3>View All Locations</h3>
                        <p>View and manage all provinces, districts, and municipalities.</p>
                        <button onclick="alert('Feature coming soon - View locations list')">View List</button>
                    </div>
                    <div class="management-card">
                        <h3>Edit Location</h3>
                        <p>Update location details and mapping information.</p>
                        <button onclick="alert('Feature coming soon - Edit location form')">Edit Location</button>
                    </div>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">Current Locations</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Province</th>
                                <th>District</th>
                                <th>Municipality</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($locations as $location): ?>
                                <tr>
                                    <td><?php echo $location['province']; ?></td>
                                    <td><?php echo $location['district']; ?></td>
                                    <td><?php echo $location['municipality']; ?></td>
                                    <td>
                                        <button onclick="alert('Edit location')" style="padding: 4px 8px; background: #4a90e2; color: white; border: none; border-radius: 3px; cursor: pointer; margin-right: 5px;">Edit</button>
                                        <button onclick="alert('Delete location')" style="padding: 4px 8px; background: #e74c3c; color: white; border: none; border-radius: 3px; cursor: pointer;">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Categories Section -->
            <div class="dashboard-section" id="categories">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">🏷️ Category Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Add New Category</h3>
                        <p>Create a new service category (Health, Bank, etc.)</p>
                        <button onclick="alert('Feature coming soon - Add category form')">Add Category</button>
                    </div>
                    <div class="management-card">
                        <h3>View All Categories</h3>
                        <p>View and manage all service categories.</p>
                        <button onclick="alert('Feature coming soon - View categories list')">View List</button>
                    </div>
                    <div class="management-card">
                        <h3>Edit Category</h3>
                        <p>Update category details and descriptions.</p>
                        <button onclick="alert('Feature coming soon - Edit category form')">Edit Category</button>
                    </div>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">Current Categories</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><strong style="color: #4a90e2;"><?php echo $category['name']; ?></strong></td>
                                    <td><?php echo $category['description']; ?></td>
                                    <td>
                                        <button onclick="alert('Edit category')" style="padding: 4px 8px; background: #4a90e2; color: white; border: none; border-radius: 3px; cursor: pointer; margin-right: 5px;">Edit</button>
                                        <button onclick="alert('Delete category')" style="padding: 4px 8px; background: #e74c3c; color: white; border: none; border-radius: 3px; cursor: pointer;">Delete</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Facilities Section -->
            <div class="dashboard-section" id="facilities">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">🏢 Facility Management</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>View All Facilities</h3>
                        <p>View and manage all registered facilities in the system.</p>
                        <button onclick="alert('Feature coming soon - View all facilities')">View Facilities</button>
                    </div>
                    <div class="management-card">
                        <h3>Active Facilities</h3>
                        <p>View all active and approved facilities.</p>
                        <button onclick="alert('Feature coming soon - View active facilities')">View Active</button>
                    </div>
                    <div class="management-card">
                        <h3>Facility Analytics</h3>
                        <p>View analytics and statistics for each facility.</p>
                        <button onclick="alert('Feature coming soon - Facility analytics')">View Analytics</button>
                    </div>
                </div>

                <h4 style="color: #444; margin-top: 30px; margin-bottom: 15px;">All Registered Facilities</h4>
                <div style="overflow-x: auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>Facility Name</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Manager</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($facilities as $facility): ?>
                                <tr>
                                    <td><strong style="color: #4a90e2;"><?php echo $facility['name']; ?></strong></td>
                                    <td><?php echo $facility['type']; ?></td>
                                    <td><?php echo $facility['location']; ?></td>
                                    <td><?php echo $facility['manager']; ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $facility['status'] === 'active' ? 'status-approved' : 'status-pending'; ?>">
                                            <?php echo ucfirst($facility['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button onclick="alert('View facility details')" style="padding: 4px 8px; background: #4a90e2; color: white; border: none; border-radius: 3px; cursor: pointer;">View</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Approvals Section -->
            <div class="dashboard-section" id="approvals">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">✅ Facility Registration Approvals</h3>

                <div style="background-color: #fff3cd; padding: 15px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #ffc107;">
                    <strong style="color: #856404;">⚠️ Important:</strong> Review uploaded documents and verify facility information before approving registrations. Approved facilities can immediately access their dashboard.
                </div>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>Pending Approvals</h3>
                        <p>Review and approve pending facility registrations (<?php echo $system_stats['pending_approvals']; ?> pending)</p>
                        <button onclick="alert('Feature coming soon - Pending approvals list')">Review</button>
                    </div>
                    <div class="management-card">
                        <h3>View Document</h3>
                        <p>View uploaded documents and licenses for verification.</p>
                        <button onclick="alert('Feature coming soon - View document viewer')">View Document</button>
                    </div>
                    <div class="management-card">
                        <h3>Approval History</h3>
                        <p>View all approved and rejected registrations with reasons.</p>
                        <button onclick="alert('Feature coming soon - Approval history')">View History</button>
                    </div>
                </div>
            </div>

            <!-- Reports Section -->
            <div class="dashboard-section" id="reports">
                <h3 style="color: #4a90e2; margin-bottom: 20px;">📈 System Reports</h3>

                <div class="management-grid">
                    <div class="management-card">
                        <h3>User Statistics</h3>
                        <p>View reports on registered users and usage statistics.</p>
                        <button onclick="alert('Feature coming soon - User statistics report')">View Report</button>
                    </div>
                    <div class="management-card">
                        <h3>Facility Reports</h3>
                        <p>Generate reports on facility performance and metrics.</p>
                        <button onclick="alert('Feature coming soon - Facility reports')">View Report</button>
                    </div>
                    <div class="management-card">
                        <h3>System Activity Log</h3>
                        <p>View system activity log and user actions.</p>
                        <button onclick="alert('Feature coming soon - Activity logs')">View Logs</button>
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
