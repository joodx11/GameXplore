<?php
session_start();
require './db_connect.php';  // Ensure this path is correct

$data = json_decode(file_get_contents("php://input"), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($data['messageId'])) {
    $messageId = $data['messageId'];

    // Prepare a statement to delete the message
    $stmt = $conn->prepare("DELETE FROM contactus WHERE ContactID = ?");
    $stmt->bind_param("i", $messageId);

    // Execute the statement and check for successful completion
    if ($stmt->execute()) {
        echo json_encode(array("success" => true));
    } else {
        echo json_encode(array("error" => "Failed to delete message"));
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(array("error" => "Invalid request"));
}
?>
