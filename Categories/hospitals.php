<?php
// Sample hospital data - Can be replaced with database queries later
$hospitals = [
    ['id' => 1, 'name' => 'Hospital A', 'logo' => 'A', 'location' => 'Kathmandu', 'beds' => 150, 'is_open' => true],
    ['id' => 2, 'name' => 'Hospital B', 'logo' => 'B', 'location' => 'Lalitpur', 'beds' => 120, 'is_open' => true],
    ['id' => 3, 'name' => 'Hospital C', 'logo' => 'C', 'location' => 'Bhaktapur', 'beds' => 100, 'is_open' => true],
    ['id' => 4, 'name' => 'Hospital D', 'logo' => 'D', 'location' => 'Kathmandu', 'beds' => 200, 'is_open' => false],
    ['id' => 5, 'name' => 'Hospital E', 'logo' => 'E', 'location' => 'Pokhara', 'beds' => 180, 'is_open' => true],
    ['id' => 6, 'name' => 'Hospital F', 'logo' => 'F', 'location' => 'Biratnagar', 'beds' => 90, 'is_open' => true],
];

// Search functionality
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$filteredHospitals = $hospitals;

if (!empty($searchTerm)) {
    $filteredHospitals = array_filter($hospitals, function($hospital) use ($searchTerm) {
        return stripos($hospital['name'], $searchTerm) !== false || 
               stripos($hospital['location'], $searchTerm) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospitals - Connector Portal</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="categories.css">
</head>
<body>
    <header>
        <h1>Connector</h1>
        <nav>
            <a href="../index.php">Home</a>
            <a href="../UserAuth/userlogin.php">Login</a>
            <a href="../Header/userprofile.php">Profile</a>
            <a href="../Header/aboutus.php">About us</a>
            <a href="../Header/contactus.php">Contact us</a>
        </nav>
    </header>

    <div class="background-box">
        <header>
            <div class="logo-box">🏥</div>
            <h1>Hospitals</h1>
        </header>

        <main>
            <form method="GET" style="display: flex; gap: 8px; margin-bottom: 24px; align-items: center;">
                <input type="text" name="search" placeholder="Search hospitals..." style="flex:1; padding: 8px 12px; border-radius: 6px; border: 1px solid #bbb; font-size: 1rem;" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" style="padding: 8px 18px; border-radius: 6px; border: none; background: #4a90e2; color: #fff; font-size: 1rem; cursor: pointer;">Search</button>
            </form>

            <?php if (empty($filteredHospitals)): ?>
                <p style="text-align: center; color: #999; padding: 20px;">No hospitals found matching "<?php echo htmlspecialchars($searchTerm); ?>"</p>
            <?php else: ?>
                <div style="background-color: #fff3cd; border-left: 4px solid #ffc107; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                    <strong style="color: #856404;">⚠️ Testing Mode</strong>
                    <p style="color: #856404; margin: 5px 0 0 0; font-size: 13px;">Only Hospital A is selectable for testing the interior layout. Other hospitals are temporarily disabled.</p>
                </div>
                <?php foreach ($filteredHospitals as $hospital): ?>
                    <?php if ($hospital['id'] === 1): ?>
                        <a href="Services/detail.php?facility_id=<?php echo $hospital['id']; ?>&facility_name=<?php echo urlencode($hospital['name']); ?>&facility_type=hospital&is_open=<?php echo $hospital['is_open'] ? '1' : '0'; ?>&province=<?php echo urlencode($_GET['province'] ?? ''); ?>&district=<?php echo urlencode($_GET['district'] ?? ''); ?>&municipality=<?php echo urlencode($_GET['municipality'] ?? ''); ?>" style="text-decoration: none; color: inherit;">
                            <section class="hospital" style="cursor: pointer; transition: all 0.3s; border-radius: 8px;">
                                <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                                    <div class="logo-box"><?php echo htmlspecialchars($hospital['logo']); ?></div>
                                    <div style="flex: 1;">
                                        <h2><?php echo htmlspecialchars($hospital['name']); ?> <span style="font-size: 12px; background-color: #27ae60; color: white; padding: 2px 8px; border-radius: 4px; margin-left: 10px;">Available for Testing</span></h2>
                                        <p style="margin: 4px 0 0 0; color: #999; font-size: 0.9rem;">📍 <?php echo htmlspecialchars($hospital['location']); ?> | 🛏️ <?php echo htmlspecialchars($hospital['beds']); ?> beds</p>
                                    </div>
                                    <div style="width: 20px; height: 20px; border-radius: 50%; background-color: <?php echo $hospital['is_open'] ? '#27ae60' : '#e74c3c'; ?>; flex-shrink: 0;"></div>
                                </div>
                            </section>
                        </a>
                    <?php else: ?>
                        <section class="hospital" style="opacity: 0.5; cursor: not-allowed; border: 2px dashed #ccc; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                                <div class="logo-box"><?php echo htmlspecialchars($hospital['logo']); ?></div>
                                <div style="flex: 1;">
                                    <h2><?php echo htmlspecialchars($hospital['name']); ?> <span style="font-size: 12px; background-color: #95a5a6; color: white; padding: 2px 8px; border-radius: 4px; margin-left: 10px;">Coming Soon</span></h2>
                                    <p style="margin: 4px 0 0 0; color: #999; font-size: 0.9rem;">📍 <?php echo htmlspecialchars($hospital['location']); ?> | 🛏️ <?php echo htmlspecialchars($hospital['beds']); ?> beds</p>
                                </div>
                                <div style="width: 20px; height: 20px; border-radius: 50%; background-color: <?php echo $hospital['is_open'] ? '#27ae60' : '#e74c3c'; ?>; flex-shrink: 0;"></div>
                            </div>
                        </section>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <p></p>
    </footer>

</body>
</html>
