<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Connector Portal</title>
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
        <div class="contact-container">
            <div class="contact-card">
                <h2>Contact Us</h2>
                <p class="contact-intro">We'd love to hear from you! Have a question or feedback? Please fill out the form below and we'll get back to you as soon as possible.</p>

                <form id="contactForm" class="contact-form">
                    <div class="form-group">
                        <label for="contactName">Full Name:</label>
                        <input type="text" id="contactName" placeholder="Enter your full name" required>
                    </div>

                    <div class="form-group">
                        <label for="contactEmail">Email:</label>
                        <input type="email" id="contactEmail" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="contactPhone">Phone Number:</label>
                        <input type="tel" id="contactPhone" placeholder="Enter your phone number">
                    </div>

                    <div class="form-group">
                        <label for="contactSubject">Subject:</label>
                        <input type="text" id="contactSubject" placeholder="Enter subject" required>
                    </div>

                    <div class="form-group">
                        <label for="contactMessage">Message:</label>
                        <textarea id="contactMessage" placeholder="Enter your message" rows="6" required></textarea>
                    </div>

                    <button type="submit" class="submit-button">Send Message</button>
                </form>
            </div>

            <div class="contact-info-card">
                <h3>Get in Touch</h3>
                
                <div class="contact-info-item">
                    <h4>Email</h4>
                    <p><a href="mailto:support@connectorportal.com">support@connectorportal.com</a></p>
                </div>

                <div class="contact-info-item">
                    <h4>Phone</h4>
                    <p><a href="tel:+977-1-4123456">+977-1-4123456</a></p>
                </div>

                <div class="contact-info-item">
                    <h4>Address</h4>
                    <p>Connector Portal<br>Kathmandu, Nepal</p>
                </div>

                <div class="contact-info-item">
                    <h4>Business Hours</h4>
                    <p>Monday - Friday: 9:00 AM - 5:00 PM<br>Saturday - Sunday: Closed</p>
                </div>

                <div class="contact-info-item">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="#" class="social-link">Facebook</a>
                        <a href="#" class="social-link">Twitter</a>
                        <a href="#" class="social-link">LinkedIn</a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p></p>
    </footer>

    <script>
        const contactForm = document.getElementById('contactForm');

        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const name = document.getElementById('contactName').value;
            const email = document.getElementById('contactEmail').value;
            const phone = document.getElementById('contactPhone').value;
            const subject = document.getElementById('contactSubject').value;
            const message = document.getElementById('contactMessage').value;

            if (!name || !email || !subject || !message) {
                alert('Please fill in all required fields!');
                return;
            }

            // Store message in localStorage (for demo purposes)
            const contactData = {
                name: name,
                email: email,
                phone: phone,
                subject: subject,
                message: message,
                timestamp: new Date().toISOString()
            };

            // Get existing messages
            let messages = JSON.parse(localStorage.getItem('contactMessages')) || [];
            messages.push(contactData);
            localStorage.setItem('contactMessages', JSON.stringify(messages));

            alert('Thank you! Your message has been sent. We will get back to you soon.');
            contactForm.reset();
        });
    </script>

</body>
</html>
