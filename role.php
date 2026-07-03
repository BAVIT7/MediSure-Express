


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Role</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #74ebd5, #ACB6E5); /* Beautiful Gradient */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 0;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-width: 400px;
            width: 100%;
            transition: transform 0.3s ease-in-out;
        }

        .container:hover {
            transform: scale(1.05); /* Subtle hover animation */
        }

        h1 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .role-options {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .role {
            background: linear-gradient(135deg, #4CAF50, #2E8B57);
            color: #ffffff;
            padding: 12px 25px;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(0, 128, 0, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .role:hover {
            background: linear-gradient(135deg, #45a049, #206A5D);
            box-shadow: 0 6px 20px rgba(0, 128, 0, 0.5);
            transform: translateY(-2px); /* Lifting effect */
        }

        .role img {
            width: 28px;
            height: 28px;
        }

        /* Footer for a more complete UI */
        .footer {
            margin-top: 20px;
            font-size: 14px;
            color: #555;
        }

        .footer a {
            color: #2E8B57;
            text-decoration: none;
            font-weight: bold;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔹 Select Your Role 🔹</h1>
        <div class="role-options">
            <button class="role" name ="role" onclick="redirectUser('customer.php')">
                <img src="https://cdn-icons-png.flaticon.com/512/1946/1946429.png" alt="Customer Icon">
                Customer
            </button>

            <button class="role" name ="role" onclick="redirectUser('delivery_personnel.php')">
                <img src="https://cdn-icons-png.flaticon.com/512/3464/3464690.png" alt="Delivery Icon">
                Delivery Personnel
            </button>

            <button class="role" name ="role" onclick="redirectUser('admin.php')">
                <img src="https://cdn-icons-png.flaticon.com/512/706/706164.png" alt="Admin Icon">
                Admin
            </button>
        </div>

        <div class="footer">
            Need Help? <a href="support.php">Contact Support</a>
        </div>
    </div>

    <script>
        function redirectUser(page) {
            window.location.href = page; // Redirect to the selected page
        }
    </script>
</body>
</html>
