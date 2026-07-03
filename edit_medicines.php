<?php
include 'db.php';

$id = $_GET['id'];

// Get medicine details
$result = mysqli_query($conn, "SELECT * FROM medicine WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

// Update medicine
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    mysqli_query($conn,
    "UPDATE medicine
    SET
    name='$name',
    price='$price',
    stock='$stock'
    WHERE id='$id'");

    echo "<script>
    alert('Medicine Updated Successfully');
    window.location='manage_medicines.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Medicine</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{
    width:400px;
    margin:50px auto;
    background:white;
    padding:20px;
    border-radius:8px;
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
}

button{
    width:100%;
    padding:10px;
    background:green;
    color:white;
    border:none;
}
</style>

</head>

<body>

<div class="container">

<h2>Edit Medicine</h2>

<form method="POST">

<label>Name</label>
<input type="text" name="name"
value="<?php echo $row['name']; ?>" required>

<label>Price</label>
<input type="number" name="price"
value="<?php echo $row['price']; ?>" required>

<label>Stock</label>
<input type="number" name="stock"
value="<?php echo $row['stock']; ?>" required>

<button name="update">
Update Medicine
</button>

</form>

</div>

</body>
</html>