<?php
// Database connection details
require './php/db_connect.php'; // Ensure this path is correct for your database connection script


// Get product ID from URL parameters
$productId = isset($_GET['ID']) ? intval($_GET['ID']) : 0;

if ($productId > 0) {
    // Prepare and execute the SQL query
    $stmt = $conn->prepare("SELECT ProductID, Name, Price, AdminID, Picture, Stock, Type, Gender, Years FROM product WHERE ProductID = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch product details
        $product = $result->fetch_assoc();
        // Encode image as base64
        $imageData = base64_decode($product['Picture']);
        $imageSrc = 'data:image/jpeg;base64,' . base64_encode($imageData);
        $product['Picture'] = $imageSrc;
        // Return product details as JSON
        echo json_encode($product);
    } else {
        echo json_encode(['error' => 'Product not found']);
    }

    $stmt->close();
} else {
    echo json_encode(['error' => 'Invalid product ID']);
}

$conn->close();
?>
