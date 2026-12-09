<?php

session_start();

require_once __DIR__ . "/db.php";

//ensure user log in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

//ONLY accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../my-listings.php");
    exit();
}

//Get current user ID
$userID = (int) $_SESSION['user_id'];

//Retrieve form information
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = trim($_POST['price'] ?? '');

//product name check
if (
    $name === '' ||
    mb_strlen($name) > 255
) {
    header("Location: ../my-listings.php?error=1");
    exit();
}

//Validate price (Can't have you make TOO much money now)
if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $price)) {
    header("Location: ../my-listings.php?error=1");
    exit();
}

// IMAGE STUFF
// get the uploaded image file
$image = $_FILES["product_image"] ?? null;

// validate the uploaded image
if (!$image || ($image["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    header("Location: ../my-listings.php?error=1");
    exit();
}

// limit the size to 5mb
if($image["size"] > 5 * 1024 * 1024) {
    header("Location: ../my-listings.php?error=1");
    exit();
}

$allowedTypes = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp", "image/gif"  => "gif"];
$mimeType = (new finfo(FILEINFO_MIME_TYPE))->file($image["tmp_name"]);

// reject files with unsupported MIME types
if (!isset($allowedTypes[$mimeType])) {
    header("Location: ../my-listings.php?error=invalid_type");
    exit();
}

$uploadDir = __DIR__ . "/../product-images/";
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755 , true)) {
    header("Location: ../my-listings.php?error=1");
    exit();
}

// generate a unique filename for the uploaded image and store it
$fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mimeType];
$savedFile = $uploadDir . $fileName;
if (!move_uploaded_file($image["tmp_name"], $savedFile)) {
    header("Location: ../my-listings.php?error=1");
    exit();
}
$imagePath = "product-images/" . $fileName;

try {

    //Insert product into database
    $sql = "INSERT INTO products
            (user_id, name, description, price, image_url)
            VALUES
            (:user_id, :name, :description, :price, :image_url)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':user_id' => $userID,
        ':name' => $name,
        ':description' => $description,
        ':price' => $price,
        ':image_url' => $imagePath
    ]);

    // Redirect after successful insertion
    header("Location: ../my-listings.php?success=1");
    exit();

} catch (PDOException $e) {

    error_log($e->getMessage());

    header("Location: ../my-listings.php?error=1");
    exit();
}

?>
