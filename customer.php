<?php
include 'db.php';

if(isset($_POST['name'])){

    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $password = $_POST['password'];

   $sql = "INSERT INTO users (fullname,address,phone,email,password)
VALUES ('$name','$address','$phone','$email','$password')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Customer Registration Successful');</script>";
    }
    else{
        echo "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer Registration & Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: grey;
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            background: #007bff;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background: #0056b3;
        }

        .toggle {
            text-align: center;
            margin-top: 15px;
        }

        .toggle a {
            color: #007bff;
            text-decoration: none;
            cursor: pointer;
        }

        .toggle a:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Customer Portal</h1>

        <!-- Signup Form -->
        <div id="signupForm">
            <h2>Create New Account</h2>
            <form action="customer.php" method="POST">
                <input type="hidden" name="role" value="customer">        
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>

                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" autocomplete="off" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" autocomplete="new-password" required>

                <button type="submit">Sign Up</button>
            </form>

            <div class="toggle">
                Already have an account? <a onclick="toggleForms()">Login here</a>
            </div>
        </div>

        <!-- Login Form -->
        <div id="loginForm" class="hidden">
            <h2>Login</h2>
            <form action="customer_login.php" method="POST">
                <label for="loginEmail">Email:</label>
                <input type="email" id="loginEmail" name="email" required>

                <label for="loginPassword">Password:</label>
                <input type="password" id="loginPassword" name="password" required>

                <button type="submit">Login</button>
            </form>

            <div class="toggle">
                Don't have an account? <a onclick="toggleForms()">Sign up here</a>
            </div>
        </div>
    </div>

    <script>
        function toggleForms() {
            const signupForm = document.getElementById("signupForm");
            const loginForm = document.getElementById("loginForm");

            if (signupForm.classList.contains("hidden")) {
                signupForm.classList.remove("hidden");
                loginForm.classList.add("hidden");
            } else {
                signupForm.classList.add("hidden");
                loginForm.classList.remove("hidden");
            }
        }
    </script>
</body>
</html>

