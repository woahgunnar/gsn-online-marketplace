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
$productId = (int) $_POST["product_id"];
$action = $_POST["action"] ?? "";

// make sure the product id is valid
if (!$productId || $productId < 1) {
    http_response_code(400);
    exit("Invalid product.");
}

// action to add product to cart
if ($action === "add") {
    $sql = "INSERT INTO cart_items (user_id, product_id)
        VALUES (:user_id, :product_id)
        ON DUPLICATE KEY UPDATE quantity = 1";

// action to remove product from cart
} elseif ($action === "remove") {

    $sql = "DELETE FROM cart_items
                WHERE user_id = :user_id AND product_id = :product_id";

// invalid action
} else {
    http_response_code(400);
    exit("Invalid action.");
}

// values used by the queries
$params = [
    "user_id" => $userId,
    "product_id" => $productId
];

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

} catch (PDOException $e) {
    exit("Unable to update cart.");
}

// return to the cart page
header("Location: ../cart.php");
exit();
?>