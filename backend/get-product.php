<?php

require_once __DIR__ . "/db.php";

header("Content-Type: application/json; charset=utf-8");

$productId = filter_input(INPUT_GET, "product_id", FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid product ID."]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "SELECT product_id, name, description, price, image_url
         FROM products
         WHERE product_id = :product_id"
    );
    $stmt->execute(["product_id" => $productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(404);
        echo json_encode(["error" => "Product not found."]);
        exit;
    }

    echo json_encode($product);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "Unable to retrieve this product."]);
}
?>
