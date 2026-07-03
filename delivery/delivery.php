<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Boy Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
        }

        .container {
            background: rgba(255, 255, 255, 0.15);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            backdrop-filter: blur(10px);
            color: white;
            text-align: center;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        h1 {
            font-size: 1.6rem;
            font-weight: 700;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            background: #ff8c00;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: transform 0.2s ease, background 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .btn:hover {
            background: #e67e00;
            transform: scale(1.05);
        }

        .dashboard {
            display: grid;
            gap: 1.5rem;
        }

        .card {
            background: rgba(255, 255, 255, 0.2);
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
        }

        h2 {
            font-size: 1.4rem;
            margin-bottom: 0.8rem;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: rgba(255, 255, 255, 0.3);
            padding: 1rem;
            margin-bottom: 0.5rem;
            border-radius: 6px;
            border-left: 5px solid #ffcc00;
            font-size: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .complete-btn {
            padding: 0.4rem 0.8rem;
            background: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .complete-btn:hover {
            background: #388E3C;
        }

        /* Profile Popup */
        .profile-popup {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 400px;
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            text-align: center;
            display: none;
            backdrop-filter: blur(15px);
            color: #333;
        }

        .profile-popup h2 {
            color: #6a11cb;
        }

        .profile-popup p {
            margin: 0.5rem 0;
            font-size: 1rem;
            color: #444;
        }

        .close-btn {
            background: red;
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            margin-top: 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }

        .close-btn:hover {
            background: darkred;
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>Welcome, <span id="delivery-boy-name">Jaison Paul</span></h1>
            <button id="view-profile" class="btn">View Profile</button>
        </header>

        <section class="dashboard">
            <div class="card">
                <h2>Pending Deliveries</h2>
                <ul id="pending-deliveries">
                    <li data-id="104">Order #104 - 55 Maple St <button class="complete-btn" onclick="completeOrder(104, '55 Maple St')">Complete</button></li>
                    <li data-id="105">Order #105 - 88 Pine St <button class="complete-btn" onclick="completeOrder(105, '88 Pine St')">Complete</button></li>
                    <li data-id="106">Order #106 - 99 Cedar St <button class="complete-btn" onclick="completeOrder(106, '99 Cedar St')">Complete</button></li>
                </ul>
            </div>

            <div class="card">
                <h2>Order History</h2>
                <ul id="order-history">
                    <li>Order #100 - 22 Birch St</li>
                    <li>Order #101 - 123 Main St</li>
                    <li>Order #102 - 456 Elm St</li>
                </ul>
            </div>
        </section>
    </div>

    <!-- Profile Popup -->
    <div id="profile-popup" class="profile-popup">
        <h2>Delivery Boy Profile</h2>
        <p><strong>ID:</strong> <span id="delivery-boy-id">D12345</span></p>
        <p><strong>Name:</strong> Jaison Paul</p>
        <p><strong>Email:</strong> jaisonpaul@gmail.com</p>
        <p><strong>Phone:</strong> +1 234 567 890</p>
        <p><strong>Vehicle:</strong> Honda Bike - ABC123</p>
        <button class="close-btn" onclick="closeProfile()">Close</button>
    </div>

    <script>
        function completeOrder(orderId, address) {
            let pendingList = document.getElementById("pending-deliveries");
            let orderItem = document.querySelector([data-id="${orderId}"]);
            
            if (orderItem) {
                pendingList.removeChild(orderItem);
            }

            let historyList = document.getElementById("order-history");
            let newHistoryItem = document.createElement("li");
            newHistoryItem.textContent = Order #${orderId} - ${address};
            historyList.appendChild(newHistoryItem);
        }

        document.getElementById("view-profile").addEventListener("click", () => {
            document.getElementById("profile-popup").style.display = "block";
        });

        function closeProfile() {
            document.getElementById("profile-popup").style.display = "none";
        }
    </script>
</body>
</html>