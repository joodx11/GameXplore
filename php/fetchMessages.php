<?php
require './db_connect.php';  // Ensure this path is correct

$sql = "SELECT ContactID, name, email, comment,CustomerID FROM contactus";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data of each row
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['ContactID']}</td>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['email']) . "</td>
                <td>" . htmlspecialchars($row['comment']) . "</td>
                <td>" . htmlspecialchars($row['CustomerID']) . "</td>
                <td>
                    <button onclick='deleteMessage({$row['ContactID']})'>Delete</button>
                </td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>No messages found</td></tr>";
}
$conn->close();
?>
