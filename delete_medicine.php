<?php
include 'db.php';

$id = $_GET['id'];

// Delete from cart first
mysqli_query($conn, "DELETE FROM cart WHERE medicine_id='$id'");

// Delete from orders
mysqli_query($conn, "DELETE FROM orders WHERE medicine_id='$id'");

// Delete medicine
mysqli_query($conn, "DELETE FROM medicine WHERE id='$id'");

echo "<script>
alert('Medicine Deleted Successfully');
window.location='manage_medicines.php';
</script>";
?>