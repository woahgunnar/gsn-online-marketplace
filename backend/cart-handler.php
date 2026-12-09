<?php
session_start();
require_once __DIR__ . "/db.php";

// if the user isn't logged in, take them to the login page
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

// only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

$userId = (int) $_SESSION["user_id"];
$productId = (int) ($_POST["product_id"] ?? 0);
$action = $_POST["action"] ?? "";

// because checkout doesn't require a product ID
if ($action !== "checkout" && $productId < 1) {
    http_response_code(400);
    exit("Invalid product.");
}

// action to add product to cart
if ($action === "add") {
    $sql = "INSERT INTO cart_items (user_id, product_id)
        VALUES (:user_id, :product_id)
        ON DUPLICATE KEY UPDATE quantity = 1";
}
// action to remove product from cart
elseif ($action === "remove") {

    $sql = "DELETE FROM cart_items
                WHERE user_id = :user_id AND product_id = :product_id";
}
// action to checkout
elseif ($action === "checkout") {
    // mark purchased products as sold
    $sql = "UPDATE products
            SET is_sold = 1
            WHERE product_id IN (
                SELECT product_id
                FROM cart_items
                WHERE user_id = :user_id
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(["user_id" => $userId]);

    $sql = "DELETE FROM cart_items
                WHERE user_id = :user_id";
}
// invalid action
else {
    http_response_code(400);
    exit("Invalid action.");
}

// values used by the queries
$params = [
    "user_id" => $userId,
];
// product id is only needed for add/remove actions, not checkout
if ($action !== "checkout") {
    $params["product_id"] = $productId;
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

} catch (PDOException $e) {
    exit("Unable to update cart.");
}

// return to the cart page depending on action
if ($action === "checkout") {
    header("Location: ../cart.php?checkout=success");
} else {
    header("Location: ../cart.php");
}
exit();
?>
