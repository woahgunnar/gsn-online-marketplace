<?php

require_once __DIR__ . "/db.php";

$search = trim($_GET["search"] ?? "");

if ($search === "") {
    $sql = "
        SELECT product_id, name, description, price, image_url
        FROM products
        WHERE is_sold = TRUE
        ORDER BY RAND()
        LIMIT 15
    ";
    $stmt = $pdo->query($sql);
} else {
    $sql = "
        SELECT product_id, name, description, price, image_url
        FROM products
        WHERE is_sold = TRUE
        AND (
            name LIKE :name_search
            OR description LIKE :description_search
        )
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "name_search" => "%" . $search . "%",
        "description_search" => "%" . $search . "%"
    ]);
}

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($results) === 0) {
    exit;
}

foreach ($results as $item) {

    $productId = (int) $item["product_id"];
    $name = htmlspecialchars($item["name"]);
    $description = htmlspecialchars($item["description"]);
    $price = number_format($item["price"], 2);
    $image = htmlspecialchars($item["image_url"]);

    echo "
        <li class='product-box'>
            <a class='product-link' href='product-page.html?product_id=$productId' aria-label='View $name'>
                <img
                    src='$image'
                    alt='$name'
                    class='product-image'
                >
            </a>
            <h4>$name</h4>
            <p>$description</p>
            <p class='product-price'>$$price</p>

            <form action='backend/cart-handler.php' method='post'>
                <input type='hidden' name='action' value='add'>
                <input type='hidden' name='product_id' value='$productId'>

                <button type='submit' class='leather-button'>
                    Add to Cart
                </button>
            </form>
        </li>
    ";
}
?>