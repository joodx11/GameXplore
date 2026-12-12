<?php
require 'db_connect.php'; // Ensure this path is correct

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['productName'];
    $price = $_POST['productPrice'];
    $stock = $_POST['productStock'];
    $type = $_POST['productType']; // Retrieve 'Type' from POST data
    // $gender = $_POST['productGender'];
    // $years = $_POST['productYear']; // Retrieve 'Years' from POST data (ensure the form field name is productYear)
   
    // Conditional handling for 'Gender' and 'Years'
    $gender = isset($_POST['productGender']) ? $_POST['productGender'] : null;
    $years = isset($_POST['productYear']) ? $_POST['productYear'] : null;

    // Check if the product type is 'e-game'
    if ($type === 'e-game') {
        // $gender = null;
        $years = null;
    }



    // Handle the uploaded file
    $imgEncoded = null;
    if (isset($_FILES['productImage']) && $_FILES['productImage']['error'] === UPLOAD_ERR_OK) {
        $imgData = file_get_contents($_FILES['productImage']['tmp_name']);
        $imgEncoded = base64_encode($imgData);
    } else {
        echo "Error uploading file: " . $_FILES['productImage']['error'];
    }

    if ($imgEncoded) {
        // Prepare SQL query to include 'Type' and 'Years'
        $stmt = $conn->prepare("INSERT INTO product (Name, Price, Stock, Gender, Picture, Type, Years) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$name, $price, $stock, $gender, $imgEncoded, $type, $years])) {
            // echo "Product added successfully. <a href='../manageProducts_admin.html'>Return to Dashboard</a>";
            echo "<script>
            alert('Product added successfully. Thank you!');
            window.location.href = '../manageProducts_admin.html';
        </script>";
        } else {
            echo "Error inserting data: " . $stmt->error;
        }
    } else {
        echo "No image data to encode.";
    }
} else {
    echo "Error: Invalid request method.";
}
?>
