<?php
session_start();
require './db_connect.php'; // Ensure this path is correct

if (!isset($_SESSION['user_id'])) {
    echo "Please log in to complete your purchase.";
    exit;
}

$customerID = $_SESSION['user_id'];
$date = date("Y-m-d H:i:s"); // Current date and time

// Insert a new order
$sqlOrder = "INSERT INTO orders (CustomerID, OrderDate) VALUES (?, ?)";
$stmtOrder = $conn->prepare($sqlOrder);
$stmtOrder->bind_param("is", $customerID, $date);
$stmtOrder->execute();
$orderId = $conn->insert_id;
$stmtOrder->close();

// Transfer items from cart to orderitem and update stock
$sqlItems = "SELECT productID, quantity FROM cart WHERE CustomerID = ?";
$stmtItems = $conn->prepare($sqlItems);
$stmtItems->bind_param("i", $customerID);
$stmtItems->execute();
$result = $stmtItems->get_result();

$sqlInsertOrderItem = "INSERT INTO orderitem (OrderID, ProductID, Quantity) VALUES (?, ?, ?)";
$stmtInsertOrderItem = $conn->prepare($sqlInsertOrderItem);

$sqlUpdateStock = "UPDATE product SET Stock = Stock - ? WHERE ProductID = ?";
$stmtUpdateStock = $conn->prepare($sqlUpdateStock);

while ($item = $result->fetch_assoc()) {
    $stmtInsertOrderItem->bind_param("iii", $orderId, $item['productID'], $item['quantity']);
    $stmtInsertOrderItem->execute();
    
    $stmtUpdateStock->bind_param("ii", $item['quantity'], $item['productID']);
    $stmtUpdateStock->execute();
}

$stmtItems->close();
$stmtInsertOrderItem->close();
$stmtUpdateStock->close();

// Optionally clear the cart
$sqlClearCart = "DELETE FROM cart WHERE CustomerID = ?";
$stmtClearCart = $conn->prepare($sqlClearCart);
$stmtClearCart->bind_param("i", $customerID);
$stmtClearCart->execute();
$stmtClearCart->close();

$conn->close();

// Redirect or inform the user of successful checkout
$_SESSION['order_id'] = $orderId;
header("Location: ../checkout.html");
exit();
?>
