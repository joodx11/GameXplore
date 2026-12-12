<?php
require 'db_connect.php'; // Your database connection file
$productID = isset($_GET['productId']) ? $_GET['productId'] : null;
$product = null;

if ($productID) {
    $stmt = $conn->prepare("SELECT Name, Price, Stock, Picture FROM product WHERE ProductID = ?");
    $stmt->bind_param("i", $productID);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    if ($product && $product['Picture']) {
        $imageData = base64_decode($product['Picture']);
        $product['Picture'] = 'data:image/jpeg;base64,' . base64_encode($imageData);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $productID) {
    $name = $_POST['productName'];
    $price = $_POST['productPrice'];
    $stock = $_POST['productStock'];

    // Prepare the update statement without the image data
    $updateStmt = $conn->prepare("UPDATE product SET Name = ?, Price = ?, Stock = ? WHERE ProductID = ?");
    $updateStmt->bind_param("sddi", $name, $price, $stock, $productID);

    if ($updateStmt->execute()) {
        echo "<p>Product updated successfully.</p>";
    } else {
        echo "<p>Error updating product: " . $updateStmt->error . "</p>";
    }
    
    $updateStmt->close();
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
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
    <div class="header">
        <h1>Edit Product</h1>
    </div>
    <?php if ($product): ?>
    <div class="admin-dashboard">
        <form id="productForm" action="" method="post" enctype="multipart/form-data">
            <div class="form-row">
                <label for="productName">Product Name:</label>
                <div class="displayit">
                    <input type="text" name="productName" value="<?php echo htmlspecialchars($product['Name']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <label for="productName">Product Price:</label>
                <div class="displayit">
                    <input type="number" name="productPrice" value="<?php echo htmlspecialchars($product['Price']); ?>" step="0.01" required>
                </div>
            </div>

            <div class="form-row">
                <label for="productName">Product Stock:</label>
                <div class="displayit">
                    <input type="number" name="productStock" value="<?php echo htmlspecialchars($product['Stock']); ?>" required>
                </div>
            </div>
            <div class="form-row">
            <label for="productImage">Product Picture:</label>
            <div class="displayit">
                <!-- Display current product image if available -->
                <?php if ($product['Picture']){ ?>
                    
                    <img src="<?php echo $product['Picture']; ?>" alt="Product Image" style="width: 150px; height: 150px; object-fit: contain;">
                <?php }; ?>
            </div>
        </div>
            <button type="submit">Save Changes</button>
        </form>
        <button><a class="backButton" href="../manageProducts_admin.html">Back</a></button>
    </div>

    <?php else: ?>
    <p>No product found!</p>
    <?php endif; ?>
    
</body>
</html>