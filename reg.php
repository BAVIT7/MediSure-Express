<?php
session_start();
include 'db.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $confirmpassword = mysqli_real_escape_string($conn, $_POST["confirm-password"]);

    // Check if phone or email already exists
    $checkQuery = "SELECT * FROM delivery_personnel WHERE phone='$phone' OR email='$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>
                alert('User already exists. Please log in instead.');
                window.location.href = 'login.php'; // Redirect to login
              </script>";
        exit();
    }

    if ($password !== $confirmpassword) {
        echo "<script>alert('Passwords did not match. Please try again.');</script>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT); // Secure password storage
        $sql = "INSERT INTO delivery_personnel (name, address, phone, email, password)
                VALUES ('$name', '$address', '$phone', '$email', '$hashedPassword')";

        if (mysqli_query($conn, $sql)) {
            echo "<script>
                    alert('Registration successful! Please log in.');
                    window.location.href = 'login.php'; // Redirect to login page
                  </script>";
            exit();
        } else {
            echo "<script>
                    alert('Error: " . mysqli_error($conn) . "');
                    window.location.href = 'index.php'; // Redirect back to registration
                  </script>";
        }
    }
}

mysqli_close($conn);
?>
