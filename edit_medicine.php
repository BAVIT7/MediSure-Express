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
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:linear-gradient(135deg,#4facfe,#00f2fe);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:430px;
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.icon{
    text-align:center;
    font-size:60px;
    margin-bottom:10px;
}

h2{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}

label{
    display:block;
    margin-top:15px;
    font-weight:bold;
    color:#444;
}

input{
    width:100%;
    padding:12px;
    margin-top:8px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:16px;
    transition:.3s;
}

input:focus{
    outline:none;
    border-color:#007bff;
    box-shadow:0 0 8px rgba(0,123,255,.3);
}

button{
    width:100%;
    margin-top:25px;
    padding:13px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:8px;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#218838;
    transform:scale(1.03);
}
</style>

</head>

<body>

<div class="container">

<div class="icon">💊</div>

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
✏️ Update Medicine
</button>

</form>

</div>

</body>
</html>