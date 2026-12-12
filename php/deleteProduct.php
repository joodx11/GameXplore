<?php
require 'db_connect.php'; // Ensure this path is correct for your database connection script

// Initialize a response array to hold the outcome
$response = ['success' => false, 'error' => ''];

// Get the raw POST data from the request body
$input = file_get_contents('php://input');
$data = json_decode($input, true);  // Decode JSON to associative array

// Check if the necessary 'productId' is present
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($data['productId'])) {
    $productId = intval($data['productId']);

    if ($productId > 0) {
        // Prepare a statement to delete the product
        $stmt = $conn->prepare("DELETE FROM product WHERE ProductID = ?");
        $stmt->bind_param("i", $productId);

        // Execute the deletion and check if it was successful
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $response['success'] = true;
            } else {
                $response['error'] = 'No product found with the provided ID.';
            }
        } else {
            $response['error'] = 'Error deleting product: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['error'] = 'Invalid product ID.';
    }
} else {
    $response['error'] = 'No product ID provided.';
}

// Close the database connection
$conn->close();

// Return the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
