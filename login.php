<?php
session_start();
include 'db.php';

if (isset($_POST["submit"])) {

    $identifier = $_POST["identifier"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM delivery_personnel
            WHERE email='$identifier' OR phone='$identifier'";

    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $row["password"])) {

            $_SESSION["name"] = $row["name"];
            $_SESSION["delivery_id"] = $row["id"];
            $_SESSION["email"] = $row["email"];

            header("Location: delivery.php");
            exit();

        } else {

            echo "<script>
            alert('Incorrect password!');
            window.location.href='login.php';
            </script>";

        }

    } else {

        echo "<script>
        alert('User not found! Please sign up first.');
        window.location.href='login.php';
        </script>";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Delivery Personnel Portal</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #9face6, #74ebd5);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h1 {
            color: #2c3e50;
        }

        label {
            display: block;
            text-align: left;
            margin-top: 10px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
        }

        button {
            background: #4CAF50;
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
        }

        button:hover {
            background: #45a049;
        }

        .toggle {
            margin-top: 15px;
        }

        .toggle a {
            color: #4CAF50;
            text-decoration: none;
            font-weight: bold;
        }

        .toggle a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Login</h1>
        <form action="login.php" method="POST">
            <label for="identifier">Email or Phone:</label>
            <input type="text" id="identifier" name="identifier" placeholder="Enter email or phone" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" name="submit">Login</button>
        </form>

        <div class="toggle">
            Don't have an account? <a href="index.php">Sign up here</a>
        </div>
    </div>
</body>
</html>
