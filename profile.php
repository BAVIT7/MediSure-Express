<?php
session_start();
include 'db.php';

if (!isset($_SESSION['delivery_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['delivery_id'];

$sql = "SELECT * FROM delivery_personnel WHERE id='$id'";
$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delivery Boy Profile</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            height: 100vh;
            align-items: center;
            justify-content: center;
        }
        .profile-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        h1 {
            color: #007bff;
            margin-bottom: 20px;
        }
        .profile-details p {
            margin: 10px 0;
            background: #f0f8ff;
            padding: 10px;
            border-radius: 6px;
        }
        .back-btn {
            background-color: #ff4500;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }
        .back-btn:hover {
            background-color: #e03e00;
        }
    </style>
</head>
<body>
    <div class="profile-container">
        <h1>Delivery Boy Profile</h1>
        <div class="profile-details">
            <p><strong>ID:</strong> <?php echo $data['id']; ?></p>
            <p><strong>Name:</strong> <?php echo $data['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $data['phone']; ?></p>
            <p><strong>Address:</strong> <?php echo $data['address']; ?></p>
        </div>
        <a href="delivery.php" class="btn" id="backToDashboard">Go to Dashboard</a>
    </div>
</body>
</html>
