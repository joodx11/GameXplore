<?php
require 'db_connect.php'; // Ensure this path is correct

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phoneNumber = $_POST['phoneNumber'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Set role to 0 for all new customers
    $role = 0;

    // Password hashing for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL query to insert a new customer
    $stmt = $conn->prepare("INSERT INTO customer (FirstName, LastName, Email, PhoneNumber, username, Password, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $firstName, $lastName, $email, $phoneNumber, $username, $hashedPassword, $role);

    if ($stmt->execute()) {
        echo "Customer added successfully. <a href='../manageCustomers_admin.html'>Return to Dashboard</a>";
    } else {
        echo "Error inserting data: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
