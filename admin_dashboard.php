<?php
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <style>

    body{
        font-family:Arial;
        background:#f4f4f4;
        text-align:center;
    }

    .container{
        width:80%;
        margin:auto;
        margin-top:50px;
    }

    .btn{
        display:block;
        width:250px;
        margin:15px auto;
        padding:15px;
        background:#007bff;
        color:white;
        text-decoration:none;
        border-radius:8px;
        font-size:18px;
    }

    .btn:hover{
        background:#0056b3;
    }

    </style>

</head>

<body>

<div class="container">

<h1>Welcome Admin</h1>

<h3><?php echo $_SESSION['admin_name']; ?></h3>

<a href="add_medicine.php" class="btn">
➕ Add Medicine
</a>

<a href="manage_medicines.php" class="btn">
    💊 Manage Medicines
</a>

<a href="orders.php" class="btn">
📦 Manage Orders
</a>

<a href="logout.php" class="btn">
🚪 Logout
</a>

</div>

</body>
</html>