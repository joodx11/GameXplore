<?php
require 'db_connect.php'; // Ensure this path is correct for your database connection script

$customerId = isset($_GET['customerId']) ? intval($_GET['customerId']) : 0;
$customer = null;

// Fetch customer details for editing
if ($customerId > 0) {
    $stmt = $conn->prepare("SELECT * FROM customer WHERE CustomerID = ?");
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();
}

// Check if the form has been submitted to update the customer
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['updateCustomer'])) {
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $phone = $_POST['phoneNumber'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    // Ensure that the $role is correctly cast as an integer if it isn't already
    $role = (int) $role;

    // Prepare the SQL update statement
    $updateStmt = $conn->prepare("UPDATE customer SET FirstName = ?, LastName = ?, Email = ?, PhoneNumber = ?, username = ?, role = ? WHERE CustomerID = ?");

    // Bind the parameters to the statement
    $updateStmt->bind_param("sssssii", $firstName, $lastName, $email, $phone, $username, $role, $customerId);

    // Execute the statement
    if ($updateStmt->execute()) {
        echo "<p>Customer updated successfully.</p>";
    } else {
        echo "<p>Error updating customer: " . $updateStmt->error . "</p>";
    }

    // Close the statement
    $updateStmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <style type="text/css">
        body {
        background-color: #17103F;
        color: #EDEFF5;
        text-align: center;
        }
        .header {
        background-color: #17103F;
        font-family: arial, helvetica, sans-serif;
        border-bottom-style: double;
        color: #EDEFF5;
        text-align: center;
        padding-top: 2em;
        position: relative;
        }
        .logo {
        position: absolute;
        left: 1.8%;
        top: 3%;
        z-index: 3;
        }
        .admin-dashboard {
        background-color: #17103F;
        width: 80%;
        margin: 2em auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(237, 239, 245, 0.5);
        }
        .admin-dashboard button {
        padding: 10px 20px;
        margin-top: 20px;
        color: #17103F;
        background: #EDEFF5;
        border: none;
        border-radius: 20px;
        font-size: 1em;
        cursor: pointer;
        transition: background-color 0.3s ease;
        }
        .admin-dashboard button:hover {
        background: #A0A2B8;
        }
        table {
        width: 100%;
        border-collapse: collapse;
        }
        th, td {
        padding: 10px;
        border: 1px solid #EDEFF5;
        color: #EDEFF5;
        }
        footer {
        border-top-style: double;
        border-top-color: #EDEFF5;
        position: absolute;
        top: 100%;
        width: 100%;
        background-color: #17103F;
        color: #EDEFF5;
        font-size: .9em;
        text-align: center;
        }
        footer a {
        color: #EDEFF5;
        text-decoration: none;
        }
    
        /**** Additional form style ****/
        .form-row {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 10px;
        }
    
        .form-row label {
        margin-right: 20px; /* Space between label and input */
        width: 20%; /* Fixed width for labels */
        }
    
        .form-row .displayit {
        flex: 1; /* Takes the remaining space */
        }
    
        .form-row input, .form-row select {
        width: 100%; /* Full width within .displayit */
        padding: 8px;
        border-radius: 5px;
        border: none;
        background-color: #EDEFF5;
        color: #17103F;
        }
    
        .button-row {
        display: flex;
        justify-content: flex-end;
        }
        .backButton {
        text-decoration: none!important;
        color: black;
        }
    </style>
</head>
<body>
    <h1>Edit Customer</h1>
    <?php if ($customer): ?>
    <div class="admin-dashboard">
        <form method="POST">
            <div class="form-row">
                <label>First Name:</label>
                <div class="displayit">
                    <input type="text" name="firstName" value="<?php echo htmlspecialchars($customer['FirstName']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <label>Last Name:</label>
                <div class="displayit">
                    <input type="text" name="lastName" value="<?php echo htmlspecialchars($customer['LastName']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <label>Email:</label>
                <div class="displayit">
                    <input type="email" name="email" value="<?php echo htmlspecialchars($customer['Email']); ?>" required>
                </div>    
            </div>            
            <div class="form-row">
                <label>Phone Number:</label>
                <div class="displayit">
                    <input type="text" name="phoneNumber" value="<?php echo htmlspecialchars($customer['PhoneNumber']); ?>">
                </div>
            </div>
            <div class="form-row">
                <label>Username:</label>
                <div class="displayit">
                <input type="text" name="username" value="<?php echo htmlspecialchars($customer['username']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <label>Role (0 for user, 1 for admin):</label>
                <div class="displayit">
                    <input type="text" name="role" value="<?php echo htmlspecialchars($customer['role']); ?>" readonly required>
                </div>
            </div>
            <p>
                <input type="submit" name="updateCustomer" value="Update Customer">
            </p>
            </div>
            <!-- <button type="submit">Save Changes</button> -->
        </form>
        <button><a class="backButton" href="../manageCustomers_admin.html">Back</a></button>
    </div>
    <?php else: ?>
    <p>No Customer found!</p>
    <?php endif; ?>
</body>
</html>