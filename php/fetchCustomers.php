<?php
require 'db_connect.php'; // Make sure the path to your connection script is correct.

// Fetch all customers from the database
$query = "SELECT * FROM customer";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['CustomerID']) . "</td>";
        echo "<td>" . htmlspecialchars($row['FirstName']) . "</td>";
        echo "<td>" . htmlspecialchars($row['LastName']) . "</td>";
        echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
        echo "<td>" . htmlspecialchars($row['PhoneNumber']) . "</td>";
        echo "<td>" . htmlspecialchars($row['username']) . "</td>";
        echo "<td>" . htmlspecialchars($row['role']) == 1 ? 'Admin' : 'User' . "</td>";
        echo "<td>
            <button onclick='editCustomer(" . $row['CustomerID'] . ")'>Edit</button>
            <button onclick='deleteCustomer(" . $row['CustomerID'] . ")'>Delete</button>
        </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='7'>No customers found</td></tr>";
}
$conn->close();
?>
