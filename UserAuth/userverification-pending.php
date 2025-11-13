<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Pending - Connector Portal</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="userauth.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../index.php">Home</a>
            <a href="userlogin.php">Login</a>
            <a href="../Header/userprofile.php">Profile</a>
            <a href="../Header/aboutus.php">About us</a>
            <a href="../Header/contactus.php">Contact us</a>
        </nav>
    </header>

    <main>
        <div class="verification-container">
            <div class="verification-card">
                <div class="verification-icon">
                    <svg width="80" height="80" viewBox="0 0 80 80" fill="none">
                        <circle cx="40" cy="40" r="38" stroke="#FFA500" stroke-width="4"/>
                        <text x="40" y="50" text-anchor="middle" font-size="50" fill="#FFA500">⏳</text>
                    </svg>
                </div>

                <h2>Registration Pending Verification</h2>
                
                <div class="verification-message">
                    <p>Thank you for registering with Connector Portal!</p>
                    <p>Your citizenship information is being verified by our team. This process typically takes <strong>24 hours</strong>.</p>
                </div>

                <div class="verification-details">
                    <div class="detail-row">
                        <span class="label">Full Name:</span>
                        <span class="value" id="displayName">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Citizenship Number:</span>
                        <span class="value" id="displayCitizenship">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Email:</span>
                        <span class="value" id="displayEmail">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Registration Date:</span>
                        <span class="value" id="displayDate">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="label">Status:</span>
                        <span class="value status-pending" id="displayStatus">Pending Verification</span>
                    </div>
                </div>

                <div class="next-steps">
                    <h3>What happens next?</h3>
                    <ul>
                        <li>Our team will verify your citizenship information</li>
                        <li>You will receive an email confirmation once verification is complete</li>
                        <li>You can then log in and start using Connector Portal</li>
                    </ul>
                </div>

                <button class="back-button" onclick="window.location.href='../index.php'">Back to Home</button>
            </div>
        </div>
    </main>

    <footer>
        <p></p>
    </footer>

    <script>
        // Get citizenship from URL
        const urlParams = new URLSearchParams(window.location.search);
        const citizenship = urlParams.get('citizenship');

        if (citizenship) {
            const registrationData = localStorage.getItem('pendingRegistration_' + citizenship);
            
            if (registrationData) {
                const data = JSON.parse(registrationData);
                
                // Display registration details
                document.getElementById('displayName').textContent = data.fullName;
                document.getElementById('displayCitizenship').textContent = data.citizenship;
                document.getElementById('displayEmail').textContent = data.email;
                
                const registrationDate = new Date(data.registrationDate);
                document.getElementById('displayDate').textContent = registrationDate.toLocaleDateString();
                document.getElementById('displayStatus').textContent = 'Pending Verification';
                
                // Calculate verification completion date (24 hours from registration)
                const completionDate = new Date(registrationDate.getTime() + 24 * 60 * 60 * 1000);
                const today = new Date();
                const daysRemaining = Math.ceil((completionDate - today) / (1000 * 60 * 60 * 24));
                
                if (daysRemaining > 0) {
                    const message = document.querySelector('.verification-message p:last-child');
                    message.innerHTML = `Your citizenship information is being verified by our team. Verification will be complete by <strong>${completionDate.toLocaleDateString()}</strong>.`;
                }
            }
        }
    </script>

</body>
</html>
