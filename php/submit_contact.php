<?php
session_start();
require './db_connect.php';  // Ensure this path is correct

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Retrieve form data
    $customerID = $_SESSION['user_id'] ?? null;
    $name = $_POST['name'];
    $email = $_POST['email'];
    $comment = $_POST['comment'];

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO contactus (Name, Email, Comment,CustomerID) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $name, $email, $comment, $customerID);

    // Execute and check for errors
    if ($stmt->execute()) {
        echo "<script>alert('Thank you for your feedback!'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Error: Could not save your feedback.'); window.location.href='../ContactUs.html';</script>";
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
} else {
    // Not a POST request
    header("Location: ../ContactUs.html");
    exit;
}
?>
