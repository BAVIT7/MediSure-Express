<?php
session_start();
include 'db.php';

if(!isset($_SESSION['customer_id'])){
    echo "<script>
    alert('Please Login First');
    window.location='customer.php';
    </script>";
    exit();
}

$customer_id = $_SESSION['customer_id'];

$query = "
SELECT
orders.id,
medicine.name AS medicine_name,
orders.quantity,
orders.total_amount,
orders.status,
orders.order_date

FROM orders

INNER JOIN medicine
ON orders.medicine_id = medicine.id

WHERE orders.user_id='$customer_id'

ORDER BY orders.id ASC
";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>

<title>My Orders</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

h2{
    text-align:center;
    margin-top:30px;
}

table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
}

th{
    background:#007bff;
    color:white;
    padding:12px;
}

td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

tr:nth-child(even){
    background:#f2f2f2;
}

</style>

</head>

<body>

<h2>My Orders</h2>

<table>

<tr>
<th>Order ID</th>
<th>Medicine</th>
<th>Quantity</th>
<th>Total</th>
<th>Status</th>
<th>Order Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['medicine_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['order_date']; ?></td>

</tr>

<?php
}
?>

</table>

</body>
</html>