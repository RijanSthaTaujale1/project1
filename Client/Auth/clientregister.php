<?php
session_start();

// Sample registered clients (will be database later)
$clients = [];

// Location data (will be from database later)
$locations = [
    'Bagmati' => [
        'Kathmandu' => ['Kathmandu Metropolitan City', 'Tarakeshwar', 'Budhanilkantha'],
        'Lalitpur' => ['Lalitpur Metropolitan City', 'Konjyosom', 'Godavari'],
        'Bhaktapur' => ['Bhaktapur Municipality', 'Suryabinayak', 'Changunarayan']
    ],
    'Gandaki' => [
        'Kaski' => ['Pokhara Metropolitan City', 'Madi'],
        'Syangja' => ['Waling', 'Bhadrapur']
    ],
    'Madhesh' => [
        'Morang' => ['Biratnagar Metropolitan City', 'Itahari', 'Sundarharaincha'],
        'Sunsari' => ['Inaruwa', 'Dharan', 'Itahari']
    ]
];

$registration_error = '';

// Check if registration is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'register') {
    $facility_name = htmlspecialchars($_POST['facility_name'] ?? '');
    $facility_type = htmlspecialchars($_POST['facility_type'] ?? '');
    $manager_name = htmlspecialchars($_POST['manager_name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $province = htmlspecialchars($_POST['province'] ?? '');
    $district = htmlspecialchars($_POST['district'] ?? '');
    $municipality = htmlspecialchars($_POST['municipality'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    $errors = [];

    // Validation
    if (empty($facility_name)) $errors[] = "Facility name is required";
    if (empty($facility_type)) $errors[] = "Facility type is required";
    if (empty($manager_name)) $errors[] = "Manager name is required";
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($province)) $errors[] = "Province is required";
    if (empty($district)) $errors[] = "District is required";
    if (empty($municipality)) $errors[] = "Municipality is required";
    if (empty($password)) $errors[] = "Password is required";
    if ($password !== $password_confirm) $errors[] = "Passwords do not match";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";

    // File upload validation
    if (!isset($_FILES['document']) || $_FILES['document']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = "Document/license upload is required";
    } else {
        $file = $_FILES['document'];
        $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'pdf'];
        $max_size = 5 * 1024 * 1024; // 5MB

        if ($file['size'] > $max_size) {
            $errors[] = "File size must not exceed 5MB";
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "Error uploading file. Please try again.";
        }

        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed_extensions)) {
            $errors[] = "Only JPG, PNG, and PDF files are allowed";
        }

        if (!in_array($file['type'], $allowed_types)) {
            $errors[] = "Invalid file type";
        }
    }

    // If no errors, process registration
    if (empty($errors)) {
        // Create uploads directory if it doesn't exist
        $uploads_dir = __DIR__ . '/uploads';
        if (!is_dir($uploads_dir)) {
            mkdir($uploads_dir, 0755, true);
        }

        // Generate unique filename
        $file_ext = strtolower(pathinfo($_FILES['document']['name'], PATHINFO_EXTENSION));
        $file_name = 'client_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file_ext;
        $file_path = $uploads_dir . '/' . $file_name;

        // Move uploaded file
        if (move_uploaded_file($_FILES['document']['tmp_name'], $file_path)) {
            // Store registration data in session (will be database later)
            $_SESSION['client_temp'] = [
                'facility_name' => $facility_name,
                'facility_type' => $facility_type,
                'manager_name' => $manager_name,
                'email' => $email,
                'phone' => $phone,
                'province' => $province,
                'district' => $district,
                'municipality' => $municipality,
                'password' => $password,
                'document' => $file_name,
                'status' => 'pending_verification',
                'registered_at' => date('Y-m-d H:i:s')
            ];

            // Redirect to verification pending page
            header('Location: verification-pending.php?email=' . urlencode($email));
            exit;
        } else {
            $errors[] = "Failed to upload document. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Registration - Connector Portal</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="../client.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../../index.php">Home</a>
            <a href="../../UserAuth/userlogin.php">Login</a>
            <a href="../../Header/aboutus.php">About us</a>
            <a href="../../Header/contactus.php">Contact us</a>
        </nav>
    </header>

    <main>
        <div class="auth-container">
            <h2>Facility Registration</h2>
            
            <?php if (!empty($errors)): ?>
                <div style="background-color: #ffebee; color: #c62828; padding: 12px; border-radius: 6px; margin-bottom: 20px; border-left: 4px solid #c62828;">
                    <strong>Registration Error:</strong>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data" class="auth-form active">
                <input type="hidden" name="action" value="register">

                <div class="form-group">
                    <label for="facility_name">Facility Name *</label>
                    <input type="text" id="facility_name" name="facility_name" 
                        value="<?php echo $_POST['facility_name'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="facility_type">Facility Type *</label>
                    <select id="facility_type" name="facility_type" required>
                        <option value="">-- Select Type --</option>
                        <option value="Hospital" <?php echo ($_POST['facility_type'] ?? '') === 'Hospital' ? 'selected' : ''; ?>>Hospital</option>
                        <option value="Bank" <?php echo ($_POST['facility_type'] ?? '') === 'Bank' ? 'selected' : ''; ?>>Bank</option>
                        <option value="Government" <?php echo ($_POST['facility_type'] ?? '') === 'Government' ? 'selected' : ''; ?>>Government Office</option>
                        <option value="Other" <?php echo ($_POST['facility_type'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="manager_name">Manager/Contact Name *</label>
                    <input type="text" id="manager_name" name="manager_name" 
                        value="<?php echo $_POST['manager_name'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" 
                        value="<?php echo $_POST['email'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" 
                        value="<?php echo $_POST['phone'] ?? ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="province">Province *</label>
                    <select id="province" name="province" onchange="updateDistricts()" required>
                        <option value="">-- Select Province --</option>
                        <?php foreach (array_keys($locations) as $province): ?>
                            <option value="<?php echo $province; ?>" <?php echo ($_POST['province'] ?? '') === $province ? 'selected' : ''; ?>>
                                <?php echo $province; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="district">District *</label>
                    <select id="district" name="district" onchange="updateMunicipalities()" required>
                        <option value="">-- Select District --</option>
                        <?php 
                        $selectedProvince = $_POST['province'] ?? '';
                        if (!empty($selectedProvince) && isset($locations[$selectedProvince])) {
                            foreach (array_keys($locations[$selectedProvince]) as $district) {
                                echo '<option value="' . $district . '" ' . (($_POST['district'] ?? '') === $district ? 'selected' : '') . '>' . $district . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="municipality">Municipality *</label>
                    <select id="municipality" name="municipality" required>
                        <option value="">-- Select Municipality --</option>
                        <?php 
                        $selectedProvince = $_POST['province'] ?? '';
                        $selectedDistrict = $_POST['district'] ?? '';
                        if (!empty($selectedProvince) && !empty($selectedDistrict) && 
                            isset($locations[$selectedProvince][$selectedDistrict])) {
                            foreach ($locations[$selectedProvince][$selectedDistrict] as $municipality) {
                                echo '<option value="' . $municipality . '" ' . (($_POST['municipality'] ?? '') === $municipality ? 'selected' : '') . '>' . $municipality . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required>
                    <small style="color: #999; margin-top: 4px;">Minimum 6 characters</small>
                </div>

                <div class="form-group">
                    <label for="password_confirm">Confirm Password *</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="color: #444; font-weight: bold; margin-bottom: 8px; display: block;">
                        Facility Document/License *
                    </label>
                    <label class="file-input-label" for="document">
                        <span>📄 Click to upload or drag and drop</span>
                        <small style="font-size: 0.85rem; opacity: 0.8;">JPG, PNG, or PDF (Max 5MB)</small>
                    </label>
                    <input type="file" id="document" name="document" accept=".jpg,.jpeg,.png,.pdf" required>
                    <div id="file-preview" class="file-preview"></div>
                </div>

                <button type="submit" class="submit-button">Submit for Approval</button>

                <p class="toggle-text">
                    Already registered? <a href="../../UserAuth/userlogin.php">Login here</a>
                </p>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Connector. All rights reserved.</p>
    </footer>

    <script>
        // File input handling
        const fileInput = document.getElementById('document');
        const fileLabel = document.querySelector('.file-input-label');
        const filePreview = document.getElementById('file-preview');

        fileLabel.addEventListener('click', () => fileInput.click());

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                const file = this.files[0];
                displayFilePreview(file);
            }
        });

        fileLabel.addEventListener('dragover', (e) => {
            e.preventDefault();
            fileLabel.style.backgroundColor = '#e0ecf8';
        });

        fileLabel.addEventListener('dragleave', () => {
            fileLabel.style.backgroundColor = '#f0f8ff';
        });

        fileLabel.addEventListener('drop', (e) => {
            e.preventDefault();
            fileLabel.style.backgroundColor = '#f0f8ff';
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                displayFilePreview(files[0]);
            }
        });

        function displayFilePreview(file) {
            filePreview.innerHTML = '';

            const allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
            const maxSize = 5 * 1024 * 1024;

            if (!allowedTypes.includes(file.type)) {
                filePreview.innerHTML = '<p style="color: #e74c3c;">Invalid file type. Only JPG, PNG, and PDF allowed.</p>';
                fileInput.value = '';
                return;
            }

            if (file.size > maxSize) {
                filePreview.innerHTML = '<p style="color: #e74c3c;">File too large. Maximum 5MB allowed.</p>';
                fileInput.value = '';
                return;
            }

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    filePreview.innerHTML = `
                        <img src="${e.target.result}" alt="Preview">
                        <p><strong>${file.name}</strong></p>
                        <p>${(file.size / 1024).toFixed(2)} KB</p>
                        <button type="button" class="remove-btn" onclick="removeFile()">Remove</button>
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                filePreview.innerHTML = `
                    <p style="font-size: 2rem; margin: 10px 0;">📄</p>
                    <p><strong>${file.name}</strong></p>
                    <p>${(file.size / 1024).toFixed(2)} KB</p>
                    <button type="button" class="remove-btn" onclick="removeFile()">Remove</button>
                `;
            }
        }

        function removeFile() {
            fileInput.value = '';
            filePreview.innerHTML = '';
        }

        // Location dropdown functions
        const locationsData = <?php echo json_encode($locations); ?>;

        function updateDistricts() {
            const province = document.getElementById('province').value;
            const districtSelect = document.getElementById('district');
            const municipalitySelect = document.getElementById('municipality');
            
            districtSelect.innerHTML = '<option value="">-- Select District --</option>';
            municipalitySelect.innerHTML = '<option value="">-- Select Municipality --</option>';
            
            if (province && locationsData[province]) {
                Object.keys(locationsData[province]).forEach(district => {
                    const option = document.createElement('option');
                    option.value = district;
                    option.textContent = district;
                    districtSelect.appendChild(option);
                });
            }
        }

        function updateMunicipalities() {
            const province = document.getElementById('province').value;
            const district = document.getElementById('district').value;
            const municipalitySelect = document.getElementById('municipality');
            
            municipalitySelect.innerHTML = '<option value="">-- Select Municipality --</option>';
            
            if (province && district && locationsData[province] && locationsData[province][district]) {
                locationsData[province][district].forEach(municipality => {
                    const option = document.createElement('option');
                    option.value = municipality;
                    option.textContent = municipality;
                    municipalitySelect.appendChild(option);
                });
            }
        }
    </script>
</body>
</html>
