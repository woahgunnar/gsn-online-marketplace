<?php
// if the user isn't logged in, take them to the login page
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="author" content="Gunnar Ashworth" />
    <meta name="description" content="profile page for the user" />
    <title>Olde-Catalog - Messages</title>

    <link rel="stylesheet" href="css/global.css" />
    <link rel="stylesheet" href="css/header-footer.css" />
    <link rel="stylesheet" href="css/main.css" />
    <link rel="stylesheet" href="css/messages.css" />
    <script src="js/sessionExpiration.js"></script>
    
  </head>

  <body>
    <!-- HEADER AND NAVIGATION -->
    <header>
      <div class="header-content">
        <div class="logo-window">
          <h1>
            <a href="index.html"
              ><img src="images/logo.webp" width="300" height="150" alt="logo"
            /></a>
          </h1>
        </div>

        <!-- navigation menu -->
        <nav aria-label="Main navigation">
          <a href="login.php">Sign in</a>
          <a href="index.html">Browse</a>
          <a href="messages.php" aria-current="page">Messages</a>
          <a href="profile.php">Profile</a>
          <a href="cart.php">Cart</a>
        </nav>
      </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="wooden-frame">
      <div class="parchment-panel">
        <img src="images/iron-rivet.webp" class="nail-left" alt="nail" />
        <img src="images/iron-rivet.webp" class="nail-right" alt="nail" />

        <!-- placeholder text -->
        <div class="placeholder">
          <h1>Nothing to see here...</h1>
        </div>
      </div>
    </main>

    <!-- FOOTER -->
    <footer>
      <div class="footer-content">
        <p>&copy; 2026 Olde-Catalog</p>
        <a href="support.html">Help & Support</a>
      </div>
    </footer>
  </body>
</html>
