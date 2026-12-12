<?php
require 'db_connect.php'; 

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and filter user inputs
    $fname = filter_input(INPUT_POST, 'fname', FILTER_SANITIZE_STRING);
    $lname = filter_input(INPUT_POST, 'lname', FILTER_SANITIZE_STRING);
    $uname = filter_input(INPUT_POST, 'uname', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['cpassword'];

    // Check if passwords match
    if ($password !== $confirm_password) {
        echo '<script type="text/javascript">
                alert("Error: Passwords do not match");
                window.location.href = "../signup.php";
              </script>'; 
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare SQL statement to insert data into the customer table
    $sql = "INSERT INTO customer (FirstName, LastName, Email, Password, username) VALUES (?, ?, ?, ?, ?)";

    // Prepare and bind parameters to the SQL statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("sssss", $fname, $lname, $email, $hashed_password, $uname);

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: ../login.php");
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close statement
        $stmt->close();
    } else {
        echo "Error preparing statement: " . $conn->error;
    }

    // Close connection
    $conn->close();
} else {
    // Not a POST request
    echo "Error: Invalid request.";
}
?>
