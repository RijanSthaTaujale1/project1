<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connector Portal</title>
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
  <a href="location.php?category=health" style="text-decoration:none;">
      <section class="category" style="cursor:pointer;">
        <div class="category-box">
          <div class="logo-space">
            <div class="logo-placeholder">Logo</div>
          </div>
          <div class="category-content">
            <h2>Health</h2>
          </div>
        </div>
      </section>
    </a>

  <a href="location.php?category=government" style="text-decoration:none;">
      <section class="category" style="cursor:pointer;">
        <div class="category-box">
          <div class="logo-space">
            <div class="logo-placeholder">Logo</div>
          </div>
          <div class="category-content">
            <h2>Government Authorities</h2>
          </div>
        </div>
      </section>
    </a>

  <a href="location.php?category=bank" style="text-decoration:none;">
      <section class="category" style="cursor:pointer;">
        <div class="category-box">
          <div class="logo-space">
            <div class="logo-placeholder">Logo</div>
          </div>
          <div class="category-content">
            <h2>Bank</h2>
          </div>
        </div>
      </section>
    </a>
  </main>

  <footer>
    <p></p>
  </footer>

</body>
</html>
