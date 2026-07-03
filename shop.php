<?php
include 'db.php';
?>

<h1>Available Medicines</h1>

<div style="display:flex; gap:20px; flex-wrap:wrap;">

<?php

if(isset($_GET['search']))
{
    $search = $_GET['search'];

    $sql = "SELECT * FROM medicine
            WHERE name LIKE '%$search%'";
}
else
{
    $sql = "SELECT * FROM medicine";
}
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){

?>

<div style="
border:1px solid black;
padding:15px;
width:200px;
text-align:center;
">

<img src="image/<?php echo $row['image']; ?>" 
width="150" height="150">

<h3>
<?php echo $row['name']; ?>
</h3>

<p>
Price: ₹<?php echo $row['price']; ?>
</p>

<p>
Stock: <?php echo $row['stock']; ?>
</p>


<form action="cart.php" method="POST">

<input type="hidden" 
name="medicine_id"
value="<?php echo $row['id']; ?>">


<?php
if($row['stock'] > 0){
?>

<button name="add_cart">
Add to Cart 🛒
</button>

<?php
}else{
?>

<button disabled style="background:red;color:white;">
Out of Stock
</button>

<?php
}
?>

</form>


</div>


<?php
}
?>

</div>