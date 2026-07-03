<?php
$servername = "localhost"; // XAMPP MySQL runs on localhost
$username = "root";        // Default XAMPP MySQL username
$password = "";            // Default is empty
$database = "medisure";  // Change to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Connected successfully!";
}
?>
