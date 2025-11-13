<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Connector Portal</title>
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
        <div class="auth-container">
            <!-- Mode Toggle Buttons -->
            <div style="display: flex; gap: 10px; margin-bottom: 20px; justify-content: center;">
                <button id="userModeBtn" class="mode-btn active" onclick="switchMode('user')">👤 User Login</button>
                <button id="clientModeBtn" class="mode-btn" onclick="switchMode('client')">🏢 Client Login</button>
            </div>

            <!-- User Login Form -->
            <div id="userLoginForm" class="auth-form active">
                <h2>User Login</h2>
                <form>
                    <div class="form-group">
                        <label for="loginEmail">Email:</label>
                        <input type="email" id="loginEmail" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="loginPassword">Password:</label>
                        <input type="password" id="loginPassword" placeholder="Enter your password" required>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox"> Remember me
                        </label>
                    </div>

                    <button type="submit" class="submit-button">Login</button>
                </form>

                <p class="toggle-text">Don't have an account? <a href="userregister.php">Register here</a></p>
                <p class="forgot-password"><a href="#">Forgot password?</a></p>
            </div>

            <!-- Client Login Form -->
            <div id="clientLoginForm" class="auth-form">
                <h2>Client/Facility Login</h2>
                <form>
                    <div class="form-group">
                        <label for="clientEmail">Email:</label>
                        <input type="email" id="clientEmail" placeholder="Enter your facility email" required>
                    </div>

                    <div class="form-group">
                        <label for="clientPassword">Password:</label>
                        <input type="password" id="clientPassword" placeholder="Enter your password" required>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox"> Remember me
                        </label>
                    </div>

                    <button type="submit" class="submit-button">Login to Dashboard</button>
                </form>

                <p class="toggle-text">Don't have a facility account? <a href="../Client/Auth/clientregister.php">Register here</a></p>
                <p class="forgot-password"><a href="#">Forgot password?</a></p>
            </div>
        </div>
    </main>

    <footer>
        <p></p>
    </footer>

    <script>
        function switchMode(mode) {
            const userForm = document.getElementById('userLoginForm');
            const clientForm = document.getElementById('clientLoginForm');
            const userBtn = document.getElementById('userModeBtn');
            const clientBtn = document.getElementById('clientModeBtn');

            if (mode === 'user') {
                userForm.classList.add('active');
                clientForm.classList.remove('active');
                userBtn.classList.add('active');
                clientBtn.classList.remove('active');
            } else {
                userForm.classList.remove('active');
                clientForm.classList.add('active');
                userBtn.classList.remove('active');
                clientBtn.classList.add('active');
            }
        }

        // User login form submission
        document.getElementById('userLoginForm').querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (email && password) {
                alert('User login successful! Welcome ' + email);
                window.location.href = '../index.php';
            }
        });

        // Client login form submission
        document.getElementById('clientLoginForm').querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('clientEmail').value;
            const password = document.getElementById('clientPassword').value;
            
            if (email && password) {
                alert('Client login successful! Welcome ' + email);
                window.location.href = '../Client/Dashboard/index.php';
            }
        });
    </script>

</body>
</html>
