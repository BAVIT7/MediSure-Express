<?php
include 'db.php';

$id = $_GET['id'];

$sql = "UPDATE orders
        SET status='Completed'
        WHERE id='$id'";

if(mysqli_query($conn,$sql))
{
    header("Location: delivery.php");
}
else
{
    echo "Error: ".mysqli_error($conn);
}
?>