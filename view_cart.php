<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

include 'db.php';

if(!isset($_SESSION['customer_id'])){
    echo "<script>
    alert('Please login first');
    window.location='customer.php';
    </script>";
    exit();
}

$customer_id = $_SESSION['customer_id'];


$query = "
SELECT medicine.*
FROM cart
JOIN medicine 
ON cart.medicine_id = medicine.id
WHERE cart.customer_id='$customer_id'
";

$result = mysqli_query($conn,$query);
$total = 0;
$items = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>My Cart</title>

<style>
body{
    margin:0;
    padding:30px;
    font-family:Arial,sans-serif;
    background:#f4f7fc;
}

h1{
    text-align:center;
    color:#2c3e50;
}

.container{
    display:flex;
    justify-content:center;
    gap:30px;
    flex-wrap:wrap;
}

.card{
    width:280px;
    background:white;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    padding:20px;
    text-align:center;
}

.card img{
    width:160px;
    height:160px;
    object-fit:cover;
}

.price{
    color:green;
    font-size:24px;
    font-weight:bold;
}

.place-btn{

    background:#28a745;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    margin-right:10px;
}

.remove-btn{

    background:#dc3545;
    color:white;
    padding:10px 18px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.summary{

    width:350px;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
}

.shop-btn{

    background:#007bff;
    color:white;
    padding:12px 25px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}
</style>

</head>

<body>

<h1>🛒 My Cart</h1>

<div class="container">

<?php

if(mysqli_num_rows($result)==0){

echo '

<h2 style="text-align:center;color:#555;">
🛒 Your Cart is Empty
</h2>

<p style="text-align:center;color:gray;">
Looks like you haven\'t added any medicines yet.
</p>

<div style="text-align:center;margin-top:20px;">

<a href="shop.php">

<button class="shop-btn">

🛍 Shop Medicines

</button>

</a>

</div>

';

}else{

while($row=mysqli_fetch_assoc($result)){

$total += $row['price'];

$items++;

?>

<div class="card">

<img src="image/<?php echo $row['image']; ?>">

<h2>
<?php echo $row['name']; ?>
</h2>

<p class="price">

₹<?php echo $row['price']; ?>

</p>
<a href="place_order.php?medicine_id=<?php echo $row['id']; ?>">
    <button class="place-btn">

🛒 Place Order

</button>
</a>
<br><br>

<a href="remove_cart.php?medicine_id=<?php echo $row['id']; ?>">
    <button class="remove-btn">
        Remove
    </button>
</a>

</div>


<?php

}

}

?>

</div>

<?php if($items > 0){ ?>

<div class="summary">

<h2>Cart Summary</h2>

<h3>
Items : <?php echo $items; ?>
</h3>

<h3>
Total : ₹<?php echo $total; ?>
</h3>

<br>

<div style="text-align:center;">

<a href="shop.php">

<button class="shop-btn">

🛍 Continue Shopping

</button>

</a>

</div>

</div>

<?php } ?>

</div>


</body>
</html>