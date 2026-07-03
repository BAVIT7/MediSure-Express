<?php
session_start();
include 'db.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loginMethod = mysqli_real_escape_string($conn, $_POST["login_method"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);

    // Identify login method: Phone or Email
    if (filter_var($loginMethod, FILTER_VALIDATE_EMAIL)) {
        $query = "SELECT * FROM delivery_personnel WHERE email='$loginMethod'";
    } else {
        $query = "SELECT * FROM delivery_personnel WHERE phone='$loginMethod'";
    }

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo "<script>
                    alert('Login Successful! Redirecting to Delivery Dashboard...');
                    window.location.href = 'delivery.php';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Incorrect password. Please try again.');</script>";
        }
    } else {
        echo "<script>alert('No account found. Please register first.');</script>";
    }
}

mysqli_close($conn);
?>
