<?php
// Get the category from the URL parameter
$category = isset($_GET['category']) ? $_GET['category'] : null;

// Map category to display name
$categoryNames = [
    'health' => 'Health (Hospitals)',
    'government' => 'Government Authorities',
    'bank' => 'Bank'
];

$categoryDisplay = isset($categoryNames[$category]) ? $categoryNames[$category] : 'Unknown Category';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locations - Connector Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="UserAuth/userlogin.php">Login</a>
            <a href="Header/userprofile.php">Profile</a>
            <a href="Header/aboutus.php">About us</a>
            <a href="Header/contactus.php">Contact us</a>
        </nav>
    </header>

    <main>
        <!-- Quick direct links to category PHP pages (useful if user lands here directly) -->
        <div style="display:flex; gap:12px; margin-bottom:16px; flex-wrap:wrap;">
            <a href="Categories/hospitals.php" style="flex:1; min-width:160px; text-decoration:none; background:#f5f5f5; padding:12px; border-radius:8px; color:inherit; display:inline-block; text-align:center;">Health (Hospitals)</a>
            <a href="Categories/government.php" style="flex:1; min-width:160px; text-decoration:none; background:#f5f5f5; padding:12px; border-radius:8px; color:inherit; display:inline-block; text-align:center;">Government Authorities</a>
            <a href="Categories/banks.php" style="flex:1; min-width:160px; text-decoration:none; background:#f5f5f5; padding:12px; border-radius:8px; color:inherit; display:inline-block; text-align:center;">Bank</a>
        </div>

        <section class="location-form">
            <h2>Select Location for <?php echo htmlspecialchars($categoryDisplay); ?></h2>
            
            <div class="form-group">
                <label for="province">Province:</label>
                <select id="province">
                    <option value="">Select Province</option>
                    <option value="kathmandu">Kathmandu</option>
                    <option value="lalitpur">Lalitpur</option>
                    <option value="bhaktapur">Bhaktapur</option>
                    <option value="biratnagar">Biratnagar</option>
                    <option value="pokhara">Pokhara</option>
                </select>
            </div>

            <div class="form-group">
                <label for="district">District:</label>
                <select id="district">
                    <option value="">Select District</option>
                </select>
            </div>

            <div class="form-group">
                <label for="municipality">Municipality:</label>
                <select id="municipality">
                    <option value="">Select Municipality</option>
                </select>
            </div>

            <button id="nextBtn" class="next-button">Next</button>
        </section>
    </main>

    <footer>
        <p></p>
    </footer>

    <script>
        // District and Municipality data
        const locationData = {
            kathmandu: {
                districts: ["Kathmandu", "Bhaktapur", "Lalitpur"],
                kathmandu: ["Kathmandu Metropolitan", "Kirtipur", "Tokha"],
                bhaktapur: ["Bhaktapur Metropolitan", "Changunarayan"],
                lalitpur: ["Lalitpur Metropolitan", "Godawari"]
            },
            biratnagar: {
                districts: ["Morang", "Sunsari"],
                morang: ["Biratnagar Metropolitan", "Ilam"],
                sunsari: ["Dharan", "Itahari"]
            },
            pokhara: {
                districts: ["Kaski", "Parbat"],
                kaski: ["Pokhara Metropolitan", "Kaski"],
                parbat: ["Kusma", "Parbat"]
            }
        };

        const provinceSelect = document.getElementById('province');
        const districtSelect = document.getElementById('district');
        const municipalitySelect = document.getElementById('municipality');
        const nextBtn = document.getElementById('nextBtn');

        // Update districts when province changes
        provinceSelect.addEventListener('change', function() {
            districtSelect.innerHTML = '<option value="">Select District</option>';
            municipalitySelect.innerHTML = '<option value="">Select Municipality</option>';
            
            if (this.value && locationData[this.value]) {
                locationData[this.value].districts.forEach(district => {
                    const option = document.createElement('option');
                    option.value = district.toLowerCase();
                    option.textContent = district;
                    districtSelect.appendChild(option);
                });
            }
        });

        // Update municipalities when district changes
        districtSelect.addEventListener('change', function() {
            municipalitySelect.innerHTML = '<option value="">Select Municipality</option>';
            
            const province = provinceSelect.value;
            const district = this.value;
            
            if (province && district && locationData[province][district]) {
                locationData[province][district].forEach(municipality => {
                    const option = document.createElement('option');
                    option.value = municipality.toLowerCase();
                    option.textContent = municipality;
                    municipalitySelect.appendChild(option);
                });
            }
        });

        // Next button functionality
        nextBtn.addEventListener('click', function() {
            const province = provinceSelect.value;
            const district = districtSelect.value;
            const municipality = municipalitySelect.value;
            const urlParams = new URLSearchParams(window.location.search);
            const category = urlParams.get('category');

            if (!province || !district || !municipality) {
                alert('Please select all fields');
                return;
            }

            // Redirect based on category
            if (category === 'health') {
                window.location.href = `Categories/hospitals.php?province=${province}&district=${district}&municipality=${municipality}`;
            } else if (category === 'government') {
                window.location.href = `Categories/government.php?province=${province}&district=${district}&municipality=${municipality}`;
            } else if (category === 'bank') {
                window.location.href = `Categories/banks.php?province=${province}&district=${district}&municipality=${municipality}`;
            } else {
                alert('Unknown category');
            }
        });
    </script>

</body>
</html>
