<?php
// Universal Complaint/Feedback System
// Parameters: facility_id, facility_name, facility_type (hospital, bank, government, etc.)
// Note: Database storage will be added later

// Get parameters from URL
$facility_id = isset($_GET['facility_id']) ? intval($_GET['facility_id']) : 0;
$facility_name = isset($_GET['facility_name']) ? htmlspecialchars($_GET['facility_name']) : 'Facility';
$facility_type = isset($_GET['facility_type']) ? htmlspecialchars($_GET['facility_type']) : 'Bank';
$is_open = isset($_GET['is_open']) ? $_GET['is_open'] == '1' : true;
$province = isset($_GET['province']) ? htmlspecialchars($_GET['province']) : '';
$district = isset($_GET['district']) ? htmlspecialchars($_GET['district']) : '';
$municipality = isset($_GET['municipality']) ? htmlspecialchars($_GET['municipality']) : '';

$success_message = '';
$error_message = '';
$uploaded_files = [];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = isset($_POST['name']) ? htmlspecialchars(trim($_POST['name'])) : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email'])) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars(trim($_POST['phone'])) : '';
    $complaint_type = isset($_POST['complaint_type']) ? htmlspecialchars($_POST['complaint_type']) : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message'])) : '';

    // Validation
    if (empty($name) || empty($email) || empty($complaint_type) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        // Handle file uploads
        if (isset($_FILES['attachments'])) {
            $uploads_dir = '../../uploads/complaints/';
            if (!file_exists($uploads_dir)) {
                mkdir($uploads_dir, 0755, true);
            }

            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'text/plain'];
            $max_file_size = 5 * 1024 * 1024; // 5MB

            foreach ($_FILES['attachments']['tmp_name'] as $key => $tmp_file) {
                if ($_FILES['attachments']['error'][$key] == UPLOAD_ERR_OK) {
                    $file_type = mime_content_type($tmp_file);
                    $file_size = $_FILES['attachments']['size'][$key];

                    if (!in_array($file_type, $allowed_types)) {
                        $error_message = 'Invalid file type. Allowed: JPG, PNG, GIF, PDF, TXT';
                        break;
                    }

                    if ($file_size > $max_file_size) {
                        $error_message = 'File size exceeds 5MB limit.';
                        break;
                    }

                    $original_filename = $_FILES['attachments']['name'][$key];
                    $file_extension = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $unique_filename = time() . '_' . uniqid() . '.' . $file_extension;
                    $destination = $uploads_dir . $unique_filename;

                    if (move_uploaded_file($tmp_file, $destination)) {
                        $uploaded_files[] = $unique_filename;
                    }
                }
            }
        }

        if (empty($error_message)) {
            // Here you would store the complaint in database
            // For now, we'll just show success
            $success_message = 'Your complaint has been submitted successfully! Ticket ID: #' . strtoupper(uniqid('COMP-'));
            
            // Clear form data
            $name = $email = $phone = $complaint_type = $message = '';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($facility_name); ?> - Complaint</title>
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
            <a href="staff.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>">👥 Staff</a>
            <a href="complaint.php?facility_id=<?php echo $facility_id; ?>&facility_name=<?php echo urlencode($facility_name); ?>&facility_type=<?php echo $facility_type; ?>&is_open=<?php echo $is_open ? '1' : '0'; ?>&province=<?php echo urlencode($province); ?>&district=<?php echo urlencode($district); ?>&municipality=<?php echo urlencode($municipality); ?>" class="active">💬 Complaint</a>
        </div>

        <!-- Complaint Container -->
        <div class="complaint-container">
            <h2 style="margin-bottom: 20px; color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Submit a Complaint or Feedback</h2>

            <?php if (!empty($success_message)): ?>
                <div class="success-message">
                    <span>✓</span> <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <span>✗</span> <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <!-- Personal Information -->
                <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #ecf0f1;">
                    <h3 style="margin-bottom: 15px; color: #2c3e50; font-size: 16px;">Your Information</h3>
                    
                    <div class="form-group">
                        <label for="name">Full Name *</label>
                        <input type="text" id="name" name="name" required placeholder="Enter your full name" value="<?php echo isset($name) ? $name : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required placeholder="Enter your email" value="<?php echo isset($email) ? $email : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number (Optional)</label>
                        <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" value="<?php echo isset($phone) ? $phone : ''; ?>">
                    </div>
                </div>

                <!-- Complaint Details -->
                <div style="margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #ecf0f1;">
                    <h3 style="margin-bottom: 15px; color: #2c3e50; font-size: 16px;">Complaint Details</h3>

                    <div class="form-group">
                        <label>Complaint Type *</label>
                        <div class="complaint-type-selector">
                            <button type="button" class="complaint-type-btn active" data-type="service">
                                📋 Service Quality
                            </button>
                            <button type="button" class="complaint-type-btn" data-type="staff">
                                👤 Staff Behavior
                            </button>
                            <button type="button" class="complaint-type-btn" data-type="facility">
                                🏢 Facility Issue
                            </button>
                            <button type="button" class="complaint-type-btn" data-type="other">
                                📝 Other
                            </button>
                        </div>
                        <input type="hidden" id="complaint_type" name="complaint_type" value="service" required>
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" required placeholder="Please describe your complaint or feedback in detail..."></textarea>
                    </div>
                </div>

                <!-- Attachments -->
                <div style="margin-bottom: 30px;">
                    <h3 style="margin-bottom: 15px; color: #2c3e50; font-size: 16px;">Attachments (Optional)</h3>
                    <p style="margin-bottom: 15px; color: #7f8c8d; font-size: 14px;">
                        Upload photos, notes, or documents to support your complaint. Max 5MB per file. Supported: JPG, PNG, GIF, PDF, TXT
                    </p>
                    
                    <div class="file-input-wrapper">
                        <label class="file-input-label" for="attachments">
                            <span>📸 Click to upload or drag and drop</span>
                            <span style="font-size: 12px; color: #7f8c8d;">Photos, Notes, or Documents</span>
                        </label>
                        <input type="file" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf,.txt">
                    </div>
                    <div class="file-preview" id="filePreview"></div>
                </div>

                <!-- Submit Button -->
                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="submit-btn">📤 Submit Complaint</button>
                    <button type="reset" class="back-btn">🔄 Clear Form</button>
                </div>
            </form>

            <!-- Information Section -->
            <div style="background-color: #ecf0f1; padding: 20px; border-radius: 6px; margin-top: 30px;">
                <h3 style="margin-bottom: 15px; color: #2c3e50;">ℹ️ Complaint Process</h3>
                <ul style="line-height: 1.8; color: #555;">
                    <li><strong>Submission:</strong> Your complaint will be assigned a unique ticket ID for tracking.</li>
                    <li><strong>Review:</strong> Our management team will review your complaint within 24-48 hours.</li>
                    <li><strong>Response:</strong> We'll contact you via email or phone with an update.</li>
                    <li><strong>Resolution:</strong> We're committed to resolving your issue promptly and professionally.</li>
                    <li><strong>Confidentiality:</strong> Your personal information will be kept confidential and secure.</li>
                </ul>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Connector Portal. All rights reserved.</p>
    </footer>

    <script>
        // Complaint type selector
        const complaintTypeButtons = document.querySelectorAll('.complaint-type-btn');
        const complaintTypeInput = document.getElementById('complaint_type');

        complaintTypeButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                complaintTypeButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                complaintTypeInput.value = this.dataset.type;
            });
        });

        // File upload handling
        const fileInput = document.getElementById('attachments');
        const filePreview = document.getElementById('filePreview');
        let files = [];

        fileInput.addEventListener('change', function(e) {
            files = Array.from(e.target.files);
            updateFilePreview();
        });

        // Drag and drop
        const fileLabel = document.querySelector('.file-input-label');
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileLabel.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileLabel.addEventListener(eventName, () => {
                fileLabel.style.backgroundColor = '#d6eef8';
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileLabel.addEventListener(eventName, () => {
                fileLabel.style.backgroundColor = '#ecf6ff';
            });
        });

        fileLabel.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const droppedFiles = dt.files;
            fileInput.files = droppedFiles;
            files = Array.from(droppedFiles);
            updateFilePreview();
        });

        function updateFilePreview() {
            filePreview.innerHTML = '';
            files.forEach((file, index) => {
                const isImage = file.type.startsWith('image/');
                const preview = document.createElement('div');
                preview.className = 'file-preview-item';

                if (isImage) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.innerHTML = '<span style="text-align: center; color: #666;">📄<br>' + file.name.substring(0, 15) + '</span>';
                }

                const removeBtn = document.createElement('button');
                removeBtn.className = 'remove-btn';
                removeBtn.innerHTML = '×';
                removeBtn.type = 'button';
                removeBtn.onclick = function(e) {
                    e.preventDefault();
                    files.splice(index, 1);
                    updateFilePreview();
                };

                preview.appendChild(removeBtn);
                filePreview.appendChild(preview);
            });
        }

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const message = document.getElementById('message').value.trim();

            if (!name || !email || !message) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    </script>
</body>
</html>
