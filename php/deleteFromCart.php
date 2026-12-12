<?php
require 'db_connect.php';

if (isset($_GET['cartID'])) {
    $cartID = $_GET['cartID'];

    $sql = "DELETE FROM cart WHERE cartID = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $cartID);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            echo "Product removed from cart.";
        } else {
            echo "No product found or error deleting product.";
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }
    $conn->close();
} else {
    echo "Invalid request.";
}

// Redirect back to the cart page after deletion
header("Location: ../cart.php");
exit;
?>
