<?php
include 'db.php';

if(isset($_GET['search'])){

    $search = $_GET['search'];

    $query = "SELECT * FROM medicine
              WHERE name LIKE '%$search%'";

}else{

    $query = "SELECT * FROM medicine";

}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Medicines</title>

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

        a{
            text-decoration:none;
        }

        .edit{
            background:green;
            color:white;
            padding:6px 12px;
        }

        .delete{
            background:red;
            color:white;
            padding:6px 12px;
        }
    </style>

</head>

<body>

<h2 align="center">Manage Medicines</h2>
<form method="GET" style="text-align:center; margin-bottom:20px;">

<input
type="text"
name="search"
placeholder="Search Medicine"
value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

<button type="submit">
Search
</button>

</form>
<table>

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td>₹<?php echo $row['price']; ?></td>

<td><?php echo $row['stock']; ?></td>

<td>

<a class="edit" href="edit_medicine.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete" href="delete_medicine.php?id=<?php echo $row['id']; ?>">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>