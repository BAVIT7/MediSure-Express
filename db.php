<?php
$servername = "127.0.0.1";  // Use 127.0.0.1 instead of localhost
$username = "root";         // Default XAMPP user
$password = "";             // Default password is empty
$dbname = "medisure";       // Change to your database name
//$port = 3306;               // If you changed MySQL port, update here

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
