<?php
session_start();
require 'db_connect.php'; // Make sure this path is correct

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "User not logged in"]);
    exit;
}

$customerID = $_SESSION['user_id'];
$productID = $_POST['productID'];
$quantity = $_POST['quantity'];

// Check if the item is already in the cart
$sql = "SELECT quantity FROM cart WHERE CustomerID = ? AND ProductID = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("ii", $customerID, $productID);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        // If item exists, update the quantity
        $stmt->bind_result($currentQuantity);
        $stmt->fetch();
        $newQuantity = $currentQuantity + $quantity;
        $updateSql = "UPDATE cart SET quantity = ? WHERE CustomerID = ? AND ProductID = ?";
        if ($updateStmt = $conn->prepare($updateSql)) {
            $updateStmt->bind_param("iii", $newQuantity, $customerID, $productID);
            $updateStmt->execute();
            echo json_encode(["status" => "success", "message" => "Quantity updated"]);
        }
    } else {
        // If item does not exist, insert it
        $insertSql = "INSERT INTO cart (CustomerID, ProductID, quantity) VALUES (?, ?, ?)";
        if ($insertStmt = $conn->prepare($insertSql)) {
            $insertStmt->bind_param("iii", $customerID, $productID, $quantity);
            $insertStmt->execute();
            echo json_encode(["status" => "success", "message" => "Item added to cart"]);
        }
    }
    $stmt->close();
}
$conn->close();
?>
