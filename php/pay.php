<?php
session_start();
require './db_connect.php';  // Ensure this path is correct

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['btnComplete'])) {
    $customerID = $_SESSION['user_id'];
    $orderId = $_SESSION['order_id'];
    $nameOnCard = $_POST['nameOnCard'];
    $cardNumber = $_POST['cardNumber'];
    $expMonth = $_POST['expMonth'];
    $expYear = $_POST['expYear'];
    $securityCode = $_POST['securityCode'];
    $shipHouseNumber = $_POST['shipHouseNumber'];
    $shipStreetName = $_POST['shipStreetName'];
    $shipAddress2 = $_POST['shipAddress2'];
    $shipCity = $_POST['shipCity'];
    $shipState = $_POST['shipState'];
    $shipZip = $_POST['shipZip'];
    $expDate = $expYear."-".$expMonth;
    // Insert payment information into payment table
    $sqlPayment = "INSERT INTO payment (OrderID, CardNumber, ExpiryDate, CVV, CardHolder,CustomerID) VALUES (?, ?, ?, ?, ?, ?)";
    $stmtPayment = $conn->prepare($sqlPayment);
    $stmtPayment->bind_param("iisssi", $orderId, $cardNumber, $expDate, $securityCode, $nameOnCard,$customerID);
    $stmtPayment->execute();
    $stmtPayment->close();

    // Insert delivery information into deliveryinformation table
    $sqlDelivery = "INSERT INTO deliveryinformation (OrderID, HouseNumber, Street, AdditionalInfo, City, State, ZipCode,CustomerID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtDelivery = $conn->prepare($sqlDelivery);
    $stmtDelivery->bind_param("issssssi", $orderId, $shipHouseNumber, $shipStreetName, $shipAddress2, $shipCity, $shipState, $shipZip,$customerID);
    $stmtDelivery->execute();
    $stmtDelivery->close();

    $conn->close();

    // Display alert and redirect
    echo "<script>
        alert('Purchase completed successfully. Thank you!');
        window.location.href = '../index.php';
    </script>";
    exit;
}
?>
