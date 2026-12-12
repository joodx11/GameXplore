<?php
require './php/db_connect.php'; // Ensure this path is correct for your database connection script

// SQL query to select data from products table where stock is greater than or equal to 1
$sql = "SELECT ProductID, Name, Price, Gender, Years, Picture FROM product WHERE Type = 'e-game' AND Stock >= 1";
$result = $conn->query($sql);

$products = [];

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        // Convert BLOB to base64 encoded string
        $imageData = base64_decode($row['Picture']);
        $imageSrc = 'data:image/jpeg;base64,' . base64_encode($imageData);

        // Determine age range based on the Years value
        $age = $row["Years"];

        $products[] = array(
            "ID" => $row["ProductID"],
            "age" => $age,
            "gender" => $row["Gender"],
            "description" => "Add your description here",  // Placeholder for description
            "name" => $row["Name"],
            "price" => "SAR: " . $row["Price"],  // Prefixing price with "SAR: "
            "image" => $imageSrc  // Using base64 image as src
        );
    }
} else {
    echo "0 results";
}

$conn->close();

// Output products as JSON
header('Content-Type: application/json');
echo json_encode($products);
?>
