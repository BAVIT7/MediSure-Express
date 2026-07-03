<?php

session_start();
include 'db.php';

if(isset($_POST['add_cart'])){


    if(!isset($_SESSION['customer_id'])){

        echo "
        <script>
        alert('Please Login First');
        window.location='customer.php';
        </script>";

        exit();
    }


    $customer_id = $_SESSION['customer_id'];
    $medicine_id = $_POST['medicine_id'];

$check = mysqli_query($conn,"
SELECT *
FROM cart
WHERE customer_id='$customer_id'
AND medicine_id='$medicine_id'
");

if(mysqli_num_rows($check) > 0){

    echo "
    <script>
    alert('Medicine is already in your cart');
    window.location='shop.php';
    </script>";

    exit();
}
    $sql = "INSERT INTO cart(customer_id,medicine_id)
            VALUES('$customer_id','$medicine_id')";


    if(mysqli_query($conn,$sql)){

        echo "
        <script>
        alert('Added To Cart Successfully');
        window.location='view_cart.php';
        </script>";

    }
    else{

        echo mysqli_error($conn);

    }

}

?>