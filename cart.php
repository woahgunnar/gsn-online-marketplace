<?php
session_start();

require_once __DIR__ . "/backend/db.php";

// if the user isn't logged in, take them to the login page
if (!isset($_SESSION["user_id"])) {
  header("Location: login.php");
  exit();
}

$sql = "SELECT products.product_id, products.name, products.price, products.image_url, cart_items.quantity
        FROM cart_items
        JOIN products ON cart_items.product_id = products.product_id
        WHERE cart_items.user_id = :user_id";

$stmt = $pdo->prepare($sql);
$stmt->execute(["user_id" => $_SESSION["user_id"]]);

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

// total cost calculation
$total = 0;
foreach ($items as $item) {
  $total += $item["price"] * $item["quantity"];
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="author" content="Gunnar Ashworth" />
  <meta name="description" content="shopping cart page" />
  <title>Olde-Catalog - Cart</title>

  <link rel="stylesheet" href="css/global.css" />
  <link rel="stylesheet" href="css/header-footer.css" />
  <link rel="stylesheet" href="css/main.css" />
  <link rel="stylesheet" href="css/cart.css" />
  <script src="js/sessionExpiration.js"></script>
</head>

<body>
  <!-- HEADER AND NAVIGATION -->
  <header>
    <div class="header-content">
      <div class="logo-window">
        <h1>
          <a href="index.html"><img src="images/logo.webp" width="300" height="150" alt="logo" /></a>
        </h1>
      </div>

      <!-- navigation menu -->
      <nav aria-label="Main navigation">
        <a href="login.php">Sign in</a>
        <a href="index.html">Browse</a>
        <a href="messages.php">Messages</a>
        <a href="profile.php">Profile</a>
        <a href="cart.php" aria-current="page">Cart</a>
      </nav>
    </div>
  </header>

  <!-- MAIN CONTENT -->
  <main class="wooden-frame">
    <div class="parchment-panel">
      <img src="images/iron-rivet.webp" class="nail-left" alt="nail" />
      <img src="images/iron-rivet.webp" class="nail-right" alt="nail" />

      <!-- cart heading -->
      <div class="cart-heading">
        <h2>Your Shopping Cart</h2>
        <h3><em>Review the goods in your wagon before checking out.</em></h3>
      </div>

      <!-- CART LAYOUT -->
      <div class="cart-layout">
        <section class="cart-items">
          <h3>Items in your cart:</h3>

          <!-- comprehensive item list -->
          <ul class="cart-list">
            <!-- individual cart items -->
            <?php if (empty($items)): ?>
              <li>Your cart is empty.</li>

            <?php else: ?>
              <?php foreach ($items as $item): ?>
                <li class="cart-item">
                  <img src="<?php echo htmlspecialchars($item['image_url']); ?>"
                    alt="<?php echo htmlspecialchars($item['name']); ?>" />
                  <div class="item-details">
                    <h4>
                      <?= htmlspecialchars($item["name"]) ?>
                    </h4>
                    <p>
                      <?= htmlspecialchars($item["price"]) ?>
                    </p>
                    <p>Quantity:
                      <?= htmlspecialchars($item["quantity"]) ?>
                    </p>
                  </div>

                  <form action="backend/cart-handler.php" method="post">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars($item["product_id"]) ?>">
                    <button type="submit" class="remove-item leather-button">Remove</button>
                  </form>
                </li>
              <?php endforeach; ?>

            <?php endif; ?>
          </ul>
        </section>

        <!-- order summary -->
        <section class="order-summary">
          <h3>Order Summary</h3>

          <div class="summary-details">
            <strong>Total</strong>
            <strong>$<?= number_format($total, 2) ?></strong>
          </div>

          <form action="backend/cart-handler.php" method="post"
            onsubmit="return confirm('This will simulate a checkout. No purchase or payment will occur.');">

            <input type="hidden" name="action" value="checkout">

            <button type="submit" class="leather-button">
              Proceed to Checkout
            </button>
          </form>
        </section>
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