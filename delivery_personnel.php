<?php
    
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Delivery Personnel Portal</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #ff9a9e, #fad0c4);
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            text-align: center;
            animation: fadeIn 0.5s ease-in-out;
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 15px;
        }

        h2 {
            color: #ff9800;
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
            transition: border 0.3s ease-in-out;
        }

        input:focus {
            border-color: #ff9800;
            outline: none;
        }

        .password-container {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 12px;
            cursor: pointer;
            color: #ff9800;
        }

        button {
            background: #ff9800;
            color: #ffffff;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            margin-top: 15px;
            transition: background 0.3s;
        }

        button:hover {
            background: #e68900;
        }

        .toggle {
            text-align: center;
            margin-top: 15px;
            color: #2c3e50;
        }

        .toggle a {
            color: #ff9800;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        .toggle a:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Delivery Personnel Portal</h1>

        <!-- Signup Form -->
        <div id="signupForm">
            <h2>Sign Up</h2>
            <form id="signupFormContent" action="reg.php" method="POST">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>

                <label for="address">Address:</label>
                <input type="text" id="address" name="address" required>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" autocomplete="off" required>

                <label for="password">Password:</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" autocomplete="new-password" required>
                    <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
                </div>

                <label for="confirm-password">Confirm Password:</label>
                <div class="password-container">
                    <input type="password" id="confirm-password" name="confirm-password" autocomplete="new-password" required>
                    <span class="toggle-password" onclick="togglePassword('confirm-password')">👁️</span>
                </div>

                <input type="submit"  value="submit">
            </form>

            <div class="toggle">
                Already have an account? <a onclick="toggleForms()" href ="login.php">Login here</a>


            </div>
        </div>

        
</body>
</html>
