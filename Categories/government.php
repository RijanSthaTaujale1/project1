<?php
// Sample government data - Can be replaced with database queries later
$authorities = [
    ['id' => 1, 'name' => 'Authority A', 'logo' => 'A', 'location' => 'Kathmandu', 'department' => 'Immigration', 'is_open' => true],
    ['id' => 2, 'name' => 'Authority B', 'logo' => 'B', 'location' => 'Lalitpur', 'department' => 'Tax Office', 'is_open' => true],
    ['id' => 3, 'name' => 'Authority C', 'logo' => 'C', 'location' => 'Bhaktapur', 'department' => 'Land Registry', 'is_open' => false],
    ['id' => 4, 'name' => 'Authority D', 'logo' => 'D', 'location' => 'Kathmandu', 'department' => 'Police', 'is_open' => true],
    ['id' => 5, 'name' => 'Authority E', 'logo' => 'E', 'location' => 'Pokhara', 'department' => 'Municipal Office', 'is_open' => true],
    ['id' => 6, 'name' => 'Authority F', 'logo' => 'F', 'location' => 'Biratnagar', 'department' => 'District Office', 'is_open' => false],
];

// Search functionality
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$filteredAuthorities = $authorities;

if (!empty($searchTerm)) {
    $filteredAuthorities = array_filter($authorities, function($authority) use ($searchTerm) {
        return stripos($authority['name'], $searchTerm) !== false || 
               stripos($authority['location'], $searchTerm) !== false ||
               stripos($authority['department'], $searchTerm) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government Authorities - Connector Portal</title>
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
            <div class="logo-box">🏛️</div>
            <h1>Government Authorities</h1>
        </header>

        <main>
            <form method="GET" style="display: flex; gap: 8px; margin-bottom: 24px; align-items: center;">
                <input type="text" name="search" placeholder="Search authorities..." style="flex:1; padding: 8px 12px; border-radius: 6px; border: 1px solid #bbb; font-size: 1rem;" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" style="padding: 8px 18px; border-radius: 6px; border: none; background: #4a90e2; color: #fff; font-size: 1rem; cursor: pointer;">Search</button>
            </form>

            <?php if (empty($filteredAuthorities)): ?>
                <p style="text-align: center; color: #999; padding: 20px;">No authorities found matching "<?php echo htmlspecialchars($searchTerm); ?>"</p>
            <?php else: ?>
                <?php foreach ($filteredAuthorities as $authority): ?>
                    <a href="Services/detail.php?facility_id=<?php echo $authority['id']; ?>&facility_name=<?php echo urlencode($authority['name']); ?>&facility_type=government&is_open=<?php echo $authority['is_open'] ? '1' : '0'; ?>&province=<?php echo urlencode($_GET['province'] ?? ''); ?>&district=<?php echo urlencode($_GET['district'] ?? ''); ?>&municipality=<?php echo urlencode($_GET['municipality'] ?? ''); ?>" style="text-decoration: none; color: inherit;">
                        <section class="hospital" style="cursor: pointer; transition: all 0.3s; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                                <div class="logo-box"><?php echo htmlspecialchars($authority['logo']); ?></div>
                                <div style="flex: 1;">
                                    <h2><?php echo htmlspecialchars($authority['name']); ?></h2>
                                    <p style="margin: 4px 0 0 0; color: #999; font-size: 0.9rem;">📍 <?php echo htmlspecialchars($authority['location']); ?> | 🏢 <?php echo htmlspecialchars($authority['department']); ?></p>
                                </div>
                                <div style="width: 20px; height: 20px; border-radius: 50%; background-color: <?php echo $authority['is_open'] ? '#27ae60' : '#e74c3c'; ?>; flex-shrink: 0;"></div>
                            </div>
                        </section>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
    </div>

    <footer>
        <p></p>
    </footer>

</body>
</html>
