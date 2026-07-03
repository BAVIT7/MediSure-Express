<?php
include 'db.php';

$query = "SELECT
            orders.id,
            users.fullname,
            medicine.name AS medicine_name,
            orders.quantity,
            orders.total_amount,
            orders.status
          FROM orders
          INNER JOIN users
          ON orders.user_id = users.id
          INNER JOIN medicine
          ON orders.medicine_id = medicine.id";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Order Management</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

table{
    width:90%;
    margin:40px auto;
    border-collapse:collapse;
}

th{
    background:#007bff;
    color:white;
    padding:12px;
}

td{
    padding:10px;
    text-align:center;
    border:1px solid #ddd;
}

tr:nth-child(even){
    background:#f2f2f2;
}

h2{
    text-align:center;
    margin-top:30px;
}

</style>

</head>

<body>

<h2>Admin Order Management</h2>

<table>

<tr>
<th>Order ID</th>
<th>Customer</th>
<th>Medicine</th>
<th>Quantity</th>
<th>Total</th>
<th>Status</th>
</tr>
<?php
while($row = mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['fullname']; ?></td>

<td><?php echo $row['medicine_name']; ?></td>

<td><?php echo $row['quantity']; ?></td>

<td>₹<?php echo $row['total_amount']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php
}
?>
</table>

</body>
</html>