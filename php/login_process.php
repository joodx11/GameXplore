<?php
session_start(); // Start the session to store user information

// Include your database connection script
require 'db_connect.php'; // Ensure this path is correct

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect user inputs
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = $_POST['password']; // Direct access as we need to verify the hash

    // Prepare SQL statement to fetch user data from the customer table
    $sql = "SELECT CustomerID, FirstName, Password, role FROM customer WHERE username = ?";

    // Prepare and bind parameters to the SQL statement
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $username);

        // Execute the statement
        if ($stmt->execute()) {
            // Bind result variables
            $stmt->bind_result($user_id, $first_name, $hashed_password, $role);
            $stmt->fetch();

            // Verify password
            if (password_verify($password, $hashed_password)) {
                // Store user ID, first name, and role in session
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_fname'] = $first_name;  // Storing the first name in the session
                $_SESSION['role'] = $role;

                // Close statement
                $stmt->close();
                // Close connection
                $conn->close();

                // Redirect user based on role
                if ($role == 1) { // Admin
                    header("Location: ../adminaccount.html");
                } else { // Normal user
                    header("Location: ../index.php");
                }
                exit;
            } else {
                echo '<script type="text/javascript">
                alert("Invalid username or password");
                window.location.href = "../login.php";
              </script>';            }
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
