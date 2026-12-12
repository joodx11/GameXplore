<?php
require 'db_connect.php'; // Your database connection file

if (isset($_GET['productId'])) {
    $productId = $_GET['productId'];
    $stmt = $conn->prepare("SELECT Picture FROM product WHERE ProductID = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $stmt->bind_result($picture);
    $stmt->fetch();
    $stmt->close();

    header("Content-Type: image/jpeg");
    echo $picture;
}
?>
