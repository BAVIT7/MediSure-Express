<?php
include "db.php"; // Include the database connection

$name = "John Doe";   // Example data
$email = "john@example.com"; 

$sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
