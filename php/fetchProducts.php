<?php
require 'db_connect.php'; // Make sure the path to your connection script is correct.

// Fetch all products from the database
$query = "SELECT * FROM product";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Decode the base64-encoded image for display
        $imageData = base64_decode($row['Picture']);
        $imageSrc = 'data:image/jpeg;base64,' . base64_encode($imageData);

        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Price']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Stock']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Gender']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Years']) . "</td>";
        echo "<td><img src='" . $imageSrc . "' alt='Product Image' style='width: 50px; height: auto;'></td>";
        echo "<td>
            <button onclick='editProduct(" . $row['ProductID'] . ")'>Edit</button>
            <button onclick='deleteProduct(" . $row['ProductID'] . ")'>Delete</button>
        </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='6'>No products found</td></tr>";
}
$conn->close();
?>
