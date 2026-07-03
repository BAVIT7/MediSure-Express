<?php
include 'db.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $image = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    move_uploaded_file($tmp,"image/".$image);

    $sql = "INSERT INTO medicine(name,price,image,stock)
            VALUES('$name','$price','$image','$stock')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Medicine Added Successfully');</script>";
    }
    else{
        echo mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Medicine</title>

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
    width:420px;
    background:white;
    padding:35px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,.2);
}

.container h1{
    text-align:center;
    color:#333;
    margin-bottom:25px;
}

.icon{
    text-align:center;
    font-size:60px;
    margin-bottom:10px;
}

label{
    font-weight:bold;
    color:#444;
    display:block;
    margin-top:15px;
}

input{
    width:100%;
    padding:12px;
    margin-top:8px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
}

input[type=file]{
    background:#f5f5f5;
}

button{
    width:100%;
    padding:13px;
    margin-top:25px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:8px;
    font-size:17px;
    cursor:pointer;
    transition:.3s;
}

button:hover{
    background:#0056b3;
    transform:scale(1.03);
}

</style>

</head>

<body>

<div class="container">

<div class="icon">💊</div>

<h1>Add Medicine</h1>

<form method="POST" enctype="multipart/form-data">

<label>Medicine Name</label>
<input type="text" name="name" required>

<label>Price (₹)</label>
<input type="number" name="price" required>

<label>Stock</label>
<input type="number" name="stock" required>

<label>Medicine Image</label>
<input type="file" name="image" required>

<button type="submit" name="submit">
➕ Add Medicine
</button>

</form>

</div>

</body>
</html>