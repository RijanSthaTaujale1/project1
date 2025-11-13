<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile - Connector Portal</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="header.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../index.php">Home</a>
            <a href="../UserAuth/userlogin.php">Login</a>
            <a href="userprofile.php">Profile</a>
            <a href="aboutus.php">About us</a>
            <a href="contactus.php">Contact us</a>
        </nav>
    </header>

    <main>
        <div class="profile-container">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <span id="avatarInitial">U</span>
                    </div>
                    <h2 id="profileUsername">User Profile</h2>
                </div>

                <div class="profile-content">
                    <div class="profile-section">
                        <h3>Personal Information</h3>
                        
                        <div class="profile-field">
                            <label>Full Name:</label>
                            <div class="field-value" id="displayFullName">-</div>
                        </div>

                        <div class="profile-field">
                            <label>Email:</label>
                            <div class="field-value" id="displayEmail">-</div>
                        </div>

                        <div class="profile-field">
                            <label>Phone Number:</label>
                            <div class="field-value" id="displayPhone">-</div>
                        </div>

                        <div class="profile-field">
                            <label>Citizenship Number:</label>
                            <div class="field-value" id="displayCitizenship">-</div>
                        </div>
                    </div>

                    <div class="profile-section">
                        <h3>Account Status</h3>
                        
                        <div class="profile-field">
                            <label>Registration Status:</label>
                            <div class="field-value" id="displayStatus">
                                <span class="status-badge status-pending">Pending Verification</span>
                            </div>
                        </div>

                        <div class="profile-field">
                            <label>Registration Date:</label>
                            <div class="field-value" id="displayRegistrationDate">-</div>
                        </div>
                    </div>

                    <div class="profile-actions">
                        <button class="edit-button" onclick="editProfile()">Edit Profile</button>
                        <button class="logout-button" onclick="logout()">Logout</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p></p>
    </footer>

    <script>
        // Load user profile from localStorage
        function loadProfile() {
            // Get all pending registrations from localStorage
            let userData = null;
            
            for (let key in localStorage) {
                if (key.startsWith('pendingRegistration_')) {
                    userData = JSON.parse(localStorage.getItem(key));
                    break;
                }
            }

            // If no pending registration, check for approved users
            if (!userData) {
                // This would come from a database when backend is implemented
                userData = JSON.parse(localStorage.getItem('currentUser'));
            }

            // Display profile data
            if (userData) {
                document.getElementById('profileUsername').textContent = userData.fullName || 'User Profile';
                document.getElementById('displayFullName').textContent = userData.fullName || '-';
                document.getElementById('displayEmail').textContent = userData.email || '-';
                document.getElementById('displayPhone').textContent = userData.phone || '-';
                document.getElementById('displayCitizenship').textContent = userData.citizenship || '-';
                
                // Set avatar initial
                const firstLetter = (userData.fullName || 'U').charAt(0).toUpperCase();
                document.getElementById('avatarInitial').textContent = firstLetter;

                // Display registration date
                if (userData.registrationDate) {
                    const date = new Date(userData.registrationDate);
                    document.getElementById('displayRegistrationDate').textContent = date.toLocaleDateString();
                }

                // Display status
                const statusBadge = document.querySelector('.status-badge');
                if (userData.status === 'approved') {
                    statusBadge.textContent = 'Verified & Active';
                    statusBadge.className = 'status-badge status-approved';
                } else if (userData.status === 'pending') {
                    statusBadge.textContent = 'Pending Verification';
                    statusBadge.className = 'status-badge status-pending';
                } else if (userData.status === 'rejected') {
                    statusBadge.textContent = 'Verification Rejected';
                    statusBadge.className = 'status-badge status-rejected';
                }
            } else {
                // No user data found
                showNoUserMessage();
            }
        }

        function showNoUserMessage() {
            const profileContent = document.querySelector('.profile-content');
            profileContent.innerHTML = `
                <div style="text-align: center; padding: 40px;">
                    <p style="font-size: 1.1rem; color: #666;">No user profile found.</p>
                    <p style="color: #999; margin-bottom: 20px;">Please login or register to view your profile.</p>
                    <a href="userlogin.php" style="display: inline-block; padding: 10px 24px; background: #4a90e2; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold;">Go to Login</a>
                </div>
            `;
        }

        function editProfile() {
            alert('Edit Profile feature coming soon!');
            // In a real application, this would open an edit form
        }

        function logout() {
            if (confirm('Are you sure you want to logout?')) {
                // Clear current user session
                localStorage.removeItem('currentUser');
                alert('You have been logged out.');
                window.location.href = '../index.php';
            }
        }

        // Load profile on page load
        document.addEventListener('DOMContentLoaded', loadProfile);
    </script>

</body>
</html>
