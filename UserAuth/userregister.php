<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Connector Portal</title>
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
            <!-- Register Form -->
            <div id="registerForm" class="auth-form active">
                <h2>Register</h2>
                <form>
                    <div class="form-group">
                        <label for="registerFullName">Full Name:</label>
                        <input type="text" id="registerFullName" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="registerCitizenship">Citizenship Number:</label>
                        <input type="text" id="registerCitizenship" placeholder="Enter your citizenship number" required>
                    </div>

                    <div class="form-group">
                        <label for="registerEmail">Email:</label>
                        <input type="email" id="registerEmail" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="registerPhone">Phone Number:</label>
                        <input type="tel" id="registerPhone" placeholder="Enter your phone number" required>
                    </div>

                    <div class="form-group">
                        <label for="registerPassword">Password:</label>
                        <input type="password" id="registerPassword" placeholder="Enter a password" required>
                    </div>

                    <div class="form-group">
                        <label for="registerConfirmPassword">Confirm Password:</label>
                        <input type="password" id="registerConfirmPassword" placeholder="Confirm your password" required>
                    </div>

                    <div class="form-group">
                        <label>
                            <input type="checkbox" required> I agree to the terms and conditions
                        </label>
                    </div>

                    <button type="submit" class="submit-button">Register</button>
                </form>

                <p class="toggle-text">Already have an account? <a href="userlogin.php">Login here</a></p>
            </div>
        </div>
    </main>

    <footer>
        <p></p>
    </footer>

    <script>
        const registerForm = document.getElementById('registerForm');

        // Handle register form submission
        registerForm.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const fullName = document.getElementById('registerFullName').value;
            const citizenship = document.getElementById('registerCitizenship').value;
            const email = document.getElementById('registerEmail').value;
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('registerConfirmPassword').value;

            if (!fullName || !citizenship || !email || !password || !confirmPassword) {
                alert('Please fill in all fields!');
                return;
            }

            if (password !== confirmPassword) {
                alert('Passwords do not match!');
                return;
            }

            if (citizenship.length < 8) {
                alert('Citizenship number must be at least 8 characters!');
                return;
            }

            if (fullName && citizenship && email && password) {
                // Save registration data to localStorage
                const registrationData = {
                    fullName: fullName,
                    citizenship: citizenship,
                    email: email,
                    registrationDate: new Date().toISOString(),
                    status: 'pending'
                };
                
                localStorage.setItem('pendingRegistration_' + citizenship, JSON.stringify(registrationData));
                
                // Show verification pending page
                window.location.href = 'userverification-pending.php?citizenship=' + encodeURIComponent(citizenship);
            }
        });
    </script>

</body>
</html>
