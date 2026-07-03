<?php

session_start();
include 'db.php';

$medicine_id = $_GET['medicine_id'];
$customer_id = $_SESSION['customer_id'];

$sql = "DELETE FROM cart
        WHERE medicine_id='$medicine_id'
        AND customer_id='$customer_id'";

mysqli_query($conn, $sql);

header("Location:view_cart.php");

?>