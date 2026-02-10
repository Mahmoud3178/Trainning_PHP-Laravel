<?php

require_once("connection.php");


$id =$_GET["id"];
if($id) {
    $query = "DELETE FROM customers WHERE id=$id";
    $result = mysqli_query($connection, $query);
        if ($result) {
        echo "<script>alert('✅ Customer deleted successfully!'); window.location.href='customers.php';</script>";// عشان ميودكش علي طول كدا اجسم من الهيدر لوكاشن
    } else {
        echo "<script>alert('❌ Error: " . mysqli_error($connection) . "');</script>";
    }
}