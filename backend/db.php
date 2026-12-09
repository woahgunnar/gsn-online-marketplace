<?php

$host = "mysql-olde-catalog.alwaysdata.net";
$dbname = "olde-catalog_db";
$username = "olde-catalog";
$password = "imaloner1212";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {
    die("Database connection failed.");
}
?>