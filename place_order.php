<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();
include 'db.php';



if(!isset($_SESSION['customer_id'])){
    echo "Login missing";
    exit();
}


$customer_id = $_SESSION['customer_id'];

$medicine_id = $_GET['medicine_id'];


$get = mysqli_query($conn,
"SELECT * FROM medicine WHERE id='$medicine_id'"
);


$medicine = mysqli_fetch_assoc($get);
if($medicine['stock'] <= 0){

    echo "
    <script>
    alert('Out of Stock');
    window.location='shop.php';
    </script>";

    exit();
}


$price = $medicine['price'];


$sql = "
INSERT INTO orders
(user_id,medicine_id,quantity,total_amount,status)

VALUES

('$customer_id',
'$medicine_id',
1,
'$price',
'Pending')
";


if(mysqli_query($conn,$sql)){


    // Reduce stock
    mysqli_query($conn,"
    UPDATE medicine
    SET stock = stock - 1
    WHERE id='$medicine_id'
    ");

    // Remove from cart
    mysqli_query($conn,"
    DELETE FROM cart
    WHERE customer_id='$customer_id'
    AND medicine_id='$medicine_id'
    ");

    echo "
    <script>
    alert('Order Placed Successfully');
    window.location='view_cart.php';
    </script>";

}
else{

    echo mysqli_error($conn);

}
?>