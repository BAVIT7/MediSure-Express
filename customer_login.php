<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

session_start();

include 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $query = "SELECT * FROM users 
              WHERE email='$email' 
              AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result)==1){

        $user = mysqli_fetch_assoc($result);

        $_SESSION['customer_id'] = $user['id'];
        $_SESSION['customer_name'] = $user['fullname'];
        $_SESSION['customer_email'] = $user['email'];


       header("Location: index.php");
exit();

    }
    else{

        echo "
        <script>
        alert('Invalid Login Details');
        window.location='customer.php';
        </script>";

    }
}
?>
