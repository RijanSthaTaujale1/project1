<?php
// Sample bank data - Can be replaced with database queries later
$banks = [
    ['id' => 1, 'name' => 'Bank A', 'logo' => 'A', 'location' => 'Kathmandu', 'branches' => 45, 'is_open' => true],
    ['id' => 2, 'name' => 'Bank B', 'logo' => 'B', 'location' => 'Lalitpur', 'branches' => 32, 'is_open' => true],
    ['id' => 3, 'name' => 'Bank C', 'logo' => 'C', 'location' => 'Bhaktapur', 'branches' => 28, 'is_open' => false],
    ['id' => 4, 'name' => 'Bank D', 'logo' => 'D', 'location' => 'Kathmandu', 'branches' => 67, 'is_open' => true],
    ['id' => 5, 'name' => 'Bank E', 'logo' => 'E', 'location' => 'Pokhara', 'branches' => 35, 'is_open' => true],
    ['id' => 6, 'name' => 'Bank F', 'logo' => 'F', 'location' => 'Biratnagar', 'branches' => 22, 'is_open' => false],
];

// Search functionality
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';
$filteredBanks = $banks;

if (!empty($searchTerm)) {
    $filteredBanks = array_filter($banks, function($bank) use ($searchTerm) {
        return stripos($bank['name'], $searchTerm) !== false || 
               stripos($bank['location'], $searchTerm) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banks - Connector Portal</title>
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
            <div class="logo-box">🏦</div>
            <h1>Banks</h1>
        </header>

        <main>
            <form method="GET" style="display: flex; gap: 8px; margin-bottom: 24px; align-items: center;">
                <input type="text" name="search" placeholder="Search banks..." style="flex:1; padding: 8px 12px; border-radius: 6px; border: 1px solid #bbb; font-size: 1rem;" value="<?php echo htmlspecialchars($searchTerm); ?>">
                <button type="submit" style="padding: 8px 18px; border-radius: 6px; border: none; background: #4a90e2; color: #fff; font-size: 1rem; cursor: pointer;">Search</button>
            </form>

            <?php if (empty($filteredBanks)): ?>
                <p style="text-align: center; color: #999; padding: 20px;">No banks found matching "<?php echo htmlspecialchars($searchTerm); ?>"</p>
            <?php else: ?>
                <?php foreach ($filteredBanks as $bank): ?>
                    <a href="Services/detail.php?facility_id=<?php echo $bank['id']; ?>&facility_name=<?php echo urlencode($bank['name']); ?>&facility_type=bank&is_open=<?php echo $bank['is_open'] ? '1' : '0'; ?>&province=<?php echo urlencode($_GET['province'] ?? ''); ?>&district=<?php echo urlencode($_GET['district'] ?? ''); ?>&municipality=<?php echo urlencode($_GET['municipality'] ?? ''); ?>" style="text-decoration: none; color: inherit;">
                        <section class="hospital" style="cursor: pointer; transition: all 0.3s; border-radius: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px; width: 100%;">
                                <div class="logo-box"><?php echo htmlspecialchars($bank['logo']); ?></div>
                                <div style="flex: 1;">
                                    <h2><?php echo htmlspecialchars($bank['name']); ?></h2>
                                    <p style="margin: 4px 0 0 0; color: #999; font-size: 0.9rem;">📍 <?php echo htmlspecialchars($bank['location']); ?> | 🏢 <?php echo htmlspecialchars($bank['branches']); ?> branches</p>
                                </div>
                                <div style="width: 20px; height: 20px; border-radius: 50%; background-color: <?php echo $bank['is_open'] ? '#27ae60' : '#e74c3c'; ?>; flex-shrink: 0;"></div>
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
