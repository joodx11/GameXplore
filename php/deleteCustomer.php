<?php
require 'db_connect.php'; // Ensure this path is correct for your database connection script

// Initialize a response array to hold the outcome
$response = ['success' => false, 'error' => ''];

// Get the raw POST data from the request body
$input = file_get_contents('php://input');
$data = json_decode($input, true);  // Decode JSON to associative array

// Check if the necessary 'customerId' is present
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($data['customerId'])) {
    $customerId = intval($data['customerId']);

    if ($customerId > 0) {
        // Prepare a statement to delete the customer
        $stmt = $conn->prepare("DELETE FROM customer WHERE CustomerID = ?");
        $stmt->bind_param("i", $customerId);

        // Execute the deletion and check if it was successful
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $response['success'] = true;
            } else {
                $response['error'] = 'No customer found with the provided ID.';
            }
        } else {
            $response['error'] = 'Error deleting customer: ' . $stmt->error;
        }

        $stmt->close();
    } else {
        $response['error'] = 'Invalid customer ID.';
    }
} else {
    $response['error'] = 'No customer ID provided.';
}

// Close the database connection
$conn->close();

// Return the response as JSON
header('Content-Type: application/json');
echo json_encode($response);
?>
