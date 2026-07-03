<?php
    include 'db.php';

    if(isset($_POST["submit"])) {
        $name = $_POST["name"];
        $phone = $_POST["phone"];
        $email = $_POST["email"];
        $password = $_POST["password"];
        $confirmpassword = $_POST["confirm-password"];

        if($password !== $confirmpassword) {
            echo "<script>alert('passwords did not match.')</script>";
        } else {
            $sql = "INSERT INTO delivery_personnel (name,phone,email,password)
            VALUES ('$name','$phone','$email','$password')";

            if(mysqli_query($conn,$sql)) {
                echo "<script>alert('Delivery Personnel Registration Successfull');</script>";
                exit();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
            padding: 20px;
        }

        .container {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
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
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    
    <div class="container">
        <h1>Admin Registration</h1>
        <form action="admin.php" method="POST">
            <input type="hidden" name="role" value="admin">        
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>

            <label for="phone">Phone:</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" autocomplete="off" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
